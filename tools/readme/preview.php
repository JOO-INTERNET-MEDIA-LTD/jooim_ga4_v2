<?php
ob_start(); require __DIR__ . '/../../tests/run.php'; ob_end_clean();
Tools::$input=[];
$html = $module->getContent();
$html = str_replace('/modules/jooim_ga4_v2/', 'file://' . realpath(__DIR__ . '/../..') . '/', $html);
file_put_contents(__DIR__ . '/../../docs/manual-admin-preview.html', '<!doctype html><meta charset="utf-8"><style>body{font-family:Arial;margin:20px;background:#f4f8fb}</style>' . $html);
