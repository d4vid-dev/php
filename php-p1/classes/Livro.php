<?php
// UTILIZAÇÃO DE HERANÇA

require_once __DIR__ . '/Model.php';

/**
 * Classe Livro
 */
class Livro extends Model {
    
    // UTILIZAÇÃO DE FUNÇÃO
    public function listarTodos() {
        // UTILIZAÇÃO DE PDO
        $sql = "SELECT * FROM livros ORDER BY criado_em DESC";
        $stmt = $this->db->query($sql);
        
        // UTILIZAÇÃO DE ARRAY
        $livros = [];
        
        // UTILIZAÇÃO DE WHILE
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $livros[] = $row;
        }
        
        return $livros;
    }

    public function buscarPorId($id) {
        $sql = "SELECT * FROM livros WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function salvar($dados) {
        // UTILIZAÇÃO DE IF/ELSE
        if (isset($dados['id']) && $dados['id'] > 0) {
            $sql = "UPDATE livros SET nome = :nome, autor = :autor, genero = :genero, imagem_url = :imagem_url WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':id', $dados['id']);
        } else {
            $sql = "INSERT INTO livros (nome, autor, genero, imagem_url) VALUES (:nome, :autor, :genero, :imagem_url)";
            $stmt = $this->db->prepare($sql);
        }

        $stmt->bindParam(':nome', $dados['nome']);
        $stmt->bindParam(':autor', $dados['autor']);
        $stmt->bindParam(':genero', $dados['genero']);
        $stmt->bindParam(':imagem_url', $dados['imagem_url']);
        
        return $stmt->execute();
    }

    public function excluir($id) {
        $sql = "DELETE FROM livros WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function contarLivros() {
        $sql = "SELECT COUNT(*) as total FROM livros";
        $stmt = $this->db->query($sql);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultado['total'];
    }
}
?>