<?php
// Definição dos arquivos de dados
define('ARQUIVO_PRODUTOS', 'dados_produtos.json');
define('ARQUIVO_USUARIOS', 'dados_usuarios.json');

/**
 * Busca todos os produtos. Se o arquivo não existir, cria com dados padrão.
 */
function getProdutos() {
    if (!file_exists(ARQUIVO_PRODUTOS)) {
        $produtos_padrao = [
            ['id' => 1, 'nome' => 'Notebook Dell', 'categoria' => 'Eletrônicos'],
            ['id' => 2, 'nome' => 'Mouse Logitech', 'categoria' => 'Periféricos'],
            ['id' => 3, 'nome' => 'Teclado Mecânico', 'categoria' => 'Periféricos'],
            ['id' => 4, 'nome' => 'Monitor LG 24"', 'categoria' => 'Eletrônicos'],
            ['id' => 5, 'nome' => 'Webcam HD', 'categoria' => 'Periféricos'],
            ['id' => 6, 'nome' => 'Headset Gamer', 'categoria' => 'Áudio'],
            ['id' => 7, 'nome' => 'Caixa de Som JBL', 'categoria' => 'Áudio'],
            ['id' => 8, 'nome' => 'Smartphone Samsung', 'categoria' => 'Eletrônicos'],
            ['id' => 9, 'nome' => 'Tablet iPad', 'categoria' => 'Eletrônicos'],
            ['id' => 10, 'nome' => 'Microfone USB', 'categoria' => 'Áudio']
        ];
        salvarProdutos($produtos_padrao);
        return $produtos_padrao;
    }

    $conteudo = file_get_contents(ARQUIVO_PRODUTOS);
    return json_decode($conteudo, true) ?? [];
}

/**
 * Salva o array de produtos no arquivo JSON
 */
function salvarProdutos($produtos) {
    file_put_contents(ARQUIVO_PRODUTOS, json_encode($produtos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

/**
 * Busca todos os usuários. Se o arquivo não existir, cria com dados padrão.
 */
function getUsuarios() {
    if (!file_exists(ARQUIVO_USUARIOS)) {
        $usuarios_padrao = [
            ['login' => 'admin', 'senha' => 'admin123', 'perfil' => 'admin'],
            ['login' => 'user1', 'senha' => 'user123', 'perfil' => 'usuario'],
            ['login' => 'joao', 'senha' => 'joao123', 'perfil' => 'usuario']
        ];
        salvarUsuarios($usuarios_padrao);
        return $usuarios_padrao;
    }

    $conteudo = file_get_contents(ARQUIVO_USUARIOS);
    return json_decode($conteudo, true) ?? [];
}

/**
 * Salva o array de usuários no arquivo JSON
 */
function salvarUsuarios($usuarios) {
    file_put_contents(ARQUIVO_USUARIOS, json_encode($usuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

/**
 * Verifica login e senha e retorna os dados do usuário ou false
 */
function autenticarUsuario($login, $senha) {
    $usuarios = getUsuarios();
    foreach ($usuarios as $user) {
        if ($user['login'] === $login && $user['senha'] === $senha) {
            return $user;
        }
    }
    return false;
}
?>