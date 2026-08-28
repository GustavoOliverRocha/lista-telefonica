<?php

namespace Controller\Contato;

use Libs\Session;
use Model\Contato;

class ListaController{
    public function __construct() {}

    public function getByUsuario(){
        try{
            $sess = Session::getUsuario();
            if(!$sess){
                responseJson(false,['message' => 'Não há sessão ativa', 'sess' => $sess]);
            }
    
            $contatos = (new Contato)->getByUsuario($sess->uuid);
            responseJson(true,['contatos' => $contatos]);
        }catch(\Exception $e){
            responseJson(false,['message' => $e->getMessage()]);
        }

    }
}