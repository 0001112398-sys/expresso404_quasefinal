<?php

class Pedido {
    
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Cria um novo pedido completo (com transação)
     * @param int $cliente_id
     * @param array $itens
     * @param string $metodo_pagamento
     * @param string $origem
     * @return int|false - ID do pedido ou false em erro
     */
    public function criar(int $cliente_id, array $itens, string $metodo_pagamento, string $origem = 'presencial') {
        try {
            if (empty($itens)) {
                throw new Exception("Pedido deve ter pelo menos 1 item.");
            }
            
            $valor_total = 0;
            foreach ($itens as $item) {
                if (empty($item['id']) || empty($item['quantidade']) || empty($item['preco'])) {
                    throw new Exception("Itens incompletos.");
                }
                $valor_total += $item['quantidade'] * $item['preco'];
            }
            
            $this->pdo->beginTransaction();
            
            $stmt = $this->pdo->prepare("
                INSERT INTO pedido (cliente_id, origem_pedido, valor_total, status_pedido, data_criacao)
                VALUES (?, ?, ?, 'pendente', NOW())
            ");
            
            $stmt->execute([$cliente_id, $origem, $valor_total]);
            $pedido_id = $this->pdo->lastInsertId();
            
            $stmtItem = $this->pdo->prepare("
                INSERT INTO item_pedido (pedido_id, produto_id, quantidade, preco_unitario)
                VALUES (?, ?, ?, ?)
            ");
            
            foreach ($itens as $item) {
                $stmtItem->execute([
                    $pedido_id,
                    $item['id'],
                    $item['quantidade'],
                    $item['preco']
                ]);
            }
            
            $stmtPag = $this->pdo->prepare("
                INSERT INTO pagamento (pedido_id, metodo_pagamento, status_pagamento, data_pagamento)
                VALUES (?, ?, 'pendente', NOW())
            ");
            
            $stmtPag->execute([$pedido_id, $metodo_pagamento]);
            
            // Confirma transação
            $this->pdo->commit();
            
            return $pedido_id;
            
        } catch (Exception $e) {
            // Desfaz tudo em caso de erro
            $this->pdo->rollBack();
            error_log("Erro ao criar pedido: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Lista pedidos por status
     * @param string $status
     * @return array
     */
    public function listarPorStatus(string $status): array {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p.*, c.nome as cliente_nome, c.telefone as cliente_telefone
                FROM pedido p
                LEFT JOIN cliente c ON p.cliente_id = c.id
                WHERE p.status_pedido = ?
                ORDER BY p.data_criacao DESC
            ");
            
            $stmt->execute([$status]);
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Erro ao listar pedidos: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtém detalhes completos de um pedido
     * @param int $pedido_id
     * @return array|null
     */
    public function obterCompleto(int $pedido_id): ?array {
        try {
            // Dados do pedido
            $stmt = $this->pdo->prepare("
                SELECT p.*, c.nome as cliente_nome, c.telefone as cliente_telefone
                FROM pedido p
                LEFT JOIN cliente c ON p.cliente_id = c.id
                WHERE p.id = ?
            ");
            $stmt->execute([$pedido_id]);
            $pedido = $stmt->fetch();
            
            if (!$pedido) {
                return null;
            }
                        $stmt = $this->pdo->prepare("
                SELECT ip.*, pr.nome as produto_nome
                FROM item_pedido ip
                LEFT JOIN produto pr ON ip.produto_id = pr.id
                WHERE ip.pedido_id = ?
            ");
            $stmt->execute([$pedido_id]);
            $pedido['itens'] = $stmt->fetchAll();
            
            // Pagamento
            $stmt = $this->pdo->prepare("
                SELECT * FROM pagamento WHERE pedido_id = ?
            ");
            $stmt->execute([$pedido_id]);
            $pedido['pagamento'] = $stmt->fetch();
            
            return $pedido;
            
        } catch (PDOException $e) {
            error_log("Erro ao obter pedido: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Atualiza status do pedido
     * @param int $pedido_id
     * @param string $novo_status
     * @return bool
     */
    public function atualizarStatus(int $pedido_id, string $novo_status): bool {
        try {
            $statuses_validos = ['pendente', 'confirmado', 'pronto', 'entregue', 'cancelado'];
            
            if (!in_array($novo_status, $statuses_validos)) {
                throw new Exception("Status inválido: $novo_status");
            }
            
            $stmt = $this->pdo->prepare("
                UPDATE pedido 
                SET status_pedido = ? 
                WHERE id = ?
            ");
            
            return $stmt->execute([$novo_status, $pedido_id]);
            
        } catch (Exception $e) {
            error_log("Erro ao atualizar status: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Lista todos os pedidos com filtros opcionais
     * @param array $filtros
     * @return array
     */
    public function listar(array $filtros = []): array {
        try {
            $sql = "
                SELECT p.*, c.nome as cliente_nome
                FROM pedido p
                LEFT JOIN cliente c ON p.cliente_id = c.id
                WHERE 1=1
            ";
            
            $params = [];
            
            if (!empty($filtros['status'])) {
                $sql .= " AND p.status_pedido = ?";
                $params[] = $filtros['status'];
            }
            
            if (!empty($filtros['data_de'])) {
                $sql .= " AND DATE(p.data_criacao) >= ?";
                $params[] = $filtros['data_de'];
            }
            
            if (!empty($filtros['data_ate'])) {
                $sql .= " AND DATE(p.data_criacao) <= ?";
                $params[] = $filtros['data_ate'];
            }
            
            $sql .= " ORDER BY p.data_criacao DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            error_log("Erro ao listar pedidos: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Cancela um pedido
     * @param int $pedido_id
     * @return bool
     */
    public function cancelar(int $pedido_id): bool {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE pedido 
                SET status_pedido = 'cancelado' 
                WHERE id = ?
            ");
            
            return $stmt->execute([$pedido_id]);
            
        } catch (PDOException $e) {
            error_log("Erro ao cancelar pedido: " . $e->getMessage());
            return false;
        }
    }
}
?>