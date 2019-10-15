<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
namespace app\base;

use app\models\File;
use app\models\User;
use app\modules\favorite\models\Item;
use app\modules\workflow\models\Type as WorkflowType;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\ActiveRecord;
use yii\helpers\Url;
use yii\web\UploadedFile;

/**
 * This is the generic model class
 */
class TBaseActiveRecord extends ActiveRecord
{

    public function isOwner()
    {
        return ($this->created_by_id == \Yii::$app->user->id);
    }

    public function isAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }
        
        if ( Yii::$app->controller->module == 'employee'  && User::hasDepartment('HR'))
        {
            return true;
        }

        if ($this instanceof User) {

            return ($this->id == Yii::$app->user->id);
        }
        if ($this->hasAttribute('created_by_id')) {
            return ($this->created_by_id == Yii::$app->user->id);
        }

        if ($this->hasAttribute('user_id')) {
            return ($this->user_id == Yii::$app->user->id);
        }
        if ($this->hasAttribute('manager_id')) {
            return ($this->manager_id == Yii::$app->user->id);
        }
        if ($this->hasAttribute('assign_to_id')) {
            return ($this->assign_to_id == Yii::$app->user->id);
        }

        return false;
    }

    public static function getExtUrlBase()
    {
        if (isset(Yii::$app->params['extBaseUrl'])) {
            return Yii::$app->params['extBaseUrl'];
        }
        return Url::home(true);
    }

    public static function getExtUrl($url)
    {
        return str_replace(Url::home(true), self::getExtUrlBase(), $url);
    }

    public function getDate()
    {
        return Yii::$app->formatter->asDate(time(), 'long');
    }

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
            return false;
        }
        return WorkflowType::beforeModelDelete($this);
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        if (! $insert && ($this->oldAttributes['state_id'] != $this->state_id)) {
            $this->beforeStateChange($this->oldAttributes['state_id'], $this->state_id);
        }
        return WorkflowType::beforeModelSave($this, $insert);
    }

    public function beforeStateChange($old_state_id, $state_id)
    {
        self::log("beforeStateChange from :$old_state_id  to :$state_id");
    }

    public function afterStateChange($old_state_id, $state_id)
    {
        self::log("afterStateChange from :$$old_state_id  to :$state_id");
    }

    public function afterSave($insert, $changedAttributes)
    {
        if (! $insert && ($this->oldAttributes['state_id'] != $this->state_id)) {
            $this->beforeStateChange($this->oldAttributes['state_id'], $this->state_id);
        }
        WorkflowType::afterModelSave($this, $insert, $changedAttributes);
        return parent::afterSave($insert, $changedAttributes);
    }

    public function afterDelete()
    {
        WorkflowType::afterModelDelete($this);
        return parent::afterDelete();
    }

    public static function favorite()
    {
        $query = get_called_class()::find()->alias('t');

        $subQuery = Item::find()->alias('f')
            ->select('f.model_id')
            ->where([
            'f.created_by_id' => \Yii::$app->user->id,
            'f.state_id' => Item::STATE_ACTIVE,
            'f.model_type' => get_called_class()
        ]);

        $query->andWhere([
            'in',
            't.id',
            $subQuery
        ]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        return $dataProvider;
    }

    public function getIsFavorite()
    {
        return Item::findOne([
            'model_type' => get_called_class(),
            'model_id' => $this->id,
            'state_id' => Item::STATE_ACTIVE,
            'created_by_id' => \Yii::$app->user->id
        ]);
    }

    public function saveUploadedFileModel($model, $attribute = 'image_file', $old = null)
    {
        $uploaded_file = UploadedFile::getInstance($model, $attribute);
        if ($uploaded_file != null) {
            $file = File::add($model, $uploaded_file);
            $model->$attribute = $file->key;
            return true;
        }
        return false;
    }

    public static function log($strings)
    {
        if (php_sapi_name() == "cli") {
            echo $strings . PHP_EOL;
        } else {
            Yii::debug($strings);
        }
    }
}
