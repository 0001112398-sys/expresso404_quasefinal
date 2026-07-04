class Carrinho {
    constructor() {
        this.itens = this.obterDoLocalStorage();
        this.inicializar();
    }
    
    inicializar() {
        this.renderizar();
        this.atualizarResumo();
        this.obterEventos();
    }
    
    obterDoLocalStorage() {
        const carrinho = localStorage.getItem('carrinho_expresso404');
        return carrinho ? JSON.parse(carrinho) : [];
    }
    
    salvarNoLocalStorage() {
        localStorage.setItem('carrinho_expresso404', JSON.stringify(this.itens));
    }
    
   
    adicionar(produto_id, nome, preco, quantidade = 1) {
        const existe = this.itens.find(item => item.id == produto_id);
        
        if (existe) {
            existe.quantidade += quantidade;
        } else {
            this.itens.push({
                id: produto_id,
                nome: nome,
                preco: parseFloat(preco),
                quantidade: quantidade
            });
        }
        
        this.salvarNoLocalStorage();
        this.renderizar();
        this.atualizarResumo();
    }
    
  
    remover(produto_id) {
        this.itens = this.itens.filter(item => item.id != produto_id);
        this.salvarNoLocalStorage();
        this.renderizar();
        this.atualizarResumo();
    }
    
  
    atualizarQuantidade(produto_id, novaQuantidade) {
        const item = this.itens.find(item => item.id == produto_id);
        
        if (item) {
            if (novaQuantidade <= 0) {
                this.remover(produto_id);
            } else {
                item.quantidade = novaQuantidade;
                this.salvarNoLocalStorage();
                this.renderizar();
                this.atualizarResumo();
            }
        }
    }
    

    renderizar() {
        const container = document.getElementById('carrinho-itens');
        const carrinhoVazio = document.getElementById('carrinho-vazio');
        
        if (this.itens.length === 0) {
            container.innerHTML = '';
            carrinhoVazio.style.display = 'block';
            return;
        }
        
        carrinhoVazio.style.display = 'none';
        
        let html = '';
        this.itens.forEach(item => {
            const subtotal = (item.quantidade * item.preco).toFixed(2);
            html += `
                <div class="item-carrinho">
                    <div>
                        <h6 class="mb-1">${item.nome}</h6>
                        <small class="text-muted">R$ ${parseFloat(item.preco).toFixed(2)}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <input 
                            type="number" 
                            min="1" 
                            value="${item.quantidade}"
                            style="width: 50px;"
                            onchange="carrinho.atualizarQuantidade(${item.id}, parseInt(this.value))"
                        >
                        <span>R$ ${subtotal}</span>
                        <button 
                            type="button"
                            class="btn-remover"
                            onclick="carrinho.remover(${item.id})"
                        >
                            ❌
                        </button>
                    </div>
                </div>
            `;
        });
        
        container.innerHTML = html;
    }
    

    atualizarResumo() {
        let subtotal = 0;
        this.itens.forEach(item => {
            subtotal += item.quantidade * item.preco;
        });
        
        const taxa = 0;
        const total = subtotal + taxa;
        
        document.getElementById('subtotal').textContent = 'R$ ' + subtotal.toFixed(2);
        document.getElementById('taxa').textContent = 'R$ ' + taxa.toFixed(2);
        document.getElementById('total').textContent = 'R$ ' + total.toFixed(2);
        document.getElementById('total-input').value = total.toFixed(2);
        
        const btnConfirmar = document.getElementById('btn-confirmar');
        btnConfirmar.disabled = this.itens.length === 0;
    }
    
 
    obterEventos() {
        const form = document.getElementById('form-pedido');
        if (!form) return;
        
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            
            if (this.itens.length === 0) {
                alert('❌ Carrinho vazio!');
                return;
            }
            
            const nome = document.getElementById('nome').value.trim();
            const telefone = document.getElementById('telefone').value.trim();
            const pagamento = document.getElementById('pagamento').value;
            
            if (!nome || !telefone || !pagamento) {
                alert('❌ Preencha todos os campos obrigatórios!');
                return;
            }
            
            document.getElementById('itens').value = JSON.stringify(this.itens);
            form.submit();
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.carrinho = new Carrinho();
    console.log('✅ Carrinho inicializado');
});