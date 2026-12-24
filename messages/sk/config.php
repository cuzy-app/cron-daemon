<?php

return [
    '1) Set up an external cron job service' => '1) Nastavte externú službu úloh cronu',
    '2) Check the cron jobs execution' => '2) Skontrolujte vykonanie úloh cron',
    'Executes cron jobs from an external cron service via a URL' => 'Vykonáva úlohy cron z externej služby cron prostredníctvom adresy URL',
    'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:' => 'Ak chcete vykonať úlohy vo fronte, každú minútu volajte nasledujúce adresy URL prostredníctvom externej služby cron, ako je napríklad {cronJobDotOrgLink} :',
    'Generate a new token' => 'Vygenerovať nový token',
    'The current URLs will stop working: you will have to update them in the external cron service.' => 'Aktuálne URL adresy prestanú fungovať: budete ich musieť aktualizovať v externej službe cron.',
    'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).' => 'Tieto URL adresy obsahujú tajný token: uchovávajte ich v súkromí. Ak unikli, vygenerujte nový token (URL adresy v externej službe cron sa potom musia aktualizovať).',
];
