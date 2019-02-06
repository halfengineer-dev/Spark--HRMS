<?php

/**
 * This is the model class for table "tbl_invitation".
 *
 * @property integer $id
 * @property integer $project_id
 * @property string $email
 * @property integer $role_id
 * @property string $message
 * @property integer $state_id
 * @property integer $type_id
 * @property string $create_time
 * @property integer $created_by_id
 
 * === Related data ===
 * @property User $createdBy
 * @property Project $project
 */
namespace app\models;

use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use app\modules\notification\models\Notification;

class ProjectInvitation extends \app\components\TActiveRecord
{

    const TYPE_ADD = 0;

    const TYPE_REMOVE = 1;

    public function __toString()
    {
        return (string) 'Project Invitation for:' . $this->email;
    }

    public static function getProjectOptions()
    {
        return ArrayHelper::Map(Project::find()->all(), 'id', 'title');
    }

    public static function getRoleOptions()
    {
        return ArrayHelper::Map(ProjectRole::find()->all(), 'id', 'title');
    }

    public function getRole()
    {
        $list = self::getRoleOptions();
        return isset($list[$this->role_id]) ? $list[$this->role_id] : 'Not Defined';
    }

    const STATE_PENDING = 0;

    const STATE_ACCEPTED = 1;

    const STATE_REJECTED = 2;

    const STATE_CANCELLED = 3;

