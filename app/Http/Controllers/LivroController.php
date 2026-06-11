<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Http\Request;

class LivroController extends Controller
{
    public function index(Request $request)
    {
        $query = Livro::query();

        if ($request->filled('busca')) {
            $busca = $request->busca;
            $query->where(function ($q) use ($busca) {
                $q->where('titulo', 'like', "%{$busca}%")
                  ->orWhere('autor', 'like', "%{$busca}%")
                  ->orWhere('genero', 'like', "%{$busca}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $livros = $query->orderBy('titulo')->paginate(12)->withQueryString();

        $totais = [
            'total'      => Livro::count(),
            'disponivel' => Livro::where('status', 'disponivel')->count(),
            'emprestado' => Livro::where('status', 'emprestado')->count(),
            'reservado'  => Livro::where('status', 'reservado')->count(),
        ];

        return view('livros.index', compact('livros', 'totais'));
    }

    public function create()
    {
        return view('livros.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo'             => 'required|string|max:255',
            'autor'              => 'required|string|max:255',
            'ano_publicacao'     => 'required|integer|min:1|max:' . (date('Y') + 1),
            'genero'             => 'nullable|string|max:100',
            'quantidade_paginas' => 'nullable|integer|min:1',
            'status'             => 'required|in:disponivel,emprestado,reservado',
        ], [
            'titulo.required'             => 'O título é obrigatório.',
            'autor.required'              => 'O autor é obrigatório.',
            'ano_publicacao.required'     => 'O ano de publicação é obrigatório.',
            'ano_publicacao.integer'      => 'O ano deve ser um número válido.',
            'quantidade_paginas.integer'  => 'A quantidade de páginas deve ser um número.',
            'status.required'             => 'O status é obrigatório.',
            'status.in'                   => 'Status inválido.',
        ]);

        Livro::create($validated);

        return redirect()->route('livros.index')
            ->with('sucesso', 'Livro cadastrado com sucesso!');
    }

    public function show(Livro $livro)
    {
        return view('livros.show', compact('livro'));
    }

    public function edit(Livro $livro)
    {
        return view('livros.edit', compact('livro'));
    }

    public function update(Request $request, Livro $livro)
    {
        $validated = $request->validate([
            'titulo'             => 'required|string|max:255',
            'autor'              => 'required|string|max:255',
            'ano_publicacao'     => 'required|integer|min:1|max:' . (date('Y') + 1),
            'genero'             => 'nullable|string|max:100',
            'quantidade_paginas' => 'nullable|integer|min:1',
            'status'             => 'required|in:disponivel,emprestado,reservado',
        ], [
            'titulo.required'             => 'O título é obrigatório.',
            'autor.required'              => 'O autor é obrigatório.',
            'ano_publicacao.required'     => 'O ano de publicação é obrigatório.',
            'ano_publicacao.integer'      => 'O ano deve ser um número válido.',
            'quantidade_paginas.integer'  => 'A quantidade de páginas deve ser um número.',
            'status.required'             => 'O status é obrigatório.',
            'status.in'                   => 'Status inválido.',
        ]);

        $livro->update($validated);

        return redirect()->route('livros.show', $livro)
            ->with('sucesso', 'Livro atualizado com sucesso!');
    }

    public function destroy(Livro $livro)
    {
        $livro->delete();

        return redirect()->route('livros.index')
            ->with('sucesso', 'Livro excluído com sucesso!');
    }
}
