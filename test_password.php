<?php
$hash = '$2y$10$z9GZ2ZjJTrFv5kxTWez5mO2xWWikL2cwMYaaRxGzFqlSbbkKLOlfy';
$input = 'admin123';

if (password_verify($input, $hash)) {
    echo "✅ Password matches the hash!";
} else {
    echo "❌ Password does NOT match the hash.";
}
?>
