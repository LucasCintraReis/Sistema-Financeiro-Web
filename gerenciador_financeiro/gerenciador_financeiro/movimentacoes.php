<?php
require_once 'config/database.php';
require_once 'includes/header.php';

$idUsuario = $_SESSION['usuario_id'];
$mensagem = '';

// Adicionar movimentação
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'adicionar') {
    $descricao = trim($_POST['descricao'] ?? '');
    $valor = str_replace(',', '.', $_POST['valor'] ?? '0');
    $tipo = $_POST['tipo'] ?? 'saida';
    $categoria = !empty($_POST['categoria']) ? (int)$_POST['categoria'] : null;
    $metodo = $_POST['metodo'] ?? 'pix';
    $data = $_POST['data'] ?? date('Y-m-d');
    $dataCompleta = $data . ' ' . date('H:i:s');

    if ($valor > 0) {
        if ($categoria) {
            $stmt = $mysqli->prepare("
                INSERT INTO TB_MOVIMENTACOES 
                (id_usuario, id_categoria, ds_descricao, vl_valor, tp_movimentacao, ds_metodo_pagamento, dt_movimentacao)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("iisdsss", $idUsuario, $categoria, $descricao, $valor, $tipo, $metodo, $dataCompleta);
        } else {
            $stmt = $mysqli->prepare("
                INSERT INTO TB_MOVIMENTACOES 
                (id_usuario, id_categoria, ds_descricao, vl_valor, tp_movimentacao, ds_metodo_pagamento, dt_movimentacao)
                VALUES (?, NULL, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("isdsss", $idUsuario, $descricao, $valor, $tipo, $metodo, $dataCompleta);
        }
        $stmt->execute();
        $stmt->close();
        $mensagem = 'Movimentação adicionada com sucesso!';
    }
}

// Excluir
if (isset($_GET['excluir'])) {
    $id = (int)$_GET['excluir'];
    $stmt = $mysqli->prepare("DELETE FROM TB_MOVIMENTACOES WHERE cd_movimentacao = ? AND id_usuario = ?");
    $stmt->bind_param("ii", $id, $idUsuario);
    $stmt->execute();
    $stmt->close();
    header('Location: movimentacoes.php');
    exit;
}

// Categorias do usuário + padrão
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

// Lista de movimentações
$stmt = $mysqli->prepare("
    SELECT m.*, c.nm_categoria
    FROM TB_MOVIMENTACOES m
    LEFT JOIN TB_CATEGORIAS c ON m.id_categoria = c.cd_categoria
    WHERE m.id_usuario = ?
    ORDER BY m.dt_movimentacao DESC
");
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$result = $stmt->get_result();
$movimentacoes = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<div class="card">
    <h2>Nova movimentação</h2>

    <?php if ($mensagem): ?>
        <div class="alert alert-sucesso" style="background: #d4edda; color: #155724; border: 1px solid #c3e6cb;"><?= $mensagem ?></div>
    <?php endif; ?>

    <form method="POST" class="form-app">
        <input type="hidden" name="acao" value="adicionar">
        
        <div class="form-grid">
            <div class="form-group">
                <label>Tipo</label>
                <select name="tipo" required>
                    <option value="entrada">Entrada</option>
                    <option value="saida" selected>Saída</option>
                </select>
            </div>
            <div class="form-group">
                <label>Valor (R$)</label>
                <input type="text" name="valor" placeholder="0,00" required>
            </div>
            <div class="form-group">
                <label>Categoria</label>
                <select name="categoria">
                    <option value="">Sem categoria</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= $cat['cd_categoria'] ?>">
                            <?= htmlspecialchars($cat['nm_categoria']) ?> (<?= $cat['tp_categoria'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Método de pagamento</label>
                <select name="metodo">
                    <option value="pix">Pix</option>
                    <option value="débito">Débito</option>
                    <option value="crédito">Crédito</option>
                    <option value="boleto">Boleto</option>
                    <option value="dinheiro em espécie">Dinheiro</option>
                </select>
            </div>
            <div class="form-group">
                <label>Data</label>
                <input type="date" name="data" value="<?= date('Y-m-d') ?>">
            </div>
            <div class="form-group">
                <label>Descrição</label>
                <input type="text" name="descricao" placeholder="Ex: Mercado, salário...">
            </div>
        </div>
        <button type="submit" class="btn-app mt-2">Salvar movimentação</button>
    </form>
</div>

<div class="card">
    <h2>Todas as movimentações</h2>

    <?php if (empty($movimentacoes)): ?>
        <p class="text-center" style="padding: 20px; color: #888;">Nenhuma movimentação ainda.</p>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Categoria</th>
                        <th>Método</th>
                        <th>Tipo</th>
                        <th>Valor</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($movimentacoes as $mov): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($mov['dt_movimentacao'])) ?></td>
                            <td><?= htmlspecialchars($mov['ds_descricao'] ?: '-') ?></td>
                            <td><?= htmlspecialchars($mov['nm_categoria'] ?: '-') ?></td>
                            <td><?= htmlspecialchars($mov['ds_metodo_pagamento']) ?></td>
                            <td>
                                <span class="badge badge-<?= $mov['tp_movimentacao'] ?>">
                                    <?= $mov['tp_movimentacao'] === 'entrada' ? 'Entrada' : 'Saída' ?>
                                </span>
                            </td>
                            <td style="font-weight: 600; color: <?= $mov['tp_movimentacao'] === 'entrada' ? '#1a7a3a' : '#a11a1a' ?>">
                                R$ <?= number_format($mov['vl_valor'], 2, ',', '.') ?>
                            </td>
                            <td>
                                <a href="?excluir=<?= $mov['cd_movimentacao'] ?>" 
                                   onclick="return confirm('Excluir esta movimentação?')"
                                   style="color: #a11a1a; text-decoration: none; font-size: 0.85rem;">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
