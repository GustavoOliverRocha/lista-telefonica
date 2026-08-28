<?php

namespace Model;

use Database\DbConnect;
use Exception;

class Usuario{
    private DbConnect $db;
    /*public string $uuid;
    public string $nome;
    public string $login;
    public string $senha;*/

    public function __construct() {
        $this->db = new DbConnect;
    }

    public function save(object $data){
        try{
            $sql = "INSERT INTO usuario (uuid,nome,login,senha) VALUES (:uuid,:nome,:login,:senha);";

            $this->db->execute($sql,[
                $data->uuid,
                $data->nome,
                $data->login,
                $data->senha
            ]);

            $id = $this->db->getLastId();
            if(!($id > 0)){
                return (object)['success' => false, 'data' => ['return' => $id], ',message' => 'ID do novo registro não retornado'];
            }

            $newRow = $this->findById($id);
            if(!isset($newRow->id)){
                return (object)['success' => false, 'data' => ['return' => $newRow], ',message' => "Não foi possivel buscar o novo registro pelo ID $id"];
            }

            return (object)['success' => true, 'data' => $newRow];
        }catch(Exception $e){
            return (object)['success' => false, 'data' => [], ',message' => $e->getMessage()];
        }catch(\Error $e){
            return (object)['success' => false, 'data' => [], ',message' => $e->getMessage()];
        }

    }

    public function findById(int $id, string $fields = '*'){
        $sql = "SELECT $fields FROM usuario WHERE id = ?";
        $data = $this->db->fetch($sql, [$id]);
        if(!isset($data[0]->id)){
            return false;
        }
        return $data[0];
    }

    public function findByLogin(string $login, string $senha){
        $sql = "SELECT id,uuid,nome,login FROM usuario WHERE login = ? AND senha = ?;";
        $data = $this->db->fetch($sql, [$login,$senha]);
        if(!isset($data[0]->id)){
            return false;
        }
        return $data[0];
    }
}