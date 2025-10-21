<?php
require_once 'db_connection.php';

$fornecedores = [];
$result_fornecedores = pg_query($conn, "SELECT * FROM fornecedores");
if ($result_fornecedores) {
    while ($row = pg_fetch_assoc($result_fornecedores)) {
        $fornecedores[$row['id']] = $row;
    }
}

$ordens_compra = [];
$result_ordens = pg_query($conn, "SELECT * FROM ordens_compra ORDER BY data_criacao DESC");
if ($result_ordens) {
    while ($row = pg_fetch_assoc($result_ordens)) {
        $ordens_compra[] = $row;
    }
}

$total_ordens = count($ordens_compra);
$total_fornecedores = count($fornecedores);
$valor_total = array_sum(array_column($ordens_compra, 'valor'));

$status_counts = [
    'Aguardando Aprovação' => 0,
    'Aprovada' => 0,
    'Em Pagamento' => 0,
    'Paga' => 0,
    'Cancelada' => 0
];

foreach ($ordens_compra as $ordem) {
    if (isset($status_counts[$ordem['status']])) {
        $status_counts[$ordem['status']]++;
    }
}
?>

<div class="page-header">
    <h2>📊 Dashboard - Visão Geral</h2>
    <p>Acompanhe o status das ordens de compra em tempo real</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">📦</div>
        <div class="stat-info">
            <h3>Total de Ordens</h3>
            <p class="stat-value"><?php echo $total_ordens; ?></p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">🏢</div>
        <div class="stat-info">
            <h3>Fornecedores Ativos</h3>
            <p class="stat-value"><?php echo $total_fornecedores; ?></p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-info">
            <h3>Valor Total</h3>
            <p class="stat-value">R$ <?php echo number_format($valor_total, 2, ',', '.'); ?></p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">⏳</div>
        <div class="stat-info">
            <h3>Aguardando Aprovação</h3>
            <p class="stat-value"><?php echo $status_counts['Aguardando Aprovação']; ?></p>
        </div>
    </div>
</div>

<div class="dashboard-section">
    <h3>Status das Ordens de Compra</h3>
    <div class="status-chart">
        <div class="chart-bar">
            <div class="bar-label">Aguardando Aprovação</div>
            <div class="bar-container">
                <div class="bar bar-warning" style="width: <?php echo ($total_ordens > 0) ? ($status_counts['Aguardando Aprovação'] / $total_ordens * 100) : 0; ?>%">
                    <?php echo $status_counts['Aguardando Aprovação']; ?>
                </div>
            </div>
        </div>
        <div class="chart-bar">
            <div class="bar-label">Aprovada</div>
            <div class="bar-container">
                <div class="bar bar-success" style="width: <?php echo ($total_ordens > 0) ? ($status_counts['Aprovada'] / $total_ordens * 100) : 0; ?>%">
                    <?php echo $status_counts['Aprovada']; ?>
                </div>
            </div>
        </div>
        <!-- <div class="chart-bar">
            <div class="bar-label">Em Pagamento</div>
            <div class="bar-container">
                <div class="bar bar-info" style="width: <?php echo ($total_ordens > 0) ? ($status_counts['Em Pagamento'] / $total_ordens * 100) : 0; ?>%">
                    <?php echo $status_counts['Em Pagamento']; ?>
                </div>
            </div>
        </div> -->
        <!-- <div class="chart-bar">
            <div class="bar-label">Paga</div>
            <div class="bar-container">
                <div class="bar bar-primary" style="width: <?php echo ($total_ordens > 0) ? ($status_counts['Paga'] / $total_ordens * 100) : 0; ?>%">
                    <?php echo $status_counts['Paga']; ?>
                </div>
            </div>
        </div> -->
    </div>
</div>

<div class="dashboard-section">
    <h3>Ordens Recentes</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th>Fornecedor</th>
                <th>Valor</th>
                <th>Status</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (array_slice($ordens_compra, 0, 5) as $ordem): 
                $fornecedor = $fornecedores[$ordem['fornecedor_id']];
            ?>
            <tr>
                <td>#<?php echo $ordem['id']; ?></td>
                <td><?php echo htmlspecialchars($ordem['descricao']); ?></td>
                <td><?php echo htmlspecialchars($fornecedor['nome']); ?></td>
                <td>R$ <?php echo number_format($ordem['valor'], 2, ',', '.'); ?></td>
                <td><span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $ordem['status'])); ?>"><?php echo $ordem['status']; ?></span></td>
                <td><?php echo date('d/m/Y', strtotime($ordem['data_criacao'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

