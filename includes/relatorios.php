<?php
require_once 'db_connection.php';

$data_inicio = isset($_GET['data_inicio']) ? $_GET['data_inicio'] : '2025-01-01';
$data_fim = isset($_GET['data_fim']) ? $_GET['data_fim'] : '2025-12-31';
$status_filtro = isset($_GET['status_relatorio']) ? $_GET['status_relatorio'] : '';
$fornecedores = [];
$result_forn = pg_query($conn, "SELECT id, nome FROM fornecedores");
if ($result_forn) {
    while ($row = pg_fetch_assoc($result_forn)) {
        $fornecedores[$row['id']] = $row['nome'];
    }
}


$sql_ordens = "SELECT oc.*, f.nome as fornecedor_nome FROM ordens_compra oc JOIN fornecedores f ON oc.fornecedor_id = f.id WHERE 1=1";

$params = [];
$param_count = 0;

if (!empty($data_inicio)) {
    $param_count++;
    $sql_ordens .= " AND oc.data_criacao >= $" . $param_count . "::timestamp";
    $params[] = $data_inicio . " 00:00:00";
}
if (!empty($data_fim)) {
    $param_count++;
    $sql_ordens .= " AND oc.data_criacao <= $" . $param_count . "::timestamp";
    $params[] = $data_fim . " 23:59:59";
}
if (!empty($status_filtro)) {
    $param_count++;
    $sql_ordens .= " AND oc.status = $" . $param_count;
    $params[] = $status_filtro;
}
$sql_ordens .= " ORDER BY oc.data_criacao DESC";

$ordens_compra = [];
$result_ordens = pg_query_params($conn, $sql_ordens, $params);
if ($result_ordens) {
    while ($row = pg_fetch_assoc($result_ordens)) {
        $ordens_compra[] = $row;
    }
}

// Cálculos para o resumo do relatório
$total_ordens = count($ordens_compra);
$valor_total = array_sum(array_column($ordens_compra, 'valor'));

$aprovadas = array_filter($ordens_compra, function($o) {
    return $o['status'] === 'Aprovada';
});
$total_aprovadas = count($aprovadas);

$pendentes = array_filter($ordens_compra, function($o) {
    return $o['status'] === 'Aguardando Aprovação';
});
$total_pendentes = count($pendentes);

// Detalhamento por Fornecedor
$relatorio_fornecedores = [];
foreach ($ordens_compra as $ordem) {
    $forn_id = $ordem['fornecedor_id'];
    if (!isset($relatorio_fornecedores[$forn_id])) {
        $relatorio_fornecedores[$forn_id] = [
            'qtd' => 0,
            'valor_total' => 0
        ];
    }
    $relatorio_fornecedores[$forn_id]['qtd']++;
    $relatorio_fornecedores[$forn_id]['valor_total'] += $ordem['valor'];
}

?>

<div class="page-header">
    <h2>📈 Relatórios de Compras</h2>
    <p>Gere relatórios detalhados das ordens de compra por período</p>
</div>

<div class="content-section">
    <h3>Filtros de Relatório</h3>
    <form id="formRelatorio" class="relatorio-form" method="GET" action="index.php">
        <input type="hidden" name="page" value="relatorios">
        <div class="form-row">
            <div class="form-group">
                <label for="data_inicio">Data Início</label>
                <input type="date" id="data_inicio" name="data_inicio" value="<?php echo htmlspecialchars($data_inicio); ?>">
            </div>
            <div class="form-group">
                <label for="data_fim">Data Fim</label>
                <input type="date" id="data_fim" name="data_fim" value="<?php echo htmlspecialchars($data_fim); ?>">
            </div>
            <div class="form-group">
                <label for="status_relatorio">Status</label>
                <select id="status_relatorio" name="status_relatorio">
                    <option value="" <?php echo ($status_filtro == '') ? 'selected' : ''; ?>>Todos</option>
                    <option value="Aguardando Aprovação" <?php echo ($status_filtro == 'Aguardando Aprovação') ? 'selected' : ''; ?>>Aguardando Aprovação</option>
                    <option value="Aprovada" <?php echo ($status_filtro == 'Aprovada') ? 'selected' : ''; ?>>Aprovada</option>
                    <option value="Em Pagamento" <?php echo ($status_filtro == 'Em Pagamento') ? 'selected' : ''; ?>>Em Pagamento</option>
                    <option value="Paga" <?php echo ($status_filtro == 'Paga') ? 'selected' : ''; ?>>Paga</option>
                    <option value="Cancelada" <?php echo ($status_filtro == 'Cancelada') ? 'selected' : ''; ?>>Cancelada</option>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Gerar Relatório</button>
            </div>
        </div>
    </form>
</div>

<div class="content-section" id="resultadoRelatorio">
    <h3>Resumo do Período</h3>
    
    <div class="relatorio-resumo">
        <div class="resumo-card">
            <h4>Total de Ordens</h4>
            <p class="resumo-valor" id="resumo-total"><?php echo $total_ordens; ?></p>
        </div>
        <div class="resumo-card">
            <h4>Valor Total</h4>
            <p class="resumo-valor" id="resumo-valor">R$ <?php echo number_format($valor_total, 2, ',', '.'); ?></p>
        </div>
        <div class="resumo-card">
            <h4>Ordens Aprovadas</h4>
            <p class="resumo-valor" id="resumo-aprovadas">
                <?php echo $total_aprovadas; ?>
            </p>
        </div>
        <div class="resumo-card">
            <h4>Pendentes</h4>
            <p class="resumo-valor" id="resumo-pendentes">
                <?php echo $total_pendentes; ?>
            </p>
        </div>
    </div>

    <h3>Detalhamento por Fornecedor</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>Fornecedor</th>
                <th>Qtd. Ordens</th>
                <th>Valor Total</th>
                <th>Média por Ordem</th>
            </tr>
        </thead>
        <tbody id="tabelaFornecedores">
            <?php if (empty($relatorio_fornecedores)): ?>
                <tr>
                    <td colspan="4">Nenhum dado de relatório para o período selecionado.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($relatorio_fornecedores as $forn_id => $dados):
                    $fornecedor_nome = isset($fornecedores[$forn_id]) ? $fornecedores[$forn_id] : 'Desconhecido';
                    $media = ($dados['qtd'] > 0) ? $dados['valor_total'] / $dados['qtd'] : 0;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($fornecedor_nome); ?></td>
                    <td><?php echo $dados['qtd']; ?></td>
                    <td>R$ <?php echo number_format($dados['valor_total'], 2, ',', '.'); ?></td>
                    <td>R$ <?php echo number_format($media, 2, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="action-bar">
        <button class="btn btn-secondary" onclick="window.print()">🖨️ Imprimir</button>
    </div>
</div>

