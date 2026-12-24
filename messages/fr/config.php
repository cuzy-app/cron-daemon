<?php

return [
    '1) Set up an external cron job service' => '1) Mettre en place un service de tâches cron externe',
    '2) Check the cron jobs execution' => '2) Vérifiez l\'exécution des tâches cron',
    'Executes cron jobs from an external cron service via a URL' => 'Exécute des tâches cron à partir d\'un service cron externe via une URL',
    'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:' => 'Pour exécuter les tâches en file d\'attente, appelez les URL suivantes toutes les minutes par un service cron externe tel que {cronJobDotOrgLink} :',
    'Generate a new token' => 'Générer un nouveau jeton',
    'The current URLs will stop working: you will have to update them in the external cron service.' => 'Les URL actuelles cesseront de fonctionner : vous devrez les mettre à jour dans le service cron externe.',
    'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).' => 'Ces URL contiennent un jeton secret : gardez-les privées. Si elles ont fuité, générez un nouveau jeton (les URL du service cron externe devront alors être mises à jour).',
];
