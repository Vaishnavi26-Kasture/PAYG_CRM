<?php
require_once 'config/database.php';

$db = getDB();

if ($db === null) {
    echo "❌ DB connection failed";
} else {
    echo "✅ DB connection successful";
}
?>