<?php

return [
    /*
    | Sign-in for /cms. With no password set, the CMS opens without one on a local machine (APP_ENV=local)
    | and is switched off everywhere else.
    */
    'username' => env('CMS_USERNAME', 'admin'),
    'password' => env('CMS_PASSWORD'),

    /*
    | Where edits and uploaded pictures are kept: a disk from config/filesystems.php. "cms" is storage/app/cms.
    | Hosts that wipe their files on each deploy (Laravel Cloud) need a lasting disk here, such as an S3 bucket.
    */
    'disk' => env('CMS_DISK', 'cms'),
];
