<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/header.php';
require_once __DIR__ . '/database.php';


if (!class_exists('Database') && class_exists('App\\Config\\Database')) {
    class_alias('App\\Config\\Database', 'Database');
}

$erro = null;
$sucesso = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginInput = trim(filter_input(INPUT_POST, 'login', FILTER_SANITIZE_SPECIAL_CHARS) ?? '');
    $senhaInput = trim($_POST['senha'] ?? '');

    if (!empty($loginInput) && !empty($senhaInput)) {
        try {
            $db = null;

            if (method_exists(Database::class, 'getConnection')) {
                $db = Database::getConnection();
            } elseif (method_exists(Database::class, 'connect')) {
                $db = Database::connect();
            } else {
                $dbInstance = new Database();
                if (method_exists($dbInstance, 'getConnection')) {
                    $db = $dbInstance->getConnection();
                } elseif (method_exists($dbInstance, 'connect')) {
                    $db = $dbInstance->connect();
                }
            }

            if (!$db) {
                throw new Exception('Não foi possível estabelecer conexão com a base de dados.');
            }

            $sql = "SELECT id_usuario, nome, senha, perfil FROM usuario WHERE login = :login AND status_usuario = 'Ativo' LIMIT 1";
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':login', $loginInput, PDO::PARAM_STR);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_OBJ);

            if ($user) {
            
                if (password_verify($senhaInput, $user->senha) || $senhaInput === $user->senha) {
                    $_SESSION['usuario_logado'] = $user->nome;
                    $_SESSION['usuario_id'] = $user->id_usuario;
                    $_SESSION['usuario_perfil'] = $user->perfil;

                    $sucesso = "Autenticação bem-sucedida! A redirecionar...";
                    echo "<script>setTimeout(function(){ window.location.href = 'index.php'; }, 1500);</script>";
                } else {
                    $erro = "Palavra-passe incorreta.";
                }
            } else {
                $erro = "Utilizador não encontrado ou inativo.";
            }
        } catch (Exception $e) {
            $erro = "Erro no servidor: " . $e->getMessage();
        }
    } else {
        $erro = "Preencha todos os campos obrigatórios.";
    }
}
?>

<link rel="stylesheet" href="assets/style.css">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card shadow border-0 rounded-3 overflow-hidden">
                <div class="card-header bg-danger text-white text-center py-4">
                    <h3 class="fw-bold mb-0"><i class="bi bi-person-lock"></i> Expresso 404</h3>
                    <p class="text-white-50 small mb-0 mt-1">Área restrita do food-truck</p>
                </div>
                <div class="card-body p-4">

                    <?php if ($erro): ?>
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <div><?= htmlspecialchars($erro) ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if ($sucesso): ?>
                        <div class="alert alert-success d-flex align-items-center" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <div><?= htmlspecialchars($sucesso) ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['usuario_logado'])): ?>
                        <div class="text-center py-3">
                            <i class="bi bi-person-check text-success fs-1"></i>
                            <h5 class="mt-3">Sessão Ativa: <strong><?= htmlspecialchars($_SESSION['usuario_logado']) ?></strong></h5>
                            <p class="text-muted small">Perfil: <?= htmlspecialchars($_SESSION['usuario_perfil']) ?></p>
                            <div class="d-grid gap-2 mt-4">
                                <a href="index.php" class="btn btn-outline-danger">Ir para o início</a>
                                <a href="logout.php" class="btn btn-danger">Terminar sessão (Logout)</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <form action="auth.php" method="POST">
                            <div class="mb-3">
                                <label for="login" class="form-label fw-bold">Utilizador (Login)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent"><i class="bi bi-person"></i></span>
                                    <input type="text" name="login" id="login" class="form-control" placeholder="Introduza o seu login" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="senha" class="form-label fw-bold">Palavra-passe</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="senha" id="senha" class="form-control" placeholder="Introduza a sua senha" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-danger w-100 py-2.5 fw-bold shadow-sm">
                                <i class="bi bi-box-arrow-in-right"></i> Entrar
                            </button>
                        </form>
                    <?php endif; ?>

                </div>
            </div>

            <div class="text-center mt-3">
                <a href="index.php" class="text-muted small text-decoration-none"><i class="bi bi-arrow-left"></i> Voltar à página inicial</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>