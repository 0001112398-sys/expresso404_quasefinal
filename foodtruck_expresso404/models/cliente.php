<?php

class Cliente {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Cadastra um novo cliente
     * @param string $nome
     * @param string $telefone
     * @return bool
     */
    public function cadastrar(string $nome, string $telefone): bool {
        try {
            $stmt = $this->pdo->prepare("SELECT id FROM cliente WHERE telefone = ?");
            $stmt->execute([$telefone]);
            
            if ($stmt->fetch()) {
                return false; 
            }
            
            $stmt = $this->pdo->prepare("
                INSERT INTO cliente (nome, telefone, data_cadastro)
                VALUES (?, ?, NOW())
            ");
            
            return $stmt->execute([$nome, $telefone]);
            
        } catch (PDOException $e) {
            error_log("Erro ao cadastrar cliente: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Busca cliente por ID
     * @param int $id
     * @return array|null
     */
    public function obterPorId(int $id): ?array {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM cliente WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Erro ao obter cliente: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Busca cliente por telefone
     * @param string $telefone
     * @return array|null
     */
    public function obterPorTelefone(string $telefone): ?array {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM cliente WHERE telefone = ?");
            $stmt->execute([$telefone]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Erro ao buscar cliente por telefone: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Lista todos os clientes
     * @return array
     */
    public function listar(): array {
        try {
            $stmt = $this->pdo->query("SELECT * FROM cliente ORDER BY nome ASC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erro ao listar clientes: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Atualiza dados do cliente
     * @param int $id
     * @param array $dados
     * @return bool
     */
    public function atualizar(int $id, array $dados): bool {
        try {
            $campos = [];
            $valores = [];
            
            foreach ($dados as $campo => $valor) {
                $campos[] = "$campo = ?";
                $valores[] = $valor;
            }
            
            $valores[] = $id;
            
            $sql = "UPDATE cliente SET " . implode(', ', $campos) . " WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute($valores);
            
        } catch (PDOException $e) {
            error_log("Erro ao atualizar cliente: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Deleta um cliente
     * @param int 
     * @return bool
     */
    public function deletar(int $id): bool {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM cliente WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Erro ao deletar cliente: " . $e->getMessage());
            return false;
        }
    }
}
?>