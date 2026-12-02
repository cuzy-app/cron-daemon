<?php

/**
 * Cron Daemon
 * @link https://github.com/cuzy-app/cron-daemon
 * @license https://github.com/cuzy-app/cron-daemon/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app]([REDACTED:CUZY_SEO_SITE])
 */

namespace humhub\modules\cronDaemon\tests\codeception\unit;

use humhub\modules\cronDaemon\Module;
use tests\codeception\_support\HumHubDbTestCase;
use Yii;

/**
 * Base class of the module tests: starts every test without any token and without request parameters
 */
abstract class CronDaemonTestCase extends HumHubDbTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // twofa is enabled in the shared test DB and would redirect admin controller actions
        Yii::$app->getModule('twofa')?->settings->set('enforcedGroups', '');

        $this->getCronDaemonModule()->settings->delete('externalToken');
    }

    protected function tearDown(): void
    {
        Yii::$app->request->setQueryParams([]);
        Yii::$app->request->setBodyParams([]);

        parent::tearDown();
    }

    protected function getCronDaemonModule(): Module
    {
        /** @var Module $module */
        $module = Yii::$app->getModule('cron-daemon');
        return $module;
    }
}
