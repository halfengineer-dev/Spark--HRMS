<?php
namespace app\modules\pms\models;

use app\modules\company\models\Bank;
use app\modules\smtp\models\Account;
use yii\base\Model;
use yii\helpers\ArrayHelper;

/**
 * ReplyForm is the model behind the reply form.
 */
class Payment extends Model
{

    public $transaction_type_id;

    public $terms;

    /**
     *
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [
                [
                    'transaction_type_id',
                    'terms'
                ],
                'required'
            ],
            [
                [
                    'terms'
                ],
                'string'
            ]
        ];
    }

    const TYPE_CASH_CHEQUE = 0;

    const TYPE_ONLINE_UPWORK = 1;

    const TYPE_PAYPAL_PAYONEER = 2;

    const TYPE_WIRETRANSFER = 3;

    const TYPE_WASTERNUNION = 4;

    function getTransactionTypeOptions()
    {
        return [
            "Cash/Cheque",
            "Online(upwork)",
            "PayPal/Payoneer",
            "WireTransfer/ACH/NEFT",
            "WesternUnion"
        ];
    }

    public function getTransactionType($transaction_type_id)
    {
        $list = self::getTransactionTypeOptions();
        return isset($list[$transaction_type_id]) ? $list[$transaction_type_id] : 'Not Defined';
    }

    /**
     *
     * @return array customized attribute labels
     */
    public function attributeLabels()
    {
        return [
            'transaction_type_id' => \yii::t('app', 'Payment Method'),
            'terms' => \yii::t('app', 'Terms and Conditions')
        ];
    }
}
