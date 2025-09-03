<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Main extends Controller
{
    public function index()
    {

        $data = [
            'title' => 'Teste',
            'description' => 'Descrição da Página Principal'
        ];

        return view('main', $data);
    }
}
