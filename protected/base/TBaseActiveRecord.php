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
use app\modules\comment\models\Comment;
use app\modules\workflow\models\Type as WorkflowType;
use Yii;
use yii\db\ActiveRecord;
use yii\helpers\Url;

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

        if ($this instanceof User) {

            if ($this->hasAttribute('id')) {
                return ($this->id == Yii::$app->user->id);
            }
        }
        if ($this->hasAttribute('created_by_id')) {
            return ($this->created_by_id == Yii::$app->user->id);
        }

        if ($this->hasAttribute('user_id')) {
            return ($this->user_id == Yii::$app->user->id);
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

    public function getFiles()
    {
        return $this->hasMany(File::className(), [
            'model_id' => 'id'
        ])->andWhere([
            'model_type' => self::className()
        ]);
    }

    public function getComments()
    {
        return $this->hasMany(Comment::class, [
            'model_id' => 'id'
        ])->andWhere([
            'model_type' => get_class($this)
        ]);
    }

    public static function listData($data, $key = 'id', $func = null)
    {
        $result = [];
        foreach ($data as $element) {
            if ($func instanceof \Closure) {
                $result[$key] = $element->$func();
            } elseif ($element->hasProperty($func)) {
                $result[$key] = $element->func;
            } else {
                $result[$key] = $element;
            }
        }
        return $result;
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

    public static function log($strings)
    {
        if (php_sapi_name() == "cli") {
            echo $strings . PHP_EOL;
        } else {
            Yii::debug($strings);
        }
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

    public static function massDelete($action = 'delete')
    {
        $Ids = \Yii::$app->request->post('ids', []);
        $response['status'] = 'OK';
        if (! empty($Ids)) {
            try {
                foreach ($Ids as $Id) {
                    $model = self::findOne($Id);
                    if (! empty($model) && ($model instanceof ActiveRecord)) {
                        if ($action == 'delete') {
                            if (($model instanceof User) && ($model->id == \Yii::$app->user->id)) {
                                throw new \Exception('Could not delete');
                            } else {
                                $model->delete();
                            }
                        } else {
                            throw new \Exception('Delete Action not performed');
                        }
                    }
                }
            } catch (\Exception $e) {
                $response['status'] = 'NOK';
                $response['error'] = $e->getMessage();
            }
        }
        \Yii::$app->response->format = 'json';
        return $response;
    }
}
