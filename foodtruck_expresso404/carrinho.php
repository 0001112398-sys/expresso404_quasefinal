<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho -Expresso 404 <title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets\css\style.css"
</head>

<body>
    <?php require_once 'header.php'; ?>
    
    <div class="container mt-5 mb-5">
        <div class="row">
            
            <div class="col-lg-7">
                <h2 class="mb-4">🛒 Seu carrinho</h2>
                
                <div id="carrinho-vazio" class="alert alert-warning">
                    Seu carrinho está vazio.
                </div>
                
                <div id="carrinho-itens">
                    <!-- Itens serão adicionados aqui via JavaScript -->
                </div>
            </div>
            
            <!-- RESUMO E CHECKOUT (DIREITA) -->
            <div class="col-lg-5">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">📦 Resumo do Pedido</h5>
                    </div>
                    <div class="card-body">
                        
                        <!-- Mensagens de Sucesso/Erro -->
                        <?php if ($sucesso): ?>
                            <div class="alert alert-success alert-dismissible fade show">
                                ✅ Pedido #<?php echo $sucesso; ?> criado com sucesso!<br>
                                <small>Seu pedido foi registrado e será preparado em breve.</small>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php elseif (!empty($mensagem)): ?>
                            <div class="alert alert-<?php echo $tipoAlert; ?> alert-dismissible fade show">
                                <?php echo $mensagem; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Formulário de Pedido -->
                        <form id="form-pedido" method="POST" action="">
                            
                            <!-- Dados do Cliente -->
                            <h6 class="mt-4 mb-3">👤 Dados do Cliente</h6>
                            
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome Completo *</label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="nome" 
                                    name="nome" 
                                    placeholder="Seu nome completo"
                                    required
                                >
                            </div>
                            
                            <div class="mb-3">
                                <label for="telefone" class="form-label">Telefone/WhatsApp *</label>
                                <input 
                                    type="tel" 
                                    class="form-control" 
                                    id="telefone" 
                                    name="telefone" 
                                    placeholder="(11) 99999-9999"
                                    required
                                >
                            </div>
                            
                            <!-- Tipo de Pedido -->
                            <h6 class="mt-4 mb-3">📍 Tipo de Pedido</h6>
                            
                            <div class="mb-3">
                                <select class="form-select" id="origem" name="origem" required>
                                    <option value="presencial">🏪 Presencial (Balcão)</option>
                                    <option value="whatsapp">💬 WhatsApp</option>
                                </select>
                            </div>
                            
                            <!-- Método de Pagamento -->
                            <h6 class="mt-4 mb-3">💳 Forma de Pagamento</h6>
                            
                            <div class="mb-3">
                                <select class="form-select" id="pagamento" name="pagamento" required>
                                    <option value="">-- Selecione uma opção --</option>
                                    <option value="pix">📱 PIX</option>
                                    <option value="credito">💳 Cartão de Crédito</option>
                                    <option value="debito">💳 Cartão de Débito</option>
                                    <option value="dinheiro">💵 Dinheiro</option>
                                </select>
                            </div>
                            
                            <!-- Resumo Financeiro -->
                            <h6 class="mt-4 mb-3">💰 Resumo Financeiro</h6>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span id="subtotal">R$ 0,00</span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-3">
                                <span>Taxa de Entrega:</span>
                                <span id="taxa">R$ 0,00</span>
                            </div>
                            
                            <div class="resumo-total">
                                <div class="d-flex justify-content-between">
                                    <span>TOTAL:</span>
                                    <span id="total">R$ 0,00</span>
                                </div>
                            </div>
                            
                            <!-- Campo oculto para itens (JSON) -->
                            <input type="hidden" id="itens" name="itens" value="">
                            <input type="hidden" id="total-input" name="total" value="">
                            
                            <!-- Botão de Envio -->
                            <button 
                                type="submit" 
                                class="btn btn-success w-100 btn-lg mt-3"
                                id="btn-confirmar"
                                disabled
                            >
                                ✅ Confirmar Pedido
                            </button>
                            
                            <a href="<index.php" class="btn btn-outline-secondary w-100 mt-2">
                                ← Voltar ao Cardápio
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php require_once 'footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets\js\carrinho.js"></script>
    <script src="assets\js\main.js"></script>
</body>
</html>