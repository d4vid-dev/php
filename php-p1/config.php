<?php
// UTILIZAÇÃO DE PDO
// UTILIZAÇÃO DE OPERADORES

/**
 * Configurações de conexão com o banco de dados
 */

class Config {
    private $host = "localhost";
    private $usuario = "root";
    private $senha = "";
    private $banco = "bibliotech";
    protected $conn;

    // UTILIZAÇÃO DE FUNÇÃO
    public function conectar() {
        try {
            // UTILIZAÇÃO DE INSTANCIAÇÃO DE OBJETOS
            $this->conn = new PDO("mysql:host=$this->host;dbname=$this->banco", $this->usuario, $this->senha);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch(PDOException $e) {
            echo "Erro na conexão: " . $e->getMessage();
            return null;
        }
    }
}

// Inicializa a conexão global (opcional, dependendo de como as classes serão usadas)
$config = new Config();
$pdo = $config->conectar();

?>