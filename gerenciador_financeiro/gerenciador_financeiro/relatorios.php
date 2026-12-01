<?php
require_once 'config/database.php';
require_once 'includes/header.php';

$idUsuario = $_SESSION['usuario_id'];

// Filtro de período
$mes = $_GET['mes'] ?? date('Y-m');
$inicio = $mes . '-01';
$fim = date('Y-m-t', strtotime($inicio));
$inicioCompleto = $inicio . ' 00:00:00';
$fimCompleto = $fim . ' 23:59:59';

// Totais do período
$stmt = $mysqli->prepare("
    SELECT 
        COALESCE(SUM(CASE WHEN tp_movimentacao = 'entrada' THEN vl_valor ELSE 0 END), 0) AS entradas,
        COALESCE(SUM(CASE WHEN tp_movimentacao = 'saida' THEN vl_valor ELSE 0 END), 0) AS saidas
    FROM TB_MOVIMENTACOES
    WHERE id_usuario = ? AND dt_movimentacao BETWEEN ? AND ?
");
$stmt->bind_param("iss", $idUsuario, $inicioCompleto, $fimCompleto);
$stmt->execute();
$result = $stmt->get_result();
$periodo = $result->fetch_assoc();
$stmt->close();

$saldoPeriodo = $periodo['entradas'] - $periodo['saidas'];

// Por categoria (saídas)
$stmt = $mysqli->prepare("
    SELECT c.nm_categoria, SUM(m.vl_valor) AS total
    FROM TB_MOVIMENTACOES m
    LEFT JOIN TB_CATEGORIAS c ON m.id_categoria = c.cd_categoria
    WHERE m.id_usuario = ? 
      AND m.tp_movimentacao = 'saida'
      AND m.dt_movimentacao BETWEEN ? AND ?
    GROUP BY c.nm_categoria
    ORDER BY total DESC
");
$stmt->bind_param("iss", $idUsuario, $inicioCompleto, $fimCompleto);
$stmt->execute();
$result = $stmt->get_result();
$porCategoria = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Por método de pagamento
$stmt = $mysqli->prepare("
    SELECT ds_metodo_pagamento, SUM(vl_valor) AS total
    FROM TB_MOVIMENTACOES
    WHERE id_usuario = ? AND dt_movimentacao BETWEEN ? AND ?
    GROUP BY ds_metodo_pagamento
    ORDER BY total DESC
");
$stmt->bind_param("iss", $idUsuario, $inicioCompleto, $fimCompleto);
$stmt->execute();
$result = $stmt->get_result();
$porMetodo = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<div class="card">
    <div class="flex-between">
        <h2>Relatórios</h2>
        <form method="GET" style="display: flex; gap: 8px; align-items: center;">
            <input type="month" name="mes" value="<?= htmlspecialchars($mes) ?>" 
                   style="padding: 8px 12px; border: 1px solid var(--cor-borda); border-radius: 8px;">
            <button type="submit" class="btn-app" style="padding: 8px 16px;">Filtrar</button>
        </form>
    </div>
</div>

<div class="cards-resumo">
    <div class="card-resumo entrada">
        <div class="titulo">Entradas no período</div>
        <div class="valor">R$ <?= number_format($periodo['entradas'], 2, ',', '.') ?></div>
    </div>
    <div class="card-resumo saida">
        <div class="titulo">Saídas no período</div>
        <div class="valor">R$ <?= number_format($periodo['saidas'], 2, ',', '.') ?></div>
    </div>
    <div class="card-resumo">
        <div class="titulo">Saldo do período</div>
        <div class="valor" style="color: <?= $saldoPeriodo >= 0 ? '#1a7a3a' : '#a11a1a' ?>">
            R$ <?= number_format($saldoPeriodo, 2, ',', '.') ?>
        </div>
    </div>
</div>

<div class="card">
    <h2>Gastos por categoria</h2>
    <?php if (empty($porCategoria)): ?>
        <p class="text-center" style="padding: 20px; color: #888;">Nenhum gasto neste período.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Categoria</th>
                    <th>Total</th>
                    <th>%</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $totalSaidas = $periodo['saidas'] ?: 1;
                foreach ($porCategoria as $item): 
                    $perc = ($item['total'] / $totalSaidas) * 100;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nm_categoria'] ?: 'Sem categoria') ?></td>
                        <td>R$ <?= number_format($item['total'], 2, ',', '.') ?></td>
                        <td><?= number_format($perc, 1) ?>%</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="card">
    <h2>Por método de pagamento</h2>
    <?php if (empty($porMetodo)): ?>
        <p class="text-center" style="padding: 20px; color: #888;">Nada neste período.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Método</th>
                    <th>Total movimentado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($porMetodo as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars(ucfirst($item['ds_metodo_pagamento'])) ?></td>
                        <td>R$ <?= number_format($item['total'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
