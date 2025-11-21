<?php
session_start();
require_once 'funcoes.php';

// Controle de acesso
if (!isset($_SESSION['usuario_logado'])) {
    header('Location: login.php?acesso_negado=1');
    exit();
}

// Verifica permissão admin
if ($_SESSION['perfil_usuario'] !== 'admin') {
    header('Location: area_restrita.php?erro=acesso_negado');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastrar_produto.php');
    exit();
}

$nome = trim($_POST['nome'] ?? '');
$categoria = trim($_POST['categoria'] ?? '');

if (empty($nome) || empty($categoria)) {
    header('Location: cadastrar_produto.php?erro=1');
    exit();
}

// Carrega produtos existentes
$produtos = getProdutos();

// Gera novo ID
$maior_id = 0;
foreach ($produtos as $produto) {
    if ($produto['id'] > $maior_id) {
        $maior_id = $produto['id'];
    }
}
$novo_id = $maior_id + 1;

// Adiciona e salva no arquivo
$novo_produto = [
    'id' => $novo_id,
    'nome' => $nome,
    'categoria' => $categoria
];

$produtos[] = $novo_produto;
salvarProdutos($produtos);

header('Location: cadastrar_produto.php?sucesso=1');
exit();
?>