    public static function getStateOptions()
    {
        return [
            self::STATE_PENDING => "Pending",
            self::STATE_ACCEPTED => "Accept",
            self::STATE_REJECTED => "Reject",
            self::STATE_CANCELLED => "Cancelled"
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public function getStateBadge()
    {
        $list = [
            self::STATE_PENDING => "primary",
            self::STATE_ACCEPTED => "success",
            self::STATE_REJECTED => "danger",
            self::STATE_CANCELLED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public function getAllowedStateOptions()
    {
        if ($this->created_by_id == \Yii::$app->user->id) {
            return [
                self::STATE_PENDING => "Pending",
                self::STATE_CANCELLED => "Cancelled"
            ];
        } else {
            return [
                // self::STATE_PENDING => "Pending",
                self::STATE_ACCEPTED => "Accept",
                self::STATE_REJECTED => "Reject"
            ];
        }
    }

    public static function getTypeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
        // return ArrayHelper::Map ( Type::findActive ()->all (), 'id', 'title' );
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (! isset($this->create_time))
                $this->create_time = date('Y-m-d H:i:s');
            if (! isset($this->created_by_id))
                $this->created_by_id = Yii::$app->user->id;
        } else {}
        return parent::beforeValidate();
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%project_invitation}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'project_id',
                    'email',
                    'role_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'project_id',
                    'role_id',
                    'state_id',
                    'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'create_time'
                ],
                'safe'
            ],
            [
                [
                    'email'
                ],
                'string',
                'max' => 256
            ],
            [
                [
                    'message'
                ],
                'string'
            ],
            [
                [
                    'created_by_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'created_by_id' => 'id'
                ]
            ],
            [
                [
                    'project_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Project::className(),
                'targetAttribute' => [
                    'project_id' => 'id'
                ]
            ],
            [
                [
                    'email',
                    'message'
                ],
                'trim'
            ],
            [
                [
                    'email'
                ],
                'email'
            ],
            [
                [
                    'state_id'
                ],
                'in',
                'range' => array_keys(self::getStateOptions())
            ],
            [
                [
                    'type_id'
                ],
                'in',
                'range' => array_keys(self::getTypeOptions())
            ]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'project_id' => Yii::t('app', 'Project'),
            'email' => Yii::t('app', 'Email'),
            'role_id' => Yii::t('app', 'Role'),
            'message' => Yii::t('app', 'Message'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'create_time' => Yii::t('app', 'Create Time'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), [
            'id' => 'created_by_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::className(), [
            'id' => 'project_id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
        return $relations;
    }

    public static function getHasOneRelations()
    {
        $relations = [];
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['project_id'] = [
            'project',
            'Project',
            'id'
        ];
        return $relations;
    }

    public function beforeDelete()
    {
        return parent::beforeDelete();
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['project_id'] = $this->project_id;
        $json['email'] = $this->email;
        $json['role_id'] = $this->role_id;
        $json['message'] = $this->message;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['create_time'] = $this->create_time;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // createdBy
            $list = $this->createdBy;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['createdBy'] = $relationData;
            } else {
                $json['CreatedBy'] = $list;
            }
            // project
            $list = $this->project;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['project'] = $relationData;
            } else {
                $json['Project'] = $list;
            }
        }
        return $json;
    }

    public static function PendingInvitations()
    {
        $invitation = self::find()->where([
            'state_id' => ProjectInvitation::STATE_PENDING,
            'email' => \Yii::$app->user->identity->email
        ])->count();
        
        return $invitation;
    }

    public function beforeSave($insert)
    {
        return parent::beforeSave($insert);
    }

    public function afterSave($insert, $changedAttributes)
    {
        switch ($this->state_id) {
            case self::STATE_ACCEPTED:
                $this->addToTeam(self::TYPE_ADD);
                $msg = 'Invitation Accepted';
                $this->sendMessage($msg);
                break;
            
            case self::STATE_REJECTED:
                $this->addToTeam(self::TYPE_REMOVE);
                $msg = 'Invitation Rejected';
                $this->sendMessage($msg);
                break;
            default:
                $msg = 'Invitation Pending';
                break;
        }
        if($this->state_id != ProjectInvitation::STATE_PENDING)
        Notification::create([
            'to_user_id' => $this->project->created_by_id,
            'created_by_id' => $this->project->created_by_id,
            'model' => $this,
            'title' => 'Invitation of Project [ ' . $this->project->title . ' ] is ' . $this->state . ' by [ ' . $this->email . ' ]'
        ]);
        $this->updateFeeds($msg);
        return parent::afterSave($insert, $changedAttributes);
    }

    function addToTeam($type)
    {
        $id = \Yii::$app->user->id;
        $model = ProjectTeam::find()->where([
            'user_id' => $id,
            'project_id' => $this->project_id
        ])->one();
        if ($type == self::TYPE_ADD) {
            if (empty($model)) {
                $model = new ProjectTeam();
                $model->user_id = $id;
                $model->role_id = $this->role_id;
                $model->project_id = $this->project_id;
                $model->save();
            }
        } else if ($type == self::TYPE_REMOVE) {
            if (! empty($model))
                $model->delete();
        }
    }

    function sendMessage($subject)
    {
        EmailQueue::add([
            'model' => $this,
            'from' => $this->email,
            'to' => $this->createdBy->email,
            'subject' => $subject,
            'viewArgs' => [
                'content' => $this
            ]
        
        ], true);
    }

    public function getTempMessage()
    {
        $str = 'Hii <br><br> I am inviting you to join as <b><br><h1>' . Html::a($this->title, \Yii::$app->urlManager->createAbsoluteUrl([
            'project/view',
            'id' => $this->id
        ])) . '</h1></b> project.' . 'It would be our honor to have your joining in this project <br>' . 'I do hope that you will be able to confirm your joining to this invitation.<br><br>Thank You';
        return $str;
    }

    public function getInvitationMessage($flag = null)
    {
        $project = ($flag == true) ? $this->project : '{project}';
        $url = ($flag == true) ? '<a class=btn-btn primary btn-accept> Accept </a>' : '{url}';
        $owner = (is_null($this->createdBy)) ? \Yii::$app->user->identity->full_name : $this->createdBy;
        $str = '';
        $str .= "<p style='margin-top:20px'>You have been invited to join a project on jiPanel from $owner. Click “Accept” to join the project.</p>";
        $str .= "<b><h2>{$project}</h2></b>";
        $str .= "{$url}<ul style='padding-left: 14px;'><li>Tracking the projects and tasks made easy.</li><li>
        Helping the team to work smarter and faster.</li><li> See all the results in one place with jiPANEL.</li>
       <li>Reduce emails, reduce meetings, and increase productivity.</li></ul>";
        
        return $str;
    }

    public function sendInvitationEmail()
    {
        $project = $this->project;
        $invitation_url = Html::a('Accept', \Yii::$app->urlManager->createAbsoluteUrl([
            'project-invitation/view',
            'id' => $this->id
        ]), [
            'class' => 'btn-btn primary btn-accept'
        ]);
        $res = preg_replace('{{project}}', $project, $this->getInvitationMessage());
        $final = preg_replace('{{url}}', $invitation_url, $res);
        
        // str_replace(['{project}', '{url}'], [$project, $invitation_url], $this->getInvitationMessage());
        
        $this->message = $final;
        $this->save(false);
        
        return EmailQueue::add([
            'model' => $this->project,
            'from' => \Yii::$app->params['adminEmail'],
            'to' => $this->email,
            'subject' => 'Invitation to join project: ' . $this->project->title,
            'view' => 'invitation',
            'viewArgs' => [
                'content' => $this->message
            ]
        ], true);
    }
    
    public function isAllowed()
    {
   
        if (\Yii::$app->controller->action->id == 'delete') {
            return false;
        }
        if ($this->created_by_id == \Yii::$app->user->id) {
            return true;
        }
        
        return true;
    
    return parent::isAllowed();
    }
}
