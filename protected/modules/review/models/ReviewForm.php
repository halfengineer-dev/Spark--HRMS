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

    public $type_id;

    const TYPE_PERCENT = 0;

    const TYPE_GROSS_AMOUNT = 1;

    const TYPE_IN_HAND = 2;

    const TYPE_CTC = 3;

    /**
     *
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [
                [
                    'avg_percent',
                    'type_id'
                ],
                'required'
            ],
            [
                [
                    'avg_percent',
                    'type_id'
                ],
                'safe'
            ]
        ];
    }

    public function asJson()
    {
        $Json = [];
        $Json['avg_percent'] = $this->avg_percent;
        $Json['type_id'] = $this->type_id;
        return $Json;
    }

    /**
     *
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'avg_percent' => 'Value',
            'type_id' => 'Type'
        ];
    }

    public static function getTypeOptions()
    {
        return [
            self::TYPE_PERCENT => "Percentage on In-Hand",
            self::TYPE_GROSS_AMOUNT => "Gross Amount",
            self::TYPE_IN_HAND => "In Hand"
//             self::TYPE_CTC => "CTC"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }
}
