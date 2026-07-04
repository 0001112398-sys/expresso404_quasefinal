<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expresso 404 - Página inicial</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets\css\style.css">

</head>

<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-custom fixed-top shadow">
  <div class="container-fluid">

    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">Expresso 404</a>

    <button class="navbar-toggler" type="button"
        data-bs-toggle="offcanvas"
        data-bs-target="#offcanvasNavbar"
        aria-controls="offcanvasNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar">

      <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu</h5>

        <button type="button"
            class="btn-close"
            data-bs-dismiss="offcanvas">
        </button>
      </div>

      <div class="offcanvas-body">

        <ul class="navbar-nav justify-content-end flex-grow-1 gap-2">

          <li class="nav-item">
            <a class="nav-link active" href="index.php"><i class="bi bi-house-door me-1"></i> Início
          </li>

          <li class="nav-item">
            <a class="nav-link" href="acomp.php"><i class="bi bi-egg-fried me-1"></i> Acompanhamentos
          </li>

          <li class="nav-item">
            <a class="nav-link" href="bebidas.php"><i class="bi bi-cup-straw me-1"></i> Bebidas
          </li>

          <li class="nav-item">
            <a class="nav-link" href="reviews.php"><i class="bi bi-star me-1"></i> Reviews
          </li>

          <li class="nav-item">
            <a class="nav-link" href="sobremesa.php">Sobremesas</a>
          </li>

        </ul>

      </div>
    </div>
  </div>
</nav>

<div style="height:80px;"></div>
