<?php
session_start();
require_once __DIR__ . '/../config/conexao.php';

global $conexao;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['login'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($email === '' || $senha === '') {
        header('Location: ../index.php?erro=campos_vazios');
        exit;
    }

    $sql = "SELECT id, nome, email, senha, tipo_usuario FROM usuarios WHERE email = ? LIMIT 1";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

        if (password_verify($senha, $usuario['senha'])) {
            session_regenerate_id(true);

            $_SESSION['usuario_id']    = $usuario['id'];
            $_SESSION['usuario_nome']  = $usuario['nome'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['tipo_usuario']  = $usuario['tipo_usuario'];

            if ($usuario['tipo_usuario'] === 'admin') {
                header('Location: ../ADMIN/dashboard.php');
            } else {
                header('Location: ../ATENDENTE/dashboard.php');
            }
            exit;
        } else {
            header('Location: ../index.php?erro=senha_invalida');
            exit;
        }
    } else {
        header('Location: ../index.php?erro=usuario_nao_encontrado');
        exit;
    }

    $stmt->close();
    $conexao->close();
} else {
    header('Location: ../index.php');
    exit;
}