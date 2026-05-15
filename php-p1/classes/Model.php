<?php
// UTILIZAÇÃO DE HERANÇA

require_once __DIR__ . '/../config.php';

/**
 * Classe base para modelos do sistema
 * Esta classe centraliza a conexão com o banco de dados via PDO
 */
class Model extends Config {
    protected $db;

    public function __construct() {
        // UTILIZAÇÃO DE INSTANCIAÇÃO DE OBJETOS
        $this->db = $this->conectar();
    }
}
?>