# Mini Sistema Web PHP

## 📋 Descrição do Projeto

Sistema web desenvolvido em PHP puro que implementa autenticação de usuários, controle de acesso por sessões, listagem de dados com filtro dinâmico, sistema de logout e **persistência de dados em arquivos JSON**. O projeto foi desenvolvido como atividade de encerramento do semestre para revisar conceitos essenciais de PHP.

## 👥 Informações da Dupla

**Desenvolvedores:** André Araújo Silva e Laura Daguer del Santo  
**Data de Desenvolvimento:** Novembro de 2024  
**Disciplina:** Desenvolvimento Web II

## 🚀 Funcionalidades Implementadas

### 1. Sistema de Login (login.php)
- Tela de autenticação com formulário
- Validação de usuário e senha
- Mensagens de erro e sucesso
- Interface responsiva e moderna
- Redirecionamento automático se já estiver logado

### 2. Validação de Login (valida_login.php)
- Processamento do formulário via método POST
- Integração com `funcoes.php`: Validação contra dados salvos em arquivo JSON (`dados_usuarios.json`)
- Criação de sessão com definição de perfil (admin/usuario)
- Redirecionamento apropriado após login

### 3. Área Restrita (area_restrita.php)
- Controle de acesso via sessão PHP
- Leitura dinâmica de produtos do arquivo JSON
- Listagem de produtos em tabela HTML
- Filtro de Pesquisa com método GET:
  - Busca por nome do produto
  - Filtro por categoria
  - Combinação de filtros
  - Contador de resultados
- Interface moderna com badges coloridos por categoria
- Badge ADMIN exibido para usuários administradores
- Botões de Administração:
  - "Cadastrar Produto" (Apenas Admin)
  - "Cadastrar Usuário" (Apenas Admin)

### 4. Cadastro de Produtos (cadastrar_produto.php) - APENAS ADMIN
- Acesso restrito exclusivamente para usuários admin
- Formulário de cadastro de novos produtos
- Validação de campos obrigatórios (nome e categoria)
- Geração automática de ID sequencial
- Persistência: Os dados são salvos definitivamente no arquivo `dados_produtos.json`

### 5. Cadastro de Usuários (cadastrar_usuario.php) - APENAS ADMIN
- Nova Funcionalidade: Permite ao administrador criar novos acessos
- Definição de login, senha e perfil de acesso (Admin ou Usuário Comum)
- Validação para impedir usuários duplicados
- Salvamento persistente em `dados_usuarios.json`

### 6. Processamento de Dados (funcoes.php)
- Centraliza a lógica de leitura e escrita nos arquivos JSON
- Garante que os dados não sejam perdidos ao reiniciar o servidor
- Criação automática dos arquivos de dados se não existirem

### 7. Sistema de Logout (logout.php)
- Destruição da sessão
- Limpeza de variáveis de sessão
- Redirecionamento para login com mensagem de confirmação

## 🔐 Usuários de Teste

O sistema cria automaticamente estes usuários na primeira execução:

| Usuário    | Senha     | Descrição          | Permissões Especiais |
|------------|-----------|-------------------|---------------------|
| admin      | admin123  | Administrador     | ✅ Pode cadastrar produtos e usuários |
| user1      | user123   | Usuário           | ❌ Apenas visualizar |
| joao       | joao123   | Usuário           | ❌ Apenas visualizar |

**Importante:** Apenas o usuário **admin** tem permissão para cadastrar novos produtos e usuários!

## 📁 Estrutura de Arquivos

```
projeto/
│
├── funcoes.php            # Centraliza leitura/escrita de JSON
├── dados_produtos.json    # Base de dados de produtos
├── dados_usuarios.json    # Base de dados de usuários
├── index.php              # Redirecionamento para login
├── login.php              # Tela de autenticação
├── valida_login.php       # Processamento do login
├── area_restrita.php      # Área protegida com listagem e filtro
├── cadastrar_produto.php  # Formulário de produto (apenas admin)
├── salvar_produto.php     # Salva produto no JSON
├── cadastrar_usuario.php  # Formulário de usuário (apenas admin)
├── salvar_usuario.php     # Salva usuário no JSON
├── logout.php             # Encerramento de sessão
├── style.css              # Estilos CSS
└── README.md              # Este arquivo
```

