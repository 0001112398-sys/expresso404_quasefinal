<?php
require_once 'config/constants.php';
require_once 'config/database.php';

include_once 'views\header.php';

?>



        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Início</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="lanches.php">Lanches</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="bebidas.php">Bebidas</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="sobremesa.php">Sobremesas</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="reviews.php">Avaliações</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="acomp.php">Acompanhar Pedido</a>
                </li>
            </ul>

            <div class="d-flex gap-2">

                <a href="login.php" class="btn btn-warning">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>

                <button class="btn btn-outline-light" id="btnAcessibilidade">
                    <i class="bi bi-universal-access"></i> Acessibilidade
                </button>

            </div>

        </div>
    </div>
</nav>
    
    <section class="carousel-section my-5">
        <div class="container">
            <div id="carouselExampleDark" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button 
                        type="button" 
                        data-bs-target="#carouselExampleDark" 
                        data-bs-slide-to="0" 
                        class="active"
                    ></button>
                    <button 
                        type="button" 
                        data-bs-target="#carouselExampleDark" 
                        data-bs-slide-to="1"
                    ></button>
                    <button 
                        type="button" 
                        data-bs-target="#carouselExampleDark" 
                        data-bs-slide-to="2"
                    ></button>
                </div>
                
                <div class="carousel-inner">
                    <div class="carousel-item active" data-bs-interval="7000">
                        <img 
                            src="views\images\ab_carrossel\carrosel1.png" 
                            class="d-block w-100 carousel-img" 
                            alt="Promoção 1"
                        >
                    </div>
                    <div class="carousel-item" data-bs-interval="7000">
                        <img 
                            src="views\images\ab_carrossel\carrosel2.png" 
                            class="d-block w-100 carousel-img" 
                            alt="Promoção 2"
                        >
                    </div>
                    <div class="carousel-item" data-bs-interval="7000">
                        <img 
                            src="views\images\ab_carrossel\carrosel3.png" 
                            class="d-block w-100 carousel-img" 
                            alt="Promoção 3"
                        >
                    </div>
                </div>
                
                <button 
                    class="carousel-control-prev" 
                    type="button" 
                    data-bs-target="#carouselExampleDark" 
                    data-bs-slide="prev"
                >
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button 
                    class="carousel-control-next" 
                    type="button" 
                    data-bs-target="#carouselExampleDark" 
                    data-bs-slide="next"
                >
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </section>

        <section class="hero">
        <div class="hero-overlay">
            <div class="container">
                <div class="hero-content">
                    <h1>O erro de sabor que você vai adorar experimentar.</h1>
                    <p>
                        Hambúrgueres artesanais preparados com ingredientes selecionados, 
                        acompanhamentos irresistíveis e bebidas geladas.
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="about-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4">Sobre o Expresso 404</h2>
                    <p>
                        O Expresso 404 nasceu para unir tecnologia, praticidade e sabor em um único lugar.
                    </p>
                    <p>
                        Trabalhamos com ingredientes frescos, carnes selecionadas e receitas exclusivas, 
                        oferecendo uma experiência diferenciada para cada cliente.
                    </p>
                    <p>
                        Nosso objetivo é transformar um simples pedido em uma experiência inesquecível.
                    </p>
                
                </div>
            </div>
        </div>
    </section>
    
    <section class="features-section py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="fw-bold">Por que escolher a Expresso 404? </h2>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"></div>
                        <h4>Entrega rápida</h4>
                        <p>Seu pedido chega quentinho e fresco para retirada ou entregue na sua casa. 🚀</p>
                    </div>
                </div>
                
            
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"></div>
                        <h4>Carne artesanal</h4>
                        <p>Carnes selecionadas e ingredientes especiais para o seu dia a dia, com qualidade garantida. 🥩</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"></div>
                        <h4>Qualidade garantida</h4>
                        <p>Uma experiência inestimávelmente saborosa e especial para você e toda a sua família ⭐</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    
    
 <?Php include_once 'views\footer.php'; ?>
