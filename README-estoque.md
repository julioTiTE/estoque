# 📦 Sistema de Estoque

Sistema web para controle de estoque com gerenciamento de produtos, categorias, fornecedores e usuários — desenvolvido em PHP puro com painel administrativo completo.

![PHP](https://img.shields.io/badge/PHP-7%2B-777BB4?style=flat-square&logo=php)
![MySQL](https://img.shields.io/badge/Banco-MySQL-4479A1?style=flat-square&logo=mysql)
![HTML](https://img.shields.io/badge/Frontend-HTML%2FCSS-E34F26?style=flat-square&logo=html5)

---

## 📋 Sobre o Projeto

Aplicação web desenvolvida em PHP para controle completo de estoque. Permite o gerenciamento de produtos, categorias e fornecedores, com controle de acesso por usuário e geração de relatórios e gráficos de estoque.

---

## ✨ Funcionalidades

- **Gestão de Produtos** — cadastro, edição, exclusão e listagem de produtos com estoque
- **Categorias** — organização de produtos por categoria
- **Fornecedores** — cadastro e gerenciamento de fornecedores com contatos
- **Controle de Usuários** — cadastro externo com aprovação de acesso
- **Relatórios** — listagem e exportação de produtos por filtros
- **Gráficos** — visualização do estoque em formato gráfico
- **Painel Principal** — visão geral do estoque via `principal.php`

---

## 🛠️ Tecnologias

| Camada | Tecnologia |
|--------|-----------|
| Backend | PHP 7+ |
| Banco de Dados | MySQL |
| Frontend | HTML, CSS, JavaScript |
| Servidor | Apache / XAMPP |

---

## 🚀 Como Rodar Localmente

### Pré-requisitos
- XAMPP (ou Apache + PHP + MySQL)
- MySQL 5.7+

### Passos

```bash
# Clone o repositório
git clone https://github.com/julioTiTE/estoque.git

# Mova para a pasta do servidor
# No XAMPP: C:/xampp/htdocs/estoque

# Importe o banco de dados
# Acesse o phpMyAdmin e importe o arquivo .sql da pasta /bd (se disponível)
```

### Configure a conexão

Edite o arquivo `conexao.php`:

```php
<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "estoque";

$conn = mysqli_connect($host, $usuario, $senha, $banco);
?>
```

Acesse `http://localhost/estoque`

---

## 📁 Estrutura do Projeto

```
estoque/
├── conexao.php                  # Configuração do banco de dados
├── index.php                    # Página inicial / login
├── principal.php                # Painel principal
├── menu.php                     # Menu de navegação
├── lista_produtos.php           # Listagem de produtos
├── inserir_produtos.php         # Cadastro de produtos
├── editar_produtos.php          # Edição de produtos
├── excluir_produtos.php         # Exclusão de produtos
├── lista_categorias.php         # Listagem de categorias
├── inserir_categorias.php       # Cadastro de categorias
├── lista_fornecedores.php       # Listagem de fornecedores
├── inserir_fornecedores.php     # Cadastro de fornecedores
├── interna_fornecedores.php     # Detalhes do fornecedor
├── grafico.php                  # Gráficos de estoque
├── rel_produtos.php             # Relatório de produtos
├── cadastro_usuario_externo.php # Cadastro de usuário
└── images/                      # Imagens do sistema
```

---

## 👨‍💻 Autor

**Julio** — Desenvolvedor Full Stack  
[![GitHub](https://img.shields.io/badge/GitHub-julioTiTE-181717?style=flat-square&logo=github)](https://github.com/julioTiTE)
