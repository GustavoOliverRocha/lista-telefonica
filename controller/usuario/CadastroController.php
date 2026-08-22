<?php

namespace Controller\Usuario;

use Model\Usuario;

class CadastroController{
    public function __construct() {
    }

    public function verificar(){
        $nome = 'Gustavo';
        $login = 'gugarocha';
        $senha = '123';

        return (object)[
            'nome' => $nome,
            'login' => $login,
            'senha' => $senha,
        ];
    }

    public function cadastrar(){
        $user = new Usuario;
        $data = $this->verificar();
        $user->save(
            'sad51as65d1a5d1as56d16a',
            $data->nome,
            $data->login,
            $data->senha,
        );
    }
}