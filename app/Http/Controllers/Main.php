<?php

namespace App\Http\Controllers;

use App\Models\TaskModel;
use App\Models\UserModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Main extends Controller
{
    public function index()
    {

       $data = [
          'title' => 'Gestor de Tarefas',
          'tasks' => $this->_get_tasks() // Exemplo de obtenção de tarefas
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

      $username = $request->input('text_username');
      $password = $request->input('text_password');

      $model = new UserModel();
      $user = $model->where('username', '=', $username)
                    ->whereNull('deleted_at')
                    ->first();

      if($user) {
         //verifica se senha está 
         if(password_verify($password, $user->password)) {
            // Autenticação bem-sucedida
            $session_data = [
               'id' => $user->id,
               'username' => $user->username,
            ];

            session()->put($session_data);
            return redirect()->route('index');
         }
      }

      //login invalido
      return redirect()->route('login')->withInput()->with('login_error', 'Login inválido');  
   }

    public function main()
    {
       $data = [
          'title' => 'Main'
       ];
       return view('main', $data);
    }

    public function logout()
    {
       session()->forget('username');
       return redirect()->route('login');
    }

    //novas tasks
    public function new_task()
    {
       $data = [
          'title' => 'Nova Tarefa'
       ];
       return view('new_task_frm', $data);
    }

    public function new_task_submit( )
    {
      
    }
    
    //metodo privado para obter tarefas
    private function _get_tasks() {
       // Exemplo de obtenção de tarefas do banco de dados
       $model = new TaskModel();
       return $model->where('id_user', '=', session()->get('id'))->whereNull('deleted_at')->get();}
}