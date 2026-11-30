# Agenda de Tarefas

Sistema web de gerenciamento de tarefas desenvolvido em **PHP 8+**, **MySQL**, HTML, CSS e JavaScript, utilizando arquitetura **MVC** e padrões de projeto.

O projeto foi desenvolvido para fins acadêmicos e demonstra cadastro, autenticação e CRUD completo de tarefas por usuário.

## Identidade visual

Interface escura e minimalista, com fundo preto/grafite, dois tons de dourado, cantos arredondados e layout responsivo.

## Funcionalidades

- Cadastro de usuários.
- Login e logout com sessões PHP.
- Senhas armazenadas com `password_hash()` usando `PASSWORD_BCRYPT`.
- Verificação de senha com `password_verify()`.
- Dashboard com totais, tarefas pendentes e concluídas.
- Criar, listar, editar, concluir/reabrir e excluir tarefas.
- Isolamento das tarefas por usuário autenticado.
- Consultas preparadas com PDO.
- Proteção CSRF nos formulários.
- Escape de conteúdo apresentado em HTML.

## Tecnologias

- PHP 8.1 ou superior (recomendado).
- MySQL 5.7+ ou MariaDB compatível.
- Apache com `mod_rewrite` habilitado.
- HTML5, CSS3 e JavaScript.
- PDO para acesso ao banco de dados.

## Arquitetura MVC

- **Model:** `app/Models/` contém as regras de acesso e manipulação dos dados (`User.php` e `Task.php`).
- **View:** `app/Views/` contém as telas apresentadas ao usuário.
- **Controller:** `app/Controllers/` recebe as requisições, valida dados e coordena Models e Views.
- **Front Controller:** `public/index.php` é a única entrada pública da aplicação e registra as rotas.

## Design Patterns aplicados

### 1. Singleton — `app/Core/Database.php`

A classe `Database` possui construtor privado e método estático `getInstance()`. Assim, uma única instância da conexão PDO é reutilizada durante a requisição.

### 2. Factory — `app/Core/ModelFactory.php`

A classe `ModelFactory` centraliza a criação dos Models. Os Controllers solicitam um Model pelo identificador (`user` ou `task`) sem precisar instanciar diretamente as classes concretas.

> Observação acadêmica: o projeto utiliza uma Factory simples para demonstrar o princípio de criação centralizada de objetos.

## Como executar com XAMPP

1. Instale e abra o XAMPP.
2. Inicie os serviços **Apache** e **MySQL**.
3. Copie a pasta `TaskManager` para `C:\xampp\htdocs\`.
4. Abra `http://localhost/phpmyadmin`.
5. Acesse a opção **Importar** e selecione `database/taskmanager.sql`.
   - Alternativamente, execute o conteúdo do arquivo na aba SQL.
6. Confira as credenciais em `config/config.php`. No XAMPP padrão, normalmente o usuário é `root` e a senha fica vazia.
7. Acesse `http://localhost/TaskManager/public/`.
8. Crie sua conta na tela de cadastro e comece a usar.

### Requisitos do Apache

O arquivo `public/.htaccess` utiliza `mod_rewrite` para as URLs amigáveis. No XAMPP, verifique se `mod_rewrite` está habilitado e se `AllowOverride All` está permitido para `htdocs`. Se alterar essa configuração, reinicie o Apache.

## Estrutura de pastas

```text
TaskManager/
├── app/
│   ├── Controllers/
│   ├── Core/
│   ├── Models/
│   └── Views/
├── config/
├── database/
├── docs/
│   └── screenshots/
├── public/
│   ├── css/
│   ├── js/
│   └── index.php
├── .gitignore
├── LICENSE
└── README.md
```

## Banco de dados

O script `database/taskmanager.sql` cria o banco `taskmanager` e as tabelas:

- `users`: dados básicos dos usuários e hash da senha.
- `tasks`: tarefas relacionadas ao usuário por chave estrangeira.

As tarefas possuem `user_id`, e as operações de leitura, edição e exclusão sempre filtram pelo ID do usuário autenticado.

## Publicar no GitHub

1. Crie um repositório público chamado `TaskManager` no GitHub.
2. Extraia o ZIP e abra a pasta do projeto no VS Code.
3. Abra o terminal nessa pasta e execute:

```bash
git init
git add .
git commit -m "Projeto inicial TaskManager"
git branch -M main
git remote add origin https://github.com/SEU-USUARIO/TaskManager.git
git push -u origin main
```

Substitua `SEU-USUARIO` pelo seu nome de usuário do GitHub.

Se preferir, também é possível usar o GitHub Desktop: adicione a pasta local como repositório e clique em **Publish repository**.

## Prints para a atividade

Salve as capturas de tela reais do sistema em `docs/screenshots/`:

- `01-login.png` — tela de login ou cadastro.
- `02-dashboard.png` — dashboard com a lista de tarefas.
- `03-nova-tarefa.png` — formulário de adição de tarefa.
- `04-tarefa.png` — formulário com a tarefa adicionada.

Tire os prints depois de executar o projeto no navegador. Não há imagens fictícias no lugar das telas reais.

## Observações de segurança

- Não publique senhas reais nem credenciais de produção.
- Para um ambiente de produção, configure credenciais por variáveis de ambiente, HTTPS, cookies de sessão seguros, limites de tentativas de login e política de backup.
- O projeto foi preparado como aplicação acadêmica/local. Antes de disponibilizá-lo publicamente na internet, revise e fortaleça a configuração do servidor.

## 📸 Capturas de Tela do Sistema

### Tela de Login
![Tela de Login](docs/screenshots/login.png)

### Painel Principal
![Dashboard](docs/screenshots/dashboard.png)

### Cadastro de Nova Tarefa
![Nova Tarefa](docs/screenshots/nova_tarefa.png)

### Lista de Tarefas
![Tarefas Cadastradas](docs/screenshots/tarefa.png)


## Autor

— Eric Pacheco Fernandes
— RA: 1214944-1.
