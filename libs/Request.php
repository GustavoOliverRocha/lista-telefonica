<?php
namespace Libs;

class Request
{
	function __construct(){}

	static function get(string $key, string $parse = ''): mixed{
		if(!isset($_GET[$key])){
			return false;
		}

		if(!$parse){
			return $_GET[$key];
		}

		return parseVal($_GET[$key], $parse);
	}

	static function post(string $key, string $parse = ''): mixed{
		if(!isset($_POST[$key])){
			return false;
		}

		if(!$parse){
			return $_POST[$key];
		}

		return parseVal($_POST[$key], $parse);
	}

	static function file(string $key, array $allowedExtensions = []): object|bool{
		$cond = isset($_FILES[$key]['tmp_name']) && !empty($_FILES[$key]['tmp_name']) && $_FILES[$key]['error'] == 0; 
		if(!$cond){
			return false;
		}

		$_FILES[$key]['extension'] = strtolower(pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION));
		$_FILES[$key]['path'] = $_FILES[$key]['tmp_name'];

		if(!empty($allowedExtensions) && !in_array($_FILES[$key]['extension'], $allowedExtensions, true)){
			throw new \Exception("Extensão de arquivo não permitida. Permitidas: " . implode(', ', $allowedExtensions));
			//return false;
		}

		return (object)$_FILES[$key];
	}
	
	static function payload(string $key, string $parse = ''): mixed{
		if(!isset($_POST['payload']) || empty($_POST['payload'])){
			$payload = file_get_contents("php://input");
			$inputs = json_decode($payload, true);
			$_POST['payload'] = $inputs;
		}

		if(!isset($_POST['payload'][$key])){
			return false;
		}

		if(!$parse){
			return $_POST['payload'][$key];
		}

		return parseVal($_POST['payload'][$key], $parse);
	}

	public static function validarMetodo(array $metodosPermitidos): void
	{
		$metodoAtual = $_SERVER['REQUEST_METHOD'];

		$metodosPermitidos = array_map(
			'strtoupper',
			$metodosPermitidos
		);

		if (!in_array($metodoAtual, $metodosPermitidos, true)) {
			http_response_code(405);

			header('Content-Type: application/json');

			echo json_encode([
				'erro' => 'Método HTTP não permitido'
			]);

			exit;
		}
	}
}