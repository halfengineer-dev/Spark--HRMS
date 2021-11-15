<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\modules\finance\models;

use yii\base\Model;

/**
 * LoginForm is the model behind the login form.
 */
class VendorForm extends Model
{

    public $id;
    
    public $name;

    public $bank_account;

    public $bank_ifsc;

    /**
     *
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [
                [
                    'bank_account'
                ],
                'string',
                'max' => 32
            ],
            [
                [
                    'bank_ifsc'
                ],
                'string',
                'max' => 11
            ],
            [
                [
                    'bank_ifsc',
                    'bank_account'
                ],
                'trim'
            ],
            [
                [

                    'id'
                ],
                'integer'
            ],
            [
                [
                    'bank_ifsc',
                    'bank_account',
                    'id'
                ],
                'safe'
            ]
        ];
    }
}
