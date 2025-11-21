<?php
session_start();

// Destrói todas as variáveis de sessão
$_SESSION = [];

// Destrói a sessão
session_destroy();

// Redireciona para a página de login com mensagem de sucesso
header('Location: login.php?logout=1');
exit();
?>
