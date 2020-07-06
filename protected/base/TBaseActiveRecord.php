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
use app\modules\favorite\models\Item as FavoriteItem;
use app\modules\workflow\models\Type as WorkflowType;
use app\modules\workflow\models\search\Lock;
use Yii;
use yii\db\ActiveRecord;
use yii\helpers\Url;
use yii\web\UploadedFile;
use app\components\helpers\TLogHelper;

/**
 * This is the generic model class
 */
class TBaseActiveRecord extends ActiveRecord
{
    use TLogHelper;

    public function isOwner()
    {
        return ($this->created_by_id == \Yii::$app->user->id);
    }

    public function isAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }
        if (Yii::$app->controller->module->id == 'employee' && ! User::hasDepartment('HR')) {
            return false;
        }
        if ($this instanceof User) {

            return ($this->id == Yii::$app->user->id);
        }
        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }

        if ($this->hasAttribute('user_id') && $this->user_id == Yii::$app->user->id) {
            return true;
        }
        if ($this->hasAttribute('manager_id') && $this->manager_id == Yii::$app->user->id) {
            return true;
        }
        if ($this->hasAttribute('assign_to_id') && $this->assign_to_id == Yii::$app->user->id) {
            return true;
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
        if ($this->hasAttribute('state_id')) {
            if (! $insert && ($this->oldAttributes['state_id'] != $this->state_id)) {
                $this->beforeStateChange($this->oldAttributes['state_id'], $this->state_id);
            }
        }
        return WorkflowType::beforeModelSave($this, $insert);
    }

    public function beforeStateChange($old_state_id, $state_id)
    {
        self::log("beforeStateChange from :$old_state_id  to :$state_id");
    }

    public function afterSave($insert, $changedAttributes)
    {
        if ($this->hasAttribute('state_id')) {
            $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

            if (! $insert && ($old_state != $this->state_id)) {
                $this->afterStateChange($old_state, $this->state_id);
            }
        }
        WorkflowType::afterModelSave($this, $insert, $changedAttributes);
        return parent::afterSave($insert, $changedAttributes);
    }

    public function afterStateChange($old_state_id, $state_id)
    {
        self::log("afterStateChange from :$old_state_id  to :$state_id");
    }

    public function afterDelete()
    {
        WorkflowType::afterModelDelete($this);
        return parent::afterDelete();
    }

    public function getIsLocked()
    {
        $query = Lock::find()->alias('l')
            ->joinWith('workflow as w')
            ->where([
            'w.model_type' => get_called_class(),
            'l.model_id' => $this->id,
            'l.state_id' => Lock::STATE_LOCKED
        ]);
        return $query->count();
    }

    public static function getMyFavorites()
    {
        return FavoriteItem::find()->cache()->where([
            'state_id' => FavoriteItem::STATE_ACTIVE,
            'created_by_id' => \Yii::$app->user->id
        ]);
    }

    public function getFavoriteItems()
    {
        return $this->hasMany(FavoriteItem::class, [
            'model_id' => 'id'
        ])
            ->andWhere([
            'model_type' => get_called_class(),
            'state_id' => FavoriteItem::STATE_ACTIVE
        ])
            ->cache();
    }

    public function getIsFavorite()
    {
        return FavoriteItem::find()->where([
            'model_type' => get_called_class(),
            'model_id' => $this->id,
            'state_id' => FavoriteItem::STATE_ACTIVE,
            'created_by_id' => \Yii::$app->user->id
        ])
            ->cache()
            ->count();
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

    public static function getSeconds($times)
    {
        return (strtotime($times) - strtotime('TODAY'));
    }

    public function getChangedContent($changedAttributes)
    {
        $msg = '';
        foreach ($changedAttributes as $key => $change) {
            if (! empty($change)) {

                $list = $this->attributeLabels();

                if ($key == 'state_id') {
                    $change = $list[$key] . ' : ' . $this->getStateOptions()[$change] . '==>' . $this->getState();
                } else if ($key == 'type_id') {
                    $change = $list[$key] . ' : ' . $this->getTypeOptions()[$change] . '==>' . $this->gettype();
                } else {
                    $change = $list[$key] . ' : ' . $change . '==>' . $this->$key;
                }

                $msg .= $change . PHP_EOL;
            }
        }
        return $msg;
    }

    public function isCreatedInDays(int $days)
    {
        $time = strtotime($this->created_on) + $days * 24 * 60 * 60 * 1000;
        if ($time > time()) {
            return true;
        }
        false;
    }
}
