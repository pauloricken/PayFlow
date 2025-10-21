<?php
require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_ordem') {
    $fornecedor_id = (int)$_POST['fornecedor_id'];
    $descricao = pg_escape_string($conn, $_POST['descricao']);
    $valor = (float)$_POST['valor'];
    $observacoes = pg_escape_string($conn, $_POST['observacoes']);

    $sql = "INSERT INTO ordens_compra (fornecedor_id, descricao, valor, observacoes) VALUES (
            $fornecedor_id, '$descricao', $valor, '$observacoes') RETURNING id";

    $result = pg_query($conn, $sql);
    if ($result) {
        $new_id = pg_fetch_result($result, 0, 'id');
        echo json_encode(['success' => true, 'message' => 'Ordem de compra criada com sucesso!', 'id' => $new_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao criar ordem de compra: ' . pg_last_error($conn)]);
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'aprovar_ordem') {
    $ordem_id = (int)$_POST['ordem_id'];

    $sql = "UPDATE ordens_compra SET status = 'Aprovada' WHERE id = $ordem_id";

    if (pg_query($conn, $sql)) {
        echo json_encode(['success' => true, 'message' => 'Ordem de compra aprovada com sucesso!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao aprovar ordem de compra: ' . pg_last_error($conn)]);
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_detalhes') {
    $ordem_id = (int)$_GET['id'];

    $sql = "SELECT oc.*, f.nome as fornecedor_nome FROM ordens_compra oc JOIN fornecedores f ON oc.fornecedor_id = f.id WHERE oc.id = $ordem_id";
    $result = pg_query($conn, $sql);

    if ($result && pg_num_rows($result) > 0) {
        $ordem_detalhes = pg_fetch_assoc($result);
        echo json_encode(['success' => true, 'data' => $ordem_detalhes]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Ordem não encontrada.']);
    }
    exit();
}

$fornecedores_list = [];
$result_fornecedores = pg_query($conn, "SELECT id, nome FROM fornecedores ORDER BY nome ASC");
if ($result_fornecedores) {
    while ($row = pg_fetch_assoc($result_fornecedores)) {
        $fornecedores_list[$row['id']] = $row['nome'];
    }
}

$ordens_compra = [];
$result_ordens = pg_query($conn, "SELECT oc.*, f.nome as fornecedor_nome FROM ordens_compra oc JOIN fornecedores f ON oc.fornecedor_id = f.id ORDER BY oc.data_criacao DESC");
if ($result_ordens) {
    while ($row = pg_fetch_assoc($result_ordens)) {
        $ordens_compra[] = $row;
    }
}
?>

<div class="page-header">
    <h2>📦 Ordens de Compra</h2>
    <p>Gerencie ordens de compra e acompanhe o fluxo de aprovação</p>
</div>

<div class="action-bar">
    <button class="btn btn-primary" onclick="toggleModal('modalOrdem')">+ Nova Ordem de Compra</button>
    <div class="filter-group">
        <select id="filtroStatus" onchange="filtrarOrdens()">
            <option value="">Todos os Status</option>
            <option value="Aguardando Aprovação">Aguardando Aprovação</option>
            <option value="Aprovada">Aprovada</option>
            <option value="Em Pagamento">Em Pagamento</option>
            <option value="Paga">Paga</option>
            <option value="Cancelada">Cancelada</option>
        </select>
    </div>
</div>

<div class="content-section">
    <h3>Ordens de Compra Registradas</h3>
    <table class="data-table" id="tabelaOrdens">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th>Fornecedor</th>
                <th>Valor</th>
                <th>Status</th>
                <th>Data Criação</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($ordens_compra)): ?>
                <tr>
                    <td colspan="7">Nenhuma ordem de compra registrada.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($ordens_compra as $ordem): ?>
                <tr data-status="<?php echo $ordem['status']; ?>">
                    <td>#<?php echo $ordem['id']; ?></td>
                    <td><?php echo htmlspecialchars($ordem['descricao']); ?></td>
                    <td><?php echo htmlspecialchars($ordem['fornecedor_nome']); ?></td>
                    <td>R$ <?php echo number_format($ordem['valor'], 2, ',', '.'); ?></td>
                    <td><span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $ordem['status'])); ?>"><?php echo $ordem['status']; ?></span></td>
                    <td><?php echo date('d/m/Y', strtotime($ordem['data_criacao'])); ?></td>
                    <td>
                        <button class="btn-icon" title="Ver Detalhes" onclick="verDetalhes(<?php echo $ordem['id']; ?>)">👁️</button>
                        <?php if ($ordem['status'] === 'Aguardando Aprovação'): ?>
                        <button class="btn-icon" title="Aprovar" onclick="aprovarOrdem(<?php echo $ordem['id']; ?>)">✅</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal de Nova Ordem de Compra -->
<div id="modalOrdem" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Criar Nova Ordem de Compra</h3>
            <button class="modal-close" onclick="toggleModal('modalOrdem')">&times;</button>
        </div>
        <form id="formOrdem" onsubmit="return salvarOrdem(event)">
            <input type="hidden" name="action" value="add_ordem">
            <div class="form-group">
                <label for="fornecedor_id">Fornecedor</label>
                <select id="fornecedor_id" name="fornecedor_id" required>
                    <option value="">Selecione um fornecedor</option>
                    <?php foreach ($fornecedores_list as $id => $nome): ?>
                    <option value="<?php echo $id; ?>"><?php echo htmlspecialchars($nome); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="descricao">Descrição da Compra</label>
                <textarea id="descricao" name="descricao" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label for="valor">Valor Total (R$)</label>
                <input type="number" id="valor" name="valor" step="0.01" min="0" required>
            </div>
            <div class="form-group">
                <label for="observacoes">Observações</label>
                <textarea id="observacoes" name="observacoes" rows="2"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="toggleModal('modalOrdem')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Criar Ordem de Compra</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de Detalhes da Ordem -->
<div id="modalDetalhes" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Detalhes da Ordem de Compra</h3>
            <button class="modal-close" onclick="toggleModal('modalDetalhes')">&times;</button>
        </div>
        <div id="conteudoDetalhes" class="detalhes-ordem">
            <!-- Conteúdo será preenchido via JavaScript -->
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="toggleModal('modalDetalhes')">Fechar</button>
        </div>
    </div>
</div>

