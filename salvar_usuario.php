<?php
session_start();
require_once 'funcoes.php';

// Verifica permissão de admin
if (!isset($_SESSION['usuario_logado']) || $_SESSION['perfil_usuario'] !== 'admin') {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastrar_usuario.php');
    exit();
}

$login = trim($_POST['novo_login'] ?? '');
$senha = trim($_POST['nova_senha'] ?? '');
$perfil = $_POST['perfil'] ?? 'usuario';

if (empty($login) || empty($senha)) {
    header('Location: cadastrar_usuario.php?erro=campos_vazios');
    exit();
}

// Carrega usuários e verifica se já existe
$usuarios = getUsuarios();

foreach ($usuarios as $user) {
    if ($user['login'] === $login) {
        header('Location: cadastrar_usuario.php?erro=usuario_existe');
        exit();
    }
}

// Adiciona novo usuário
$usuarios[] = [
    'login' => $login,
    'senha' => $senha, // Em produção, usar password_hash()
    'perfil' => $perfil
];

salvarUsuarios($usuarios);

header('Location: cadastrar_usuario.php?sucesso=1');
exit();
?>