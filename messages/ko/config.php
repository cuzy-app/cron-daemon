<?php

return [
    '1) Set up an external cron job service' => '1) 외부 크론 작업 서비스 설정',
    '2) Check the cron jobs execution' => '2) 크론 작업 실행 확인',
    'Executes cron jobs from an external cron service via a URL' => 'URL을 통해 외부 크론 서비스에서 크론 작업을 실행합니다.',
    'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:' => '{cronJobDotOrgLink} 와 같은 외부 크론 서비스에서 1분마다 다음 URL을 호출하십시오.',
    'Generate a new token' => '새 토큰 생성',
    'The current URLs will stop working: you will have to update them in the external cron service.' => '현재 URL은 작동하지 않게 됩니다. 외부 cron 서비스에서 URL을 업데이트해야 합니다.',
    'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).' => '이 URL에는 비밀 토큰이 포함되어 있으므로 비공개로 유지하세요. 유출된 경우 새 토큰을 생성하세요(이후 외부 cron 서비스의 URL도 업데이트해야 합니다).',
];
