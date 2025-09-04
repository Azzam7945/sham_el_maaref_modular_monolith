<?php

namespace App\Helpers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class FileHelper{


    public static function uploade(string $dir,$image ){

        $imageName = time(). '_' .$image->getClientOriginalName();
        $imageName = str_replace(' ','_',$imageName);
        if(!Storage::disk('public')->exists($dir)){
            Storage::disk('public')->makeDirectory($dir);
        }

        $imagePath = 'storage/' . $dir . '/' . $imageName;
        Storage::disk('public')->putFileAs($dir, $image ,$imageName);

        return $imagePath;

    }


    public static function update(string $dir,$newImage = null ,$oldImage = null){

        if ($oldImage) {
            self::delete($oldImage);
        }

        $imageName = time() . '_' . $newImage->getClientOriginalName();
        $imageName = str_replace(' ', '_', $imageName);

        if (!Storage::disk('public')->exists($dir)) {
            Storage::disk('public')->makeDirectory($dir);
        }

        $imagePath = 'storage/' . $dir . '/' . $imageName;
        Storage::disk('public')->putFileAs($dir, $newImage ,$imageName);

        return $imagePath;

    }

    public static function multiUpdate(string $dir, $new_attachments = [], $old_attachments)
    {
        if (empty($new_attachments)) {
            return $old_attachments;
        }

        if (!empty($old_attachments)) {
            $old_attachment_names = json_decode($old_attachments, true);

            foreach ($old_attachment_names as $old_attachment) {
                self::delete($old_attachment);
            }
        } else {
            $old_attachment_names = [];
        }

        $newAttachmentNames = [];
        foreach ($new_attachments as $attachment) {
            $newAttachmentNames[] = self::upload($dir, $attachment);
        }

        return json_encode($newAttachmentNames);
    }


    public static function delete($file){

        File::delete($file);
    }

    public static function userDefaultImage()
    {
        return self::defaultStorageImagePath();
    }

    protected static function imageStoragePath(string $dir, $fileName)
    {
        return Storage::disk('public')->url($dir . $fileName);
    }

    protected static function defaultStorageImagePath()
    {
        return asset('assets/img/default.png');
    }

    protected static function decodeAttachmentNames($attachmentNames)
    {
        return json_decode($attachmentNames, true) ?? [];
    }

    public static function getOriginalName($uniqueName)
    {
        $parts = explode('_', $uniqueName);
        return end($parts);
    }

}
