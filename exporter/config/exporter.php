<?php

return [
    // temporarily save generated CSV
    'disk' => env('EXPORTER_DISK', 's3'),
    // delete the generated CSV after minutes defined as below
    'csv_available_for' => env('EXPORTER_CSV_AVAILABLE_FOR', 15),
];
