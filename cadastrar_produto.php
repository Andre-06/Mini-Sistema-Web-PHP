<?php
session_start();

// Controle de acesso
if (!isset($_SESSION['usuario_logado'])) {
    header('Location: login.php?acesso_negado=1');
    exit();
}

// Verifica permissão via perfil salvo na sessão
if ($_SESSION['perfil_usuario'] !== 'admin') {
    header('Location: area_restrita.php?erro=acesso_negado');
    exit();
}

// Mensagem de sucesso ou erro
$mensagem = '';
if (isset($_GET['sucesso'])) {
    $mensagem = '<div class="mensagem sucesso">✅ Produto cadastrado com sucesso!</div>';
} elseif (isset($_GET['erro'])) {
    $mensagem = '<div class="mensagem erro">❌ Erro ao cadastrar produto. Verifique os campos.</div>';
}

$categorias_disponiveis = ['Eletrônicos', 'Periféricos', 'Áudio', 'Móveis', 'Livros', 'Outros'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto - Sistema PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="area-restrita">
            <header class="header">
                <div>
                    <h1>➕ Cadastrar Produto</h1>
                    <p class="info-usuario">
                        👤 Usuário: <strong><?php echo htmlspecialchars($_SESSION['usuario_logado']); ?></strong> 
                        | Login às: <?php echo $_SESSION['hora_login']; ?>
                    </p>
                </div>
                <div class="header-buttons">
                    <a href="area_restrita.php" class="btn-voltar">← Voltar</a>
                    <a href="logout.php" class="btn-logout">Sair</a>
                </div>
            </header>
            
            <?php echo $mensagem; ?>
            
            <div class="form-cadastro">
                <h2>📝 Dados do Produto</h2>
                <form action="salvar_produto.php" method="POST">
                    <div class="form-group">
                        <label for="nome">Nome do Produto: *</label>
                        <input type="text" id="nome" name="nome" placeholder="Ex: Mouse Gamer RGB" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="categoria">Categoria: *</label>
                        <select id="categoria" name="categoria" required>
                            <option value="">Selecione uma categoria</option>
                            <?php foreach ($categorias_disponiveis as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>">
                                    <?php echo htmlspecialchars($cat); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn-salvar">💾 Salvar Produto</button>
                        <a href="area_restrita.php" class="btn-cancelar">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>