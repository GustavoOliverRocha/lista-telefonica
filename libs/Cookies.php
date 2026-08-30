<?php
namespace Libs;

class Cookies
{
	function __construct(){}

	static function get(string $key): mixed{
        if(!isset($_COOKIE[$key]) || empty($_COOKIE[$key])){
            return false;
        }
        
        return $_COOKIE[$key];
	}

    static function add(string $key,string $value,int $expiration = 3600){
        setcookie($key, $value, time() + $expiration);
    }

    static function drop(string $key){
        setcookie($key, '', time() - 3600, "/");
    }
}