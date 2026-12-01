<?php 
declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

class Chamado{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConexao();
    }

    public function listarTodos(): array{
        $sql = "SELECT * FROM chamados ORDER BY id DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function buscarPorID(int $id): ?array{
        $sql = "SELECT * FROM chamados WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }

    public function criar(string $titulo, string $descricao, string $prioridade = 'Media'): bool{
        $sql = "INSERT INTO chamados (titulo, descricao, prioridade) VALUES (:titulo, :descricao, :prioridade)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindParam(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindParam(':prioridade', $prioridade, PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function atualizar(int $id, string $titulo, string $descricao, string $prioridade, string $status): bool{
        $sql = "UPDATE chamados SET
        titulo = :titulo,
        descricao = :descricao,
        prioridade = :prioridade,
        status = :status
        WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindParam(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindParam(':prioridade', $prioridade, PDO::PARAM_STR);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function excluir(int $id): bool{
        $sql = "DELETE FROM chamados WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function listarPorStatus(string $status): array{
        $sql = "SELECT * FROM chamados WHERE status = :status";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':status', $status, PDO::PARAM_STR);
        $stmt->execute();
        $resultado = $stmt->fetch();
        
        return $resultado ?: null;
    }
}
?>