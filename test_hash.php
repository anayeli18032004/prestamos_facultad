<?php
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Hash generado: $hash<br>";

if (password_verify($password, $hash)) {
    echo "✅ Verificación correcta";
} else {
    echo "❌ Verificación fallida";
}
?>