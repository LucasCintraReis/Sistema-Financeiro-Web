<?php
require_once 'config/database.php';
require_once 'includes/header.php';

$idUsuario = $_SESSION['usuario_id'];
$mensagem = '';

// Adicionar categoria
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'adicionar') {
    $nome = trim($_POST['nome'] ?? '');
    $tipo = $_POST['tipo'] ?? 'saida';

    if ($nome) {
        $stmt = $mysqli->prepare("INSERT INTO TB_CATEGORIAS (nm_categoria, tp_categoria, id_usuario) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $nome, $tipo, $idUsuario);
        $stmt->execute();
        $stmt->close();
        $mensagem = 'Categoria criada!';
    }
}

// Excluir (só as do usuário)
if (isset($_GET['excluir'])) {
    $id = (int)$_GET['excluir'];
    $stmt = $mysqli->prepare("DELETE FROM TB_CATEGORIAS WHERE cd_categoria = ? AND id_usuario = ?");
    $stmt->bind_param("ii", $id, $idUsuario);
    $stmt->execute();
    $stmt->close();
    header('Location: categorias.php');
    exit;
}

// Lista
$stmt = $mysqli->prepare("
    SELECT * FROM TB_CATEGORIAS 
    WHERE id_usuario IS NULL OR id_usuario = ?
    ORDER BY tp_categoria, nm_categoria
");
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$result = $stmt->get_result();
$categorias = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<div class="card">
    <h2>Nova categoria</h2>

    <?php if ($mensagem): ?>
        <div class="alert alert-sucesso" style="background: #d4edda; color: #155724; border: 1px solid #c3e6cb;"><?= $mensagem ?></div>
    <?php endif; ?>

    <form method="POST" class="form-app">
        <input type="hidden" name="acao" value="adicionar">
        <div class="form-grid">
            <div class="form-group">
                <label>Nome da categoria</label>
                <input type="text" name="nome" placeholder="Ex: Streaming, Presentes..." required>
            </div>
            <div class="form-group">
                <label>Tipo</label>
                <select name="tipo">
                    <option value="saida">Saída</option>
                    <option value="entrada">Entrada</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn-app mt-2">Criar categoria</button>
    </form>
</div>

<div class="card">
    <h2>Categorias disponíveis</h2>
    
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Tipo</th>
                <th>Origem</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categorias as $cat): ?>
                <tr>
                    <td><?= htmlspecialchars($cat['nm_categoria']) ?></td>
                    <td>
                        <span class="badge badge-<?= $cat['tp_categoria'] ?>">
                            <?= $cat['tp_categoria'] === 'entrada' ? 'Entrada' : 'Saída' ?>
                        </span>
                    </td>
                    <td><?= $cat['id_usuario'] ? 'Sua' : 'Padrão' ?></td>
                    <td>
                        <?php if ($cat['id_usuario']): ?>
                            <a href="?excluir=<?= $cat['cd_categoria'] ?>" 
                               onclick="return confirm('Excluir esta categoria?')"
                               style="color: #a11a1a; text-decoration: none; font-size: 0.85rem;">Excluir</a>
                        <?php else: ?>
                            <span style="color: #aaa; font-size: 0.85rem;">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
