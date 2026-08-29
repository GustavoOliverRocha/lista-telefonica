<?php

namespace Controller\Telefone;

use Libs\Session;
use Libs\Request;
use Model\Telefone;

class ListaController{
    public function __construct() {}

    public function getByContato(){
        try{
            $sess = Session::getUsuario();
            if(!$sess){
                responseJson(false,['message' => 'Não há sessão ativa', 'sess' => $sess]);
            }

            $contato_uuid = Request::get('contato_uuid');
            if(!$contato_uuid){
                responseJson(false,['message' => 'UUID do contato não informado']);
            }
    
            $telefones = (new Telefone)->getByContato($contato_uuid, $sess->uuid);
            responseJson(true,['telefones' => $telefones]);
        }catch(\Exception $e){
            responseJson(false,['message' => $e->getMessage()]);
        }

    }
}