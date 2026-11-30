<?php
/*
 * Conexao com MySQL do USBWebserver usando MySQLi.
 *
 * De acordo com a tela enviada:
 * Host: 127.0.0.1
 * Porta: 3306
 * Usuario: root
 *
 * A imagem nao informa a senha. O valor abaixo esta vazio.
 * Se o seu MySQL tiver uma senha definida, altere DB_PASS.
 */

define('DB_HOST', '127.0.0.1');
define('DB_PORT', 3306);
define('DB_NAME', 'BANCOFINANCEIRO');
define('DB_USER', 'root');
define('DB_PASS', 'ALONSOI69');

mysqli_report(MYSQLI_REPORT_OFF);

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

if ($mysqli->connect_errno) {
    http_response_code(500);
    $erro = htmlspecialchars($mysqli->connect_error, ENT_QUOTES, 'UTF-8');

    die(
        '<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8">' .
        '<title>Erro de conexão</title></head><body style="font-family:Arial,sans-serif;' .
        'max-width:700px;margin:50px auto;padding:24px;background:#fff8e8;color:#553f16;">' .
        '<h2>Não foi possível conectar ao MySQL</h2>' .
        '<p><strong>Erro:</strong> ' . $erro . '</p>' .
        '<p>Confira se o MySQL esta iniciado no USBWebserver e se os dados abaixo estão corretos:</p>' .
        '<ul><li>Host: ' . DB_HOST . '</li>' .
        '<li>Porta: ' . DB_PORT . '</li>' .
        '<li>Usuario: ' . DB_USER . '</li>' .
        '<li>Banco: ' . DB_NAME . '</li></ul>' .
        '<p>Se seu MySQL possuir senha, edite <code>config/database.php</code> e informe-a em <code>DB_PASS</code>.</p>' .
        '</body></html>'
    );
}

if (!$mysqli->set_charset('utf8mb4')) {
    die('Erro ao configurar o charset da conexao: ' .
        htmlspecialchars($mysqli->error, ENT_QUOTES, 'UTF-8'));
}
?>
