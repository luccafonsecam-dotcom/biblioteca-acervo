@extends('layouts.app')

@section('title', 'Cadastrar Livro')

@section('content')
<div class="page-hero">
    <div>
        <div class="page-hero-eyebrow">
            <a href="{{ route('livros.index') }}" style="color:inherit;text-decoration:none;">← Acervo</a>
        </div>
        <h1 class="page-hero-title">Cadastrar livro</h1>
        <p class="page-hero-subtitle">Preencha os dados do novo título</p>
    </div>
</div>

<div class="card" style="max-width: 760px;">
    <div class="card-header">
        <span class="card-title">Dados do livro</span>
        <span style="font-size:.8rem;color:var(--ink-soft);">
            <span style="color:var(--rose)">*</span> campos obrigatórios
        </span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('livros.store') }}">
            @csrf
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
                        value="{{ old('titulo') }}"
                        placeholder="Ex: Dom Casmurro"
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
                        value="{{ old('autor') }}"
                        placeholder="Ex: Machado de Assis"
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
                        value="{{ old('ano_publicacao') }}"
                        placeholder="Ex: 1899"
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
                        value="{{ old('genero') }}"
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
                        value="{{ old('quantidade_paginas') }}"
                        placeholder="Ex: 256"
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
                        <option value="" disabled {{ old('status') ? '' : 'selected' }}>Selecione o status</option>
                        <option value="disponivel" {{ old('status') === 'disponivel' ? 'selected' : '' }}>✅ Disponível</option>
                        <option value="emprestado" {{ old('status') === 'emprestado' ? 'selected' : '' }}>📤 Emprestado</option>
                        <option value="reservado"  {{ old('status') === 'reservado'  ? 'selected' : '' }}>🔖 Reservado</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div style="display:flex;gap:.75rem;margin-top:2rem;padding-top:1.5rem;border-top:1px solid var(--rule);">
                <button type="submit" class="btn btn-gold">💾 Cadastrar livro</button>
                <a href="{{ route('livros.index') }}" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
