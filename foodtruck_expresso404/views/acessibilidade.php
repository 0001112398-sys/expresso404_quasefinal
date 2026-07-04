<?php
 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aba de acessibilidade Expresso 404'; ?></title>
 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets\css\style.css">

nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="<?php echo defined('BASE_URL') ? BASE_URL : 'index.php'; ?>">
            <?php echo defined('SITE_NAME') ? SITE_NAME : 'Expresso 404'; ?>
        </a>
 
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
 
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="lanches.php">Lanches</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="bebidas.php">Bebidas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="acomp.php">Acompanhamentos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="sobremesa.php">Sobremesas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="sobremesa.php">Reviews</a>
                </li>
            </ul>
 
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['usuario_logado'])): ?>
                    <li class="nav-item d-flex align-items-center">
                        <span class="text-white-50 small me-3">
                            <i class="bi bi-person-check"></i> <?php echo htmlspecialchars($_SESSION['usuario_logado']); ?>
                        </span>
                        <a href="logout.php" class="btn btn-outline-light btn-sm">Sair</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a href="auth.php" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-in-right"></i> Entrar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
 
<button id="btn-acessibilidade" title="Acessibilidade" onclick="document.getElementById('painel-acessibilidade').classList.toggle('show')">
    <i class="bi bi-universal-access"></i>
</button>
 
<div id="painel-acessibilidade">
    <strong class="d-block mb-2">Acessibilidade</strong>
    <button class="btn btn-sm btn-outline-dark" onclick="alternarContraste()">
        <i class="bi bi-circle-half"></i> Alto contraste
    </button>
    <button class="btn btn-sm btn-outline-dark" onclick="aumentarFonte()">
        <i class="bi bi-fonts"></i> Aumentar fonte
    </button>
    <button class="btn btn-sm btn-outline-dark" onclick="resetarFonte()">
        <i class="bi bi-arrow-counterclockwise"></i> Fonte padrão
    </button>
    <button class="btn btn-sm btn-outline-dark" onclick="lerPagina()">
        <i class="bi bi-volume-up"></i> Ler página
    </button>
</div>