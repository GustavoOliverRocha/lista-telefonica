<?php

use Controller\Teste\Test;
use Controller\Usuario\CadastroController AS UsuarioCadastroController; 

return [
	'teste' => [Test::class, 'testee'],
	'usuario/cadastrar' => [UsuarioCadastroController::class,'cadastrar'],
	'usuario/logar' => [UsuarioCadastroController::class,'logar'],
];

		
