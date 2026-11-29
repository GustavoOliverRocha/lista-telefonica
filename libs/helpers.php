<?php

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

function parseVal(mixed $var, string $type): mixed{
     $var = match ($type) {
          'int' => intval($var),
          'float' => floatval($var),
          'bool' || 'boolean' => boolval($var),
          default => 4,
     };

     return $var;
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

function baseUrl(): string
{
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'];
    $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    
    return $protocol . $host . $scriptDir;
}

function abort_if(bool $condicao, string $message, $exceptionClass = Exception::class){
	if($condicao){
		throw new $exceptionClass($message);
	}
}