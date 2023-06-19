<?php

/**
 * Company: ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * Author : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\models;

use app\modules\storage\models\File as StorageFile;

/**
 *
 * @inheritdoc
 */
class File extends StorageFile
{

    public static function getImageFile($model = null)
    {
        if (! empty($model)) {
            return File::find()->where([
                'model_id' => $model->id,
                'model_type' => get_class($model),
                'type_id' => File::TYPE_IMAGE
            ])
                ->orderBy([
                'id' => SORT_DESC
            ])
                ->one();
        }
    }
}