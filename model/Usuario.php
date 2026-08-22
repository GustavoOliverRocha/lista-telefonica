<?php

namespace Model;

use Database\DbConnect;

class Usuario{
    private DbConnect $db;
    public function __construct() {
        $this->db = new DbConnect;
    }

    public function save(string $uuid, string $nome, string $login, string $senha){
        $sql = "INSERT INTO usuario (uuid,nome,login,senha) VALUES (?,?,?,?);";
        
        $return = $this->db->execute($sql,[$uuid,$nome,$login,$senha]);
        $id = $this->db->getLastId();
        $newRow = $this->findById($id);
        dd($newRow);
        return $return;
    }

    public function findById(int $id, string $fields = '*'){
        $sql = "SELECT $fields FROM usuario WHERE id = ?";
        $data = $this->db->execute($sql, [$id]);
        if(!isset($data->data[0]->id)){
            return false;
        }

        return $data;
    }
}