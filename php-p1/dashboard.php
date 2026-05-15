<?php
/**
 * PROJETO BIBLIOTECH - DASHBOARD
 */

session_start();

// UTILIZAÇÃO DE INSTANCIAÇÃO DE OBJETOS
require_once 'classes/Livro.php';

// Verificação de login
if (!isset($_SESSION['usuario_nome'])) {
    header("Location: index.php");
    exit();
}

$livroModel = new Livro();
// UTILIZAÇÃO DE ARRAY
$listaLivros = $livroModel->listarTodos();
$totalLivros = $livroModel->contarLivros();

// Simulando dados para estatísticas usando camelCase
// UTILIZAÇÃO DE OPERADORES

$usuarioNome = $_SESSION['usuario_nome'];

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | BiblioTech</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="side-header">
            <a href="dashboard.php" class="logo">
                <span>📚</span> BiblioTech
            </a>
        </div>

        <ul class="side-nav">
            <li>
                <a href="dashboard.php" class="side-link active">
                    🏠 Dashboard
                </a>
            </li>
            <li>
                <a href="#" class="side-link">
                    📚 Livros Cadastrados
                </a>
            </li>
            <li>
                <a href="#" class="side-link">
                    📄 Cadastrar Livros 
                </a>
            </li>
            <li>
                <a href="#" class="side-link">
                   👥 Usuários
                </a>
            </li>
    
        </ul>

        <div class="side-footer">
            <span class="user-label">Usuário Logado</span>
            <span class="user-name"><?= htmlspecialchars($usuarioNome) ?></span>
            <a href="logout.php" class="btn-sair">Sair</a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        
        <header class="welcome-section">
            <h1>Bem-vindo ao BiblioTech, <?= explode(' ', $usuarioNome)[0] ?>! 👋</h1>
            <p>Aqui está o que está acontecendo na sua biblioteca hoje.</p>
        </header>

        <!-- Stats Grid -->
        <section class="stats-grid">
            <div class="stat-card">
                <h3>Total de Livros</h3>
                <div class="value"><?= $totalLivros ?></div>
            </div>
        
        </section>

        <!-- Search and Add -->
        <div class="actions-row">
            <div class="search-box">
                <input type="text" placeholder="Pesquisar livros por nome, autor ou gênero...">
            </div>
            <a href="#" class="btn-add">
                ➕ Cadastrar Livro
            </a>
        </div>

        <!-- Recent Books -->
        <h2 class="section-title">Livros Recentes</h2>
        <div class="books-container">
            <table>
                <thead>
                    <tr>
                        <th>Livro</th>
                        <th>Gênero</th>
                        <th>Valor</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // UTILIZAÇÃO DE IF/ELSE
                    if (empty($listaLivros)): 
                    ?>
                        <tr>
                            <td colspan="3" style="text-align: center; color: var(--text-muted); padding: 40px;">
                                Nenhum livro cadastrado no momento.
                            </td>
                        </tr>
                    <?php 
                    else: 
                        // UTILIZAÇÃO DE FOREACH
                        foreach ($listaLivros as $livro): 
                    ?>
                        <tr>
                            <td>
                                <div class="book-info">
                                    <img src="<?= htmlspecialchars($livro['imagem_url'] ?: 'https://via.placeholder.com/150x200?text=Sem+Capa') ?>" alt="Capa" class="book-img">
                                    <div class="book-details">
                                        <span class="title"><?= htmlspecialchars($livro['nome']) ?></span>
                                        <span class="author"><?= htmlspecialchars($livro['autor']) ?></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="genre-tag"><?= htmlspecialchars($livro['genero']) ?></span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="#" class="btn-action btn-edit" title="Editar">✏️</a>
                                    <a href="#" class="btn-action btn-delete" title="Excluir">🗑️</a>
                                </div>
                            </td>
                        </tr>
                    <?php 
                        endforeach; 
                    endif; 
                    ?>
                </tbody>
            </table>
        </div>

    </main>

    <script>
        // UTILIZAÇÃO DE SWITCH
        function getMensagemStatus(status) {
            let mensagem = "";
            switch(status) {
                case 'sucesso':
                    mensagem = "Operação realizada com sucesso!";
                    break;
                case 'erro':
                    mensagem = "Erro ao processar a solicitação.";
                    break;
                default:
                    mensagem = "Status desconhecido.";
            }
            return mensagem;
        }

        // Efeito feedback de clique
        document.querySelectorAll('.btn-action, .btn-add, .btn-sair').forEach(btn => {
            btn.addEventListener('mousedown', () => btn.style.transform = 'scale(0.95)');
            btn.addEventListener('mouseup', () => btn.style.transform = 'scale(1)');
        });
    </script>
</body>
</html>