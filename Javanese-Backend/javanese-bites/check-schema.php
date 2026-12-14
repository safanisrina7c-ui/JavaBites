<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$app->make(
    Illuminate\Contracts\Console\Kernel::class
)->bootstrap();

$tables = [
    'class_schedules',
    'class_enrollments',
    'class_packages',
];

foreach ($tables as $table) {
    echo "\n====================================\n";
    echo "TABEL: {$table}\n";
    echo "====================================\n";

    $columns = Illuminate\Support\Facades\DB::select(
        "SELECT
            COLUMN_NAME AS kolom,
            COLUMN_TYPE AS tipe_data,
            IS_NULLABLE AS boleh_kosong,
            COLUMN_DEFAULT AS nilai_default
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = ?
        ORDER BY ORDINAL_POSITION",
        [$table]
    );

    foreach ($columns as $column) {
        echo "Kolom       : {$column->kolom}\n";
        echo "Tipe        : {$column->tipe_data}\n";
        echo "Boleh kosong: {$column->boleh_kosong}\n";
        echo "Default     : " .
            ($column->nilai_default ?? 'NULL') . "\n";
        echo "-----------------------------\n";
    }
}
