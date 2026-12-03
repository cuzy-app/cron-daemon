Changelog
=========

2.0.0 (Unreleased)
------------------
- Chg: Requires HumHub 1.20
- Enh: The configuration page uses the content card of HumHub 1.20
- Enh: Tabler icon of HumHub 1.20
- Enh: Generating a new token asks for the password confirmation (HumHub 1.20 sudo mode)
- Enh: The URL fields of the configuration page are read-only and linked to their labels, and its section titles are headings of the card

1.3.0 (December 1, 2026)
------------------------
- Fix: The URLs called by the external cron service now require a secret token (`token` parameter, generated automatically and displayed in the module configuration page), otherwise anyone could trigger the cron and queue runs. **Update the URLs in your external cron service with the new ones shown in `Administration -> Modules -> Cron Daemon -> Configure`: the old URLs now return a 403 error**
- Fix: Reviewed French, German, Spanish, Portuguese, Brazilian Portuguese, Italian and Dutch translations (wrong meanings, HumHub terminology, consistent wording and form of address); Traditional Chinese is now actually in Traditional Chinese and Norwegian Nynorsk in Nynorsk (they were copies of Simplified Chinese and Bokmål)

1.2.0 (July 16, 2026)
------------------
- Fix: Compatibility with HumHub 1.19

1.1.1 (February 27, 2026)
--------------------
- Fix: Labels encoding (see [migration guide](https://github.com/humhub/humhub/blob/master/MIGRATE-DEV.md#version-1181))

1.1.0 (September 1, 2025)
--------------------
- Enh: Migration to Bootstrap 5 for HumHub 1.18
- Chg: Repository URL from https://github.com/cuzy-app/humhub-modules-cron-daemon to https://github.com/cuzy-app/cron-daemon
- Enh: Add GitHub HumHub PHP workflows (tests & CS fixer)

1.0.5 (March 1, 2024)
--------------------
- Enh: Added limitations in the README file
- Enh: New logo

1.0.4 (July 25, 2023)
--------------------
- Enh: Reworked config page

1.0.3 (March 7, 2022)
--------------------
- Enh #1: Added screenshots of an external cron service

1.0.2 (February 22, 2022)
--------------------
- Fix: Missing STDOUT and STDERR constants for non-cli php versions (thanks @quoing)

1.0.1 (December 14, 2021)
--------------------
- Fix: Now works if Pretty URLs is disabled

1.0 (November 29, 2021)
--------------------
- Enh: Added config page

0.2 (August, 20, 2021)
--------------------
- Enh: Added daily and hourly cron jobs execution by URL
- Enh: Return messages and codes

0.1 (August, 15, 2021)
--------------------
- Enh: Initial commit
