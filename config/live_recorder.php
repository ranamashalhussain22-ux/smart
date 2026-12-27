<?php

return [
    // Must be at least 32 random characters. Set the SAME secret on both Railway services.
    'secret' => env('LIVE_RECORDER_SECRET', ''),
    'email_to' => env('LIVE_RECORDING_EMAIL_TO', 'Ranamashalhussain@gmail.com'),
];
