<?php

return [
    '1) Set up an external cron job service' => '1) Hozzon létre egy külső cron job szolgáltatást',
    '2) Check the cron jobs execution' => '2) Ellenőrizze a cron feladatok végrehajtását',
    'Executes cron jobs from an external cron service via a URL' => 'Végrehajtja a cron feladatokat egy külső cron szolgáltatásból egy URL-en keresztül',
    'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:' => 'A sorba állított feladatok végrehajtásához percenként hívja meg a következő URL-eket egy külső cron-szolgáltatás, például a {cronJobDotOrgLink} :',
    'Generate a new token' => 'Új token létrehozása',
    'The current URLs will stop working: you will have to update them in the external cron service.' => 'A jelenlegi URL-ek nem fognak tovább működni: a külső cron-szolgáltatásban frissítenie kell őket.',
    'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).' => 'Ezek az URL-ek titkos tokent tartalmaznak: tartsa őket bizalmasan. Ha kiszivárogtak, hozzon létre új tokent (ilyenkor a külső cron-szolgáltatás URL-jeit is frissíteni kell).',
];
