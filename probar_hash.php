<?php
$hash = '$2y$10$WgIDdeuWGPor5Qc/pl0R.OmOUzxFzJ59pBcHmIJKZGo';
$password = 'admin123';

if (password_verify($password, $hash)) {
    echo "✅ La contraseña 'admin123' coincide con el hash";
} else {
    echo "❌ La contraseña 'admin123' NO coincide con el hash";
}
?>