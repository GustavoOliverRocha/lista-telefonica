<?php

namespace Controller\Usuario;

use Exception;
use Libs\Jwt;
use Libs\Request;
use Model\Usuario;

class CadastroController{
    public function __construct() {
    }

    private function verificar(){
        $nome = Request::post('nome');
        if(empty($nome)){
            responseJson(false,['message' => 'Nome de usuário não pode ficar vazio']);
        }
        
        $login = Request::post('login');
        if(empty($login)){
            responseJson(false,['message' => 'Login não pode ficar vazio']);
        }

        $senha = Request::post('senha');
        if(empty($senha)){
            responseJson(false,['message' => 'Senha não pode ficar vazia']);
        }

        $confirmaSenha = Request::post('confirma-senha');
        if(empty($confirmaSenha)){
            responseJson(false,['message' => 'Senha de confirmação não pode ficar vazia']);
        }

        if($senha != $confirmaSenha){
             responseJson(false,['message' => 'Senhas não batem']);
        }

        $senhaCripto = md5($senha);

        return (object)[
            'nome' => $nome,
            'login' => $login,
            'senha' => $senhaCripto,
            'uuid' => gerarUuid(),
        ];
    }

    public function cadastrar(){
        try{
            $data = $this->verificar();
            $user = new Usuario;
            $newUsuario = $user->save($data);
            if(isset($newUsuario->data->id)){
                responseJson(true,['usuario' => $newUsuario->data]);
            }
        }catch(Exception $e){
            responseJson(false,['message' => $e->getMessage()],500);
        }
    }

    public function logar(){
        try{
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

            $sessToken = Jwt::generate($usuario);
            setcookie('access_token', $sessToken, [
                'httponly' => true,
                'secure' => true,
                'samesite' => 'Lax',
                'path' => '/',
            ]);

            //Logar
            //responseJson(true,['sess-token-' => $sessToken, 'decode' => Jwt::decode($sessToken), 'validade' => Jwt::validate($sessToken)]);
            responseJson(true,['message' => 'Login realizado com sucesso']);
        }catch(Exception $e){
            responseJson(false,['message' => $e->getMessage()]);
        }
    }

    public function validarSess(){
        if(!isset($_COOKIE['access-token']) || empty($_COOKIE['access-token'])){
            responseJson(false,['session' => false,'message' => 'Não há sessão']);
        }

        $jwt = Jwt::decode($_COOKIE['access-token']);
        if(!isset($jwt->data->uuid)){
            responseJson(false,['session' => false, 'message' => 'Não há dados na sessão', 'data' => $jwt]);
        }

        return $jwt;
    }

    public function getUsuarioData(){
        try{
            $sess = $this->validarSess();
            //$usuario = (new Usuario)->findById($sess->data->id);
            responseJson(true,['data' => $sess->data]);
        }catch(Exception $e){
            responseJson(false,['message' => $e->getMessage()]);
        }
        
    }
}