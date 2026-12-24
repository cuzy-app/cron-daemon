<?php

return [
    '1) Set up an external cron job service' => '1) ตั้งค่าบริการงาน cron ภายนอก',
    '2) Check the cron jobs execution' => '2) ตรวจสอบการทำงานของ cron',
    'Executes cron jobs from an external cron service via a URL' => 'เรียกใช้งาน cron จากบริการ cron ภายนอกผ่าน URL',
    'To execute the queued jobs, call the following URLs every minute by an external cron service such as {cronJobDotOrgLink}:' => 'ในการรันงานที่อยู่ในคิว ให้เรียก URL ต่อไปนี้ทุกนาทีโดยบริการ cron ภายนอก เช่น {cronJobDotOrgLink} :',
    'Generate a new token' => 'สร้างโทเคนใหม่',
    'The current URLs will stop working: you will have to update them in the external cron service.' => 'URL ปัจจุบันจะหยุดทำงาน คุณต้องอัปเดตใน บริการ cron ภายนอก',
    'These URLs contain a secret token: keep them private. If they have leaked, generate a new token (the URLs of the external cron service must then be updated).' => 'URL เหล่านี้มีโทเคนลับ ให้เก็บเป็นความลับ หากรั่วไหล ให้สร้างโทเคนใหม่ (แล้วต้องอัปเดต URL ในบริการ cron ภายนอกด้วย)',
];
