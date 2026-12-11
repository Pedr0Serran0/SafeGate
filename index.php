<?php
require_once __DIR__ . '/includes/init.php';

$n = db()->query('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE()')->fetchColumn();
echo 'Ligação OK. Tabelas na BD: ' . e((string)$n);