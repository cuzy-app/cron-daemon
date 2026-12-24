<?php

return [
    '1) Set up an external cron job service' => '1) Налаштуйте зовнішній сервіс роботи cron',
    '2) Check the cron jobs execution' => '2) Перевірте виконання завдань cron',
    'Executes cron jobs from an external cron service via a URL' => 'Виконує завдання cron із зовнішнього сервісу cron через URL-адресу',
    'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:' => 'Щоб виконати завдання в черзі, щохвилини викликайте такі URL-адреси зовнішньою службою cron, як-от {cronJobDotOrgLink} :',
    'Generate a new token' => 'Згенерувати новий токен',
    'The current URLs will stop working: you will have to update them in the external cron service.' => 'Поточні URL перестануть працювати: їх потрібно буде оновити у зовнішньому сервісі cron.',
    'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).' => 'Ці URL містять секретний токен: тримайте їх у таємниці. Якщо вони витекли, згенеруйте новий токен (тоді URL у зовнішньому сервісі cron потрібно оновити).',
];
