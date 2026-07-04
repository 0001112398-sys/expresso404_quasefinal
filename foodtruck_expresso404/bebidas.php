<?php
require_once 'config/constants.php';
require_once 'config/database.php';

include_once 'views\header.php';

?>
    
    <div class="container-fluid mt-5 categoria-section">
        
        <div class="row mb-5">
            <div class="col-12">
                <div class="section-header text-center">
                    <h1>Bebidas especiais do Expresso 404</h1>
                    <p class="text-muted">Escolha sua bebida e aproveite a experiência completa</p>
                </div>
            </div>
        </div>
        
        <div class="row g-4 mb-5">
            
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card card-produto h-100">
                    <img 
                        src="views\images\bebida1.png" 
                        class="card-img-top" 
                        alt="Cerveja Artesanal 404"
                    >
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Cerveja artesanal 404</h5>
                        <p class="card-text">Experimente nossa cartada de cervejas artesanais e especiais do Expresso 404.</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="price fw-bold text-success">R$ 25,00</span>
                            <button 
                                class="btn btn-sm btn-primary" 
                                onclick="adicionarAoCarrinho(1, 'Cerveja Artesanal 404', 20.00)"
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
                        src="views\images\bebida2.png" 
                        class="card-img-top" 
                        alt="Atlântis 404"
                    >
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Atlântis 404</h5>
                        <p class="card-text">Drink sem álcool com xarope azul e limão, perfeito para crianças.</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="price fw-bold text-success">R$ 18,00</span>
                            <button 
                                class="btn btn-sm btn-primary" 
                                onclick="adicionarAoCarrinho(2, 'Atlântis 404', 18.00)"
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
                        src="views\images\bebida3.png" 
                        class="card-img-top" 
                        alt="Gin Tônica 404"
                    >
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Gin Tônica 404</h5>
                        <p class="card-text">Gin artesanal com rodelas de limão siciliano e água tônica.</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="price fw-bold text-success">R$ 24,00</span>
                            <button 
                                class="btn btn-sm btn-primary" 
                                onclick="adicionarAoCarrinho(3, 'Gin Tônica 404', 24.00)"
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
                        src="views\images\bebida4.png" 
                        class="card-img-top" 
                        alt="Negroni 404"
                    >
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Negroni 404</h5>
                        <p class="card-text">Negroni clássico, acompanhando uma rodela de laranja-lima e gelo.</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="price fw-bold text-success">R$ 30,00</span>
                            <button 
                                class="btn btn-sm btn-primary" 
                                onclick="adicionarAoCarrinho(4, 'Negroni 404', 30.00)"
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
                        src="views\images\bebida5.png" 
                        class="card-img-top" 
                        alt="Laranjada 404"
                    >
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Laranjada 404</h5>
                        <p class="card-text">Refrescante e atemporal, a favorita brasileira sempre fresca.</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="price fw-bold text-success">R$ 20,00</span>
                            <button 
                                class="btn btn-sm btn-primary" 
                                onclick="adicionarAoCarrinho(5, 'Laranjada 404', 20.00)"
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
                        src="views\images\bebida6.png" 
                        class="card-img-top" 
                        alt="Raspadinha 404"
                    >
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Raspadinha 404</h5>
                        <p class="card-text">Raspadinhas coloridas e pinta-língua para divertir a meninada.</p>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="price fw-bold text-success">R$ 18,00</span>
                            <button 
                                class="btn btn-sm btn-primary" 
                                onclick="adicionarAoCarrinho(6, 'Raspadinha 404', 18.00)"
                            >
                                🛒 Adicionar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
    </div>
    
     
 <?Php include_once 'views\footer.php'; ?>
