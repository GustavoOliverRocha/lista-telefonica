<?php 

namespace Libs;

use Exception;

class View
{
	/**
	 * Renderiza a pagina da view
	 * @param string $dir Caminho da pagina dentro da view
	 * @param array $data Dados que vão preencher a view
	 */
	public static function render(string $dir, array $data = [], bool $compress = false)
	{
		try{
			$html = ''; // Conteudo inteiro do arquivo
			$import_regex_patern = "/@import\(([^)]+)\)/"; // regex dos trechos com @import
			$dir = str_replace('.',DIRECTORY_SEPARATOR, $dir);
			$trueFileDir = 'views'.DIRECTORY_SEPARATOR. $dir;
			$imports = [];

			$data = self::set_data_main_vars($data);

			if(!preg_match("/.php/", $trueFileDir)){
				$trueFileDir .= '.php';
			}

			abort_if(!is_file($trueFileDir), 'View File: "'.$trueFileDir.'" not Found');

			ob_start();
				require_once $trueFileDir;
				$html = ob_get_contents();
			ob_end_clean();

			// Se for encontrado um @import($caminho) vai trocar todos pelo conteúdo dos arquivos HTML que forem encontrados
			if(preg_match_all($import_regex_patern, $html, $imports)){//echo "Achou import"; dd($imports);
				$html = self::set_imports($imports, $html);
			}

			// Inserindo dados dentro do HTML
			if(!empty($data)){
				$html = self::set_variables($html, $data, $trueFileDir);
			}		

			// EXPERIMENTAL: Comprimir a pagina HTML (remover espaço e quebras de linha) pra deixar leve
			if($compress){
				$html = self::compressHtml($html);
			}

			echo $html;
					/*echo "<pre>";
					print_r($imports);*/
		} catch(Exception $error){
			echo $error->getMessage();
		}
	}
	
	private static function set_variables(string $view, array $data, string $view_dir = ''): string{
		foreach($data as $k => $d){
			// Se for passado um objeto ou array associatido vai percorrer todos os campos e inserir os valores
			if(is_object($d) || is_array($d)){
				foreach($d as $key => $value){
					if(!is_null($value) && !is_object($value) && !is_array($value)){
						$view = str_replace('[['.$key.']]', $value, $view);
					}
				}
			}else{
				$view = str_replace('[['.$k.']]', $d, $view);
			}
		}
		
		//Verificando se sobrou alguma variavel não preenchida
		if(preg_match('/\[\[(.*?)\]\]/', $view, $matches)){
			throw new Exception("Declared variable: '.$matches[0].' but not found in the view: '$view_dir'");
		}

		return $view;
	}

	private static function set_imports(array $imports, string $html): string{
		if(!isset($imports[0]) || empty($imports[0])){
			return $html;
		}

		$imports = $imports[0];

		foreach($imports as $i){
			$import_view_dir = str_replace(")","",str_replace("@import(","",$i));
			$import_view_dir = str_replace('.', DIRECTORY_SEPARATOR , $import_view_dir);
			$import_view_dir = 'views' . DIRECTORY_SEPARATOR . $import_view_dir . '.php';

			$import_view = self::import($import_view_dir);
			$html = str_replace($i, $import_view, $html);
		}

		return $html;
	}

	private static function import(string $dir): string
	{
		if(!is_file($dir)){
			throw new Exception('Imported View File: "'.$dir.'" not found');
		}

		$html = '';

		ob_start();
			require $dir;
			$html = ob_get_contents();
		ob_end_clean();

		return $html;
	}

	private static function compressHtml(string $html): string {
		// Remove quebras de linha, espaços e tabs
		$compressedHtml = preg_replace('/\s+/', ' ', $html);
		
		// Remove espaços antes de tags e depois de tags
		$compressedHtml = preg_replace('/\s*(<\/?[^>]+>)\s*/', '$1', $compressedHtml);
	
		return $compressedHtml;
	}

	// Inclusão de dados padrões que vão ser usados com muita frequência no sistema
	private static function set_data_main_vars(array $data = []): array{
		$data['__MAIN__'] = [
			'baseUri' => baseUrl(),
			'baseUriApi' => baseUrl()
		];

		return $data;
	}
}