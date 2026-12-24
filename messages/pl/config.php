<?php

return [
    '1) Set up an external cron job service' => '1) Skonfiguruj zewnętrzną usługę pracy crona',
    '2) Check the cron jobs execution' => '2) Sprawdź wykonanie zadań crona',
    'Executes cron jobs from an external cron service via a URL' => 'Wykonuje zadania crona z zewnętrznej usługi crona za pośrednictwem adresu URL',
    'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:' => 'Aby wykonać zadania w kolejce, wywołuj następujące adresy URL co minutę przez zewnętrzną usługę cron, taką jak {cronJobDotOrgLink} :',
    'Generate a new token' => 'Wygeneruj nowy token',
    'The current URLs will stop working: you will have to update them in the external cron service.' => 'Obecne adresy URL przestaną działać: trzeba będzie je zaktualizować w zewnętrznej usłudze cron.',
    'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).' => 'Te adresy URL zawierają tajny token: zachowaj je w poufności. Jeśli wyciekły, wygeneruj nowy token (adresy URL w zewnętrznej usłudze cron trzeba wtedy zaktualizować).',
];
