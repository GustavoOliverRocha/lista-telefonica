<?php

namespace Controller\Usuario;

use Exception;
use Libs\Request;
use Model\Usuario;

class CadastroController{
    public function __construct() {
    }

    private function verificar(){
        $payload = file_get_contents("php://input");
        $inputs = json_decode($payload, true);
        $_POST = $inputs;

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
}