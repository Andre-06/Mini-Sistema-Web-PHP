<?php
session_start();

// Se já está logado, redireciona para área restrita
if (isset($_SESSION['usuario_logado'])) {
    header('Location: area_restrita.php');
    exit();
}

// Mensagem de erro ou sucesso
$mensagem = '';
if (isset($_GET['erro'])) {
    $mensagem = '<div class="mensagem erro">Usuário ou senha incorretos!</div>';
} elseif (isset($_GET['acesso_negado'])) {
    $mensagem = '<div class="mensagem erro">Acesso negado. Faça login primeiro.</div>';
} elseif (isset($_GET['logout'])) {
    $mensagem = '<div class="mensagem sucesso">Logout realizado com sucesso!</div>';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Login - PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h1>Sistema de Login</h1>
            <p class="subtitulo">Mini Sistema Web - PHP</p>
            
            <?php echo $mensagem; ?>
            
            <form action="valida_login.php" method="POST">
                <div class="form-group">
                    <label for="usuario">Usuário:</label>
                    <input type="text" id="usuario" name="usuario" required autofocus>
                </div>
                
                <div class="form-group">
                    <label for="senha">Senha:</label>
                    <input type="password" id="senha" name="senha" required>
                </div>
                
                <button type="submit" class="btn-login">Entrar</button>
            </form>
            
            <div class="info-teste">
                <p><strong>Usuários de Teste:</strong></p>
                <p>👤 admin / senha: admin123</p>
                <p>👤 user1 / senha: user123</p>
            </div>
        </div>
    </div>
</body>
</html>
