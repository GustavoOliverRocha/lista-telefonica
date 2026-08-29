<?php

namespace Controller\Contato;

use Libs\Session;
use Libs\Media;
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
            if(!isset($contatos[0]) || empty($contatos)){
                responseJson(false,['message' => 'Nenhum contato encontrado']);
            }

            foreach($contatos as $contato){
                if(!isset($contato->foto_url) || empty($contato->foto_url)){
                    $contato->foto_url = Media::getNoPicUrl(); 
                }

                $fullDir = Media::FULL_DIR . '/' . $contato->foto_url;
                if(is_file($fullDir)){
                    $contato->foto_url = Media::FULL_URL .'/'. $contato->foto_url;
                }else{
                    $contato->foto_url = Media::getNoPicUrl(); 
                }
            }
            responseJson(true,['contatos' => $contatos]);
        }catch(\Exception $e){
            responseJson(false,['message' => $e->getMessage()]);
        }

    }
}