<?php
namespace Libs;

use Libs\Cookies;

class Session
{
	function __construct(){}

	static function get(): mixed{
        $accessToken = Cookies::get('access_token');
        if(!$accessToken){
            $accessToken = Request::get('access_token');
            if(!$accessToken){
                return false;
            }
            return false;
        }

        $jwt = Jwt::decode($accessToken);
        if(is_null($jwt) || empty($jwt)){
            return false;
        }

        return $jwt;
	}

    static function getUsuario(){
        $session = self::get();
        if(!isset($session->data->usuario->id) || empty($session->data->usuario->id)){
            return false;
        }

        return $session->data->usuario;
    }

    static function validarSessao(){
        $accessToken = self::getUsuario();
        if(!$accessToken){
            responseJson(false,['session' => false, 'message' => 'Sessão não encontrada']);
        }   

        // Dados publicos do usuário
        $user = [
            'nome' => $accessToken->nome,
           // 'login' => $accessToken->login,
        ];

        responseJson(true,['session' => true, 'message' => 'Sessão encontrada', 'user' => $user, 'sess' => Cookies::get('access_token')]);
    }
}