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

      $request->validate(
         [
            'text_username' => 'required|min:3',
            'text_password' => 'required|min:3'
         ],
         [
            'text_username.required' => 'O campo Usuário é obrigatório',
            'text_username.min' => 'O campo deve ter no mínimo 3 caracteres',
            'text_password.required' => 'O campo Senha é obrigatório',
            'text_password.min' => 'O campo deve ter no mínimo 3 caracteres'
         ]
      );

      $username = $request->input('text_username');
      $password = $request->input('text_password');

      $model = new UserModel();
      $user = $model->where('username', '=', $username)
         ->whereNull('deleted_at')
         ->first();

      if ($user) {
         //verifica se senha está 
         if (password_verify($password, $user->password)) {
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

   public function new_task_submit(Request $request)
   {

      $request->validate(
         [
            'text_task_name' => 'required|min:3|max:200',
            'text_task_description' => 'required|min:3|max:1000'
         ],
         [
            'text_task_name.required' => 'O campo Nome da Tarefa é obrigatório',
            'text_task_name.min' => 'O campo Nome da Tarefa deve ter no mínimo 3 caracteres',
            'text_task_name.max' => 'O campo Nome da Tarefa deve ter no máximo 200 caracteres',
            'text_task_description.required' => 'O campo Descrição é obrigatório',
            'text_task_description.min' => 'O campo Descrição deve ter no mínimo 3 caracteres',
            'text_task_description.max' => 'O campo Descrição deve ter no máximo 1000 caracteres'
         ]
      );

      $task_name = $request->input('text_task_name');
      $task_description = $request->input('text_task_description');

      //verifica se já existe tarefa com o mesmo nome para o usuário
      $model = new TaskModel();
      $task = $model->where('id_user', '=', session()->get('id'))
         ->where('task_name', '=', $task_name)
         ->whereNull('deleted_at')
         ->first();
      if ($task) {
         //tarefa já existe
         return redirect()->route('new_task')->withInput()->with('task_error', 'Já existe uma tarefa com esse nome');
      }
      //insere a nova tarefa

      $model->id_user = session('id');
      $model->task_name = $task_name;
      $model->task_description = $task_description;
      $model->task_status = 'new';
      $model->created_at = date('Y-m-d H:i:s');
      if ($model->save()) {
         return redirect()->route('index');
      } else {
         return redirect()->route('new_task')->withInput()->with('task_error', 'Erro ao salvar a tarefa');
      }

   }

   //metodo privado para obter tarefas
   private function _get_tasks()
   {
      // Exemplo de obtenção de tarefas do banco de dados
      $model = new TaskModel();
      return $model->where('id_user', '=', session()->get('id'))->whereNull('deleted_at')->get();
   }
}
