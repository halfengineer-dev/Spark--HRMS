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
namespace app\modules\overtime\widgets;

use app\components\TBaseWidget;
use app\modules\overtime\models\Employee;
use app\modules\overtime\models\Record;

/**
 * This is just an example.
 */
class InvitationWidget extends TBaseWidget
{

    public $model;

    public $showInvitation = false;

    public $invitation = null;

    public $dayPassed = false;

    public function init()
    {
        parent::init();

        $this->invitation = Employee::find()->where([
            'record_id' => $this->model->id,
            'user_id' => \Yii::$app->user->identity->id
        ])->one();

        if (strtotime(date('Y-m-d')) > strtotime($this->model->date)) {
            $this->dayPassed = true;
        }

        if (in_array($this->model->state_id, [
            Record::STATE_ACTIVE,
            Record::STATE_NEW
        ]) && $this->invitation && ! $this->dayPassed && $this->invitation->type_id != Employee::TYPE_REQUESTED) {
            $this->showInvitation = true;
        }
    }

    public function renderHtml()
    {
        if ($this->showInvitation) {
            return $this->render('_view', [
                'invitation' => $this->invitation
            ]);
        }
    }
}
