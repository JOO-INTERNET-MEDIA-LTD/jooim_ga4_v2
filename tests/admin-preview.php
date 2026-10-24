<?php
ob_start();require __DIR__.'/run.php';ob_end_clean();
Tools::$input=[];
$html=$module->getContent();
$html=str_replace('/modules/jooim_ga4_v2/','file://'.dirname(__DIR__).'/', $html);
file_put_contents(dirname(__DIR__).'/docs/advanced-admin-preview.html','<!doctype html><meta charset="utf-8"><style>body{font-family:Arial;margin:20px;background:#f4f8fb}</style>'.$html);
