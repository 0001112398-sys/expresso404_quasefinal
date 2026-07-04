<?php
require_once 'config/constants.php';
require_once 'config/database.php';

include_once 'views\header.php';

?>

<body>
    
    
    <div class="container-fluid mt-5 categoria-section">
                <div class="row mb-5">
            <div class="col-12">
                <div class="section-header text-center">
                    <h1> Acompanhamentos - Expresso 404 </h1>
                    <p class="text-muted">Escolha seu acompanhamento e aproveite a experiência completa</p>
                </div>
            </div>
        </div>
        
        <div class="row g-4 mb-5">
            
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card card-produto h-100">
                    <img 
                        src="assets/images/acompanhamento1.png" 
                        class="card-img-top" 
                        alt="Anéis 404"
                    >
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Anéis 404</h5>
                        <p class="card-text">Anéis de cebola artesanal com molho de churrasco especial do Expresso 404.</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="price fw-bold text-success">R$ 24,00</span>
                            <button 
                                class="btn btn-sm btn-primary" 
                                onclick="adicionarAoCarrinho(1, 'Anéis 404', 24.00)"
                            >
                                🛒 Adicionar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card card-produto h-100">
                    <img 
                        src="assets/images/acompanhamento2.png" 
                        class="card-img-top" 
                        alt="Batata Rústica 404"
                    >
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Batata rústica 404</h5>
                        <p class="card-text">Batata frita rústica com tomilho e alecrim, acompanha um molho especial.</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="price fw-bold text-success">R$ 26,00</span>
                            <button 
                                class="btn btn-sm btn-primary" 
                                onclick="adicionarAoCarrinho(2, 'Batata Rústica 404', 26.00)"
                            >
                                🛒 Adicionar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card card-produto h-100">
                    <img 
                        src="assets/images/acompanhamento4.png" 
                        class="card-img-top" 
                        alt="Nuggets 404"
                    >
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Nuggets 404</h5>
                        <p class="card-text">Porção especial e artesanal de nuggets artesanais servindo adultos e crianças.</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="price fw-bold text-success">R$ 20,00</span>
                            <button class="btn btn-sm btn-primary" onclick="adicionarAoCarrinho(3, 'Nuggets 404', 20.00)">🛒 Adicionar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
    </div>
    
    
 <?Php include_once 'views\footer.php'; ?>
