<?php
session_start();
require_once 'funcoes.php';

// Controle de acesso - verifica se usuário está logado
if (!isset($_SESSION['usuario_logado'])) {
    header('Location: login.php?acesso_negado=1');
    exit();
}

// Carrega produtos do arquivo JSON (Persistência)
$itens = getProdutos();

// Filtro de pesquisa (método GET)
$filtro = $_GET['filtro'] ?? '';
$categoria_filtro = $_GET['categoria'] ?? '';

// Aplica o filtro
if (!empty($filtro) || !empty($categoria_filtro)) {
    $itens = array_filter($itens, function($item) use ($filtro, $categoria_filtro) {
        $match_nome = empty($filtro) || stripos($item['nome'], $filtro) !== false;
        $match_categoria = empty($categoria_filtro) || $item['categoria'] === $categoria_filtro;
        return $match_nome && $match_categoria;
    });
}

// Obtém categorias únicas para o filtro
$todas_categorias = array_unique(array_column(getProdutos(), 'categoria'));
sort($todas_categorias);

// Verifica se é admin
$is_admin = ($_SESSION['perfil_usuario'] === 'admin');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área Restrita - Sistema PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="area-restrita">
            <header class="header">
                <div>
                    <h1>Área Restrita</h1>
                    <p class="info-usuario">
                        👤 Usuário: <strong><?php echo htmlspecialchars($_SESSION['usuario_logado']); ?></strong> 
                        <?php if ($is_admin): ?>
                            <span class="badge-admin">ADMIN</span>
                        <?php endif; ?>
                        | Login às: <?php echo $_SESSION['hora_login']; ?>
                    </p>
                </div>
                <div class="header-buttons">
                    <?php if ($is_admin): ?>
                        <a href="cadastrar_produto.php" class="btn-cadastrar">➕ Produto</a>
                        <a href="cadastrar_usuario.php" class="btn-novo-usuario">👤 Usuário</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn-logout">Sair</a>
                </div>
            </header>
            
            <div class="filtro-box">
                <h2>🔍 Filtrar Produtos</h2>
                <form method="GET" action="area_restrita.php">
                    <div class="filtro-row">
                        <div class="form-group">
                            <label for="filtro">Buscar por nome:</label>
                            <input type="text" 
                                   id="filtro" 
                                   name="filtro" 
                                   placeholder="Digite o nome do produto..."
                                   value="<?php echo htmlspecialchars($filtro); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="categoria">Categoria:</label>
                            <select id="categoria" name="categoria">
                                <option value="">Todas as categorias</option>
                                <?php foreach ($todas_categorias as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat); ?>" 
                                            <?php echo $categoria_filtro === $cat ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn-filtrar">Filtrar</button>
                            <a href="area_restrita.php" class="btn-limpar">Limpar</a>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="tabela-box">
                <h2>📋 Listagem de Produtos</h2>
                
                <?php if (count($itens) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Categoria</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($itens as $item): ?>
                                <tr>
                                    <td><?php echo $item['id']; ?></td>
                                    <td><?php echo htmlspecialchars($item['nome']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower(str_replace(' ', '-', $item['categoria'])); ?>">
                                            <?php echo htmlspecialchars($item['categoria']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p class="total-registros">
                        Total de registros: <strong><?php echo count($itens); ?></strong>
                    </p>
                <?php else: ?>
                    <div class="mensagem info">
                        Nenhum produto encontrado com os filtros aplicados.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>