@extends('layouts.app')

@section('title', $livro->titulo)

@section('content')
<div class="page-hero">
    <div>
        <div class="page-hero-eyebrow">
            <a href="{{ route('livros.index') }}" style="color:inherit;text-decoration:none;">← Acervo</a>
        </div>
        <h1 class="page-hero-title">Detalhes do livro</h1>
    </div>
    <div style="display:flex;gap:.75rem;">
        <a href="{{ route('livros.edit', $livro) }}" class="btn btn-primary">✏️ Editar</a>
        <button
            class="btn btn-danger"
            onclick="confirmDelete('{{ route('livros.destroy', $livro) }}')"
        >🗑 Excluir</button>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="detail-grid">

            {{-- Capa decorativa --}}
            <div>
                <div class="book-cover-placeholder">
                    📖
                    <div class="cover-title">{{ $livro->titulo }}</div>
                </div>
                <div style="margin-top:1rem;text-align:center;">
                    <span class="badge {{ $livro->status_color }}" style="font-size:.85rem;padding:.4rem 1rem;">
                        {{ $livro->status_label }}
                    </span>
                </div>
            </div>

            {{-- Detalhes --}}
            <div>
                <div class="detail-fields">
                    <div class="detail-field detail-title-field">
                        <label>Título</label>
                        <span>{{ $livro->titulo }}</span>
                    </div>

                    <div class="detail-field">
                        <label>Autor</label>
                        <span>{{ $livro->autor }}</span>
                    </div>

                    <div class="detail-field">
                        <label>Ano de publicação</label>
                        <span>{{ $livro->ano_publicacao }}</span>
                    </div>

                    <div class="detail-field">
                        <label>Gênero</label>
                        <span>{{ $livro->genero ?: '—' }}</span>
                    </div>

                    <div class="detail-field">
                        <label>Qtd. de páginas</label>
                        <span>
                            {{ $livro->quantidade_paginas
                                ? number_format($livro->quantidade_paginas, 0, ',', '.') . ' páginas'
                                : '—' }}
                        </span>
                    </div>

                    <div class="detail-field">
                        <label>Status</label>
                        <span>
                            <span class="badge {{ $livro->status_color }}">{{ $livro->status_label }}</span>
                        </span>
                    </div>

                    <div class="detail-field">
                        <label>Cadastrado em</label>
                        <span>{{ $livro->created_at->format('d/m/Y \à\s H:i') }}</span>
                    </div>

                    <div class="detail-field">
                        <label>Última atualização</label>
                        <span>{{ $livro->updated_at->format('d/m/Y \à\s H:i') }}</span>
                    </div>
                </div>

                <div style="display:flex;gap:.75rem;margin-top:2rem;padding-top:1.5rem;border-top:1px solid var(--rule);">
                    <a href="{{ route('livros.edit', $livro) }}" class="btn btn-gold">✏️ Editar dados</a>
                    <a href="{{ route('livros.index') }}" class="btn btn-outline">← Voltar ao acervo</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
