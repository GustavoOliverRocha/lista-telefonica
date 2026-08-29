<?php

namespace Controller\Telefone;

use Model\Telefone;
use Exception;
use Libs\Session;
use Libs\Request;

class CadastroController{
    public function __construct() {
    }

    private function verificar(){
        $sess = Session::getUsuario();
        if(!$sess){
            responseJson(false,['message' => 'Não há sessão ativa', 'sess' => $sess]);
        }

        $contato_id = Request::payload('contato_id','int');
        if(!$contato_id){
            responseJson(false,['message' => 'ID do contato não informado']);
        }

        $contato_uuid = Request::payload('contato_uuid');
        if(!$contato_uuid){
            responseJson(false,['message' => 'UUID do contato não informado']);
        }

        $numero = Request::payload('numero');
        if(!$numero){
            responseJson(false,['message' => 'Número não pode ficar vazio']);
        }

        $tipo = Request::payload('tipo');
        if(!$tipo){
            responseJson(false,['message' => 'Tipo de telefone não pode ficar vazio']);
        }

        $data = (object)[
            'usuario_id' => $sess->id,
            'usuario_uuid' => $sess->uuid,
            'contato_id' => $contato_id,
            'contato_uuid' => $contato_uuid,
            'numero' => $numero,
            'tipo' => $tipo,
        ];

        $uuid = Request::payload('uuid');
        if(isset($uuid) && !empty($uuid)){
            $data->update_uuid = $uuid;
        }else{
            $data->uuid = gerarUuid();
        }

        return (object) $data;
    }

    public function cadastrar(){
        try{
            $data = $this->verificar();
            $telefone = new Telefone;
            $newTelefone = $telefone->save($data);
            if(!$newTelefone->success){
                responseJson(false,['message' => $newTelefone->message]);
            }
            responseJson(true,['telefone' => $newTelefone->data]);
        }catch(Exception $e){
            responseJson(false,['message' => $e->getMessage()]);
        }
    }

    public function remover(){
        try{
            $sess = Session::getUsuario();
            if(!$sess){
                responseJson(false,['message' => 'Não há sessão ativa', 'sess' => $sess]);
            }

            $uuid = Request::payload('uuid');
            if(!$uuid){
                responseJson(false,['message' => 'UUID do telefone não informado']);
            }

            $telefone = new Telefone;
            $removerTelefone = $telefone->deleteByUuid($uuid, $sess->uuid);
            if(isset($removerTelefone->success) && $removerTelefone->success === true){
                responseJson(true,['message' => 'Telefone removido com sucesso']);
            }else{
                responseJson(false,['message' => $removerTelefone->message]);
            }
        }catch(Exception $e){
            responseJson(false,['message' => $e->getMessage()]);
        }
    }
}