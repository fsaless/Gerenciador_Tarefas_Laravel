<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function users()
    {
        // $users = DB::select('SELECT * FROM users');
        // dd($users);

        // $users = DB::table('users')->get();
        // dd($users);

        // $users = DB::table('users')->get()->toArray();
        // echo '<pre>';
        // print_r($users);

        
    }
}
