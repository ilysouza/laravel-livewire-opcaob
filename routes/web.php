<?php

use App\Livewire\CadastroUsuario;
use Illuminate\Support\Facades\Route;

Route::get('/cadastro', CadastroUsuario::class)->name('cadastro.usuario');