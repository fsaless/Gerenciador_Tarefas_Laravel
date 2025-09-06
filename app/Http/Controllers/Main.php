<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Main extends Controller
{
    public function index()
    {

       echo "Rota principal funcionando!";
    }

    public function login()
    {
       $data = [
          'title' => 'Login - Gestor de Tarefas'
       ];
       return view('login_frm', $data);
    }

    public function login_submit(Request $request)
    {
        echo "Formulário enviado!";
       
    }

    public function main()
    {
       $data = [
          'title' => 'Main'
       ];
       return view('main', $data);
    }
}