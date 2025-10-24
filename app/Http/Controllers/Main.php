<?php

namespace App\Http\Controllers;

use App\Models\TaskModel;
use App\Models\UserModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class Main extends Controller
{
   public function index()
   {

      $data = [
         'title' => 'Gestor de Tarefas',
         'datatables' => true,
      ];

      if (session('search')) {
         $data['search'] = session('search');
         $data['tasks'] = $this->_get_tasks(session('tasks'));

         session()->forget('search');
         session()->forget('tasks');
      } else if (session('filter')) {

         $data['filter'] = session('filter');
         $data['tasks'] = $this->_get_tasks(session('tasks'));

         session()->forget('filter');
         session()->forget('tasks');
      } else {
         $model = new TaskModel();
         $tasks = $model->where('id_user', '=', session('id'))
            ->where('task_status', '!=', 'cancelled')
            ->whereNull('deleted_at')
            ->get(); // Obtém as tarefas com base na consulta
         $data['tasks'] = $this->_get_tasks($tasks);
      }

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

   public function edit_task($id)
   {
      //descriptografa o id
      try {
         $id = Crypt::decrypt($id);
      } catch (\Exception $e) {
         return redirect()->route('index')->with('task_error', 'ID inválido');
      }

      //obtem a tarefa
      $model = new TaskModel();
      $task = $model->where('id', '=', $id)
         ->first();

      if (!$task) {
         return redirect()->route('index');
      }

      $data = [
         'title' => 'Editar Tarefa',
         'task' => $task
      ];
      return view('edit_task_frm', $data);
   }

   public function edit_task_submit(Request $request)
   {
      $request->validate(
         [
            'text_task_name' => 'required|min:3|max:200',
            'text_task_description' => 'required|min:3|max:1000',
            'text_task_status' => 'required',
         ],
         [
            'text_task_name.required' => 'O campo Nome da Tarefa é obrigatório',
            'text_task_name.min' => 'O campo Nome da Tarefa deve ter no mínimo 3 caracteres',
            'text_task_name.max' => 'O campo Nome da Tarefa deve ter no máximo 200 caracteres',
            'text_task_description.required' => 'O campo Descrição é obrigatório',
            'text_task_description.min' => 'O campo Descrição deve ter no mínimo 3 caracteres',
            'text_task_description.max' => 'O campo Descrição deve ter no máximo 1000 caracteres',

            'text_task_status.required' => 'O campo Status da Tarefa é obrigatório',
         ]
      );

      $id_task = null;

      try {
         $id_task = Crypt::decrypt($request->input('task_id'));
      } catch (\Exception $e) {
         return redirect()->route('index');
      }

      $task_name = $request->input('text_task_name');
      $task_description = $request->input('text_task_description');
      $task_status = $request->input('text_task_status');

      //verifica se já existe tarefa com o mesmo nome para o usuário
      $model = new TaskModel();
      $task = $model->where('id_user', '=', session('id'))
         ->where('task_name', '=', $task_name)
         ->where('id', '!=', $id_task)
         ->whereNull('deleted_at')
         ->first();

      if ($task) {
         //tarefa já existe
         return redirect()->route('edit_task', ['id' => Crypt::encrypt($id_task)])->with('task_error', 'Já existe uma tarefa com esse nome');
      }

      //atualiza a tarefa
      $model->where('id', '=', $id_task)
         ->update([
            'task_name' => $task_name,
            'task_description' => $task_description,
            'task_status' => $task_status,
            'updated_at' => date('Y-m-d H:i:s')
         ]);

      return redirect()->route('index');
   }

   public function delete_task($id)
   {
      //descriptografa o id
      try {
         $id = Crypt::decrypt($id);
      } catch (\Exception $e) {
         return redirect()->route('index');
      }

      //obtem a tarefa
      $model = new TaskModel();
      $task = $model->where('id', '=', $id)
         ->first();

      if (!$task) {
         return redirect()->route('index');
      }

      $data = [
         'title' => 'Excluir Tarefa',
         'task' => $task
      ];


      return view('delete_task', $data);
   }

   public function delete_task_confirm($id)
   {
      //descriptografa o id
      try {
         $id = Crypt::decrypt($id);
      } catch (\Exception $e) {
         return redirect()->route('index');
      }

      //obtem a tarefa
      $model = new TaskModel();
      $model->where('id', '=', $id)
         ->update([
            'deleted_at' => date('Y-m-d H:i:s')
         ]);

      //exclui a tarefa (soft delete)

      return redirect()->route('index');
   }

   public function search_submit(Request $request)
   {
      $search = $request->input('text_search');

      $model = new TaskModel();
      if ($search == '') {
         $tasks = $model->where('id_user', '=', session('id'))
            ->where('task_status', '!=', 'cancelled')
            ->whereNull('deleted_at')
            ->get();
      } else {
         $tasks = $model->where('id_user', '=', session()->get('id'))
            ->whereNull('deleted_at')
            ->where('task_status', '!=', 'cancelled')
            ->where('task_name', 'like', '%' . $search . '%')
            ->orWhere('task_description', 'like', '%' . $search . '%')
            ->get();
      }

      session()->put('tasks', $tasks);
      session()->put('search', $search);

      return redirect()->route('index');
   }

   public function filter($status)
   {
      try {
         $status = Crypt::decrypt($status);
      } catch (\Exception $e) {
         return redirect()->route('index');
      }

      $model = new TaskModel();
      if ($status == 'all') {
         $tasks = $model->where('id_user', '=', session('id'))
            ->where('task_status', '!=', 'cancelled')
            ->whereNull('deleted_at')
            ->get();
      } else {
         $tasks = $model->where('id_user', '=', session('id'))
            ->where('task_status', '=', $status)
            ->whereNull('deleted_at')
            ->get();
      }

      session()->put('tasks', $tasks);
      session()->put('filter', $status);

      return redirect()->route('index');
   }

   public function new_user()
   {
      $data = [
         'title' => 'Criar conta'
      ];
      return view('cad_user_frm', $data);
   }
   public function new_user_submit(Request $request)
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

   //metodo privado para obter tarefas
   private function _get_tasks($tasks)
   {
      // Exemplo de obtenção de tarefas do banco de dados


      $collection = [];
      foreach ($tasks as $task) {
         // Corrigindo os links de edição e exclusão
         $link_edit = '<a href="' . route('edit_task', ['id' => Crypt::encrypt($task->id)]) . '" class="btn btn-secondary m-1 " ><i class="bi bi-pencil-square"></i></a>';
         $link_delete = '<a href="' . route('delete_task', ['id' => Crypt::encrypt($task->id)]) . '" class="btn btn-secondary m-1"><i class="bi bi-trash"></i></a>';

         // Adicionando as tarefas à coleção


         $collection[] = [
            // "task_name" => $task->task_name,
            "task_name" => '<span class="task_title">' . $task->task_name . '</span><br><small class="opacity-50">' . $task->task_description . '</small>',
            "task_status" => $this->_status_name($task->task_status),
            "task_actions" => $link_edit . $link_delete,
         ];
      }

      return $collection; // Retorna a coleção de tarefas
   }

   private function _status_name($status)
   {
      // Definindo os status possíveis
      $status_collection = [
         'new' => 'Nova',
         'in_progress' => 'Em Progresso',
         'cancelled' => 'Cancelada',
         'completed' => 'Concluída',
      ];

      // Verificando se o status existe como chave no array
      if (key_exists($status, $status_collection)) {
         // Retorna a span com a classe de status gerada pela função _status_badge
         return '<span class="' . $this->_status_badge($status) . '">' . $status_collection[$status] . '</span>';
      } else {
         // Retorna o status desconhecido
         return '<span class="' . $this->_status_badge('Desconhecido') . '">Desconhecido</span>';
      }
   }

   private function _status_badge($status)
   {
      // Definindo os status possíveis e suas respectivas classes
      $status_collection = [
         'new' => 'bg-primary',
         'in_progress' => 'bg-success',
         'cancelled' => 'bg-danger',
         'completed' => 'bg-secondary',
         'Desconhecido' => 'bg-dark', // Para o status "Desconhecido"
      ];

      // Verificando se o status existe como chave no array
      if (key_exists($status, $status_collection)) {
         // Retorna a classe correspondente ao status
         return 'badge ' . $status_collection[$status];
      } else {
         // Caso não encontre o status, retorna a classe de badge padrão
         return 'badge bg-secondary';
      }
   }
}
