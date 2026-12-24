<?php

return [
    '1) Set up an external cron job service' => '1）設定外部 cron 作業服務',
    '2) Check the cron jobs execution' => '2) 檢查 cron 作業執行情況',
    'Executes cron jobs from an external cron service via a URL' => '透過 URL 從外部 cron 服務執行 cron 作業',
    'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:' => '要執行佇列中的作業，請透過外部 cron 服務（例如{cronJobDotOrgLink}）每分鐘呼叫以下 URL：',
    'Generate a new token' => '產生新權杖',
    'The current URLs will stop working: you will have to update them in the external cron service.' => '目前的 URL 將停止運作：您必須在外部排程服務中更新它們。',
    'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).' => '這些 URL 包含一個秘密權杖：請妥善保管。若已洩露，請產生新權杖（之後必須更新外部排程服務中的 URL）。',
];
