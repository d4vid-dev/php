<?php
// UTILIZAÇÃO DE HERANÇA

require_once __DIR__ . '/Model.php';

/**
 * Classe Usuario
 */
class Usuario extends Model {
    private $id;
    private $nome;
    private $email;
    private $senha;

    // UTILIZAÇÃO DE FUNÇÃO
    public function login($email, $senha) {
        // UTILIZAÇÃO DE PDO
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // UTILIZAÇÃO DE IF/ELSE
        if ($usuario) {
            // No mundo real usaríamos password_verify, mas para a atividade usaremos MD5 se for o caso
            // ou apenas comparação direta para simplificar. 
            // O index.php original usava MD5.
            if (md5($senha) === $usuario['senha']) {
                return $usuario;
            }
        }
        return false;
    }

    public function cadastrar($nome, $email, $senha) {
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
        $stmt = $this->db->prepare($sql);
        $senhaHash = md5($senha);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':senha', $senhaHash);
        return $stmt->execute();
    }
}
?>