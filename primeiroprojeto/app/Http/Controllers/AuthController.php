<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showFormLogin(){
        return view("login");    
    }

    public function showFormCadastro(){
        return view('cadastro');
    }

     public function CadastrarUsuario(Request $request) {
        try{
            $dados = $request->all();
            $dados['password'] = Hash::make($dados['password']);
            User::create($request->all());
            return redirect()->route('login')->with("sucesso", "Novo usuário registrado!");
        } catch (Exception $e) {
            log::error("Erro ao criar o usuario: ".$e->getMessage(),[
                'stack' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
        }
    }

    public function Login(Request $request) {
        $credenciais = $request->only('email', 'password');
        if (Auth::attempt($credenciais)){
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->nivel == "ADM"){
                return redirect()->intended("/inicial-adm");
            } elseif ($user->nivel == "CLI"){
                return redirect()->intended("/inicial-cli");
            }
        } else {
            return redirect()->route('login')->with('erro', "Credenciais inválidas!");
        }
    }

    public function Logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route("login");
    }
}
