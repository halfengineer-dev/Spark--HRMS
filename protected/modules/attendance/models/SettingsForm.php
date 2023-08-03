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
namespace app\modules\attendance\models;

use app\components\helpers\TArrayHelper;
use app\modules\settings\models\SettingsFormCommon;

/**
 * ReplyForm is the model behind the reply form.
 */
class SettingsForm extends SettingsFormCommon
{

    public $enable = 1;

    public $useUserStatustimeForAttendace = 0;

    public $markAbsentifProjectStatusRejected = 0;

    public $markPresentFromFeeds = 0;

    /**
     *
     * @return array the validation rules.
     */
    public function rules()
    {
        return TArrayHelper::merge(parent::rules(), [
            [
                [
                    'useUserStatustimeForAttendace'
                ],
                'required'
            ],
            [
                [
                    'useUserStatustimeForAttendace',
                    'enable',
                    'markAbsentifProjectStatusRejected',
                    'markPresentFromFeeds'
                ],
                'integer'
            ]
        ]);
    }

    /**
     *
     * @return array customized attribute labels
     */
    public function attributeLabels()
    {
        return TArrayHelper::merge(parent::attributeLabels(), [
            'useUserStatustimeForAttendace' => \yii::t('app', 'Use user status time for attendance'),
            'markAbsentifProjectStatusRejected' => \Yii::t('app', 'Mark absent if project status rejected'),
            'markPresentFromFeeds' => \Yii::t('app', 'Mark Present if feeds updated')
        ]);
    }
}
