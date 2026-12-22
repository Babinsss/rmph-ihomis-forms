<?php

return [
    'db_mode' => strtolower(trim((string) env('DB_MODE', 'demo'))),
    'host' => trim((string) env('IHOMIS_HOST', '127.0.0.1')),
    'port' => (int) env('IHOMIS_PORT', 3306),
    'database' => trim((string) env('IHOMIS_DATABASE', 'ihomis')),
    'username' => trim((string) env('IHOMIS_USER', 'ihomis_readonly')),
    'password' => (string) env('IHOMIS_PASSWORD', ''),
    'connect_timeout' => (int) env('IHOMIS_CONNECT_TIMEOUT', 5),
    'hpercode_length' => (int) env('IHOMIS_HPERCODE_LENGTH', 15),
    'default_hospital_address' => trim((string) env('DEFAULT_HOSPITAL_ADDRESS', 'RMPH')),
    'default_stretcher_location' => trim((string) env('DEFAULT_STRETCHER_LOCATION', 'STRETCHER/BENCH')),
    'mapping_path' => config_path('ihomis_mapping.json'),
    'assets_dir' => public_path('assets'),
];
