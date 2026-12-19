<?php

return [
    'csp' => [
        // Enable in production only after reviewing browser CSP violations.
        // Report-only mode never blocks resources or page behaviour.
        'report_only' => env('CSP_REPORT_ONLY_ENABLED', false),
    ],
];
