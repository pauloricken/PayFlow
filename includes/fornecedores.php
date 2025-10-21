<?php
require_once 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_fornecedor') {
    $nome = pg_escape_string($conn, $_POST['nome']);
    $cnpj = pg_escape_string($conn, $_POST['cnpj']);
    $email = pg_escape_string($conn, $_POST['email']);
    $telefone = pg_escape_string($conn, $_POST['telefone']);
    $endereco = pg_escape_string($conn, $_POST['endereco']);

    $sql = "INSERT INTO fornecedores (nome, cnpj, email, telefone, endereco) VALUES (
            '$nome', '$cnpj', '$email', '$telefone', '$endereco') RETURNING id";

    $result = pg_query($conn, $sql);
    if ($result) {
        $new_id = pg_fetch_result($result, 0, 'id');
        echo json_encode(['success' => true, 'message' => 'Fornecedor cadastrado com sucesso!', 'id' => $new_id]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao cadastrar fornecedor: ' . pg_last_error($conn)]);
    }
    exit();
}

// Lógica para obter dados de um fornecedor para edição
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_fornecedor') {
    $id = (int)$_GET['id'];
    $sql = "SELECT * FROM fornecedores WHERE id = $id";
    $result = pg_query($conn, $sql);
    if ($result && pg_num_rows($result) > 0) {
        $fornecedor = pg_fetch_assoc($result);
        echo json_encode(['success' => true, 'data' => $fornecedor]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Fornecedor não encontrado.']);
    }
    exit();
}

// Lógica para editar fornecedor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit_fornecedor') {
    $id = (int)$_POST['id'];
    $nome = pg_escape_string($conn, $_POST['nome']);
    $cnpj = pg_escape_string($conn, $_POST['cnpj']);
    $email = pg_escape_string($conn, $_POST['email']);
    $telefone = pg_escape_string($conn, $_POST['telefone']);
    $endereco = pg_escape_string($conn, $_POST['endereco']);

    $sql = "UPDATE fornecedores SET nome = '$nome', cnpj = '$cnpj', email = '$email', telefone = '$telefone', endereco = '$endereco' WHERE id = $id";

    if (pg_query($conn, $sql)) {
        echo json_encode(['success' => true, 'message' => 'Fornecedor atualizado com sucesso!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao atualizar fornecedor: ' . pg_last_error($conn)]);
    }
    exit();
}

// Lógica para excluir fornecedor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_fornecedor') {
    $id = (int)$_POST['id'];

    $sql = "DELETE FROM fornecedores WHERE id = $id";

    if (pg_query($conn, $sql)) {
        echo json_encode(['success' => true, 'message' => 'Fornecedor excluído com sucesso!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erro ao excluir fornecedor: ' . pg_last_error($conn)]);
    }
    exit();
}

// Obter fornecedores do banco de dados para exibição
$fornecedores = [];
$result = pg_query($conn, "SELECT * FROM fornecedores ORDER BY nome ASC");
if ($result) {
    while ($row = pg_fetch_assoc($result)) {
        $fornecedores[] = $row;
    }
}

?>

<div class="page-header">
    <h2>🏢 Gestão de Fornecedores</h2>
    <p>Cadastre e gerencie seus fornecedores</p>
</div>

<div class="action-bar">
    <button class="btn btn-primary" onclick="openAddFornecedorModal()">+ Novo Fornecedor</button>
</div>

<div class="content-section">
    <h3>Fornecedores Cadastrados</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>CNPJ</th>
                <th>Email</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($fornecedores)): ?>
                <tr>
                    <td colspan="5">Nenhum fornecedor cadastrado.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($fornecedores as $fornecedor): ?>
                <tr>
                    <td>#<?php echo $fornecedor['id']; ?></td>
                    <td><?php echo htmlspecialchars($fornecedor['nome']); ?></td>
                    <td><?php echo htmlspecialchars($fornecedor['cnpj']); ?></td>
                    <td><?php echo htmlspecialchars($fornecedor['email']); ?></td>
                    <td>
                        <button class="btn-icon" title="Editar" onclick="editFornecedor(<?php echo $fornecedor['id']; ?>)">✏️</button>
                        <button class="btn-icon" title="Excluir" onclick="deleteFornecedor(<?php echo $fornecedor['id']; ?>)">🗑️</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal de Cadastro/Edição de Fornecedor -->
<div id="modalFornecedor" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalFornecedorTitle">Cadastrar Novo Fornecedor</h3>
            <button class="modal-close" onclick="closeFornecedorModal()">&times;</button>
        </div>
        <form id="formFornecedor" onsubmit="return salvarFornecedor(event)">
            <input type="hidden" name="action" id="fornecedorAction" value="add_fornecedor">
            <input type="hidden" name="id" id="fornecedorId">
            <div class="form-group">
                <label for="nome">Nome do Fornecedor</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            <div class="form-group">
                <label for="cnpj">CNPJ</label>
                <input type="text" id="cnpj" name="cnpj" placeholder="00.000.000/0000-00" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="telefone">Telefone</label>
                <input type="text" id="telefone" name="telefone" placeholder="(00) 0000-0000">
            </div>
            <div class="form-group">
                <label for="endereco">Endereço</label>
                <textarea id="endereco" name="endereco" rows="3"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeFornecedorModal()">Cancelar</button>
                <button type="submit" class="btn btn-primary">Salvar Fornecedor</button>
            </div>
        </form>
    </div>
</div>

