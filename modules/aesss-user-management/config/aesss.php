<?php

/*
 | AESSS settings.
 | You can change the staff invitation code here, or put AESSS_STAFF_CODE=yourcode in the .env file.
 */
return [
    'timezone' => env('AESSS_TIMEZONE', 'Asia/Kuala_Lumpur'),

    'staff_invitation_code' => env('AESSS_STAFF_CODE'),

    'disclaimer' => 'AESSS supports early screening only. It is not a medical diagnosis and does not replace a professional clinical assessment.',
];
