<?php

namespace app\components\helpers;

use yii\base\InvalidConfigException;
use yii\web\UploadedFile;

class FileHelper extends \yii\helpers\FileHelper
{
    /**
     * Get MIME type by string
     * @param string $string
     * @return false|string
     * @throws InvalidConfigException
     */
    public static function getMimeTypeByString($string)
    {
        if (!extension_loaded('fileinfo')) {
            throw new InvalidConfigException('The fileinfo PHP extension is not installed.');
        }

        $handle = finfo_open();
        $mimeType = finfo_buffer($handle, $string, FILEINFO_MIME_TYPE);
        finfo_close($handle);
        return $mimeType;
    }

    public static function getLocalContent($path)
    {
        $file = \Yii::getAlias('@app/web').$path;
        return file_get_contents($file);
    }

    /**
     * Get uploaded file content
     * @param string $fileName
     * @return string|null
     */
    public static function getUploadedFileContent($fileName)
    {
        $uploadedFile = UploadedFile::getInstanceByName($fileName);

        if (!$uploadedFile || $uploadedFile->hasError) {
            return null;
        }

        return file_get_contents($uploadedFile->tempName);
    }
}