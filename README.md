# CRUD de Usuários - Atividade Prática Individual

Sistema web completo para gerenciamento de usuários (Create, Read, Update, Delete) desenvolvido com arquitetura MVC utilizando Laravel, Bootstrap e SQLite.

---

## 🔗 Link do Repositório Git

* **Repositório:** https://github.com/JoaoMenezesc/laravel-users-registry

---

## 🛠️ Tecnologias Utilizadas

* **Back-end:** PHP 8.2+, Laravel Framework
* **Front-end:** Blade Templates, Bootstrap 5, Bootstrap Icons
* **Banco de Dados:** SQLite (com suporte a SQL padrão)
* **Gerenciador de Dependências:** Composer
* **Controle de Versão:** Git & GitHub

---

## 📂 Estrutura da Aplicação

* **app/Http/Controllers/UserController.php** — Lógica do CRUD, validações e regras de negócio
* **app/Models/User.php** — Modelo e mapeamento dos atributos da tabela
* **database/migrations/0001_01_01_000000_create_users_table.php** — Estrutura da tabela de usuários
* **database/database.sqlite** — Arquivo do banco de dados local
* **resources/views/layout.blade.php** — Layout base responsivo com Bootstrap
* **resources/views/users/index.blade.php** — Listagem de usuários com busca e ações
* **resources/views/users/create.blade.php** — Formulário de cadastro de usuário
* **resources/views/users/edit.blade.php** — Formulário de edição de dados
* **resources/views/users/show.blade.php** — Visualização detalhada do usuário
* **routes/web.php** — Definição das rotas da aplicação
* **script_banco.sql** — Script DDL SQL puro para criação da tabela

---

## 🚀 Como Executar o Projeto

### Pré-requisitos
* PHP (com as extensões pdo_sqlite, sqlite3, curl, mbstring, fileinfo, zip habilitadas no php.ini)
* Composer instalado globalmente

### Passo a Passo

1. **Clonar o repositório:**
   git clone https://github.com/JoaoMenezesc/laravel-users-registry.git
   cd laravel-users-registry

2. **Instalar as dependências:**
   composer install

3. **Configurar as variáveis de ambiente:**
   copy .env.example .env
   php artisan key:generate

4. **Executar as migrações do banco de dados:**
   php artisan migrate

5. **Iniciar o servidor local:**
   php artisan serve

6. **Acessar a aplicação:**
   Abra no navegador: http://127.0.0.1:8000

---

## 🗄️ Modelo de Dados (Campos Implementados)

* **id:** Chave primária autoincrementável
* **nome:** Nome completo do usuário (NOT NULL)
* **email:** Endereço de e-mail (NOT NULL, UNIQUE)
* **cpf:** Cadastro de Pessoa Física (NOT NULL, UNIQUE)
* **telefone:** Telefone/celular de contato (NOT NULL)
* **data_nascimento:** Data de nascimento (NOT NULL)
* **created_at / updated_at:** Data e hora de cadastro e atualização
