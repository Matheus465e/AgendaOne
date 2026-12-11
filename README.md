# AgendaOne

## 1. Sobre o Projeto

O **AgendaOne** é um sistema web de gerenciamento de agendamentos desenvolvido com o objetivo de facilitar a organização e o controle de serviços em pequenos estabelecimentos.

A plataforma permite que o responsável pelo estabelecimento gerencie seus serviços, profissionais, horários de atendimento, clientes, agendamentos e informações financeiras em um único ambiente.

### Principais funcionalidades

- Cadastro e autenticação de usuários.
- Painel administrativo com informações gerais.
- Cadastro, edição e exclusão de serviços.
- Cadastro e gerenciamento de profissionais.
- Configuração dos horários de atendimento dos profissionais.
- Página pública para realização de agendamentos.
- Cadastro e consulta de clientes.
- Gerenciamento de agendamentos.
- Confirmação, conclusão e cancelamento de agendamentos.
- Controle financeiro de pagamentos e despesas.
- Consulta de receitas, despesas e lucro.

## 2. Integrantes

- **Matheus Batista Negreiros**N°36
- **Izabelle Silva Castro dos Anjos** N°20

## 3. Tecnologias Utilizadas

O projeto foi desenvolvido utilizando as seguintes tecnologias:

| Tecnologia | Utilização |
|---|---|
| PHP | Linguagem de programação do sistema |
| Laravel 13 | Framework backend |
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização das interfaces |
| JavaScript | Recursos de interação |
| Blade | Sistema de templates do Laravel |
| Tailwind CSS | Estilização dos componentes |
| SQLite | Banco de dados |
| Composer | Gerenciamento das dependências PHP |
| Node.js e NPM | Gerenciamento das dependências frontend |
| Vite | Compilação dos arquivos frontend |
| Git e GitHub | Versionamento e armazenamento do código |

## 4. Pré-requisitos

Antes de executar o projeto, é necessário ter instalado:

- PHP 8.3 ou superior.
- Composer.
- Node.js.
- NPM.
- Git.
- Um navegador de internet.

Também é necessário que o PHP tenha as extensões utilizadas pelo Laravel e pelo SQLite habilitadas, incluindo PDO e PDO SQLite.

## 5. Como executar o projeto

### 5.1. Clonar o repositório

Abra o terminal e execute:

```bash
git clone https://github.com/Matheus465e/AgendaOne
```

Entre na pasta do projeto:

```bash
cd agendaone
```

### 5.2. Instalar as dependências PHP

Execute:

```bash
composer install
```

### 5.3. Configurar o arquivo de ambiente

Crie uma cópia do arquivo de configuração:

```bash
cp .env.example .env
```

Gere a chave da aplicação:

```bash
php artisan key:generate
```

### 5.4. Configurar o banco de dados

O projeto utiliza SQLite.

Crie o arquivo do banco de dados:

```bash
touch database/database.sqlite
```

No arquivo `.env`, configure:

```env
DB_CONNECTION=sqlite
```

Caso existam outras configurações de banco de dados, confira se não estão substituindo essa configuração.

### 5.5. Executar as migrações

Para criar as tabelas necessárias:

```bash
php artisan migrate
```

### 5.6. Instalar as dependências frontend

Execute:

```bash
npm install
```

Compile os arquivos frontend:

```bash
npm run build
```

### 5.7. Iniciar a aplicação

Execute:

```bash
php artisan serve
```

O sistema estará disponível no endereço:

**http://127.0.0.1:8000**

Acesse esse endereço pelo navegador para utilizar o AgendaOne.

## 6. Estrutura do Projeto

O projeto segue a estrutura padrão do Laravel, organizada em diretórios:

- `app/`: contém os modelos e controladores da aplicação.
- `database/`: contém as migrações e o banco de dados.
- `public/`: arquivos públicos da aplicação.
- `resources/`: páginas Blade, estilos e recursos frontend.
- `routes/`: definição das rotas do sistema.
- `config/`: arquivos de configuração.
- `storage/`: arquivos armazenados pela aplicação.

## 7. Considerações Finais

O desenvolvimento do AgendaOne proporcionou a aplicação prática de conhecimentos relacionados ao desenvolvimento web, organização de bancos de dados, programação backend e frontend.

O projeto busca demonstrar como a tecnologia pode contribuir para melhorar a organização e o gerenciamento de estabelecimentos que trabalham com agendamentos, reunindo funcionalidades administrativas e uma interface pública para solicitação de horários.
