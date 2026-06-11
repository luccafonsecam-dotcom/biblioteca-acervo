@extends('layouts.app')

@section('title', 'Acervo de Livros')

@section('content')
<div class="page-hero">
    <div>
        <div class="page-hero-eyebrow">Gestão do acervo</div>
        <h1 class="page-hero-title">Livros</h1>
        <p class="page-hero-subtitle">{{ $totais['total'] }} {{ $totais['total'] === 1 ? 'título cadastrado' : 'títulos cadastrados' }} no acervo</p>
    </div>
    <a href="{{ route('livros.create') }}" class="btn btn-gold">
        <span>+</span> Cadastrar livro
    </a>
</div>

{{-- Stats --}}
<div class="stats-bar">
    <div class="stat-card stat-total">
        <div class="stat-number">{{ $totais['total'] }}</div>
        <div class="stat-label">Total</div>
    </div>
    <div class="stat-card stat-disp">
        <div class="stat-number">{{ $totais['disponivel'] }}</div>
        <div class="stat-label">Disponíveis</div>
    </div>
    <div class="stat-card stat-emp">
        <div class="stat-number">{{ $totais['emprestado'] }}</div>
        <div class="stat-label">Emprestados</div>
    </div>
    <div class="stat-card stat-res">
        <div class="stat-number">{{ $totais['reservado'] }}</div>
        <div class="stat-label">Reservados</div>
    </div>
</div>

{{-- Filters --}}
<div class="filter-bar">
    <form method="GET" action="{{ route('livros.index') }}">
        <div class="search-wrap">
            <span class="search-icon">🔍</span>
            <input
                type="text"
                name="busca"
                class="form-control"
                placeholder="Buscar por título, autor ou gênero…"
                value="{{ request('busca') }}"
            >
        </div>
        <select name="status" class="form-control select-filter">
            <option value="">Todos os status</option>
            <option value="disponivel" {{ request('status') === 'disponivel' ? 'selected' : '' }}>Disponível</option>
            <option value="emprestado" {{ request('status') === 'emprestado' ? 'selected' : '' }}>Emprestado</option>
            <option value="reservado"  {{ request('status') === 'reservado'  ? 'selected' : '' }}>Reservado</option>
        </select>
        <button type="submit" class="btn btn-primary">Filtrar</button>
        @if(request()->hasAny(['busca', 'status']))
            <a href="{{ route('livros.index') }}" class="btn btn-outline">Limpar</a>
        @endif
    </form>
</div>

{{-- Book Grid --}}
@if($livros->isEmpty())
    <div class="empty-state">
        <div class="empty-icon">📖</div>
        <div class="empty-title">Nenhum livro encontrado</div>
        <p class="empty-subtitle">
            @if(request()->hasAny(['busca', 'status']))
                Nenhum resultado para os filtros aplicados. Tente uma busca diferente.
            @else
                O acervo está vazio. Que tal cadastrar o primeiro livro?
            @endif
        </p>
        @if(request()->hasAny(['busca', 'status']))
            <a href="{{ route('livros.index') }}" class="btn btn-outline">Ver todos os livros</a>
        @else
            <a href="{{ route('livros.create') }}" class="btn btn-gold">+ Cadastrar livro</a>
        @endif
    </div>
@else
    <div class="book-grid">
        @foreach($livros as $livro)
        <div class="book-card">
            <div class="book-card-spine {{ $livro->status_color }}"></div>
            <div class="book-card-body">
                @if($livro->genero)
                    <div class="book-card-genre">{{ $livro->genero }}</div>
                @endif
                <div class="book-card-title">{{ $livro->titulo }}</div>
                <div class="book-card-author">{{ $livro->autor }}</div>
                <div class="book-card-meta">
                    <span class="book-card-year">{{ $livro->ano_publicacao }}</span>
                    <span class="badge {{ $livro->status_color }}">{{ $livro->status_label }}</span>
                </div>
            </div>
            <div class="book-card-actions">
                <a href="{{ route('livros.show', $livro) }}" class="btn btn-outline btn-sm">Ver</a>
                <a href="{{ route('livros.edit', $livro) }}" class="btn btn-primary btn-sm">Editar</a>
                <button
                    class="btn btn-danger btn-sm btn-icon"
                    title="Excluir"
                    onclick="confirmDelete('{{ route('livros.destroy', $livro) }}')"
                >🗑</button>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($livros->hasPages())
    <div class="pagination-wrap">
        {{ $livros->links() }}
    </div>
    @endif
@endif
@endsection
