<?php
session_start();
require_once 'funcoes.php';

// Recebe os dados do formulário
$usuario_login = $_POST['usuario'] ?? '';
$senha_login = $_POST['senha'] ?? '';

// Tenta autenticar usando a função criada
$usuario_autenticado = autenticarUsuario($usuario_login, $senha_login);

if ($usuario_autenticado) {
    // Login correto - cria sessão
    $_SESSION['usuario_logado'] = $usuario_autenticado['login'];
    $_SESSION['perfil_usuario'] = $usuario_autenticado['perfil']; // Salva se é admin ou usuario
    $_SESSION['hora_login'] = date('H:i:s');
    
    // Não precisamos mais inicializar produtos na sessão, pois agora lemos do arquivo
    
    // Redireciona para área restrita
    header('Location: area_restrita.php');
    exit();
} else {
    // Login incorreto - redireciona com mensagem de erro
    header('Location: login.php?erro=1');
    exit();
}
?>