<?php

return [
    '1) Set up an external cron job service' => '1) Nastavte externí službu úlohy cron',
    '2) Check the cron jobs execution' => '2) Zkontrolujte provádění úloh cron',
    'Executes cron jobs from an external cron service via a URL' => 'Provádí úlohy cron z externí služby cron prostřednictvím adresy URL',
    'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:' => 'Chcete-li provést úlohy ve frontě, volejte každou minutu následující adresy URL externí službou cron, jako je {cronJobDotOrgLink} :',
    'Generate a new token' => 'Vygenerovat nový token',
    'The current URLs will stop working: you will have to update them in the external cron service.' => 'Stávající adresy URL přestanou fungovat: budete je muset aktualizovat v externí službě cron.',
    'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).' => 'Tyto adresy URL obsahují tajný token: uchovávejte je v soukromí. Pokud unikly, vygenerujte nový token (adresy URL v externí službě cron je pak nutné aktualizovat).',
];
