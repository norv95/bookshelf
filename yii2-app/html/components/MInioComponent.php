<?php

namespace common\components;

use Aws\S3\S3Client;
use Yii;
use yii\base\Component;
use yii\web\UploadedFile;

/**
 * Компонент для работы с контентом корзин минио
 */
class MinioComponent extends Component
{
    private $s3Client;

    public function init()
    {
        parent::init();

        $this->s3Client = new S3Client([
            'version' => 'latest',
            'region' => Yii::$app->params['minio']['region'],
            'endpoint' => Yii::$app->params['minio']['endpoint'],
            'use_path_style_endpoint' => true,
            'credentials' => [
                'key' => Yii::$app->params['minio']['accessKey'],
                'secret' => Yii::$app->params['minio']['secretKey'],
            ]
        ]);
    }

    /**
     * Загрузка файла в Minio
     * @param $localPath
     * @param $remotePath
     * @return false
     */
    public function uploadFile($localPath, $remotePath)
    {
        try {
            $result = $this->s3Client->putObject([
                'Bucket' => Yii::$app->params['minio']['bucket'],
                'Key' => $remotePath,
                'SourceFile' => $localPath,
                'ACL' => 'public-read'
            ]);

            return $result->get('ObjectURL');
        } catch (\Exception $e) {
            Yii::error('S3 upload error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Загрузка из UploadedFile
     * @param UploadedFile $file
     * @param $remotePath
     * @return false
     */
    public function uploadFromUploadedFile(UploadedFile $file, $remotePath = null)
    {
        if ($remotePath === null) {
            $remotePath = 'uploads/' . date('Y/m/d') . '/' . uniqid() . '.' . $file->extension;
        }

        $tempPath = $file->tempName;
        return $this->uploadFile($tempPath, $remotePath);
    }

    /**
     * Получение URL файла
     * @param $key
     * @return mixed
     */
    public function getFileUrl($key)
    {
        return $this->s3Client->getObjectUrl(
            Yii::$app->params['minio']['bucket'],
            $key
        );
    }

    /**
     * Удаление файла
     * @param $key
     * @return bool
     */
    public function deleteFile($key)
    {
        try {
            $this->s3Client->deleteObject([
                'Bucket' => Yii::$app->params['minio']['bucket'],
                'Key' => $key,
            ]);
            return true;
        } catch (\Exception $e) {
            Yii::error('S3 delete error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Проверка существования файла
     * @param $key
     * @return mixed
     */
    public function fileExists($key)
    {
        return $this->s3Client->doesObjectExist(
            Yii::$app->params['minio']['bucket'],
            $key
        );
    }

    /**
     * Получение S3 клиента
     * @return mixed
     */
    public function getClient()
    {
        return $this->s3Client;
    }
}
