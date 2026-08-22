<?php

function dd(mixed $data, bool $stop = true){
     echo "<pre>"; print_r($data); echo "</pre>";
     if($stop){
          exit;
     }
}

function responseJson(bool $status, mixed $data, int $code = 400){
     header('Content-Type: application/json; charset=utf-8'); 
     echo json_encode([
          'success' => $status,
          'data' => $data,
          'status' => $code
     ]); exit;
}