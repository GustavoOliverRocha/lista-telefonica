<?php

namespace Model;

use Database\DbConnect;
use Exception;

class Telefone{
    private DbConnect $db;

    public function __construct() {
        $this->db = new DbConnect;
    }

    public function getByContato(string $contato_uuid, string $usuario_uuid){
        $sql = "SELECT telefone.uuid,telefone.numero,telefone.tipo FROM telefone WHERE telefone.contato_uuid = ? AND telefone.usuario_uuid = ?;";
        $data = $this->db->fetch($sql, [$contato_uuid, $usuario_uuid]);
        if(!isset($data[0]) || empty($data)){
            return false;
        }
        return $data;
    }

    public function save(object $data){
        try{
            if(isset($data->update_uuid) && !empty($data->update_uuid)){
                $sql = "UPDATE telefone SET numero = :numero, tipo = :tipo WHERE uuid = :uuid AND usuario_uuid = :usuario_uuid;";
                $exec = [
                    ':numero' => $data->numero,
                    ':tipo' => $data->tipo,
                    ':uuid' => $data->update_uuid,
                    ':usuario_uuid' => $data->usuario_uuid
                ];
            }else if(isset($data->uuid) && !empty($data->uuid)){
                $sql = "INSERT INTO telefone (uuid,usuario_id,usuario_uuid,contato_id,contato_uuid,numero,tipo) VALUES 
                (:uuid,:usuario_id,:usuario_uuid,:contato_id,:contato_uuid,:numero,:tipo);";

                $exec = [
                    ':uuid' => $data->uuid,
                    ':usuario_id' => $data->usuario_id,
                    ':usuario_uuid' => $data->usuario_uuid,
                    ':contato_id' => $data->contato_id,
                    ':contato_uuid' => $data->contato_uuid,
                    ':numero' => $data->numero,
                    ':tipo' => $data->tipo
                ];
            }else{
                throw new Exception("UUID do telefone não informado para atualização ou criação");
            }
            
            $this->db->execute($sql, $exec);
            
            $id = (isset($data->update_uuid)) ? $data->update_uuid : $this->db->getLastId();
            if(!($id > 0)){
                return (object)['success' => false, 'data' => ['return' => $id], 'message' => 'ID do novo registro não retornado'];
            }

            return (object)['success' => true, 'data' => $id];
        }catch(Exception $e){
            return (object)['success' => false, 'data' => [], 'message' => $e->getMessage()];
        }catch(\Error $e){
            return (object)['success' => false, 'data' => [], 'message' => $e->getMessage()];
        }
    }

    public function findById(int $id, string $fields = '*'){
        $sql = "SELECT $fields FROM telefone WHERE id = ?";
        $data = $this->db->fetch($sql, [$id]);
        if(!isset($data[0]->id)){
            return false;
        }
        return $data[0];
    }

    public function deleteByUuid(string $uuid, string $usuario_uuid){
        try{
            $sql = "DELETE FROM telefone WHERE telefone.uuid = ? AND telefone.usuario_uuid = ?;";
            $this->db->execute($sql, [$uuid,$usuario_uuid]);
            return (object)['success' => true];
        }catch(Exception $e){
            return (object)['success' => false,'message' => $e->getMessage()];
        }catch(\Error $e){
            return (object)['success' => false,'message' => $e->getMessage()];
        }
    }
}