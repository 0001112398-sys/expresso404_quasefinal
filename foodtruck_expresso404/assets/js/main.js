
/**
 * Adiciona item ao carrinho
 * @param {number} id - ID do produto
 * @param {string} nome - Nome do produto
 * @param {number} preco - Preço do produto
 */
function adicionarAoCarrinho(id, nome, preco) {
    // Obtém carrinho do localStorage
    const carrinho = obterCarrinho();
    
    const itemExistente = carrinho.find(item => item.id === id);
    
    if (itemExistente) {
        itemExistente.quantidade += 1;
        mostrarNotificacao(`✅ ${nome} - Quantidade atualizada!`, 'success');
    } else {
        carrinho.push({
            id: id,
            nome: nome,
            preco: parseFloat(preco),
            quantidade: 1
        });
        mostrarNotificacao(`✅ ${nome} adicionado ao carrinho!`, 'success');
    }
    
    salvarCarrinho(carrinho);
    
    atualizarBadgeCarrinho();
}

/**
 * Obtém carrinho do localStorage
 * @returns {Array} Array de itens do carrinho
 */
function obterCarrinho() {
    const carrinho = localStorage.getItem('carrinho_expresso404');
    return carrinho ? JSON.parse(carrinho) : [];
}

/**
 * Salva carrinho no localStorage
 * @param {Array} carrinho - Array de itens
 */
function salvarCarrinho(carrinho) {
    localStorage.setItem('carrinho_expresso404', JSON.stringify(carrinho));
}

/**
 * Remove item do carrinho
 * @param {number} id - ID do produto
 */
function removerDoCarrinho(id) {
    let carrinho = obterCarrinho();
    carrinho = carrinho.filter(item => item.id !== id);
    salvarCarrinho(carrinho);
    atualizarBadgeCarrinho();
    mostrarNotificacao('❌ Item removido do carrinho', 'danger');
}


function limparCarrinho() {
    if (confirm('Tem certeza que deseja limpar o carrinho?')) {
        localStorage.removeItem('carrinho_expresso404');
        atualizarBadgeCarrinho();
        mostrarNotificacao('🗑️ Carrinho limpo', 'warning');
    }
}


function atualizarBadgeCarrinho() {
    const carrinho = obterCarrinho();
    const badge = document.getElementById('carrinho-badge');
    
    if (badge) {
        const total = carrinho.length;
        badge.textContent = total;
        badge.style.display = total > 0 ? 'inline-block' : 'none';
    }
}

/**
 * Mostra notificação ao usuário
 * @param {string} mensagem - Mensagem a exibir
 * @param {string} tipo - 'success', 'danger', 'warning', 'info'
 */
function mostrarNotificacao(mensagem, tipo = 'success') {
    const alertId = 'alert-' + Date.now();
    const alertHtml = `
        <div id="${alertId}" class="alert alert-${tipo} alert-dismissible fade show" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
            ${mensagem}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    const container = document.createElement('div');
    container.innerHTML = alertHtml;
    document.body.appendChild(container.firstElementChild);
    
    setTimeout(() => {
        const alert = document.getElementById(alertId);
        if (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 4000);
}

/**
 * Calcula total do carrinho
 * @returns {number} Total em reais
 */
function calcularTotalCarrinho() {
    const carrinho = obterCarrinho();
    return carrinho.reduce((total, item) => total + (item.preco * item.quantidade), 0);
}

/**
 * Formata valor em moeda brasileira
 * @param {number} valor - Valor a formatar
 * @returns {string} Valor formatado
 */
function formatarMoeda(valor) {
    return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    }).format(valor);
}


function irParaCarrinho() {
    const carrinho = obterCarrinho();
    if (carrinho.length === 0) {
        mostrarNotificacao('⚠️ Seu carrinho está vazio!', 'warning');
        return;
    }
    window.location.href = '/foodtruck_expresso404/carrinho.php';
}


document.addEventListener('DOMContentLoaded', () => {
    atualizarBadgeCarrinho();
    
    const btnCarrinho = document.getElementById('btn-carrinho');
    if (btnCarrinho) {
        btnCarrinho.addEventListener('click', irParaCarrinho);
    }
    
    console.log('✅ Main.js inicializado');
});

function validarFormulario(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    const inputs = form.querySelectorAll('[required]');
    let valido = true;
    
    inputs.forEach(input => {
        if (input.value.trim() === '') {
            input.classList.add('is-invalid');
            valido = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return valido;
}


function mascaraTelefone(input) {
    let valor = input.value.replace(/\D/g, '');
    
    if (valor.length > 0) {
        valor = valor.replace(/^(\d{2})(\d)/g, '($1) $2');
        valor = valor.replace(/(\d)(\d{4})$/, '$1-$2');
    }
    
    input.value = valor;
}


function mascaraCPF(input) {
    let valor = input.value.replace(/\D/g, '');
    
    if (valor.length > 0) {
        valor = valor.replace(/^(\d{3})(\d)/, '$1.$2');
        valor = valor.replace(/^(\d{3})\.(\d{3})(\d)/, '$1.$2.$3');
        valor = valor.replace(/\.(\d{3})(\d)$/, '.$1-$2');
    }
    
    input.value = valor;
}


function buscarProdutos(termo) {
    const cards = document.querySelectorAll('.card-produto');
    const termoBuscaLower = termo.toLowerCase();
    
    cards.forEach(card => {
        const titulo = card.querySelector('.card-title')?.textContent.toLowerCase();
        const descricao = card.querySelector('.card-text')?.textContent.toLowerCase();
        
        if (titulo?.includes(termoBuscaLower) || descricao?.includes(termoBuscaLower)) {
            card.parentElement.style.display = 'block';
        } else {
            card.parentElement.style.display = 'none';
        }
    });
}


function scrollSuave(id) {
    const elemento = document.getElementById(id);
    if (elemento) {
        elemento.scrollIntoView({ behavior: 'smooth' });
    }
}


function copiarParaClipboard(texto) {
    navigator.clipboard.writeText(texto).then(() => {
        mostrarNotificacao('📋 Copiado para a área de transferência!', 'success');
    });
}

console.log('📦 main.js carregado com sucesso');