<?php
/**
 * Cron Daemon
 * @link https://github.com/cuzy-app/cron-daemon
 * @license https://github.com/cuzy-app/cron-daemon/blob/master/docs/LICENCE.md
 * @author [Marc FARRE](https://marc.fun) for [CUZY.app](https://www.cuzy.app)
 */

use humhub\components\View;
use humhub\helpers\Html;
use humhub\modules\cronDaemon\Module;
use humhub\widgets\bootstrap\Button;
use yii\helpers\Url;

/**
 * @var $this View
 */

/** @var Module $module */
$module = Yii::$app->getModule('cron-daemon');
$token = $module->getExternalToken();
?>

<div class="panel panel-default">

    <div class="panel-heading">
        <strong><?= $module->getName() ?></strong>
        <div class="text-body-secondary"><?= $module->getDescription() ?></div>
    </div>

    <div class="panel-body">
        <div class="alert alert-info cuzy-free-module-info" role="alert">
            This module was created and is maintained by
            <a href="https://www.cuzy.app/"
               target="_blank">CUZY.app (view other modules)</a>.
            <br>
            It's free, but it's the result of a lot of design and maintenance work over time.
            <br>
            If it's useful to you, please consider
            <a href="https://www.cuzy.app/checkout/donate/"
               target="_blank">making a donation</a>
            or
            <a href="https://github.com/cuzy-app/cron-daemon"
               target="_blank">participating in the code</a>.
            Thanks!
        </div>

        <h4><?= Yii::t('CronDaemonModule.config', '1) Set up an external cron job service') ?></h4>
        <p><?= Yii::t('CronDaemonModule.config', 'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:', ['cronJobDotOrgLink' => '<a href="https://cron-job.org" target="_blank">cron-job.org</a>']) ?></p>

        <label class="form-label" for="queueRun">queue/run:</label>
        <?= Html::textInput(
            'queueRun',
            Url::to(['/cron-daemon/external-service/run-queue', 'token' => $token], true),
            [
                'class' => 'form-control',
                'label' => 'queueRun',
            ]
        ) ?>

        <label class="form-label" for="cronRun">cron/run:</label>
        <?= Html::textInput(
            'cronRun',
            Url::to(['/cron-daemon/external-service/run-cron', 'token' => $token], true),
            [
                'class' => 'form-control',
                'label' => 'cronRun',
            ]
        ) ?>
        <p class="form-text text-body-secondary">
            <?= Yii::t('CronDaemonModule.config', 'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).') ?>
        </p>
        <p><?= Button::danger(Yii::t('CronDaemonModule.config', 'Generate a new token'))
                ->link(['/cron-daemon/config/regenerate-token'])
                ->confirm(
                    Yii::t('CronDaemonModule.config', 'Generate a new token'),
                    Yii::t('CronDaemonModule.config', 'The current URLs will stop working: you will have to update them in the external cron service.'),
                )
                ->options(['data-method' => 'POST']) ?></p>
        <br>

        <h4><?= Yii::t('CronDaemonModule.config', '2) Check the cron jobs execution') ?></h4>
        <p><?= Button::primary(Yii::t('AdminModule.information', '<strong>CronJob</strong> Status'))
                ->encodeLabel(false)
                ->link(['/admin/information/background-jobs']) ?></p>
    </div>
</div>
