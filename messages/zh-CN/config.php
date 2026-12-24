<?php

return [
    '1) Set up an external cron job service' => '1）设置外部cron作业服务',
    '2) Check the cron jobs execution' => '2) 检查 cron 作业执行情况',
    'Executes cron jobs from an external cron service via a URL' => '通过 URL 从外部 cron 服务执行 cron 作业',
    'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:' => '要执行排队的作业，请通过外部 cron 服务（例如{cronJobDotOrgLink}每分钟调用以下 URL：',
    'Generate a new token' => '生成新令牌',
    'The current URLs will stop working: you will have to update them in the external cron service.' => '当前的 URL 将停止工作：您需要在外部计划任务服务中更新它们。',
    'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).' => '这些 URL 包含一个秘密令牌：请妥善保管。如果已泄露，请生成新令牌（之后需要更新外部计划任务服务中的 URL）。',
];
