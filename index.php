<?php

@header('Access-Control-Allow-Origin: *');
@header("Access-Control-Allow-Headers: Content-Type");
@setlocale(LC_ALL, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
@date_default_timezone_set('America/Sao_Paulo');
@ini_set('display_errors', 1);
@error_reporting(E_ALL);//Exibir todo tipo de erro
//@error_reporting(0); //Não mostrar erro






require_once 'config/config.php';

function dd(mixed $data, bool $stop = true){
     echo "<pre>"; print_r($data); echo "</pre>";
     if($stop){
          exit;
     }
}

function responseJson(bool $status, mixed $data = null, int $code = 200){
     header('Content-Type: application/json; charset=utf-8'); 
     echo json_encode([
          'success' => $status,
          'data' => $data,
     ]); 
     http_response_code($code);
     exit;
}

function gerarUuid(): string
{
    $data = random_bytes(16);

    // Define versão 4
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);

    // Define variante RFC 4122
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}

function MyAutoload(mixed $className) {
    //echo "Classe: $className".'<br>';
    $parts = explode('\\', $className);
   // dd($parts,1);
    // Pega o nome do arquivo (a última parte do namespace)
    $filename = array_pop($parts) . '.php';

    // Transforma os diretórios em minúsculas, se quiser
    $directories = implode(DIRECTORY_SEPARATOR, array_map('strtolower', $parts));

    // Monta o caminho final
    $className = $directories . DIRECTORY_SEPARATOR . $filename;
    $ds = DIRECTORY_SEPARATOR;
    $class_found = false;
    
     $folders = [
          'controller',
          'model',
          'libs',
          'database'
     ];

     foreach($folders as $folder){
          $dir =  $folder . $ds;
          $class_file = $className /*. ".php"*/;
          $path = $class_file;

          if(file_exists($path)){
               $class_found = true;
               //addToJsonMap($class_file, $dir);
               require_once($path);
               break;
          }
     }

     if(!$class_found){
          echo "Não encontrou $path <br>";
     }
}

spl_autoload_register('MyAutoload');

require_once "routes/RouteManager.php";
(new RouteManager)->dispatch();