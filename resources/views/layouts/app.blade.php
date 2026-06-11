<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Biblioteca') — Acervo Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink:       #1a1a2e;
            --ink-soft:  #4a4a6a;
            --page:      #faf9f6;
            --paper:     #ffffff;
            --rule:      #e8e4de;
            --gold:      #c9a84c;
            --gold-pale: #f5edd6;
            --teal:      #2d6a6a;
            --teal-pale: #e0f0f0;
            --rose:      #b5424a;
            --rose-pale: #fceaeb;
            --sage:      #4a7c59;
            --sage-pale: #e5f0e8;
            --radius:    10px;
            --shadow-sm: 0 1px 4px rgba(26,26,46,.06);
            --shadow:    0 4px 20px rgba(26,26,46,.10);
            --shadow-lg: 0 8px 40px rgba(26,26,46,.14);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--page);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-size: 15px;
            line-height: 1.6;
        }

        /* ── HEADER ── */
        header {
            background: var(--ink);
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 20px rgba(0,0,0,.3);
        }
        .header-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: .75rem;
            text-decoration: none;
            color: var(--paper);
        }
        .logo-icon {
            width: 36px; height: 36px;
            background: var(--gold);
            border-radius: 8px;
            display: grid;
            place-items: center;
            font-size: 1.1rem;
        }
        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: .01em;
        }
        .logo-sub {
            font-size: .65rem;
            font-weight: 300;
            color: rgba(255,255,255,.45);
            letter-spacing: .12em;
            text-transform: uppercase;
            display: block;
            line-height: 1;
        }
        nav { display: flex; align-items: center; gap: .5rem; }
        .nav-link {
            color: rgba(255,255,255,.65);
            text-decoration: none;
            font-size: .875rem;
            font-weight: 500;
            padding: .4rem .85rem;
            border-radius: 6px;
            transition: all .18s;
        }
        .nav-link:hover { color: #fff; background: rgba(255,255,255,.08); }
        .nav-link.active { color: var(--gold); }
        .btn-nav {
            background: var(--gold);
            color: var(--ink) !important;
            font-weight: 600 !important;
        }
        .btn-nav:hover { background: #e0bc60 !important; }

        /* ── MAIN ── */
        main { flex: 1; max-width: 1200px; margin: 0 auto; width: 100%; padding: 2rem; }

        /* ── FLASH ── */
        .flash {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .9rem 1.25rem;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            font-weight: 500;
            font-size: .9rem;
            animation: slideIn .3s ease;
        }
        @keyframes slideIn { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }
        .flash-success { background: var(--sage-pale); color: var(--sage); border: 1px solid #b6d9c1; }
        .flash-error   { background: var(--rose-pale);  color: var(--rose);  border: 1px solid #e8b0b3; }
        .flash-icon { font-size: 1rem; }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .55rem 1.25rem;
            border-radius: var(--radius);
            font-family: 'Inter', sans-serif;
            font-size: .875rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: none;
            transition: all .18s;
            white-space: nowrap;
        }
        .btn-primary   { background: var(--ink);  color: #fff; }
        .btn-primary:hover { background: #2d2d4a; transform: translateY(-1px); box-shadow: var(--shadow); }
        .btn-gold      { background: var(--gold); color: var(--ink); }
        .btn-gold:hover { background: #e0bc60; transform: translateY(-1px); box-shadow: var(--shadow); }
        .btn-outline   { background: transparent; color: var(--ink-soft); border: 1.5px solid var(--rule); }
        .btn-outline:hover { border-color: var(--ink-soft); color: var(--ink); background: var(--page); }
        .btn-danger    { background: var(--rose-pale); color: var(--rose); border: 1.5px solid #e8b0b3; }
        .btn-danger:hover { background: var(--rose); color: #fff; }
        .btn-sm { padding: .38rem .85rem; font-size: .8rem; }
        .btn-icon { width: 34px; height: 34px; padding: 0; justify-content: center; border-radius: 8px; }

        /* ── CARDS ── */
        .card {
            background: var(--paper);
            border-radius: 14px;
            border: 1px solid var(--rule);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }
        .card-header {
            padding: 1.5rem 1.75rem 1rem;
            border-bottom: 1px solid var(--rule);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--ink);
        }
        .card-body { padding: 1.75rem; }

        /* ── STATUS BADGES ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .28rem .75rem;
            border-radius: 20px;
            font-size: .75rem;
            font-weight: 600;
            letter-spacing: .03em;
        }
        .badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; opacity: .8; }
        .status-disponivel { background: var(--sage-pale);  color: var(--sage); }
        .status-emprestado { background: var(--rose-pale);  color: var(--rose); }
        .status-reservado  { background: var(--gold-pale);  color: #8a6a1a;     }

        /* ── FORMS ── */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        .form-grid .full { grid-column: 1 / -1; }
        .form-group { display: flex; flex-direction: column; gap: .4rem; }
        .form-label {
            font-size: .8rem;
            font-weight: 600;
            color: var(--ink-soft);
            letter-spacing: .06em;
            text-transform: uppercase;
        }
        .form-label .required { color: var(--rose); }
        .form-control {
            padding: .65rem .9rem;
            border: 1.5px solid var(--rule);
            border-radius: var(--radius);
            font-family: 'Inter', sans-serif;
            font-size: .9rem;
            color: var(--ink);
            background: var(--paper);
            transition: border-color .18s, box-shadow .18s;
            width: 100%;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--ink);
            box-shadow: 0 0 0 3px rgba(26,26,46,.07);
        }
        .form-control.is-invalid { border-color: var(--rose); }
        .invalid-feedback { font-size: .78rem; color: var(--rose); margin-top: .2rem; }
        .form-hint { font-size: .76rem; color: var(--ink-soft); margin-top: .2rem; }

        /* ── PAGE HEADER ── */
        .page-hero {
            padding: 2.5rem 0 1.5rem;
            border-bottom: 1px solid var(--rule);
            margin-bottom: 2rem;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .page-hero-eyebrow {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: .4rem;
        }
        .page-hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            font-weight: 700;
            line-height: 1.2;
        }
        .page-hero-subtitle { color: var(--ink-soft); font-size: .95rem; margin-top: .4rem; }

        /* ── STATS BAR ── */
        .stats-bar {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: var(--paper);
            border: 1px solid var(--rule);
            border-radius: var(--radius);
            padding: 1.25rem;
            text-align: center;
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow); }
        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            line-height: 1;
        }
        .stat-label { font-size: .75rem; color: var(--ink-soft); margin-top: .3rem; font-weight: 500; text-transform: uppercase; letter-spacing: .05em; }
        .stat-total .stat-number  { color: var(--ink); }
        .stat-disp  .stat-number  { color: var(--sage); }
        .stat-emp   .stat-number  { color: var(--rose); }
        .stat-res   .stat-number  { color: #8a6a1a; }

        /* ── FILTERS ── */
        .filter-bar {
            background: var(--paper);
            border: 1px solid var(--rule);
            border-radius: var(--radius);
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        .filter-bar form { display: flex; align-items: center; gap: .75rem; flex: 1; flex-wrap: wrap; }
        .search-wrap { position: relative; flex: 1; min-width: 200px; }
        .search-wrap .search-icon {
            position: absolute;
            left: .75rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--ink-soft);
            font-size: .9rem;
            pointer-events: none;
        }
        .search-wrap .form-control { padding-left: 2.25rem; }
        .select-filter { min-width: 160px; }

        /* ── BOOK GRID ── */
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1.25rem;
        }
        .book-card {
            background: var(--paper);
            border: 1px solid var(--rule);
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform .22s, box-shadow .22s;
            box-shadow: var(--shadow-sm);
        }
        .book-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }
        .book-card-spine {
            height: 6px;
        }
        .book-card-spine.status-disponivel { background: linear-gradient(90deg, var(--sage), #6bba87); }
        .book-card-spine.status-emprestado { background: linear-gradient(90deg, var(--rose), #d96069); }
        .book-card-spine.status-reservado  { background: linear-gradient(90deg, var(--gold), #e8c870); }
        .book-card-body {
            padding: 1.25rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .book-card-genre {
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--ink-soft);
            margin-bottom: .5rem;
        }
        .book-card-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: .3rem;
            color: var(--ink);
        }
        .book-card-author {
            font-size: .82rem;
            color: var(--ink-soft);
            margin-bottom: .75rem;
            font-style: italic;
        }
        .book-card-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
            padding-top: .85rem;
            border-top: 1px solid var(--rule);
        }
        .book-card-year { font-size: .78rem; color: var(--ink-soft); }
        .book-card-actions {
            padding: 0 1.25rem 1.25rem;
            display: flex;
            gap: .5rem;
        }
        .book-card-actions .btn { flex: 1; justify-content: center; }

        /* ── DETAIL VIEW ── */
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
            align-items: start;
        }
        .book-cover-placeholder {
            background: linear-gradient(135deg, var(--ink) 0%, #2d2d5a 100%);
            border-radius: 12px;
            aspect-ratio: 2/3;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            color: rgba(255,255,255,.5);
            font-size: 3rem;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }
        .book-cover-placeholder::after {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 10px;
            background: rgba(201,168,76,.4);
        }
        .cover-title {
            font-family: 'Playfair Display', serif;
            font-size: .95rem;
            color: rgba(255,255,255,.8);
            text-align: center;
            line-height: 1.3;
            word-break: break-word;
        }
        .detail-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        .detail-field label {
            font-size: .72rem;
            font-weight: 700;
            color: var(--ink-soft);
            text-transform: uppercase;
            letter-spacing: .08em;
            display: block;
            margin-bottom: .25rem;
        }
        .detail-field span {
            font-size: 1rem;
            color: var(--ink);
            font-weight: 500;
        }
        .detail-title-field { grid-column: 1 / -1; }
        .detail-title-field span {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
        }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            color: var(--ink-soft);
        }
        .empty-icon { font-size: 3.5rem; margin-bottom: 1rem; opacity: .4; }
        .empty-title { font-family: 'Playfair Display', serif; font-size: 1.4rem; color: var(--ink); margin-bottom: .5rem; }
        .empty-subtitle { font-size: .9rem; max-width: 360px; margin: 0 auto 1.5rem; }

        /* ── PAGINATION ── */
        .pagination-wrap {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }
        .pagination { display: flex; gap: .35rem; align-items: center; }
        .pagination a, .pagination span {
            padding: .45rem .85rem;
            border-radius: 8px;
            font-size: .85rem;
            font-weight: 500;
            text-decoration: none;
            color: var(--ink-soft);
            border: 1.5px solid var(--rule);
            background: var(--paper);
            transition: all .18s;
        }
        .pagination a:hover { border-color: var(--ink); color: var(--ink); }
        .pagination .active span {
            background: var(--ink);
            color: #fff;
            border-color: var(--ink);
        }
        .pagination .disabled span { opacity: .4; }

        /* ── CONFIRM DIALOG ── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.5);
            z-index: 200;
            place-items: center;
            backdrop-filter: blur(3px);
        }
        .modal-overlay.active { display: grid; }
        .modal-box {
            background: var(--paper);
            border-radius: 16px;
            padding: 2rem;
            max-width: 400px;
            width: 90%;
            box-shadow: var(--shadow-lg);
            animation: popIn .25s cubic-bezier(.34,1.56,.64,1);
        }
        @keyframes popIn { from { opacity:0; transform:scale(.9); } to { opacity:1; transform:scale(1); } }
        .modal-icon { font-size: 2.5rem; text-align: center; margin-bottom: 1rem; }
        .modal-title { font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 700; text-align: center; margin-bottom: .5rem; }
        .modal-text  { font-size: .9rem; color: var(--ink-soft); text-align: center; margin-bottom: 1.5rem; }
        .modal-actions { display: flex; gap: .75rem; }
        .modal-actions .btn { flex: 1; justify-content: center; }

        /* ── FOOTER ── */
        footer {
            background: var(--ink);
            color: rgba(255,255,255,.35);
            text-align: center;
            padding: 1.25rem;
            font-size: .78rem;
            letter-spacing: .05em;
        }
        footer a { color: var(--gold); text-decoration: none; }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .stats-bar { grid-template-columns: 1fr 1fr; }
            .form-grid { grid-template-columns: 1fr; }
            .form-grid .full { grid-column: 1; }
            .detail-grid { grid-template-columns: 1fr; }
            .book-grid { grid-template-columns: 1fr 1fr; }
            .page-hero { flex-direction: column; align-items: flex-start; }
        }
        @media (max-width: 480px) {
            main { padding: 1rem; }
            .book-grid { grid-template-columns: 1fr; }
            .stats-bar { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>

<header>
    <div class="header-inner">
        <a href="{{ route('livros.index') }}" class="logo">
            <div class="logo-icon">📚</div>
            <div>
                <span class="logo-text">Biblioteca</span>
                <span class="logo-sub">Acervo Digital</span>
            </div>
        </a>
        <nav>
            <a href="{{ route('livros.index') }}" class="nav-link {{ request()->routeIs('livros.index') ? 'active' : '' }}">Acervo</a>
            <a href="{{ route('livros.create') }}" class="nav-link btn-nav">+ Novo livro</a>
        </nav>
    </div>
</header>

<main>
    @if (session('sucesso'))
        <div class="flash flash-success">
            <span class="flash-icon">✓</span>
            {{ session('sucesso') }}
        </div>
    @endif

    @if (session('erro'))
        <div class="flash flash-error">
            <span class="flash-icon">✕</span>
            {{ session('erro') }}
        </div>
    @endif

    @yield('content')
</main>

<footer>
    &copy; {{ date('Y') }} Biblioteca · Acervo Digital &nbsp;|&nbsp; Desenvolvido com Laravel
</footer>

<!-- Modal de confirmação de exclusão -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-icon">🗑️</div>
        <div class="modal-title">Excluir livro?</div>
        <div class="modal-text">Esta ação não pode ser desfeita. O livro será removido permanentemente do acervo.</div>
        <div class="modal-actions">
            <button class="btn btn-outline" onclick="closeDeleteModal()">Cancelar</button>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" style="width:100%">Sim, excluir</button>
            </form>
        </div>
    </div>
</div>

<script>
    function confirmDelete(url) {
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteModal').classList.add('active');
    }
    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
    }
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });

    // Auto-dismiss flash
    const flash = document.querySelector('.flash');
    if (flash) setTimeout(() => flash.style.opacity = '0', 4000);
</script>

</body>
</html>
