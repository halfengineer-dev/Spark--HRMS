<?php

/**
 * This is the model class for table "tbl_task".
 *
 * @property integer $id
 * @property string $title
 * @property string $description
 * @property integer $priority_id
 * @property integer $progress_id
 * @property string $start_date
 * @property string $end_date
 * @property integer $is_archived
 * @property integer $estimated_time
 * @property integer $actual_time
 * @property string $create_time
 * @property integer $assign_to_id
 * @property integer $state_id
 * @property integer $type_id
 * @property integer $project_id
 * @property integer $platform_id
 * @property integer $test_request_id
 * @property integer $duplicate_id
 * @property string $conclusion
 * @property string $created_on
 * @property string $updated_on
 * @property integer $created_by_id
 
 * === Related data ===
 * @property User $createdBy
 * @property Project $project
 * @property TaskType $type
 */
namespace app\models;

use app\modules\notification\models\Notification;
use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\Inflector;

class Task extends \app\components\TActiveRecord
{

    const PRIORITY_MEDIUM = 0;

    const PRIORITY_LOW = 1;

    const PRIORITY_HIGH = 2;

    const PRIORITY_CRITICAL = 3;

    const STATE_NEW = 0;

    const STATE_ASSIGNED = 1;

    const STATE_INPROGRESS = 2;

    const STATE_UNDERREVIEW = 3;

    const STATE_FIXED = 4;

    const STATE_HOLD = 5;

    const STATE_CLOSED = 6;

    const IS_NOT_ARCHIVED = 0;

    const IS_ARCHIVED = 1;

    public function __toString()
    {
        return 'Task-' . $this->id . ':' . $this->title;
    }

    public static function getPriorityOptions()
    {
        return [
            self::PRIORITY_MEDIUM => "Medium",
            self::PRIORITY_LOW => "Low",
            self::PRIORITY_HIGH => "High",
            self::PRIORITY_CRITICAL => "Critical"
        ];
    }

    public function getPriority()
    {
        $list = self::getPriorityOptions();
        return isset($list[$this->priority_id]) ? $list[$this->priority_id] : 'Not Defined';
    }

