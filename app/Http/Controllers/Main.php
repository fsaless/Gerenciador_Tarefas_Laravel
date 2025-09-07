<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Main extends Controller
{
    public function index()
    {

       $data = [
          'title' => 'Gestor de Tarefas'
       ];
       return view('main', $data);
    }

    public function login()
    {
       $data = [
          'title' => 'Login'
       ];
       return view('login_frm', $data);
    }

    public function login_submit(Request $request)
    {
       
      $request->validate([
         'text_username' => 'required|min:3',
         'text_password' => 'required|min:3'
      ],
      [
         'text_username.required' => 'O campo Usuário é obrigatório',
         'text_username.min' => 'O campo deve ter no mínimo 3 caracteres',
         'text_password.required' => 'O campo Senha é obrigatório',
         'text_password.min' => 'O campo deve ter no mínimo 3 caracteres'
      ]);

      echo "Formulário validado com sucesso!";
       
    }

    public function main()
    {
       $data = [
          'title' => 'Main'
       ];
       return view('main', $data);
    }
}