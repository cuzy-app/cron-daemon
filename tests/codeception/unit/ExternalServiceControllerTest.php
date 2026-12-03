<?php

/**
 * Cron Daemon
 * @link https://github.com/cuzy-app/cron-daemon
 * @license https://github.com/cuzy-app/cron-daemon/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app](https://www.cuzy.app)
 */

namespace humhub\modules\cronDaemon\tests\codeception\unit;

use humhub\commands\CronController;
use humhub\modules\cronDaemon\controllers\ExternalServiceController;
use ReflectionMethod;
use Yii;
use yii\base\Event;
use yii\base\InlineAction;
use yii\db\Connection;
use yii\mutex\MysqlMutex;
use yii\web\ForbiddenHttpException;

/**
 * The URLs called by the external cron service: token check and responses.
 *
 * The real queue and cron jobs are never run: the queue table of the test DB is empty and the cron "last run" markers
 * are set to now, so that the core cron controller finds nothing to execute.
 */
class ExternalServiceControllerTest extends CronDaemonTestCase
{
    private function controller(): ExternalServiceController
    {
        return new ExternalServiceController('external-service', $this->getCronDaemonModule());
    }

    private function callBeforeAction(string $method): bool
    {
        $controller = $this->controller();
        $action = new InlineAction(strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', substr($method, 6))), $controller, $method);
        return $controller->beforeAction($action);
    }

    public function testCorrectTokenIsAccepted(): void
    {
        $token = $this->getCronDaemonModule()->getExternalToken();
        Yii::$app->request->setQueryParams(['token' => $token]);

        foreach (['actionRunCron', 'actionRunQueue'] as $method) {
            $this->assertTrue($this->callBeforeAction($method), $method);
        }
    }

    /**
     * @dataProvider invalidTokenProvider
     */
    public function testInvalidTokenIsForbidden(array $queryParams): void
    {
        $this->getCronDaemonModule()->getExternalToken();
        Yii::$app->request->setQueryParams($queryParams);

        foreach (['actionRunCron', 'actionRunQueue'] as $method) {
            try {
                $this->callBeforeAction($method);
                $this->fail($method . ' must be forbidden');
            } catch (ForbiddenHttpException $e) {
                $this->assertSame(403, $e->statusCode, $method);
            }
        }
    }

    public static function invalidTokenProvider(): array
    {
        return [
            'no token' => [[]],
            'empty token' => [['token' => '']],
            'wrong token' => [['token' => 'not-the-token']],
            'array token' => [['token' => ['a' => 'b']]],
            'token in another parameter' => [['other' => 'x']],
        ];
    }

    public function testTokenPrefixIsForbidden(): void
    {
        $token = $this->getCronDaemonModule()->getExternalToken();
        Yii::$app->request->setQueryParams(['token' => substr($token, 0, 31)]);

        $this->expectException(ForbiddenHttpException::class);
        $this->callBeforeAction('actionRunCron');
    }

    public function testOldTokenIsForbiddenAfterRegeneration(): void
    {
        $module = $this->getCronDaemonModule();
        $old = $module->getExternalToken();
        $new = $module->regenerateExternalToken();

        Yii::$app->request->setQueryParams(['token' => $new]);
        $this->assertTrue($this->callBeforeAction('actionRunCron'));

        Yii::$app->request->setQueryParams(['token' => $old]);
        $this->expectException(ForbiddenHttpException::class);
        $this->callBeforeAction('actionRunCron');
    }

    public function testRunQueueWithAnEmptyQueue(): void
    {
        // The test database is shared by the test suites of other modules, which may leave jobs in the queue
        Yii::$app->db->createCommand()->delete('queue')->execute();
        $this->assertSame(0, (int)Yii::$app->db->createCommand('SELECT COUNT(*) FROM queue')->queryScalar(), 'precondition: nothing to run');

        $result = $this->controller()->actionRunQueue();

        $this->assertSame(['code' => 200, 'message' => 'Queue executed successfully!'], $result);
        $this->assertSame(200, Yii::$app->response->statusCode);
    }

    public function testRunCronReturnsSuccessAndStoresTheLastRun(): void
    {
        // Hourly and daily jobs ran just now: the core cron controller has nothing to execute
        Yii::$app->settings->set('cronLastHourlyRun', time());
        Yii::$app->settings->set('cronLastDailyRun', time());
        Yii::$app->settings->set('cronLastRun', 1);
        $executed = [];
        $handler = static function () use (&$executed) {
            $executed[] = true;
        };
        Event::on(CronController::class, CronController::EVENT_ON_HOURLY_RUN, $handler);
        Event::on(CronController::class, CronController::EVENT_ON_DAILY_RUN, $handler);

        try {
            $result = $this->controller()->actionRunCron();
        } finally {
            Event::off(CronController::class, CronController::EVENT_ON_HOURLY_RUN, $handler);
            Event::off(CronController::class, CronController::EVENT_ON_DAILY_RUN, $handler);
        }

        $this->assertSame(['code' => 200, 'message' => 'Daily/hourly cron jobs executed successfully!'], $result);
        $this->assertSame(200, Yii::$app->response->statusCode);
        $this->assertSame([], $executed, 'no job executed');
        $this->assertGreaterThan(1, (int)Yii::$app->settings->getUncached('cronLastRun'), 'the core cron controller ran');
        $this->assertTrue(Yii::$app->mutex->acquire(CronController::MUTEX_ID), 'the cron mutex has been released');
        Yii::$app->mutex->release(CronController::MUTEX_ID);
    }

    public function testRunCronDoesNothingWhileAnotherRunHoldsTheMutex(): void
    {
        // MySQL locks are re-entrant inside one connection: the other run holds the lock through its own connection
        $db = Yii::$app->db;
        $otherConnection = new Connection(['dsn' => $db->dsn, 'username' => $db->username, 'password' => $db->password]);
        $otherRun = new MysqlMutex(['db' => $otherConnection]);
        $this->assertTrue($otherRun->acquire(CronController::MUTEX_ID));
        Yii::$app->settings->set('cronLastRun', 1);

        try {
            $result = $this->controller()->actionRunCron();
        } finally {
            $otherRun->release(CronController::MUTEX_ID);
            $otherConnection->close();
        }

        $this->assertSame(200, $result['code']);
        $this->assertSame(1, (int)Yii::$app->settings->getUncached('cronLastRun'), 'the skipped run did not run the jobs');
    }

    public function testReturnErrorSetsTheStatusCode(): void
    {
        $controller = $this->controller();
        $returnError = new ReflectionMethod($controller, 'returnError');

        $result = $returnError->invoke($controller, 500, 'Error on queue execution. Exit code: 1', ['extra' => 'data']);

        $this->assertSame(['code' => 500, 'message' => 'Error on queue execution. Exit code: 1', 'extra' => 'data'], $result);
        $this->assertSame(500, Yii::$app->response->statusCode);

        $result = $returnError->invoke($controller);
        $this->assertSame(['code' => 400, 'message' => 'Invalid request'], $result);
        $this->assertSame(400, Yii::$app->response->statusCode);
    }
}
