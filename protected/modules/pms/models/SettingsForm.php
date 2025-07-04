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
namespace app\modules\pms\models;

use app\components\helpers\TArrayHelper;
use app\modules\settings\models\SettingsFormCommon;

/**
 * ReplyForm is the model behind the reply form.
 */
class SettingsForm extends SettingsFormCommon
{

    public $enable = 1;

    public $allowExtendTaskEndDate = 0;

    /**
     * Auto approve status if code is merged
     *
     * @var integer
     */
    public $autoApproveStatusIfMerged = 1;

    /**
     * Auto delete user if no activity in project
     *
     * @var integer
     */
    public $autoDeleteUserInProject = 0;

    /**
     *
     * @return array the validation rules.
     */
    public function rules()
    {
        return TArrayHelper::merge(parent::rules(), [
            [
                [
                    'allowExtendTaskEndDate',
                    'autoApproveStatusIfMerged',
                    'autoDeleteUserInProject'
                ],
                'required'
            ],
            [
                [
                    'allowExtendTaskEndDate',
                    'autoApproveStatusIfMerged',
                    'autoDeleteUserInProject'
                ],
                'boolean'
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
            'allowExtendTaskEndDate' => \yii::t('app', 'Allow extend task end date'),
            'autoApproveStatusIfMerged' => \yii::t('app', 'Auto approve status if code is merged'),
            'autoDeleteUserInProject' => \yii::t('app', 'Auto delete user if no activity in project')
        ]);
    }
}
