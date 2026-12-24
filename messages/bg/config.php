<?php

return [
    '1) Set up an external cron job service' => '1) Настройте външна услуга за работа на cron',
    '2) Check the cron jobs execution' => '2) Проверете изпълнението на задачите на cron',
    'Executes cron jobs from an external cron service via a URL' => 'Изпълнява cron задачи от външна cron услуга чрез URL',
    'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:' => '{cronJobDotOrgLink} следните URL адреси всяка минута от външна cron услуга, като cronJobDotOrgLink :',
    'Generate a new token' => 'Генериране на нов токен',
    'The current URLs will stop working: you will have to update them in the external cron service.' => 'Текущите URL адреси ще спрат да работят: ще трябва да ги актуализирате във външната услуга за cron.',
    'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).' => 'Тези URL адреси съдържат таен токен: пазете ги поверителни. Ако са изтекли, генерирайте нов токен (URL адресите във външната cron услуга трябва да се актуализират).',
];
