<?php

namespace App\Classes;

use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class FileUpload
{
    
    public static function upload($file, $folder) {

        $file_path = $file->store($folder, 's3');
        
        $url = Storage::disk('s3')->url($file_path);

        return $url;
    }
  
}