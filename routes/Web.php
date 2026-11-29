<?php

use Controller\Teste\Test;
use Controller\Usuario\CadastroController AS UsuarioCadastroController; 
use Controller\Contato\ListaController AS ContatoListaController;
use Controller\Usuario\LoginController;
use Controller\IndexController;

return [
	'teste' => [Test::class, 'testee'],
	'usuario/validar' => [LoginController::class, 'validarSessao'],
	'usuario/cadastrar' => [UsuarioCadastroController::class,'cadastrar'],
	'usuario/logar' => [LoginController::class,'logar'],
	'usuario/logout' => [LoginController::class,'logout'],
	'contato/cadastrar' => [\Controller\Contato\CadastroController::class,'cadastrar'],
	'contato/remover' => [\Controller\Contato\CadastroController::class,'remover'],
	'contato/listar' => [ContatoListaController::class, 'getByUsuario'],

	'contato/telefones' => [\Controller\Telefone\ListaController::class, 'getByContato'],
	'telefone/cadastrar' => [\Controller\Telefone\CadastroController::class, 'cadastrar'],
	'telefone/remover' => [\Controller\Telefone\CadastroController::class, 'remover'],

	'home' => [IndexController::class, 'home'],
	'login' => [IndexController::class, 'login']
];

		
