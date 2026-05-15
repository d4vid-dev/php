<?php
/**
 * PROJETO ACADÊMICO: SISTEMA DE LOGIN BIBLIOTECH
 */

session_start();

// UTILIZAÇÃO DE INSTANCIAÇÃO DE OBJETOS
require_once 'classes/Usuario.php';

$usuarioModel = new Usuario();
$mensagem = "";
$status = "";

// Processamento do formulário quando enviado via POST
// UTILIZAÇÃO DE IF/ELSE
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $emailInformado = $_POST['email'] ?? '';
    $senhaInformada = $_POST['senha'] ?? '';

    // UTILIZAÇÃO DE FUNÇÃO
    $dadosUsuario = $usuarioModel->login($emailInformado, $senhaInformada);

    if ($dadosUsuario) {
        // Salva na sessão
        $_SESSION['usuario_nome'] = $dadosUsuario['nome'];
        $_SESSION['usuario_email'] = $dadosUsuario['email'];
        
        header("Location: dashboard.php");
        exit();
    } else {
        $mensagem = "E-mail ou senha incorretos. Tente novamente.";
        $status = "erro";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | BiblioTech</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-body: #0f172a;
            --bg-card: #1e293b;
            --primary-color: #6366f1;
            --primary-hover: #4f46e5;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --error-color: #f87171;
            --border-color: #334155;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-container {
            background-color: var(--bg-card);
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
            border: 1px solid var(--border-color);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 24px;
            font-weight: 600;
            color: var(--primary-color);
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background-color: #0f172a;
            color: #fff;
            outline: none;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background-color: var(--primary-hover);
        }

        .alert {
            margin-top: 20px;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            text-align: center;
            background-color: rgba(248, 113, 113, 0.1);
            color: var(--error-color);
            border: 1px solid rgba(248, 113, 113, 0.2);
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="header">
            <h1>BiblioTech</h1>
            <p style="color: var(--text-muted)">Acesso Administrativo</p>
        </div>

        <form method="POST">
            <div class="input-group">
                <label>E-mail</label>
                <input type="email" name="email" required placeholder="admin@bibliotech.com">
            </div>

            <div class="input-group">
                <label>Senha</label>
                <input type="password" name="senha" required placeholder="Sua senha">
            </div>

            <button type="submit" class="btn-submit">Entrar</button>
        </form>

        <?php if (!empty($mensagem)): ?>
            <div class="alert">
                <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>