# Cron Daemon

Executes cron jobs from an external cron service via a URL.

Workaround for queued cron jobs on servers that can't be set to run every minute.

## Usage

Once the module is installed, go to `Administration -> Modules -> Cron Daemon -> Configure`.

The page shows the two URLs to call every minute from the external cron service. They contain a secret `token` parameter (stored in the module settings): requests without a valid token are rejected with a 403 error. Keep the URLs private; if they leak, generate a new token from the same page (after confirming your password) and update the URLs in the external cron service.

## Limitations

Running cron jobs from a URL may cause timeout issues if the execution time is higher than the allowed time for PHP scripts.

This module should only be used on small HumHub instances where it is not possible to configure cron jobs using [the official recommendations](https://docs.humhub.org/docs/admin/cron-jobs/).

## Pricing

This module is free, but the result of a lot of work for design and maintenance over time.

If it's useful to you, please consider [making a donation](https://www.cuzy.app/checkout/donate/) or [participating in the code](https://github.com/cuzy-app/cron-daemon). Thanks!

## Repository

https://github.com/cuzy-app/cron-daemon

## Publisher

[CUZY.app](https://www.cuzy.app)

## Licence

[GNU AGPL](https://github.com/cuzy-app/cron-daemon/blob/master/docs/LICENCE.md)

## Hosting

This module is installed and updated for you on [CUZY Hosting](https://www.cuzy.app/hosting), managed HumHub hosting with every CUZY module included.
