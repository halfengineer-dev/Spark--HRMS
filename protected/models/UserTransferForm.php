<?php
namespace app\models;

use yii\base\Model;
use yii\helpers\ArrayHelper;

/**
 * LoginForm is the model behind the login form.
 */
class UserTransferForm extends Model
{


    public $assign_to_id;

    const IS_CHECKED = 1;

    const NOT_CHECKED = 0;

    /**
     *
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // sender and reciever are both required
            [
                [
                    'assign_to_id'
                ],
                'integer'
            ],
        ];
    }

    public function attributeLabels()
    {
        return [
            'assign_to_id' => 'Assigned To'
        ];
    }
}
