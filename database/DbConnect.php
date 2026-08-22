<?php

namespace Database;

use PDO;

class DbConnect
{
    private PDO $con;

    function __construct()
    {
        try{
            $this->con = new PDO("mysql:host=".DB_HOST.";port=".DB_PORT.";dbname=".DB_NAME, DB_USER, DB_PASSWORD); 
            $this->con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->con->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            return $this->con;
        }catch(\PDOException $e){
            responseJson(0,['message' => $e->getMessage()], 500);
        }
    }

    public function execute(string $sql,array $values = [])
    {
        try{
            $exec = $this->con->prepare($sql);
            $data = [];
            if(!empty($values)){
                $exec->execute($values);
            }else{
                $exec->execute();
            }
            $data = $exec->fetchAll(\PDO::FETCH_OBJ);
            return (object)['success' => 1, 'data' => $data];
        } catch(\PDOException $e){
            return (object)['success' => 0, 'message' => $e->getMessage()];
        }

    }

    public function exec(string $sql){
        try{
            $exec = $this->con->exec($sql);
            return (object)['success' => 1, 'data' => $exec];
        } catch(\PDOException $e){
            return (object)['success' => 0, 'message' => $e->getMessage()];
        }
    }
    
    public function getLastId(){
        return $this->con->lastInsertId(); 
    }
}