## 🛠️ Tecnologias Utilizadas

- **PHP 8.2** - Linguagem de programação server-side
- **HTML5** - Estruturação das páginas
- **CSS3** - Estilização e layout responsivo
- **Sessões PHP** - Controle de autenticação
- **JSON** - Armazenamento e persistência de dados
- **Método GET** - Filtro de pesquisa
- **Método POST** - Envio de formulários

## 📊 Dados de Exemplo

O sistema inicia com 10 produtos pré-cadastrados em 3 categorias salvas no JSON.
O usuário **admin** pode cadastrar novos produtos e **novos usuários** para utilizar o sistema.

## 🎨 Características do Design

- Design moderno com gradiente roxo/azul
- Interface responsiva (adaptável a mobile)
- Feedback visual com mensagens coloridas
- Badges coloridos por categoria
- Efeitos hover em botões e linhas da tabela
- Layout centralizado e organizado

## 🔍 Como Usar o Filtro

1. Acesse a área restrita após fazer login
2. Use o campo **"Buscar por nome"** para filtrar produtos pelo nome
3. Use o select **"Categoria"** para filtrar por categoria específica
4. Clique em **"Filtrar"** para aplicar os filtros
5. Clique em **"Limpar"** para remover todos os filtros

## ➕ Como Cadastrar (Apenas Admin)

### Produtos
1. Clique no botão verde **"➕ Produto"**
2. Preencha nome e categoria
3. O produto será salvo permanentemente no sistema

### Usuários
1. Clique no botão azul **"👤 Usuário"**
2. Defina login, senha e escolha o perfil (Admin ou Usuário)
3. O novo usuário poderá fazer login imediatamente

## ✅ Critérios de Avaliação Atendidos

- ✅ **Login funcionando (2 pts)** - Sistema de autenticação completo
- ✅ **Sessões e bloqueio de acesso (2 pts)** - Controle de acesso implementado
- ✅ **Listagem exibida corretamente (2 pts)** - Leitura de dados do arquivo JSON
- ✅ **Filtro funcionando (2 pts)** - Filtro por nome e categoria via GET
- ✅ **Persistência de Dados** - Uso de arquivos para salvar registros
- ✅ **Organização e mensagens (2 pts)** - Código organizado e mensagens adequadas

## 🚀 Como Executar

### Opção 1: Servidor PHP Embutido
``bash
php -S localhost:8000
``

### Opção 2: Servidor Web (Apache/Nginx)
Coloque os arquivos na pasta do servidor web e certifique-se de que o PHP tem permissão de escrita na pasta para criar os arquivos `.json`.

## 🔒 Segurança Implementada

- ✅ Controle de sessão em todas as páginas restritas
- ✅ Redirecionamento automático para login em caso de acesso não autorizado
- ✅ Sanitização de dados com `htmlspecialchars()`
- ✅ Proteção contra XSS básica
- ✅ **Controle de permissões (RBAC)** - Apenas admin pode cadastrar
- ✅ **Validação de Dados** - Verificação de duplicidade de usuários

## 📝 Observações Técnicas

- O sistema utiliza **arquivos JSON** para armazenar usuários e produtos (substituindo o armazenamento volátil em sessão/array).
- **Persistência:** Os dados permanecem salvos mesmo após logout ou reinício do servidor.
- Os arquivos JSON são gerados automaticamente pela função `funcoes.php` se não existirem.
- O filtro utiliza método GET conforme solicitado.

## 🎓 Conceitos de PHP Aplicados

1. **Manipulação de Arquivos** - `file_get_contents()`, `file_put_contents()`, `json_encode()`, `json_decode()`
2. **Sessões** - `session_start()`, `$_SESSION`, `session_destroy()`
3. **Redirecionamento** - `header('Location: ...')`
4. **Superglobais** - `$_GET`, `$_POST`, `$_SESSION`
5. **Estruturas de controle** - `if/else`, `foreach`
6. **Segurança** - Sanitização de dados, controle de acesso
