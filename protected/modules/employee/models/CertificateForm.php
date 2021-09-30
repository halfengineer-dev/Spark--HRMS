<?php
namespace app\modules\employee\models;

use yii\base\Model;
use yii\helpers\VarDumper;

/**
 * CertificateForm is the model behind the Certificate form.
 */
class CertificateForm extends Model
{

    public $date;

    public $employee;

    public $period;

    public $type;

    /**
     *
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [
                [
                    'date',
                    'employee',
                    'period',
                    'type'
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
            'date' => \yii::t('app', 'Awarded on'),
            'employee' => \yii::t('app', 'Employee'),
            'period' => \yii::t('app', 'Period of'),
            'type' => \yii::t('app', 'Type')
        ];
    }

    public function getCertificateMsg()
    {
        $type = AwardType::findOne($this->type);
        switch ($type->title) {
            case 'Best Team of the Year':
                $msg['title'] = 'Award of Best Team';
                $msg['msg'] = 'in recognition of outstanding contribution to achieve the milestone as a team for the period of';
                break;
            case 'Rising Star Award':
                $msg['title'] = 'Rising Star';
                $msg['msg'] = 'in recognition of the excellent performance demonstrated for the period of';
                break;
            case 'Innovation Award':
                $msg['title'] = 'Innovation Award';
                $msg['msg'] = 'in recognition of outstanding contribution in developing new process or technology for the period of';
                break;
            case 'Leadership Award':
                $msg['title'] = 'Leadership Award';
                $msg['msg'] = 'in recognition of exemplary leadership and direction for the period of';
                break;
            case 'Award of Excellence':
                $msg['title'] = 'Award of Excellence';
                $msg['msg'] = 'in recognition of excellent performance demonstrated for the period of';
                break;
            case 'Key Contributor Award':
                $msg['title'] = 'Key Contribution Award';
                $msg['msg'] = 'in recognition of your  in the success of product for the period of';
                break;
            case 'Best Coder':
                $msg['title'] = 'Best Coder';
                $msg['msg'] = 'in recognition of outstanding contribution to achieve the milestone as a team for the period of';
                break;
            case 'Training Award':
                $msg['title'] = 'Training Award';
                $msg['msg'] = 'in recognition of outstanding contribution to achieve the milestone as a team for the period of';
                break;
            case 'Best Performance Award ( Every 3 Months)':
                $msg['title'] = 'Best Performance Award';
                $msg['msg'] = 'in recognition of the excellent performance demonstrated for the period of';
                break;
            default:
                $msg['title'] = 'Certificate of Appreciation';
                $msg['msg'] = 'in recognition of outstanding contribution to achieve the milestone as a team for the period of';
                break;
        }
        return $msg;
    }
}
