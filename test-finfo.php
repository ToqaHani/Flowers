<?php

echo "PHP SAPI: " . php_sapi_name() . "<br>";
echo "PHP Binary: " . PHP_BINARY . "<br>";
echo "PHP INI: " . php_ini_loaded_file() . "<br>";
echo "Scanned INI: " . php_ini_scanned_files() . "<br>";
echo "Extension Directory: " . ini_get('extension_dir') . "<br>";
echo "Fileinfo Loaded: ";
var_dump(extension_loaded('fileinfo'));

echo "<br>Finfo Class: ";
var_dump(class_exists('finfo'));

echo "<br>Loaded Extensions:<br>";
print_r(get_loaded_extensions());
