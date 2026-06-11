# 📚 Biblioteca — Sistema de Gestão de Acervo

Sistema CRUD completo de livros desenvolvido em **Laravel** com interface limpa e moderna.

---

## ✅ Funcionalidades

- **Listar** todos os livros com busca e filtro por status
- **Cadastrar** novos livros
- **Visualizar** detalhes de um livro
- **Editar** dados de um livro
- **Excluir** com confirmação via modal
- **Cards de resumo** com totais por status
- Paginação com 12 livros por página

---

## 🚀 Como instalar

### 1. Criar o projeto Laravel

```bash
composer create-project laravel/laravel biblioteca
cd biblioteca
```

### 2. Copiar os arquivos deste pacote

Substitua / copie os arquivos nas pastas correspondentes:

```
app/Http/Controllers/LivroController.php
app/Models/Livro.php
app/Providers/AppServiceProvider.php
database/migrations/2024_01_01_000000_create_livros_table.php
resources/views/layouts/app.blade.php
resources/views/livros/index.blade.php
resources/views/livros/create.blade.php
resources/views/livros/show.blade.php
resources/views/livros/edit.blade.php
resources/views/vendor/pagination/custom.blade.php
routes/web.php
```

### 3. Configurar o banco de dados

**Opção A — SQLite (mais simples):**

```bash
touch database/database.sqlite
```

No `.env`:
```
DB_CONNECTION=sqlite
DB_DATABASE=/caminho/absoluto/para/database/database.sqlite
```

**Opção B — MySQL:**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=biblioteca
DB_USERNAME=root
DB_PASSWORD=sua_senha
```

### 4. Rodar as migrations

```bash
php artisan migrate
```

### 5. Iniciar o servidor

```bash
php artisan serve
```

Acesse: **http://localhost:8000**

---

## 🗂 Estrutura dos campos

| Campo              | Tipo     | Obrigatório |
|--------------------|----------|-------------|
| Título             | string   | ✅ Sim      |
| Autor              | string   | ✅ Sim      |
| Ano de publicação  | integer  | ✅ Sim      |
| Gênero             | string   | ❌ Não      |
| Qtd. de páginas    | integer  | ❌ Não      |
| Status             | enum     | ✅ Sim      |

**Status disponíveis:** `Disponível` · `Emprestado` · `Reservado`

---

## 🎨 Design

- Paleta: Ink `#1a1a2e` · Gold `#c9a84c` · Sage · Rose
- Tipografia: **Playfair Display** (títulos) + **Inter** (corpo)
- Cards com barra colorida por status
- Modal de confirmação de exclusão
- Totalmente responsivo (mobile-first)
