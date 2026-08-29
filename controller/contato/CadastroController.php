<?php

namespace Controller\Contato;

use Exception;
use Model\Contato;
use Libs\Session;
use Libs\Request;
use Libs\Media;

class CadastroController{
    public function __construct() {
    }

    private function verificar(){
        $sess = Session::getUsuario();
        if(!$sess){
            responseJson(false,['message' => 'Não há sessão ativa', 'sess' => $sess]);
        }

        $nome = Request::post('nome');
        if(!$nome){
            responseJson(false,['message' => 'Nome não pode ficar vazio']);
        }

        $apelido = Request::post('apelido');
        $descricao = Request::post('descricao');
        $foto_url = Request::post('foto_url');

        $data = (object)[
            'usuario_id' => $sess->id,
            'usuario_uuid' => $sess->uuid,
            'nome' => $nome,
            'apelido' => $apelido,
            'descricao' => $descricao,
            'foto_url' => $foto_url
        ];

        $uuid = Request::post('uuid');
        if(isset($uuid) && !empty($uuid)){
            $data->update_uuid = $uuid;
        }else{
            $data->uuid = gerarUuid();
        }

        $foto = Request::file('foto', ['jpg', 'jpeg', 'png','webp']);
        if($foto){
            $media = Media::upload($foto, 'contatos', 'foto_');
            //dd($media);
            if(!$media->success){
                responseJson(false,['message' => $media->message]);
            }
            $data->foto_url = $media->url;
        }

        return (object) $data;
    }

    public function cadastrar(){
        try{
            $data = $this->verificar();
            $contato = new Contato;
            $newContato = $contato->save($data);
            if(!$newContato->success){
                responseJson(false,['message' => $newContato->message]);
            }
            responseJson(true,['contato' => $newContato->data]);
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
                responseJson(false,['message' => 'UUID do contato não informado']);
            }

            $contato = new Contato;
            $removerContato = $contato->deleteByUuid($uuid, $sess->uuid);
            if(isset($removerContato->success) && $removerContato->success === true){
                responseJson(true,['message' => 'Contato removido com sucesso']);
            }else{
                responseJson(false,['message' => $removerContato->message]);
            }
        }catch(Exception $e){
            responseJson(false,['message' => $e->getMessage()]);
        }
    }
}