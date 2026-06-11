<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livro extends Model
{
    use HasFactory;

    protected $table = 'livros';

    protected $fillable = [
        'titulo',
        'autor',
        'ano_publicacao',
        'genero',
        'quantidade_paginas',
        'status',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'disponivel'  => 'Disponível',
            'emprestado'  => 'Emprestado',
            'reservado'   => 'Reservado',
            default       => ucfirst($this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'disponivel'  => 'status-disponivel',
            'emprestado'  => 'status-emprestado',
            'reservado'   => 'status-reservado',
            default       => '',
        };
    }
}
