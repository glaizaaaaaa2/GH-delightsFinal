<?php

return [
    'exports' => [
        'chunk_size'       => 1000,
        'pre_calculate_column_width_for_export' => false,
        'use_1904_format'  => false,
        'strict_null_comparison' => false,
        'csv'              => ['use_bom' => false, 'include_separator_line' => false, 'excel_compatibility' => false, 'output_encoding' => '', 'test_auto_filter' => false],
        'properties'       => ['creator' => 'GH Delights', 'lastModifiedBy' => 'GH Delights', 'title' => '', 'description' => '', 'subject' => '', 'keywords' => '', 'category' => '', 'manager' => '', 'company' => 'GH Delights'],
    ],
    'imports' => [
        'read_only'        => true,
        'ignore_empty'     => false,
        'heading_row'      => ['formatter' => 'slug'],
        'csv'              => ['delimiter' => ',', 'enclosure' => '"', 'escape_character' => '\\', 'contiguous' => false, 'input_encoding' => 'UTF-8'],
        'sheets'           => ['heading_row' => ['formatter' => 'slug']],
    ],
    'extension_detector' => [
        'xlsx' => \PhpOffice\PhpSpreadsheet\Writer\Xlsx::class,
        'xls'  => \PhpOffice\PhpSpreadsheet\Writer\Xls::class,
        'csv'  => \PhpOffice\PhpSpreadsheet\Writer\Csv::class,
    ],
    'value_binder' => ['default' => Maatwebsite\Excel\DefaultValueBinder::class],
    'cache'        => ['driver' => 'memory', 'batch'  => ['memory_limit' => 60000]],
    'transactions' => ['handler' => 'db'],
    'temporary_files' => [
        'local_path'            => sys_get_temp_dir(),
        'remote_disk'           => null,
        'remote_prefix'         => null,
        'force_resync_remote'   => null,
        'clean_local_after_succesful_disk_export' => false,
    ],
];
