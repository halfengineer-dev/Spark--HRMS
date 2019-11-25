<?php
namespace app\modules\attendance\widgets;

use app\components\TBaseWidget;
use app\models\UserStatus;
use app\modules\attendance\models\Record;
use Yii;
use app\models\User;

class Summary extends TBaseWidget
{

    private $_rejectedUserStatus = 0;

    private $_workingHours = 0;

    private $_submittedStatus = 0;

    public function init()
    {
        parent::init();

        if (! isset($this->visible)) {
            $this->visible = true;
        }

        $this->_rejectedUserStatus = $this->getRejectedUserSatus();
        $this->_workingHours = $this->getUserWorkingHour();
        $this->_submittedStatus = $this->getStatusSubmitted();

        if (($this->_rejectedUserStatus <= 0) && (($this->_workingHours > '33480' && $this->_submittedStatus != 0) || (date('l', strtotime('-1 day')) == 'Sunday'))) {
            $this->visible = false;
        }

        if (User::isAdmin()) {
            $this->visible = false;
        }
    }

    public function renderHtml()
    {
        return $this->render('_summary', [
            'rejectedUserStatus' => $this->getRejectedUserSatus(),
            'workingHours' => $this->getUserWorkingHour(),
            'submittedStatus' => $this->getStatusSubmitted()
        ]);
    }

    protected function getUserWorkingHour()
    {
        $query = Record::find()->where([
            'user_id' => Yii::$app->user->id,
            'state_id' => Record::STATE_PRESENT,
            'day' => date('Y-m-d', strtotime('-1 day', strtotime(date("Y-m-d"))))
        ])->one();

        if ($query) {
            return $query->total_time;
        }

        return null;
    }

    protected function getRejectedUserSatus()
    {
        $query = UserStatus::find()->where([
            'created_by_id' => Yii::$app->user->id
        ])->andWhere([
            'in',
            'state_id',
            [
                UserStatus::STATE_SUBMITTED,
                UserStatus::STATE_REJECTED
            ]
        ]);

        return $query->count();
    }

    protected function getStatusSubmitted()
    {
        $query = UserStatus::find()->where([
            'created_by_id' => Yii::$app->user->id
        ])->andWhere([
            'like',
            'date',
            date('Y-m-d', strtotime('-1 day'))
        ]);

        return $query->count();
    }
}