<?php

return [
    '1) Set up an external cron job service' => '1）外部のcronジョブサービスを設定します',
    '2) Check the cron jobs execution' => '2) cron ジョブの実行を確認する',
    'Executes cron jobs from an external cron service via a URL' => 'URLを介して外部のcronサービスからcronジョブを実行します',
    'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:' => '{cronJobDotOrgLink}などの外部cronサービスによって毎分次のURLを呼び出します。',
    'Generate a new token' => '新しいトークンを生成',
    'The current URLs will stop working: you will have to update them in the external cron service.' => '現在のURLは動作しなくなります。外部のcronサービスで更新する必要があります。',
    'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).' => 'これらのURLには秘密のトークンが含まれています。非公開にしてください。漏えいした場合は新しいトークンを生成してください（その後、外部のcronサービスのURLを更新する必要があります）。',
];
