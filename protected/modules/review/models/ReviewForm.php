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
namespace app\modules\review\models;

use yii\base\Model;

/**
 * ReviewForm is the model behind the goal review.
 */
class ReviewForm extends Model
{

    public $avg_percent;

    /**
     *
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [
                [
                    'avg_percent'
                ],
                'required'
            ],
            [
                [
                    'avg_percent'
                ],
                'safe'
            ]
        ];
    }

    public function asJson()
    {
        $Json = [];
        $Json['avg_percent'] = $this->avg_percent;
        return $Json;
    }

    /**
     *
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'avg_percent' => 'Average Percentage'
        ];
    }
}
