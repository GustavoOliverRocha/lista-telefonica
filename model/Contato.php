<?php

namespace Model;

use Database\DbConnect;
use Exception;

class Contato{
    private DbConnect $db;

    public function __construct() {
        $this->db = new DbConnect;
    }

    public function getByUsuario(string $usuario_uuid){
        $baseUri = baseUrl();
        $sql = "SELECT contato.nome,contato.descricao,contato.foto_url,contato.apelido,contato.foto_url FROM contato WHERE contato.usuario_uuid = ?;";
        $data = $this->db->fetch($sql, [$usuario_uuid]);
        if(!isset($data[0]) || empty($data)){
            return false;
        }
        return $data;
    }

    public function save(object $data){
        try{
            $data->foto_url = !isset($data->foto_url) || empty($data->foto_url) ? null : $data->foto_url;
            $data->apelido = !isset($data->apelido) || empty($data->apelido) ? null : $data->apelido;
            $data->descricao = !isset($data->descricao) || empty($data->descricao) ? null : $data->descricao;

            if(isset($data->update_uuid) && !empty($data->update_uuid)){
                $sql = "UPDATE contato SET nome = :nome, apelido = :apelido, descricao = :descricao, foto_url = :foto_url WHERE uuid = :uuid AND usuario_uuid = :usuario_uuid;";
                $exec = [
                    ':nome' => $data->nome,
                    ':apelido' => $data->apelido,
                    ':descricao' => $data->descricao,
                    ':foto_url' => $data->foto_url,
                    ':uuid' => $data->update_uuid,
                    ':usuario_uuid' => $data->usuario_uuid
                ];
            }else if(isset($data->uuid) && !empty($data->uuid)){
                $sql = "INSERT INTO contato (uuid,usuario_id,usuario_uuid,nome,apelido,descricao,foto_url) VALUES 
                (:uuid,:usuario_id,:usuario_uuid,:nome,:apelido,:descricao,:foto_url);";

                $exec = [
                    ':uuid' => $data->uuid,
                    ':usuario_id' => $data->usuario_id,
                    ':usuario_uuid' => $data->usuario_uuid,
                    ':nome' => $data->nome,
                    ':apelido' => $data->apelido,
                    ':descricao' => $data->descricao,
                    ':foto_url' => $data->foto_url
                ];
            }else{
                throw new Exception("UUID do contato não informado para atualização ou criação");
            }
            
            $this->db->execute($sql, $exec);
            
            $id = (isset($data->update_uuid)) ? $data->update_uuid : $this->db->getLastId();
            if(!($id > 0)){
                return (object)['success' => false, 'data' => ['return' => $id], 'message' => 'ID do novo registro não retornado'];
            }

            /*$newRow = $this->findById($id);
            if(!isset($newRow->id)){
                return (object)['success' => false, 'data' => ['return' => $newRow], ',message' => "Não foi possivel buscar o novo registro pelo ID $id"];
            }*/

            return (object)['success' => true, 'data' => $id];
        }catch(Exception $e){
            return (object)['success' => false, 'data' => [], 'message' => $e->getMessage()];
        }catch(\Error $e){
            return (object)['success' => false, 'data' => [], 'message' => $e->getMessage()];
        }
    }

    public function findById(int $id, string $fields = '*'){
        $sql = "SELECT $fields FROM contato WHERE id = ?";
        $data = $this->db->fetch($sql, [$id]);
        if(!isset($data[0]->id)){
            return false;
        }
        return $data[0];
    }

    public function deleteByUuid(string $uuid, string $usuario_uuid){
        try{
            $sql = "DELETE FROM contato WHERE contato.uuid = ? AND contato.usuario_uuid = ?;";
            $this->db->execute($sql, [$uuid,$usuario_uuid]);
            return (object)['success' => true];
        }catch(Exception $e){
            return (object)['success' => false,'message' => $e->getMessage()];
        }catch(\Error $e){
            return (object)['success' => false,'message' => $e->getMessage()];
        }
    }
}