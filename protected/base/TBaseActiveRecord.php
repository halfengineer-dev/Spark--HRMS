<?php
namespace app\base;

use app\models\User;
use Yii;
use yii\db\ActiveRecord;
use yii\helpers\Url;
use app\modules\comment\models\Comment;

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
        if (! User::isGuest())
            return true;

        if ($this instanceof User) {
            if ($this->hasAttribute('id'))
                return ($this->id == Yii::$app->user->id);
        }
        if ($this->hasAttribute('created_by_id'))
            return ($this->created_by_id == Yii::$app->user->id);

        if ($this->hasAttribute('user_id'))
            return ($this->user_id == Yii::$app->user->id);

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

    public function getComments()
    {
        return $this->hasMany(Comment::class, [
            'model_id' => 'id'
        ])->andWhere([
            'model_type' => get_called_class()
        ]);
    }

    public static function listData($data, $key = 'id', $func = null)
    {
        $result = [];
        foreach ($data as $element) {
            $result[$key] = is_null($func) ? $element : $element->$func();
        }
        return $result;
    }
}
