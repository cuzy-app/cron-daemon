<?php

/**
 * Cron Daemon
 * @link https://github.com/cuzy-app/cron-daemon
 * @license https://github.com/cuzy-app/cron-daemon/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app](https://www.cuzy.app)
 */

namespace humhub\modules\cronDaemon\controllers;

use humhub\modules\admin\components\Controller;
use humhub\modules\cronDaemon\Module;
use Yii;

class ConfigController extends Controller
{
    /**
     * @return mixed
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * The external cron service URLs must then be updated
     */
    public function actionRegenerateToken()
    {
        $this->forcePostRequest();

        /** @var Module $module */
        $module = Yii::$app->getModule('cron-daemon');
        $module->regenerateExternalToken();
        $this->view->saved();

        return $this->redirect(['index']);
    }
}
