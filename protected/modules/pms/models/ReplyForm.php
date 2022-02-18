<?php
namespace app\modules\pms\models;

use app\modules\emailreader\models\OutgoingServer;
use yii\base\Model;
use yii\helpers\ArrayHelper;

/**
 * ReplyForm is the model behind the reply form.
 */
class ReplyForm extends Model
{

    public $email;

    public $subject;

    public $body;

    public $emailAccount;

    public $template_id;

    /**
     *
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [
                [
                    'email',
                    'subject',
                    'emailAccount',
                    'template_id'
                ],
                'required'
            ],
            [
                [
                    'subject',
                    'email'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'template_id'
                ],
                'integer'
            ],
            [
                [
                    'body'
                ],
                'string'
            ],
            [
                'email',
                'trim'
            ],

            // email has to be a valid email address
            [
                'email',
                'email'
            ]
        ];
    }

    function getEmailAccountList()
    {
        return ArrayHelper::map(OutgoingServer::findActive()->all(), 'id', 'email');
    }

    /**
     *
     * @return array customized attribute labels
     */
    public function attributeLabels()
    {
        return [
            'subject' => \yii::t('app', 'Subject'),
            'body' => \yii::t('app', 'Message'),
            'emailAccount' => \yii::t('app', 'Email Account'),
            'template_id' => \yii::t('app', 'Template')
        ];
    }
}
