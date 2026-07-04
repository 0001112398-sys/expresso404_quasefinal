<?php

require_once 'config/constants.php';
require_once 'config/database.php';
// Garantir que $pdo esteja definido. Se o arquivo database.php não definir, criaremos aqui.
if (!isset($pdo) || !$pdo) {
    try {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (Exception $e) {
        error_log('Erro ao conectar ao banco: ' . $e->getMessage());
        $mensagem = '❌ Erro interno: não foi possível conectar ao banco de dados.';
        $tipoAlert = 'danger';
        require_once 'app/views/carrinho_view.php';
        exit;
    }
}
require_once 'app/models/Cliente.php';
require_once 'app/models/Pedido.php';

$mensagem = '';
$tipoAlert = 'danger';
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $origem = trim($_POST['origem'] ?? 'presencial');
    $pagamento = trim($_POST['pagamento'] ?? '');
    $itens_json = $_POST['itens'] ?? '[]';
    $valor_total = floatval($_POST['total'] ?? 0);
    
    // Validações
    if (empty($nome)) {
        $mensagem = "❌ Nome do cliente é obrigatório.";
        $tipoAlert = 'danger';
    } elseif (empty($telefone)) {
        $mensagem = "❌ Telefone é obrigatório.";
        $tipoAlert = 'danger';
    } elseif (empty($pagamento)) {
        $mensagem = "❌ Selecione uma forma de pagamento.";
        $tipoAlert = 'danger';
    } elseif ($valor_total <= 0) {
        $mensagem = "❌ Carrinho vazio ou valor inválido.";
        $tipoAlert = 'danger';
    } else {
        $itens = json_decode($itens_json, true);
        
        if (empty($itens) || !is_array($itens)) {
            $mensagem = "❌ Carrinho vazio.";
            $tipoAlert = 'danger';
        } else {
            try {
                $clienteModel = new Cliente($pdo);
                $cliente = $clienteModel->obterPorTelefone($telefone);
                
                if (!$cliente) {
                    if (!$clienteModel->cadastrar($nome, $telefone)) {
                        throw new Exception("Erro ao cadastrar cliente");
                    }
                    $cliente_id = $pdo->lastInsertId();
                } else {
                    $cliente_id = $cliente['id'] ?? $cliente['id_cliente'] ?? null;
                    if (!$cliente_id) {
                        throw new Exception("Erro ao recuperar ID do cliente");
                    }
                }
                
                if (!class_exists('Pedido')) {
                    throw new Exception("Classe Pedido não encontrada");
                }
                $pedidoModel = new Pedido($pdo);
                $id_pedido = $pedidoModel->criar(
                    $cliente_id,
                    $itens,
                    $pagamento,
                    $origem
                );
                
                if ($id_pedido) {
                    $sucesso = $id_pedido;
                    $mensagem = "✅ Pedido #$id_pedido criado com sucesso!";
                    $tipoAlert = 'success';
                } else {
                    throw new Exception("Erro ao criar pedido no banco de dados");
                }
                
            } catch (Exception $e) {
                error_log("Erro no carrinho: " . $e->getMessage());
                $mensagem = "❌ Erro ao processar pedido: " . htmlspecialchars($e->getMessage());
                $tipoAlert = 'danger';
            }
        }
    }
}

require_once 'app/views/carrinho_view.php';
?>