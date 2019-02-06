<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\controllers;

use Imagine\Image\ManipulatorInterface;
use app\components\TController;
use app\models\File;
use app\models\Page;
use yii\filters\AccessControl;
use yii\imagine\Image;
use yii\web\NotFoundHttpException;

class ImageController extends TController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => [
                            'crop',
                            'thumbnail',
                            'page',
                            'files',
                            
                        ],
                        'allow' => true,
                        'roles' => [
                            '*',
                            '?',
                            '@'
                        ]
                    ]
                
                ]
            ]
        ];
    }
    public function actionFiles($file)
    {
        $image_path = UPLOAD_PATH . 'files/' . $file;
        if (! file_exists($image_path))
            throw new NotFoundHttpException(\Yii::t('app', "File not found"));
            return \yii::$app->response->sendFile($image_path, $file);
    }
    
    
    public function actionPage($id, $title = null)
    {
        $model = Page::findOne($id);
        
        if (empty($model)) {
            return \Yii::$app->view->theme->getUrl('img/noimage.jpg');
        }
        $file = UPLOAD_PATH . $model->image_file;
        
        if (! is_file($file)) {
            return \Yii::$app->view->theme->getUrl('img/noimage.jpg');
        }
        return \Yii::$app->response->sendFile($file);
    }

    public function actionCrop($filename, $width, $height, $crop = true, $start = [0, 0])
    {
        $file = UPLOAD_PATH . $filename;
        
        if (file_exists($file) && ! is_dir($file)) {
            if ($crop == true) {
                return Image::crop($file, $width, $height, $start);
            } else {
                \Yii::$app->response->sendFile($file);
            }
        }
    }

    /*
     * const THUMBNAIL_INSET = 'inset';
     * const THUMBNAIL_OUTBOUND = 'outbound';
     *
     */
    public function actionThumbnail($filename, $width = 150, $height = 150, $mode = ManipulatorInterface::THUMBNAIL_OUTBOUND)
    {
        $file = UPLOAD_PATH . $filename;
        if (file_exists($file) && ! is_dir($file)) {
            return Image::thumbnail($file, $width, $height, $mode);
        }
    }

    protected function findModel($id)
    {
        if (($model = File::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
