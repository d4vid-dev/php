<?php
/**
 * SCRIPT DE CONFIGURAÇÃO INICIAL
 * Este script cria o usuário administrador caso ele não exista.
 */

require_once 'classes/Usuario.php';

try {
    $usuarioModel = new Usuario();
    
    $nome = "Administrador";
    $email = "admin@bibliotech.com";
    $senha = "123456";

    // Verifica se já existe
    $db = (new Config())->conectar();
    $check = $db->prepare("SELECT id FROM usuarios WHERE email = :email");
    $check->bindParam(':email', $email);
    $check->execute();

    if ($check->rowCount() == 0) {
        // UTILIZAÇÃO DE INSTANCIAÇÃO DE OBJETOS
        if ($usuarioModel->cadastrar($nome, $email, $senha)) {
            echo "<h1>✅ Sucesso!</h1>";
            echo "<p>Usuário <b>$email</b> criado com a senha <b>$senha</b>.</p>";
        } else {
            echo "<h1>❌ Erro!</h1>";
            echo "<p>Não foi possível cadastrar o usuário.</p>";
        }
    } else {
        echo "<h1>ℹ️ Aviso</h1>";
        echo "<p>O usuário <b>$email</b> já existe no banco de dados.</p>";
    }

    echo '<br><a href="index.php" style="padding: 10px 20px; background: #6366f1; color: white; text-decoration: none; border-radius: 5px;">Ir para o Login</a>';

} catch (Exception $e) {
    echo "<h1>❌ Erro de Conexão</h1>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<p>Certifique-se de que o banco de dados 'bibliotech' foi criado no phpMyAdmin.</p>";
}
?>