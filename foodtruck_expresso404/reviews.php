<?php
require_once 'config/constants.php';
require_once 'config/database.php';

include_once 'views\header.php';

?>


<div class="container py-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold">Avaliações dos clientes</h2>
        <p class="text-muted">Experiências reais de quem já pediu no Expresso 404</p>
    </div>

    <div class="row g-4 align-items-stretch">

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card review-card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold">Matheus Andrade</h5>
                    <div class="text-warning mb-2">⭐⭐⭐⭐⭐</div>
                    <p class="mb-0">O Expresso 404 superou minhas expectativas. Hambúrguer suculento, bem montado e ambiente agradável.</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card review-card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold">Beatriz Oliveira</h5>
                    <div class="text-warning mb-2">⭐⭐⭐⭐⭐</div>
                    <p class="mb-0">Hambúrguer artesanal incrível! Ingredientes frescos e atendimento excelente.</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card review-card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold">Gabriel Martins</h5>
                    <div class="text-warning mb-2">⭐⭐⭐⭐⭐</div>
                    <p class="mb-0">Melhor food truck da região! Tudo sempre quente, bem servido e saboroso.</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card review-card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold">Juliana Rocha</h5>
                    <div class="text-warning mb-2">⭐⭐⭐⭐⭐</div>
                    <p class="mb-0">Ambiente muito agradável e comida impecável. Ótimo lugar para ir com amigos.</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card review-card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold">Lucas Ferreira</h5>
                    <div class="text-warning mb-2">⭐⭐⭐⭐⭐</div>
                    <p class="mb-0">Sabor surreal! Hambúrguer artesanal de verdade com molho especial único.</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card review-card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold">Camila Santos</h5>
                    <div class="text-warning mb-2">⭐⭐⭐⭐⭐</div>
                    <p class="mb-0">Atendimento rápido e bebidas sempre geladas. Experiência completa!</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card review-card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold">Rafael Costa</h5>
                    <div class="text-warning mb-2">⭐⭐⭐⭐⭐</div>
                    <p class="mb-0">Hambúrguer muito bem feito, sabor diferenciado e apresentação impecável.</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card review-card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold">Fernanda Lima</h5>
                    <div class="text-warning mb-2">⭐⭐⭐⭐⭐</div>
                    <p class="mb-0">Ambiente moderno e organizado. Experiência muito boa do início ao fim.</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="card review-card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="fw-bold">Bruno Almeida</h5>
                    <div class="text-warning mb-2">⭐⭐⭐⭐⭐</div>
                    <p class="mb-0">Ótimo custo-benefício. Comida muito bem servida e saborosa.</p>
                </div>
            </div>
        </div>

    </div>

    <div class="mt-5">
        <h3 class="fw-bold text-center mb-3">📍 Nossa localização</h3>

        <p class="text-center text-muted">
            Avenida Rio Branco - uma das mais conhecidas de Varginha/MG
        </p>

        <div class="map-container shadow-sm">
            <iframe
                src="https://www.google.com/maps?q=Avenida%20Rio%20Branco%20Varginha%20MG&output=embed"
                width="100%"
                height="350"
                style="border:0;"
                allowfullscreen
                loading="lazy">
            </iframe>
        </div>
    </div>

    <div class="text-center mt-5 fw-bold">
        Agradecemos sempre a preferência ❤️
    </div>

</div>
    
 <?Php include_once 'views\footer.php'; ?>
