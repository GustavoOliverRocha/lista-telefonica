<?php

namespace Controller\Usuario;

use Libs\Cookies;
use Model\Usuario;
use Libs\Jwt;
use Libs\Request;
use Libs\Session;

class LoginController{
    public function __construct() {
    }

    public function logar(){
        try{
            $payload = file_get_contents("php://input");
            $inputs = json_decode($payload, true);
            $_POST = $inputs;

            $login = Request::post('login');
            if(empty($login)){
                responseJson(false,['message' => 'Login não pode ficar vazio']);
            }

            $senha = Request::post('senha');
            if(empty($senha)){
                responseJson(false,['message' => 'Senha não pode ficar vazia']);
            }

            $senha = md5($senha);

            $usuario = (new Usuario)->findByLogin($login,$senha);
            if(!isset($usuario->id)){
                responseJson(false,['message' => 'Usuário ou senha incorretos']);
            }

            $sessToken = Jwt::generate(['usuario' => $usuario]);
            setcookie('access_token', $sessToken, [
                'httponly' => true,
                'secure' => true,
                'samesite' => 'Lax',
                'path' => '/',
                'expires' => time() + 60 * 5, 
            ]);

            //Logar
            //responseJson(true,['sess-token-' => $sessToken, 'decode' => Jwt::decode($sessToken), 'validade' => Jwt::validate($sessToken)]);
            responseJson(true,['message' => 'Login realizado com sucesso']);
        }catch(\Exception $e){
            responseJson(false,['message' => $e->getMessage()]);
        }
    }

    public function validarSessao(){
        Session::validarSessao();
    }

    public function logout(){
        Cookies::drop('access_token');
    }


}