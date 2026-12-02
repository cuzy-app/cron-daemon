<?php

/**
 * Cron Daemon
 * @link https://github.com/cuzy-app/cron-daemon
 * @license https://github.com/cuzy-app/cron-daemon/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app]([REDACTED:CUZY_SEO_SITE])
 */

namespace humhub\modules\cronDaemon\tests\codeception\unit;

use Yii;

/**
 * The secret token required by the external service URLs
 */
class ModuleTokenTest extends CronDaemonTestCase
{
    public function testTokenIsGeneratedOnFirstReadAndKept(): void
    {
        $module = $this->getCronDaemonModule();
        $this->assertNull($module->settings->getUncached('externalToken'));

        $token = $module->getExternalToken();

        $this->assertSame(32, strlen($token));
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9_-]{32}$/', $token, 'safe to put in a URL');
        $this->assertSame($token, $module->settings->getUncached('externalToken'), 'persisted');
        $this->assertSame($token, $module->getExternalToken(), 'the second read returns the same token');
    }

    public function testExistingValidTokenIsNotReplaced(): void
    {
        $module = $this->getCronDaemonModule();
        $existing = str_repeat('a', 40);
        $module->settings->set('externalToken', $existing);

        $this->assertSame($existing, $module->getExternalToken());
        $this->assertSame($existing, $module->settings->getUncached('externalToken'));
    }

    public function testTooShortOrInvalidTokenIsReplaced(): void
    {
        $module = $this->getCronDaemonModule();

        foreach (['', 'short', str_repeat('a', 31)] as $weak) {
            $module->settings->set('externalToken', $weak);

            $token = $module->getExternalToken();

            $this->assertNotSame($weak, $token);
            $this->assertGreaterThanOrEqual(32, strlen($token), 'weak token: ' . var_export($weak, true));
            $this->assertSame($token, $module->settings->getUncached('externalToken'));
        }
    }

    public function testNoTwoTokensWhenTheCacheIsStale(): void
    {
        $module = $this->getCronDaemonModule();

        // A concurrent request has just stored a token that this request's settings cache does not know yet
        $this->assertNull($module->settings->get('externalToken')); // caches "not set"
        Yii::$app->db->createCommand()->insert('setting', [
            'module_id' => 'cron-daemon',
            'name' => 'externalToken',
            'value' => str_repeat('b', 32),
        ])->execute();
        $this->assertNull($module->settings->get('externalToken'), 'the settings cache is stale');

        $this->assertSame(str_repeat('b', 32), $module->getExternalToken(), 'the token stored meanwhile wins');
    }

    public function testRegenerateReplacesTheToken(): void
    {
        $module = $this->getCronDaemonModule();
        $first = $module->getExternalToken();

        $second = $module->regenerateExternalToken();

        $this->assertNotSame($first, $second);
        $this->assertSame(32, strlen($second));
        $this->assertSame($second, $module->getExternalToken());
        $this->assertSame($second, $module->settings->getUncached('externalToken'));
    }

    public function testConfigUrlPointsToTheConfigPage(): void
    {
        $this->assertStringContainsString('cron-daemon/config', urldecode($this->getCronDaemonModule()->getConfigUrl()));
    }
}
