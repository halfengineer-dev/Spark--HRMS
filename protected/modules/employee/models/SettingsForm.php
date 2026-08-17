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

namespace app\modules\employee\models;

use app\components\helpers\TArrayHelper;
use app\modules\settings\models\SettingsFormCommon;

/**
 * ReplyForm is the model behind the reply form.
 */
class SettingsForm extends SettingsFormCommon
{

    public $enable = 1;

    public $insurance_cost_per_card = 500;

    public $imageUploadPermission = 0;

    public $updatePermission = 0;

    public $xs_url = 'https://xs.jisecure.com/';

    public $xs_key = 'voqny69BIYRaJuZ7ejS-PYdSZFOMVzv0';

    public $xs_company_id = 1;

    /**
     *
     * @return array the validation rules.
     */
    public function rules()
    {
        return TArrayHelper::merge(parent::rules(), [
            [
                [
                    'imageUploadPermission',
                    'updatePermission',
                    'insurance_cost_per_card',
                ],
                'required'
            ],
            [
                [
                    'enable',
                    'imageUploadPermission',
                    'updatePermission'
                ],
                'boolean'
            ],
            [
                [
                    'insurance_cost_per_card',
                    'xs_company_id'
                ],
                'integer'
            ],
            [
                [
                    'xs_url',
                    'xs_key'
                ],
                'string'
            ],
            [
                [
                    'xs_url'
                ],
                'url'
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
            'imageUploadPermission' => \yii::t('app', 'Image Upload Permission to all users'),
            'updatePermission' => \yii::t('app', 'Profile Update Permission to all users'),
            'xs_url' => \yii::t('app', 'XS Server URL'),
            'xs_key' => \yii::t('app', 'XS Server Key/Token'),
            'xs_company_id' => \yii::t('app', 'XS Server Company ID')
        ]);
    }
}
