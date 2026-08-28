<?php

use Controller\Teste\Test;
use Controller\Usuario\CadastroController AS UsuarioCadastroController; 
use Controller\Contato\ListaController AS ContatoListaController;
use Controller\Usuario\LoginController;

return [
	'teste' => [Test::class, 'testee'],
	'usuario/validar' => [LoginController::class, 'validarSessao'],
	'usuario/cadastrar' => [UsuarioCadastroController::class,'cadastrar'],
	'usuario/logar' => [LoginController::class,'logar'],
	'contato/cadastrar' => [\Controller\Contato\CadastroController::class,'cadastrar'],
	'contato/remover' => [\Controller\Contato\CadastroController::class,'remover'],
	'contato/listar' => [ContatoListaController::class, 'getByUsuario'],
];

		
