<?php

return [
    '1) Set up an external cron job service' => '1) Configure un servicio externo de tareas cron',
    '2) Check the cron jobs execution' => '2) Compruebe la ejecución de las tareas cron',
    'Executes cron jobs from an external cron service via a URL' => 'Ejecuta tareas cron desde un servicio cron externo mediante una URL',
    'Generate a new token' => 'Generar un nuevo token',
    'The current URLs will stop working: you will have to update them in the external cron service.' => 'Las URL actuales dejarán de funcionar: deberá actualizarlas en el servicio cron externo.',
    'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).' => 'Estas URL contienen un token secreto: manténgalas privadas. Si se han filtrado, genere un nuevo token (entonces deberán actualizarse las URL del servicio cron externo).',
    'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:' => 'Para ejecutar las tareas en cola, llame a las siguientes URL cada minuto mediante un servicio cron externo como {cronJobDotOrgLink}:',
];
