@extends('layouts.app')

@section('title', 'Editar — ' . $livro->titulo)

@section('content')
<div class="page-hero">
    <div>
        <div class="page-hero-eyebrow">
            <a href="{{ route('livros.show', $livro) }}" style="color:inherit;text-decoration:none;">← {{ $livro->titulo }}</a>
        </div>
        <h1 class="page-hero-title">Editar livro</h1>
        <p class="page-hero-subtitle">Atualize as informações do título</p>
    </div>
</div>

<div class="card" style="max-width: 760px;">
    <div class="card-header">
        <span class="card-title">Dados do livro</span>
        <span class="badge {{ $livro->status_color }}">{{ $livro->status_label }}</span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('livros.update', $livro) }}">
            @csrf
            @method('PUT')
            <div class="form-grid">

                <div class="form-group full">
                    <label class="form-label" for="titulo">
                        Título <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        id="titulo"
                        name="titulo"
                        class="form-control {{ $errors->has('titulo') ? 'is-invalid' : '' }}"
                        value="{{ old('titulo', $livro->titulo) }}"
                        autofocus
                    >
                    @error('titulo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group full">
                    <label class="form-label" for="autor">
                        Autor <span class="required">*</span>
                    </label>
                    <input
                        type="text"
                        id="autor"
                        name="autor"
                        class="form-control {{ $errors->has('autor') ? 'is-invalid' : '' }}"
                        value="{{ old('autor', $livro->autor) }}"
                    >
                    @error('autor')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="ano_publicacao">
                        Ano de publicação <span class="required">*</span>
                    </label>
                    <input
                        type="number"
                        id="ano_publicacao"
                        name="ano_publicacao"
                        class="form-control {{ $errors->has('ano_publicacao') ? 'is-invalid' : '' }}"
                        value="{{ old('ano_publicacao', $livro->ano_publicacao) }}"
                        min="1"
                        max="{{ date('Y') + 1 }}"
                    >
                    @error('ano_publicacao')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="genero">Gênero</label>
                    <input
                        type="text"
                        id="genero"
                        name="genero"
                        class="form-control {{ $errors->has('genero') ? 'is-invalid' : '' }}"
                        value="{{ old('genero', $livro->genero) }}"
                        placeholder="Ex: Romance, Ficção, Técnico…"
                    >
                    @error('genero')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="quantidade_paginas">Qtd. de páginas</label>
                    <input
                        type="number"
                        id="quantidade_paginas"
                        name="quantidade_paginas"
                        class="form-control {{ $errors->has('quantidade_paginas') ? 'is-invalid' : '' }}"
                        value="{{ old('quantidade_paginas', $livro->quantidade_paginas) }}"
                        min="1"
                    >
                    @error('quantidade_paginas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="status">
                        Status <span class="required">*</span>
                    </label>
                    <select
                        id="status"
                        name="status"
                        class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}"
                    >
                        <option value="disponivel" {{ old('status', $livro->status) === 'disponivel' ? 'selected' : '' }}>✅ Disponível</option>
                        <option value="emprestado" {{ old('status', $livro->status) === 'emprestado' ? 'selected' : '' }}>📤 Emprestado</option>
                        <option value="reservado"  {{ old('status', $livro->status) === 'reservado'  ? 'selected' : '' }}>🔖 Reservado</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div style="display:flex;gap:.75rem;justify-content:space-between;flex-wrap:wrap;margin-top:2rem;padding-top:1.5rem;border-top:1px solid var(--rule);">
                <div style="display:flex;gap:.75rem;">
                    <button type="submit" class="btn btn-gold">💾 Salvar alterações</button>
                    <a href="{{ route('livros.show', $livro) }}" class="btn btn-outline">Cancelar</a>
                </div>
                <button
                    type="button"
                    class="btn btn-danger"
                    onclick="confirmDelete('{{ route('livros.destroy', $livro) }}')"
                >🗑 Excluir livro</button>
            </div>
        </form>
    </div>
</div>
@endsection
