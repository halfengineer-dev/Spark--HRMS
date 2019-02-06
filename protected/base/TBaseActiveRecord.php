<?php
namespace app\base;

use app\models\Currency;
use app\models\Project;
use app\models\ProjectInvitation;
use app\models\ProjectRole;
use app\models\ProjectTeam;
use app\models\Task;
use app\models\User;
use Yii;
use yii\db\ActiveRecord;
use yii\db\ActiveQuery;

/**
 * This is the generic model class
 */
class TBaseActiveRecord extends ActiveRecord
{

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;
        
        if ($this instanceof User) {
            return ($this->id == Yii::$app->user->id);
        }
        
        if ($this instanceof ProjectTeam) {
            if (\Yii::$app->controller->action->id == 'delete') {
                return ($this->isOwner());
            }
        }
        
        if (\Yii::$app->controller->action->id == 'update' || \Yii::$app->controller->action->id == 'delete') {
            return ($this->created_by_id == Yii::$app->user->id);
        }
        
        if ($this instanceof ProjectInvitation) {
            if ($this->hasAttribute('email') || $this->hasAttribute('created_by_id'))
                return ($this->email == Yii::$app->user->identity->email) || ($this->created_by_id == Yii::$app->user->id);
        }
        if ($this->hasAttribute('project_id')) {
            return Yii::$app->user->identity->isProjectUser($this->project_id);
        }
        if ($this instanceof Project) {
            return Yii::$app->user->identity->isProjectUser($this->id);
        }
        if ($this instanceof Task) {
            if ($this->hasAttribute('assign_to_id'))
                return ($this->assign_to_id == Yii::$app->user->id);
        }
        
        if ($this->hasAttribute('created_by_id'))
            return ($this->created_by_id == Yii::$app->user->id);
        
        if ($this->hasAttribute('user_id'))
            return ($this->user_id == Yii::$app->user->id);
        
        return false;
    }

    public function isOwner()
    {
        $teamsuserid = ProjectTeam::find()->where([
            'project_id' => $this->project_id,
            'user_id' => \Yii::$app->user->id
        ])->all();
        if ($teamsuserid) {
            foreach ($teamsuserid as $project) {
                if ($project->role_id == ProjectRole::OWNER)
                    return true;
            }
        }
        return false;
    }

    public function getExchangedAmount($attribute = null, $auto = true)
    {
        $currency = 'USD';
        $amount = 0;
        if ($attribute == null) {
            if ($this->hasAttribute('amount'))
                $attribute = 'amount';
        }
        
        $currency_model = null;
        if ($this->hasAttribute('currency_type') && isset($this->currency_type))
            $currency_model = Currency::getByType($this->currency_type);
        
        if ($this->hasAttribute('currency') && isset($this->currency))
            $currency_model = Currency::getByType($this->currency);
        
        if ($this->hasAttribute('currency_id') && isset($this->currency_id))
            $currency_model = Currency::getByType($this->currency_id);
        
        if ($currency_model == null) {
            $currency_model = Currency::getByName($currency);
        }
        $currency = $currency_model->name;
        
        $amount = isset($this->$attribute) ? $this->$attribute : 0;
        
        if ($auto && $currency !== 'USD') {
            $amount = $amount / $currency_model->ex_rate;
            $currency = 'USD';
        }
        
        return round($amount);
    }

    public function isUserInTeam()
    {
        $project_id = ProjectTeam::find()->select([
            'project_id'
        ])->where([
            'user_id' => \Yii::$app->user->id
        ]);
        return $project_id;
    }

    public function getHourToMinute($time)
    {
        $time_split = explode(':', $time);
        $hour = $time_split[0];
        $min = $time_split[1];
        $hourmin = $hour * 60;
        $total_min = $hourmin + $min;
        return $total_min;
    }

    public function getMinuteToHour($total_min)
    {
        $format = '%02d:%02d';
        if ($total_min < 1) {
            return;
        }
        $hours = floor($total_min / 60);
        $minutes = ($total_min % 60);
        return sprintf($format, $hours, $minutes);
    }

    public static function myProjectDetail($attribute = 'project_id', $id)
    {
        return Yii::createObject(ActiveQuery::className(), [
            get_called_class()
        ])->andWhere([
            $attribute => $id
        ]);
    }
}
