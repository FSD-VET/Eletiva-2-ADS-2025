<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showFormLogin(){
        return view("login");
    
    }

    public function showFormCadastro(){
        return view('cadastro');
    }

     public function CadastrarUsuario(Request $request){
        try{
            User::create($request->all());
            return redirect()->route('login')->with("sucesso", "Novo usuário registrado!");
        } catch (Exception $e) {
            log::error("Erro ao criar o usuario: ".$e->getMessage(),[
                'stack' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
        }
    }

    public function Login(Request $request){
        
    }

    public function Logout(Request $request){
        
    }
}
