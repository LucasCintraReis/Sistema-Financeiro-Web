<?php
require_once 'config/database.php';
require_once 'includes/header.php';

$idUsuario = $_SESSION['usuario_id'];

// Totais
$stmt = $mysqli->prepare("
    SELECT 
        COALESCE(SUM(CASE WHEN tp_movimentacao = 'entrada' THEN vl_valor ELSE 0 END), 0) AS total_entradas,
        COALESCE(SUM(CASE WHEN tp_movimentacao = 'saida' THEN vl_valor ELSE 0 END), 0) AS total_saidas
    FROM TB_MOVIMENTACOES
    WHERE id_usuario = ?
");
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$result = $stmt->get_result();
$totais = $result->fetch_assoc();
$stmt->close();

$saldo = $totais['total_entradas'] - $totais['total_saidas'];

// Últimas movimentações
$stmt = $mysqli->prepare("
    SELECT m.*, c.nm_categoria
    FROM TB_MOVIMENTACOES m
    LEFT JOIN TB_CATEGORIAS c ON m.id_categoria = c.cd_categoria
    WHERE m.id_usuario = ?
    ORDER BY m.dt_movimentacao DESC
    LIMIT 8
");
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$result = $stmt->get_result();
$ultimas = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<div class="cards-resumo">
    <div class="card-resumo">
        <div class="titulo">Saldo atual</div>
        <div class="valor">R$ <?= number_format($saldo, 2, ',', '.') ?></div>
    </div>
    <div class="card-resumo entrada">
        <div class="titulo">Total de entradas</div>
        <div class="valor">R$ <?= number_format($totais['total_entradas'], 2, ',', '.') ?></div>
    </div>
    <div class="card-resumo saida">
        <div class="titulo">Total de saídas</div>
        <div class="valor">R$ <?= number_format($totais['total_saidas'], 2, ',', '.') ?></div>
    </div>
</div>

<div class="card">
    <div class="flex-between">
        <h2>Últimas movimentações</h2>
        <a href="movimentacoes.php" class="btn-app" style="padding: 8px 16px; font-size: 0.85rem; text-decoration: none;">Ver todas</a>
    </div>

    <?php if (empty($ultimas)): ?>
        <p class="text-center" style="padding: 30px 0; color: #888;">Nenhuma movimentação registrada ainda.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Descrição</th>
                    <th>Categoria</th>
                    <th>Tipo</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ultimas as $mov): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($mov['dt_movimentacao'])) ?></td>
                        <td><?= htmlspecialchars($mov['ds_descricao'] ?: '-') ?></td>
                        <td><?= htmlspecialchars($mov['nm_categoria'] ?: '-') ?></td>
                        <td>
                            <span class="badge badge-<?= $mov['tp_movimentacao'] ?>">
                                <?= $mov['tp_movimentacao'] === 'entrada' ? 'Entrada' : 'Saída' ?>
                            </span>
                        </td>
                        <td style="font-weight: 600; color: <?= $mov['tp_movimentacao'] === 'entrada' ? '#1a7a3a' : '#a11a1a' ?>">
                            R$ <?= number_format($mov['vl_valor'], 2, ',', '.') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
