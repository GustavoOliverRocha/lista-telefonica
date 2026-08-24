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

	static function files(string $key): object|bool{
		$cond = isset($_FILES[$key]['tmp_name']) && !empty($_FILES[$key]['tmp_name']) && $_FILES[$key]['error'] == 0; 
		if(!$cond){
			return false;
		}

		$_FILES[$key]['extension'] = strtolower(pathinfo($_FILES[$key]['name'], PATHINFO_EXTENSION));
		$_FILES[$key]['path'] = $_FILES[$key]['tmp_name'];

		return (object)$_FILES[$key];
	}
}