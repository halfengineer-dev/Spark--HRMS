<?php
namespace app\modules\meal\models;

use yii\base\Model;
use app\models\User;

class FeedbackForm extends Model
{

    public $record_id;

    public function rules()
    {
        return [

            [
                [
                    'record_id'
                ],
                'required'
            ],
            [
                'record_id',
                'checkConsumer'
            ],
            [
                'record_id',
                'checkFeedback'
            ]
        ];
    }

    public function CheckConsumer()
    {
        $query = Consumer::find()->where([
            'user_id' => User::getCurrentUser()
        ])
            ->andWhere([
            'record_id' => $this->record_id
        ])
            ->one();
        if (empty($query)) {
            $this->addError('record_id', 'You are not allowed to add feedback for this record');
        }
        return true;
    }

    public function CheckFeedback()
    {
        $query = Feedback::find()->where([
            'created_by_id' => user::getCurrentUser()
        ])->andWhere([
            'record_id' => $this->record_id
        ])->one();
        if (!empty($query)) {
            $this->addError('record_id', 'You have already added feedback for this record');
        }
        return true;
    }
}
?>
