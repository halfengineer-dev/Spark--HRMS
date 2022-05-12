<?php
namespace app\modules\attendance\widgets;

use app\components\TBaseWidget;
use app\models\UserStatus;
use app\modules\attendance\models\Record;
use Yii;
use app\models\User;
use app\modules\pms\models\ProjectStatus;
use sjaakp\telex\Telex;
use sjaakp\telex\TelexAsset;

class Summary extends TBaseWidget
{

    private $_submittedProjectStatus = 0;

    private $_workingHours = 0;

    private $_submittedStatus = 0;

    private $_pendingTeamProjectStatus = 0;

    public function init()
    {
        parent::init();

        if (! isset($this->visible)) {
            $this->visible = true;
        }
        $view = $this->getView();
        TelexAsset::register($view);
        $this->_submittedProjectStatus = $this->getSubmittedProjectSatus();
        $this->_workingHours = $this->getUserWorkingHour();
        $this->_submittedStatus = $this->getStatusSubmitted();
        if (($this->_submittedProjectStatus == 0) && $this->_workingHours > 33480 && $this->_submittedStatus != 0) {
            $this->visible = false;
        }
        if (User::isAdmin()) {
            $this->visible = false;
        }
    }

    public function renderHtml()
    {
        if ($this->visible) {
            return $this->render('_summary', [
                'submittedProjectStatus' => $this->getSubmittedProjectSatus(),
                'workingHours' => $this->getUserWorkingHour(),
                'submittedStatus' => $this->getStatusSubmitted(),
                'pendingTeamProjectStatus' => $this->getPendingTeamProjectStatus()
            ]);
        }
    }

    protected function getUserWorkingHour()
    {
        $query = Record::find()->cache()
            ->where([
            'user_id' => Yii::$app->user->id,
            'state_id' => Record::STATE_PRESENT,
            'day' => date('Y-m-d', strtotime('-1 day', strtotime(date("Y-m-d"))))
        ])
            ->one();

        if ($query) {
            return $query->total_time;
        }

        return null;
    }

    protected function getSubmittedProjectSatus()
    {
        $query = ProjectStatus::find()->cache()
            ->where([
            'created_by_id' => Yii::$app->user->id
        ])
            ->andWhere([
            'in',
            'state_id',
            [
                ProjectStatus::STATE_SUBMITTED,
                ProjectStatus::STATE_REJECTED
            ]
        ]);

        return $query->cache()->count();
    }

    protected function getStatusSubmitted()
    {
        $query = UserStatus::find()->cache()
            ->where([
            'created_by_id' => Yii::$app->user->id
        ])
            ->andWhere([
            'like',
            'date',
            date('Y-m-d', strtotime('-1 day'))
        ]);

        return $query->count();
    }

    protected function getPendingTeamProjectStatus()
    {
        $query = \Yii::$app->user->identity->getProjectsManaged();
        return ProjectStatus::find()->where([
            'in',
            'project_id',
            $query->select('id')
        ])
            ->andWhere([
            'state_id' => ProjectStatus::STATE_SUBMITTED
        ])
            ->andWhere([
            'date' => date('Y-m-d')
        ])
            ->andWhere([
            '!=',
            'created_by_id',
            \Yii::$app->user->identity->id
        ])
            ->count();
    }
}