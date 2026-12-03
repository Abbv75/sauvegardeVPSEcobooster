<?php
require_once 'config.php';
require_once 'auth.php';

requireAuth();

$triggerFile = BACKUP_DIR . '/.trigger';
file_put_contents($triggerFile, date('c'));

echo json_encode(['started' => true]);
