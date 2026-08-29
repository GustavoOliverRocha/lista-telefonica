<?php

namespace Libs;

class Media
{
    const FULL_URL = BASE_URL . '/media';
    const FULL_DIR = BASE_DIR . DIRECTORY_SEPARATOR . 'media';

    public function __construct(){}

    public static function upload(object $file, string $path, string $prefix = ''): object|bool{
        $newFileName = $prefix . gerarUuid() . '.' . $file->extension;

        $url = ltrim($path, DIRECTORY_SEPARATOR);
        
        $fileDir = self::FULL_DIR . DIRECTORY_SEPARATOR . $url . DIRECTORY_SEPARATOR;
        if(!is_dir($fileDir)){
            mkdir($fileDir, 0777, true);
        }

        $url .= DIRECTORY_SEPARATOR . $newFileName;

        $newFilePath = $fileDir . $newFileName;
        
        if(!move_uploaded_file($file->path, $newFilePath)){
            return (object)[
                'success' => false,
                'message' => 'Falha ao mover o arquivo para o destino'
            ];
        }

        return (object)[
            'success' => true,
            'name' => $newFileName,
            'path' => $newFilePath,
            'url' => $url,
            'extension' => $file->extension,
            'size' => filesize($newFilePath)
        ];
    }

    static function getNoPicUrl(){
        return self::FULL_URL . '/icons/nopic.png';
    }
}