<?php

/**
 * Cron Daemon
 * @link https://github.com/cuzy-app/cron-daemon
 * @license https://github.com/cuzy-app/cron-daemon/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app](https://www.cuzy.app)
 */

namespace humhub\modules\cronDaemon;

use Yii;
use yii\helpers\Url;

class Module extends \humhub\components\Module
{
    /**
     * @var string defines the icon
     */
    public $icon = 'list-check';

    public function getName()
    {
        return 'Cron Daemon';
    }

    public function getDescription()
    {
        return Yii::t('CronDaemonModule.config', 'Executes cron jobs from an external cron service via a URL');
    }

    /**
     * Secret token required by the external service URLs.
     * Generated on first read, so existing installs get one.
     */
    public function getExternalToken(): string
    {
        $token = $this->settings->get('externalToken');
        if (!is_string($token) || strlen($token) < 32) {
            // Two first reads at the same time (e.g. a cron call and the configuration page) must not create two tokens:
            // it is generated under a lock, after reading it again
            $mutex = Yii::$app->mutex;
            $lockName = 'cron_daemon_external_token';
            $locked = $mutex->acquire($lockName, 10);
            try {
                $token = $this->settings->getUncached('externalToken');
                if (!is_string($token) || strlen($token) < 32) {
                    $token = $this->regenerateExternalToken();
                }
            } finally {
                if ($locked) {
                    $mutex->release($lockName);
                }
            }
        }
        return $token;
    }

    public function regenerateExternalToken(): string
    {
        $token = Yii::$app->security->generateRandomString(32);
        $this->settings->set('externalToken', $token);
        return $token;
    }

    /**
     * @inheritdoc
     */
    public function getConfigUrl()
    {
        return Url::to(['/cron-daemon/config']);
    }
}
