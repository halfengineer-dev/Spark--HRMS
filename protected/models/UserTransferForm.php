<?php
namespace app\models;

use yii\base\Model;
use yii\helpers\ArrayHelper;

/**
 * LoginForm is the model behind the login form.
 */
class UserTransferForm extends Model
{

    public $project;

    public $task;

    public $ticket;

    public $testrequest;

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
                    'task'
                ],
                'required'
            ],
            [
                [
                    'project, task, ticket, testrequest,assign_to_id'
                ],
                'safe'
            ],
            [
                [
                    'project, task, ticket, testrequest'
                ],
                'integer'
            ],
            [
                [
                    'project, task, ticket, testrequest'
                ],
                'boolean'
            ]
        ];
    }

    public function attributeLabels()
    {
        return [
            'project' => 'Projects',
            'task' => 'Tasks',
            'ticket' => 'Tickets',
            'testrequest' => 'Test Requests',
            'assign_to_id' => 'Assigned To'
        ];
    }
}
