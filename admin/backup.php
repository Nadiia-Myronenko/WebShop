<?php
require_once "auth.php";
require_once "../includes/db_connect.php";

// Name der Backup-Datei
$backupFile = "webshop_db_backup_" . date("Y-m-d_H-i-s") . ".sql";

// MySQL-Informationen aus config
$dbHost = $DB_HOST;
$dbUser = $DB_USER;
$dbPass = $DB_PASS;
$dbName = $DB_NAME;

// Pfad zu mysqldump unter XAMPP (Windows)
$mysqldump = "C:/xampp/mysql/bin/mysqldump.exe";

// Befehl zum Backup
$command = "\"$mysqldump\" -h $dbHost -u $dbUser $dbName > \"$backupFile\"";

// Backup ausführen
system($command, $output);

// Download starten
header("Content-Description: File Transfer");
header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=$backupFile");
header("Content-Length: " . filesize($backupFile));

readfile($backupFile);

// Datei nach dem Download löschen (optional)
unlink($backupFile);

exit;
?>