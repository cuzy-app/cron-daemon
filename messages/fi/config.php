<?php

return [
    '1) Set up an external cron job service' => '1) Ota käyttöön ulkoinen cron-työpalvelu',
    '2) Check the cron jobs execution' => '2) Tarkista cron-töiden suoritus',
    'Executes cron jobs from an external cron service via a URL' => 'Suorittaa cron-työt ulkoisesta cron-palvelusta URL-osoitteen kautta',
    'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:' => 'Suorittaaksesi jonossa olevat työt, kutsu seuraavat URL-osoitteet joka minuutti ulkoisen cron-palvelun, kuten {cronJobDotOrgLink} :',
    'Generate a new token' => 'Luo uusi tunnus',
    'The current URLs will stop working: you will have to update them in the external cron service.' => 'Nykyiset URL-osoitteet lakkaavat toimimasta: sinun on päivitettävä ne ulkoisessa cron-palvelussa.',
    'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).' => 'Nämä URL-osoitteet sisältävät salaisen tunnuksen: pidä ne yksityisinä. Jos ne ovat vuotaneet, luo uusi tunnus (ulkoisen cron-palvelun URL-osoitteet on silloin päivitettävä).',
];
