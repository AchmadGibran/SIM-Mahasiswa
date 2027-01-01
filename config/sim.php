<?php

return [
    // Set SIM_REGISTRATION=false di .env setelah akun admin/tim sudah dibuat.
    // (Akun pertama selalu boleh mendaftar dan otomatis jadi admin.)
    'registration' => env('SIM_REGISTRATION', true),
];
