<?php

return [
    '1) Set up an external cron job service' => '1) Настройте внешнюю службу заданий cron',
    '2) Check the cron jobs execution' => '2) Проверьте выполнение заданий cron',
    'Executes cron jobs from an external cron service via a URL' => 'Выполняет задания cron из внешней службы cron через URL-адрес',
    'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:' => 'Чтобы выполнить задания в очереди, каждую минуту вызывайте следующие URL-адреса внешней службой cron, такой как {cronJobDotOrgLink} :',
    'Generate a new token' => 'Создать новый токен',
    'The current URLs will stop working: you will have to update them in the external cron service.' => 'Текущие URL перестанут работать: их нужно будет обновить во внешнем сервисе cron.',
    'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).' => 'Эти URL содержат секретный токен: держите их в тайне. Если они попали в открытый доступ, создайте новый токен (после этого URL во внешнем сервисе cron нужно обновить).',
];
