<?php

/**
 * Cron Daemon
 * @link https://github.com/cuzy-app/cron-daemon
 * @license https://github.com/cuzy-app/cron-daemon/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app](https://www.cuzy.app)
 */

namespace humhub\modules\cronDaemon\tests\codeception\unit;

use humhub\modules\cronDaemon\controllers\ConfigController;
use humhub\modules\user\components\SudoMode;
use Yii;
use yii\web\HttpException;
use yii\web\Response;

/**
 * The module configuration page (administrators only)
 */
class ConfigControllerTest extends CronDaemonTestCase
{
    private ?string $requestMethod = null;
    private bool $csrfValidation = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->requestMethod = $_SERVER['REQUEST_METHOD'] ?? null;
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $this->csrfValidation = Yii::$app->request->enableCsrfValidation;
    }

    protected function tearDown(): void
    {
        SudoMode::forget();
        Yii::$app->request->enableCsrfValidation = $this->csrfValidation;
        if ($this->requestMethod === null) {
            unset($_SERVER['REQUEST_METHOD']);
        } else {
            $_SERVER['REQUEST_METHOD'] = $this->requestMethod;
        }

        parent::tearDown();
    }

    private function controller(): ConfigController
    {
        $controller = new ConfigController('config', $this->getCronDaemonModule());
        // Relative routes (redirect to the index action) are resolved against the active controller
        Yii::$app->controller = $controller;
        return $controller;
    }

    public function testRegenerateTokenReplacesTheTokenAndRedirects(): void
    {
        $this->becomeUser('Admin');
        $old = $this->getCronDaemonModule()->getExternalToken();

        $response = $this->controller()->actionRegenerateToken();

        $this->assertInstanceOf(Response::class, $response);
        $this->assertSame(302, $response->statusCode);
        $this->assertStringContainsString('cron-daemon/config', urldecode((string)$response->getHeaders()->get('Location')));
        $new = $this->getCronDaemonModule()->settings->getUncached('externalToken');
        $this->assertNotSame($old, $new);
        $this->assertSame(32, strlen($new));
    }

    public function testRegenerateTokenRefusesGetRequests(): void
    {
        $this->becomeUser('Admin');
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $old = $this->getCronDaemonModule()->getExternalToken();

        try {
            $this->controller()->actionRegenerateToken();
            $this->fail('GET must be refused');
        } catch (HttpException $e) {
            $this->assertSame(405, $e->statusCode);
        }

        $this->assertSame($old, $this->getCronDaemonModule()->settings->getUncached('externalToken'), 'token unchanged');
    }

    public function testIndexShowsTheServiceUrlsWithTheCurrentToken(): void
    {
        $this->becomeUser('Admin');
        $token = $this->getCronDaemonModule()->getExternalToken();

        $html = $this->controller()->renderPartial('index');

        $html = urldecode(html_entity_decode($html));
        $this->assertMatchesRegularExpression('#cron-daemon/external-service/run-queue&token=' . $token . '#', $html);
        $this->assertMatchesRegularExpression('#cron-daemon/external-service/run-cron&token=' . $token . '#', $html);
        $this->assertSame(2, substr_count($html, 'token=' . $token), 'only these two URLs carry the token');
        $this->assertStringContainsString('cron-daemon/config/regenerate-token', $html);
    }

    public function testIndexCreatesTheTokenOnFirstDisplay(): void
    {
        $this->becomeUser('Admin');
        $this->assertNull($this->getCronDaemonModule()->settings->getUncached('externalToken'));

        $html = $this->controller()->renderPartial('index');

        $token = $this->getCronDaemonModule()->settings->getUncached('externalToken');
        $this->assertSame(32, strlen($token));
        $this->assertStringContainsString('token=' . $token, html_entity_decode($html));
    }

    public function testRegularUserCannotRegenerateTheToken(): void
    {
        $this->becomeUser('User1');
        $old = $this->getCronDaemonModule()->getExternalToken();
        Yii::$app->request->enableCsrfValidation = false;

        try {
            Yii::$app->runAction('cron-daemon/config/regenerate-token');
            $this->fail('a regular user must be refused');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->statusCode);
        }

        $this->assertSame($old, $this->getCronDaemonModule()->settings->getUncached('externalToken'), 'token unchanged');
    }

    public function testAdministratorCanRegenerateTheTokenThroughTheAccessControl(): void
    {
        $this->becomeUser('Admin');
        $old = $this->getCronDaemonModule()->getExternalToken();
        Yii::$app->request->enableCsrfValidation = false;
        Yii::$app->session->open();
        SudoMode::forCurrentUser()->touch();

        Yii::$app->runAction('cron-daemon/config/regenerate-token');

        $this->assertNotSame($old, $this->getCronDaemonModule()->settings->getUncached('externalToken'));
    }

    public function testRegeneratingTheTokenAsksForThePasswordConfirmation(): void
    {
        $this->becomeUser('Admin');
        $old = $this->getCronDaemonModule()->getExternalToken();
        Yii::$app->request->enableCsrfValidation = false;
        Yii::$app->session->open();
        SudoMode::forget();

        Yii::$app->runAction('cron-daemon/config/regenerate-token');

        $this->assertStringContainsString('sudo', urldecode((string)Yii::$app->response->getHeaders()->get('Location')));
        $this->assertSame($old, $this->getCronDaemonModule()->settings->getUncached('externalToken'), 'token unchanged');
    }
}
