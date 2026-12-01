<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

// Se já estiver logado, vai pro dashboard
if (estaLogado()) {
    header('Location: dashboard.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $erro = 'Preencha e-mail e senha.';
    } else {
        $stmt = $mysqli->prepare("SELECT cd_usuario, nm_usuario, ds_email, ds_senha FROM TB_USUARIOS WHERE ds_email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($senha, $user['ds_senha'])) {
            $_SESSION['usuario_id'] = $user['cd_usuario'];
            $_SESSION['usuario_nome'] = $user['nm_usuario'];
            $_SESSION['usuario_email'] = $user['ds_email'];
            header('Location: dashboard.php');
            exit;
        } else {
            $erro = 'E-mail ou senha incorretos.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar - Gerenciador Financeiro</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-page">
    <div class="auth-card">
        <div class="auth-icon">👤</div>
        <h1>Bem-vindo de volta</h1>
        <p>Entre com seus dados para continuar</p>

        <?php if ($erro): ?>
            <div class="alert alert-erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email" placeholder="Digite seu e-mail" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" placeholder="Digite sua senha" required>
            </div>
            <button type="submit" class="btn-primary">Entrar</button>
        </form>

        <div class="auth-links">
            Não tem uma conta? <a href="register.php">Cadastre-se</a>
        </div>
    </div>
</body>
</html>
