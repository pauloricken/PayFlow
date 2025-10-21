<?php
require_once 'includes/db_connection.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayFlow Systems - Sistema de Gestão de Ordens de Compra</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">
                <h1>💳 PayFlow Systems</h1>
            </div>
            <nav class="nav">
                <a href="?page=dashboard" class="nav-link <?php echo $page === 'dashboard' ? 'active' : ''; ?>">Dashboard</a>
                <a href="?page=fornecedores" class="nav-link <?php echo $page === 'fornecedores' ? 'active' : ''; ?>">Fornecedores</a>
                <a href="?page=ordens" class="nav-link <?php echo $page === 'ordens' ? 'active' : ''; ?>">Ordens de Compra</a>
                <a href="?page=relatorios" class="nav-link <?php echo $page === 'relatorios' ? 'active' : ''; ?>">Relatórios</a>
            </nav>
        </header>

        <main class="main-content">
            <?php
            switch ($page) {
                case 'fornecedores':
                    include 'includes/fornecedores.php';
                    break;
                case 'ordens':
                    include 'includes/ordens.php';
                    break;
                case 'relatorios':
                    include 'includes/relatorios.php';
                    break;
                case 'dashboard':
                default:
                    include 'includes/dashboard.php';
                    break;
            }
            ?>
        </main>

        <footer class="footer">
            <p>&copy; 2025 PayFlow Systems - Equipe #5 | Projeto de Gerência de Projetos</p>
        </footer>
    </div>

    <script src="js/main.js"></script>
</body>
</html>

