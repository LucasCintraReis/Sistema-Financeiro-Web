<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

if (estaLogado()) {
    header('Location: dashboard.php');
    exit;
}

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $cpf = trim($_POST['cpf'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirma = $_POST['confirma_senha'] ?? '';

    if (empty($nome) || empty($email) || empty($senha)) {
        $erro = 'Preencha os campos obrigatórios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';
    } elseif ($senha !== $confirma) {
        $erro = 'As senhas não coincidem.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha precisa ter pelo menos 6 caracteres.';
    } else {
        // Verifica se e-mail ou CPF já existem
        $stmt = $mysqli->prepare("SELECT cd_usuario FROM TB_USUARIOS WHERE ds_email = ? OR ds_cpf = ?");
        $stmt->bind_param("ss", $email, $cpf);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $erro = 'E-mail ou CPF já cadastrado.';
            $stmt->close();
        } else {
            $stmt->close();
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $cpfFinal = $cpf ?: '000.000.000-00';
            $telFinal = $telefone ?: '00000000000';

            $stmt = $mysqli->prepare("INSERT INTO TB_USUARIOS (nm_usuario, ds_cpf, ds_telefone, ds_email, ds_senha) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $nome, $cpfFinal, $telFinal, $email, $hash);
            
            if ($stmt->execute()) {
                $sucesso = 'Conta criada com sucesso! Você já pode entrar.';
            } else {
                $erro = 'Erro ao cadastrar. Tente novamente.';
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Gerenciador Financeiro</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-page">
    <div class="auth-card">
        <div class="auth-icon">👤</div>
        <h1>Crie sua conta</h1>
        <p>Preencha os dados abaixo</p>

        <?php if ($erro): ?>
            <div class="alert alert-erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <?php if ($sucesso): ?>
            <div class="alert alert-sucesso"><?= htmlspecialchars($sucesso) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Nome completo</label>
                <input type="text" name="nome" placeholder="Seu nome" required value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email" placeholder="seu@email.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>CPF</label>
                <input type="text" name="cpf" id="cpf" placeholder="000.000.000-00" maxlength="14" value="<?= htmlspecialchars($_POST['cpf'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Telefone</label>
                <input type="text" name="telefone" id="telefone" placeholder="(11) 99999-9999" maxlength="15" value="<?= htmlspecialchars($_POST['telefone'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" placeholder="Mínimo 6 caracteres" required>
            </div>
            <div class="form-group">
                <label>Confirmar senha</label>
                <input type="password" name="confirma_senha" placeholder="Repita a senha" required>
            </div>
            <button type="submit" class="btn-primary">Cadastrar</button>
        </form>

        <div class="auth-links">
            Já tem uma conta? <a href="login.php">Fazer login</a>
        </div>
    </div>

    <script>
        // Máscara de CPF: 000.000.000-00
        document.getElementById('cpf').addEventListener('input', function (e) {
            let v = e.target.value.replace(/\D/g, '');
            if (v.length > 11) v = v.slice(0, 11);

            if (v.length > 9) {
                v = v.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
            } else if (v.length > 6) {
                v = v.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
            } else if (v.length > 3) {
                v = v.replace(/(\d{3})(\d{1,3})/, '$1.$2');
            }
            e.target.value = v;
        });

        // Máscara de telefone: (00) 00000-0000 ou (00) 0000-0000
        document.getElementById('telefone').addEventListener('input', function (e) {
            let v = e.target.value.replace(/\D/g, '');
            if (v.length > 11) v = v.slice(0, 11);

            if (v.length > 10) {
                v = v.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
            } else if (v.length > 6) {
                v = v.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
            } else if (v.length > 2) {
                v = v.replace(/(\d{2})(\d{0,5})/, '($1) $2');
            } else if (v.length > 0) {
                v = v.replace(/(\d{0,2})/, '($1');
            }
            e.target.value = v;
        });
    </script>
</body>
</html>