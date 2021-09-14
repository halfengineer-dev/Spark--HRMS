<?php
namespace app\modules\pms\models;

use yii\base\Model;

/**
 * InvoiceForm is the model behind the invoice-update form.
 */
class InvoiceForm extends Model
{

    public $content;

    /**
     *
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [
                [
                    'content'
                ],
                'required'
            ]
        ];
    }

    /**
     *
     * @return array customized attribute labels
     */
    public function attributeLabels()
    {
        return [
            'content' => \yii::t('app', 'Description')
        ];
    }
}
