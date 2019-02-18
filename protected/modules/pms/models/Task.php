<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_pms_task".
 *
 * @property integer $id
 * @property string $title
 * @property string $description
 * @property integer $project_id
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $platform_id
 * @property integer $test_request_id
 * @property integer $duplicate_id
 * @property string $conclusion
 * @property integer $priority_id
 * @property string $start_date
 * @property string $end_date
 * @property integer $estimated_time
 * @property integer $actual_time
 * @property string $created_on
 * @property integer $assign_to_id
 * @property integer $created_by_id === Related data ===
 * @property User $assignTo
 * @property User $createdBy
 * @property Project $project
 * @property TaskType $type
 * @property TaskLink[] $taskLinks
 * @property TaskLink[] $taskLinks0
 * @property Timer[] $timers
 */
namespace app\modules\pms\models;

use app\models\Feed;
use app\models\User;
use Yii;
use yii\helpers\ArrayHelper;

class Task extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getProjectOptions()
    {
        return ArrayHelper::Map(Project::findActive()->all(), 'id', 'title');
    }

    public static function getTypeOptions()
    {
       return ArrayHelper::Map(TaskType::findActive()->all(), 'id', 'title');
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Deleted"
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
            self::STATE_INACTIVE => "default",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_INACTIVE => "Deactivate",
            self::STATE_ACTIVE => "Activate",
            self::STATE_DELETED => "Delete"
        ];
    }

    public static function getPlatformOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getPlatform()
    {
        $list = self::getPlatformOptions();
        return isset($list[$this->platform_id]) ? $list[$this->platform_id] : 'Not Defined';
    }

    public static function getTestRequestOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getTestRequest()
    {
        $list = self::getTestRequestOptions();
        return isset($list[$this->test_request_id]) ? $list[$this->test_request_id] : 'Not Defined';
    }

    public static function getDuplicateOptions()
    {
        ArrayHelper::Map(Task::findActive()->all(), 'id', 'title');
    }

    public function getDuplicate()
    {
        $list = self::getDuplicateOptions();
        return isset($list[$this->duplicate_id]) ? $list[$this->duplicate_id] : 'Not Defined';
    }

    public static function getPriorityOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getPriority()
    {
        $list = self::getPriorityOptions();
        return isset($list[$this->priority_id]) ? $list[$this->priority_id] : 'Not Defined';
    }

    public static function getAssignToOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->start_date)) {
                $this->start_date = date('Y-m-d');
            }
            if (empty($this->end_date)) {
                $this->end_date = date('Y-m-d');
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = Yii::$app->user->id;
            }
        } else {}
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%pms_task}}';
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
                    'project_id',
                    'estimated_time',
                    'actual_time',
                    'assign_to_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'description'
                ],
                'string'
            ],
            [
                [
                    'project_id',
                    'type_id',
                    'state_id',
                    'platform_id',
                    'test_request_id',
                    'duplicate_id',
                    'priority_id',
                    'estimated_time',
                    'actual_time',
                    'assign_to_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'start_date',
                    'end_date',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'title',
                    'conclusion'
                ],
                'string',
                'max' => 256
            ],
            [
                [
                    'assign_to_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'assign_to_id' => 'id'
                ]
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
                    'title',
                    'conclusion'
                ],
                'trim'
            ],
            [
                [
                    'type_id'
                ],
                'in',
                'range' => array_keys(self::getTypeOptions())
            ],
            [
                [
                    'state_id'
                ],
                'in',
                'range' => array_keys(self::getStateOptions())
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
            'project_id' => Yii::t('app', 'Project'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'platform_id' => Yii::t('app', 'Platform'),
            'test_request_id' => Yii::t('app', 'Test Request'),
            'duplicate_id' => Yii::t('app', 'Duplicate'),
            'conclusion' => Yii::t('app', 'Conclusion'),
            'priority_id' => Yii::t('app', 'Priority'),
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
            'estimated_time' => Yii::t('app', 'Estimated Time'),
            'actual_time' => Yii::t('app', 'Actual Time'),
            'created_on' => Yii::t('app', 'Created On'),
            'assign_to_id' => Yii::t('app', 'Assign To'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssignTo()
    {
        return $this->hasOne(User::className(), [
            'id' => 'assign_to_id'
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

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTaskLinks()
    {
        return $this->hasMany(TaskLink::className(), [
            'link_task_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTaskLinks0()
    {
        return $this->hasMany(TaskLink::className(), [
            'task_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTimers()
    {
        return $this->hasMany(Timer::className(), [
            'task_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
        
        $relations['TaskLinks'] = [
            'taskLinks',
            'TaskLink',
            'id',
            'task_id'
        ];
        $relations['Timers'] = [
            'timers',
            'Timer',
            'id',
            'task_id'
        ];
        $relations['id'] = [
            'feeds',
            'Feed',
            'model_id'
        ];
        return $relations;
    }

    public static function getHasOneRelations()
    {
        $relations = [];
        $relations['assign_to_id'] = [
            'assignTo',
            'User',
            'id'
        ];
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
        $relations['type_id'] = [
            'type',
            'TaskType',
            'id'
        ];
        return $relations;
    }

    public function getFeeds()
    {
        return $this->hasMany(Feed::class, [
            'model_id' => 'id'
        ])->andWhere([
            'model_type' => self::class
        ]);
    }

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
            return false;
        }
        // TODO : start here
        // TaskLink::deleteRelatedAll(['task_id'=>$this->id]);
        // Timer::deleteRelatedAll(['task_id'=>$this->id]);
        return parent::beforeDelete();
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        // TODO : start here
        
        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['description'] = $this->description;
        $json['project_id'] = $this->project_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['platform_id'] = $this->platform_id;
        $json['test_request_id'] = $this->test_request_id;
        $json['duplicate_id'] = $this->duplicate_id;
        $json['conclusion'] = $this->conclusion;
        $json['priority_id'] = $this->priority_id;
        $json['start_date'] = $this->start_date;
        $json['end_date'] = $this->end_date;
        $json['estimated_time'] = $this->estimated_time;
        $json['actual_time'] = $this->actual_time;
        $json['created_on'] = $this->created_on;
        $json['assign_to_id'] = $this->assign_to_id;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // assignTo
            $list = $this->assignTo;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['assignTo'] = $relationData;
            } else {
                $json['AssignTo'] = $list;
            }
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
            // taskLinks
            $list = $this->taskLinks;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['taskLinks'] = $relationData;
            } else {
                $json['TaskLinks'] = $list;
            }
            // taskLinks0
            $list = $this->taskLinks0;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['taskLinks0'] = $relationData;
            } else {
                $json['TaskLinks0'] = $list;
            }
            // timers
            $list = $this->timers;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['timers'] = $relationData;
            } else {
                $json['Timers'] = $list;
            }
        }
        return $json;
    }

    public function getUrl($action = 'view', $id = null)
    {
        $params = [
            '/pms/' . $this->getControllerID() . '/' . $action
        ];
        if ($id != null)
            $params['id'] = $id;
        else
            $params['id'] = $this->id;
        // add the title parameter to the URL
        if ($this->hasAttribute('title'))
            $params['title'] = $this->title;
        else
            $params['title'] = (string) $this;
        return Yii::$app->getUrlManager()->createAbsoluteUrl($params, true);
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            
            $model->title = \Helper::faker()->text(10);
            $model->description = \Helper::faker()->text;
            $model->project_id = 1;
            $model->type_id = 0;
            $model->state_id = 0;
            $model->platform_id = 1;
            $model->test_request_id = 1;
            $model->duplicate_id = 1;
            $model->conclusion = \Helper::faker()->text(10);
            $model->priority_id = 1;
            $model->start_date = \Helper::faker()->dateTime($max = 'now', $timezone = null);
            $model->end_date = \Helper::faker()->dateTime($max = 'now', $timezone = null);
            $model->estimated_time = \Helper::faker()->text(10);
            $model->actual_time = \Helper::faker()->text(10);
            $model->assign_to_id = 1;
            $model->save();
        }
    }
}
