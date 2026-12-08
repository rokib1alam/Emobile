<?php

// Admin (Flasher) toast-ও frontend-এর মতো একই রকম দেখাবে —
// frontend layouts/script.blade.php আর admin layouts/script.blade.php-এর
// toastr.options-এর সঙ্গে একই মান (position, সময়, close বাটন, z-index)।
return [
    'options' => [
        'closeButton' => true,
        'progressBar' => true,
        'positionClass' => 'toast-top-right',
        'preventDuplicates' => false,
        'showDuration' => '300',
        'hideDuration' => '1000',
        'timeOut' => '5000',
        'extendedTimeOut' => '1000',
        'showEasing' => 'swing',
        'hideEasing' => 'linear',
        'showMethod' => 'fadeIn',
        'hideMethod' => 'fadeOut',
    ],
];
