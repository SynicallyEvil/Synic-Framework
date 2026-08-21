<?php
namespace Synic\Packages\DevTools;
/** Safe development metadata. Deliberately avoids dumping secrets/environment values. */
final class Inspector {public static function summary():array{return ['php'=>PHP_VERSION,'memory'=>memory_get_usage(true),'peak_memory'=>memory_get_peak_usage(true),'pdo_drivers'=>class_exists('PDO')?\PDO::getAvailableDrivers():[],'extensions'=>get_loaded_extensions()];}}