    public static function getProgressOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
        // return ArrayHelper::Map ( Progress::findActive ()->all (), 'id', 'title' );
    }

    public function getProgress()
    {
        $list = self::getProgressOptions();
        return isset($list[$this->progress_id]) ? $list[$this->progress_id] : 'Not Defined';
    }

    public static function getAssignToOptions()
    {
        return ArrayHelper::Map(User::findActive()->all(), 'id', 'full_name');
    }

    public function getAssignTo()
    {
        $list = self::getAssignToOptions();
        return isset($list[$this->assign_to_id]) ? $list[$this->assign_to_id] : 'Not Defined';
    }

    public static function getStateOptions()
    {
        return [
            self::STATE_NEW => "New",
            self::STATE_ASSIGNED => "Assigned",
            self::STATE_INPROGRESS => "In-Progress",
            self::STATE_UNDERREVIEW => "In-Review",
            self::STATE_FIXED => "Fixed",
            self::STATE_HOLD => "Hold",
            self::STATE_CLOSED => "Closed"
        ];
    }

    public static function getAllowedStateOptions()
    {
        if (User::isAdmin()) {
            
            return [
                self::STATE_NEW => "New",
                self::STATE_ASSIGNED => "Assigned",
                self::STATE_INPROGRESS => "In-Progress",
                self::STATE_UNDERREVIEW => "In-Review",
                self::STATE_FIXED => "Fixed",
                self::STATE_HOLD => "Hold",
                self::STATE_CLOSED => "Closed"
            ];
        }
        if (User::isManager()) {
            return [
                self::STATE_NEW => "New",
                self::STATE_ASSIGNED => "Assigned",
                self::STATE_INPROGRESS => "In-Progress",
                self::STATE_UNDERREVIEW => "In-Review",
                self::STATE_FIXED => "Fixed",
                self::STATE_HOLD => "Hold"
            ];
        }
        if (User::isUser()) {
            return [
                self::STATE_UNDERREVIEW => "In-Review"
            ];
        }
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public function getStateName($state_id)
    {
        $list = self::getStateOptions();
        return isset($list[$state_id]) ? $list[$state_id] : 'Not Defined';
    }

    public function getStateBadge()
    {
        $list = [
            self::STATE_NEW => "default",
            self::STATE_ASSIGNED => "info",
            self::STATE_INPROGRESS => "primary",
            self::STATE_UNDERREVIEW => "default",
            self::STATE_FIXED => "success",
            self::STATE_HOLD => "warning",
            self::STATE_CLOSED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getTypeOptions()
    {
        return ArrayHelper::Map(TaskType::find()->all(), 'id', 'title');
    }

    public static function getProjectOptions()
    {
        return ArrayHelper::Map(Project::find()->all(), 'id', 'title');
    }

    public static function getPlatformOptions()
    {
        return ArrayHelper::Map(ProjectPlatform::findActive()->all(), 'id', 'title');
    }

    public function getPlatform()
    {
        $list = ProjectPlatform::getPlatformOptions();
        return isset($list[$this->platform_id]) ? $list[$this->platform_id] : 'Not Defined';
    }

    public static function getTestRequestOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
        // return ArrayHelper::Map ( TestRequest::findActive ()->all (), 'id', 'title' );
    }

    public function getTestRequest()
    {
        $list = self::getTestRequestOptions();
        return isset($list[$this->test_request_id]) ? $list[$this->test_request_id] : 'Not Defined';
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (! isset($this->start_date))
                $this->start_date = date('Y-m-d');
            if (! isset($this->end_date))
                $this->end_date = date('Y-m-d');
            if (! isset($this->create_time))
                $this->create_time = date('Y-m-d H:i:s');
            if (! isset($this->created_on))
                $this->created_on = date('Y-m-d H:i:s');
            if (! isset($this->updated_on))
                $this->updated_on = date('Y-m-d H:i:s');
            if (! isset($this->created_by_id))
                $this->created_by_id = Yii::$app->user->id;
        } else {
            $this->updated_on = date('Y-m-d H:i:s');
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%task}}';
    }

    /**
     *
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'title',
                    'estimated_time',
                    // 'assign_to_id',
                    'project_id',
                    'type_id'
                ],
                'required'
            ],
            [
                [
                    'description',
                    'conclusion'
                ],
                'string'
            ],
            [
                [
                    'priority_id',
                    'progress_id',
                    'is_archived',
                    'actual_time',
                    'assign_to_id',
                    'state_id',
                    'type_id',
                    'project_id',
                    'platform_id',
                    'test_request_id',
                    'duplicate_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'start_date',
                    'end_date',
                    'estimated_time',
                    'is_archived',
                    'create_time',
                    'created_on',
                    'updated_on'
                ],
                'safe'
            ],
            [
                'end_date',
                'compare',
                'compareAttribute' => 'start_date',
                'operator' => '>=',
                'message' => "End date can not be less than Start date.",
                'type' => 'date'
            ],
            [
                [
                    'title'
                ],
                'string',
                'max' => 256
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
                    'type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => TaskType::className(),
                'targetAttribute' => [
                    'type_id' => 'id'
                ]
            ],
            [
                [
                    'title'
                ],
                'trim'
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
     *
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'title' => Yii::t('app', 'Title'),
            'description' => Yii::t('app', 'Description'),
            'priority_id' => Yii::t('app', 'Priority'),
            'progress_id' => Yii::t('app', 'Progress'),
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
            'is_archived' => Yii::t('app', 'Is Archived'),
            'estimated_time' => Yii::t('app', 'Estimated Time'),
            'actual_time' => Yii::t('app', 'Actual Time'),
            'create_time' => Yii::t('app', 'Create Time'),
            'assign_to_id' => Yii::t('app', 'Assign To'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'project_id' => Yii::t('app', 'Project'),
            'platform_id' => Yii::t('app', 'Platform'),
            'test_request_id' => Yii::t('app', 'Test Request'),
            'duplicate_id' => Yii::t('app', 'Duplicate'),
            'conclusion' => Yii::t('app', 'Conclusion'),
            'created_on' => Yii::t('app', 'Created On'),
            'updated_on' => Yii::t('app', 'Updated On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    public function getFiles()
    {
        return $this->hasMany(File::className(), [
            'model_id' => 'id'
        ])->andWhere([
            'model_type' => self::className()
        ]);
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

    public function getUser()
    {
        return $this->hasOne(User::className(), [
            'id' => 'user_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(TaskType::className(), [
            'id' => 'type_id'
        ]);
    }

    public function getAssign()
    {
        return $this->hasOne(User::className(), [
            'id' => 'assign_to_id'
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
        $relations['assign_to_id'] = [
            'assign',
            'User',
            'id'
        ];
        $relations['project_id'] = [
            'project',
            'Project',
            'id'
        ];
        $relations['type_id'] = [
            'type',
            'TaskType',
            'id'
        ];
        return $relations;
    }

    public function beforeDelete()
    {
        return parent::beforeDelete();
    }

    public function beforeSave($insert)
    {
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_NEW:
                    if ($old_state != self::STATE_ASSIGNED) {
                        return false;
                    }
                    break;
                case self::STATE_ASSIGNED:
                    $this->conclusion = null;
                    if ($old_state != self::STATE_NEW)
                        return false;
                    break;
                case self::STATE_INPROGRESS:
                    $this->start_date = date("Y-m-d H:i:s");
                    break;
                case self::STATE_UNDERREVIEW:
                    if (! $this->isAllowed())
                        return false;
                    if (! isset($this->conclusion))
                        Yii::$app->response->redirect([
                            '/task/conclusion',
                            'id' => $this->id
                        ])->send();
                    $this->end_date = date('Y-m-d H:i:s');
                    break;
                case self::STATE_FIXED:
                    $this->end_date = date("Y-m-d H:i:s");
                    break;
                case self::STATE_HOLD:
                    $this->start_date = date("Y-m-d H:i:s");
                    break;
                case self::STATE_CLOSED:
                    $this->end_date = date("Y-m-d H:i:s");
                    break;
            }
        }
        if ($this->isNewRecord) {
            if (isset($this->assign_to_id) && $this->state_id == self::STATE_NEW)
                $this->state_id = self::STATE_ASSIGNED;
        }
        return parent::beforeSave($insert);
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            $sub = $this->getSubject();
            $content = $this->getContent($old_state);
            switch ($this->state_id) {
                case self::STATE_NEW:
                    break;
                case self::STATE_ASSIGNED:
                    $sub = 'New Task Assigned : ' . $this->id . $this->title;
                    $content = 'A New [' . $this->id . ']' . $this->title . ' Assigned to ' . $this->assign;
                    $this->assign->assignTaskMail($sub);
                    $this->project->sendMailToTeam($sub, $content);
                    break;
                case self::STATE_INPROGRESS:
                    $this->project->sendMailToTeam($sub, $content);
                    break;
                case self::STATE_UNDERREVIEW:
                    $this->project->sendMailToTeam($sub, $content);
                    break;
                case self::STATE_FIXED:
                    $this->project->sendMailToTeam($sub, $content);
                    break;
                case self::STATE_HOLD:
                    $this->project->sendMailToTeam($sub, $content);
                    break;
                case self::STATE_CLOSED:
                    $this->project->sendMailToTeam($sub, $content);
                    break;
            }
            $to = $this->project->created_by_id;
            if (\Yii::$app->user->id == $this->project->created_by_id) {
                $to = $this->assign_to_id;
            }
            Notification::create([
                'to_user_id' => $to,
                'created_by_id' => \Yii::$app->user->id,
                'model' => $this,
                'title' => 'Task [ ' . $this->title . ' ] is moved to [ ' . $this->state . ' ] State.'
            ]);
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function getSubject()
    {
        $subject = '[' . $this . ']' . $this->title . ' State Changed to ' . $this->getState();
        return $subject;
    }

    public function getContent($old_state)
    {
        $msg = 'TASK: [' . $this->id . '] ' . $this->title . ' <br><br> State Changed : from ' . $this->getStateName($old_state) . ' to ' . $this->getStateName($this->state_id);
        return $msg;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['description'] = $this->description;
        $json['priority_id'] = $this->priority_id;
        $json['progress_id'] = $this->progress_id;
        $json['start_date'] = $this->start_date;
        $json['end_date'] = $this->end_date;
        $json['is_archived'] = $this->is_archived;
        $json['estimated_time'] = $this->estimated_time;
        $json['actual_time'] = $this->actual_time;
        $json['create_time'] = $this->create_time;
        $json['assign_to_id'] = $this->assign_to_id;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['project_id'] = $this->project_id;
        $json['platform_id'] = $this->platform_id;
        $json['test_request_id'] = $this->test_request_id;
        $json['duplicate_id'] = $this->duplicate_id;
        $json['conclusion'] = $this->conclusion;
        $json['created_on'] = $this->created_on;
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
            // type
            $list = $this->type;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['type'] = $relationData;
            } else {
                $json['Type'] = $list;
            }
        }
        return $json;
    }

    public static function pendingTasks()
    {
        $projectid = ProjectTeam::find()->select([
            'project_id'
        ])->where([
            'user_id' => \Yii::$app->user->id
        ]);
        $task = self::find()->Where([
            'not in',
            'state_id',
            [
                Task::STATE_CLOSED,
                self::STATE_FIXED
            ]
        ])->andWhere([
            'in',
            'project_id',
            $projectid
        ]);
        return $task;
    }

    public static function completeTasks()
    {
        $projectid = ProjectTeam::find()->select([
            'project_id'
        ])->where([
            'user_id' => \Yii::$app->user->id
        ]);
        $task = self::find()->Where([
            'state_id' => Task::STATE_CLOSED
        ])->andWhere([
            'in',
            'project_id',
            $projectid
        ]);
        return $task;
    }

    public function getTeamUsers()
    {
        $data = [];
        $models = ProjectTeam::find()->where([
            'project_id' => $this->project_id
        ]);
        if (! empty($models)) {
            foreach ($models->batch() as $models) {
                foreach ($models as $model) {
                    $data[$model->user_id] = $model->user;
                }
            }
        }
        return $data;
    }

    protected function processFeed($insert, $changedAttributes)
    {
        if ($insert)
            $msg = 'Create new ' . $this->label() . ' : ' . $this->linkify();
        else {
            $msg = 'Modified ' . $this->label();
            foreach ($changedAttributes as $key => $change) {
                if (! empty($change)) {
                    if ($key == 'state_id') {
                        $change = $this->getState();
                    }
                    if ($key == 'type_id') {
                        $change = $this->getType();
                    }
                    $msg .= " " . Inflector::camel2words($key) . " : $change ,";
                }
            }
        }
        
        if ($this->hasAttribute('id')) {
            $this->updateFeeds($msg);
        }
    }
}
