<?php
session_start();

// Controle de acesso
if (!isset($_SESSION['usuario_logado'])) {
    header('Location: login.php?acesso_negado=1');
    exit();
}

// Apenas admin
if ($_SESSION['perfil_usuario'] !== 'admin') {
    header('Location: area_restrita.php?erro=acesso_negado');
    exit();
}

$mensagem = '';
if (isset($_GET['sucesso'])) {
    $mensagem = '<div class="mensagem sucesso">✅ Usuário cadastrado com sucesso!</div>';
} elseif (isset($_GET['erro'])) {
    $mensagem = '<div class="mensagem erro">❌ Erro ao cadastrar. Verifique se o usuário já existe.</div>';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Usuário - Sistema PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="area-restrita">
            <header class="header">
                <div>
                    <h1>👤 Cadastrar Novo Usuário</h1>
                    <p class="info-usuario">Admin: <strong><?php echo htmlspecialchars($_SESSION['usuario_logado']); ?></strong></p>
                </div>
                <div class="header-buttons">
                    <a href="area_restrita.php" class="btn-voltar">← Voltar</a>
                </div>
            </header>

            <?php echo $mensagem; ?>

            <div class="form-cadastro">
                <h2>Dados do Usuário</h2>
                <form action="salvar_usuario.php" method="POST">
                    <div class="form-group">
                        <label for="novo_login">Login (Usuário): *</label>
                        <input type="text" id="novo_login" name="novo_login" required placeholder="Ex: novo_funcionario">
                    </div>

                    <div class="form-group">
                        <label for="nova_senha">Senha: *</label>
                        <input type="password" id="nova_senha" name="nova_senha" required placeholder="Digite a senha">
                    </div>

                    <div class="form-group">
                        <label for="perfil">Perfil de Acesso: *</label>
                        <select id="perfil" name="perfil" required>
                            <option value="usuario">Usuário Comum (Apenas Leitura)</option>
                            <option value="admin">Administrador (Acesso Total)</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-salvar">Salvar Usuário</button>
                        <a href="area_restrita.php" class="btn-cancelar">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>