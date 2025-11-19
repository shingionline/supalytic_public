<?php

namespace App\Classes;

use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class ImageClass
{
    public static function uploadResize($s3_folder, $filename)
    {
        $localPath = 'images/' . $filename;
        $s3Path = $s3_folder . '/' . $filename;

        $contents = Storage::disk('local')->get($localPath);

        Storage::disk('s3')->put($s3Path, $contents);

        return Storage::disk('s3')->url($s3Path);
    }

    public static function uploadOnly($folder, $file)
    {
        $file_path = $file->store($folder, 's3');

        $url = Storage::disk('s3')->url($file_path);

        return $url;
    }

    public static function uploadImage($folder, $file, $width, $height, $type = null)
    {

        // store on s3
        $file_path = $file->store($folder, 's3');

        // get from s3
        $contents = Storage::disk('s3')->get($file_path);

        // resize
        $image = Image::make($contents);

        if ($type == 'logo') {
            $image->resize(300, null, function ($constraint) {
                $constraint->aspectRatio();
            });
        } else if ($type == 'article') {

            $image->resize($image->width(), $image->height(), function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
        } else {
            $image->fit($width, $height);
        }

        $resource = $image->stream()->detach();

        // back to s3
        Storage::disk('s3')->put($file_path, $resource);

        $url = Storage::disk('s3')->url($file_path);

        return $url;
    }
}
