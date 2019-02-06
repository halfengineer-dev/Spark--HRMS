<?php

/**
 * This is the model class for table "tbl_project".
 *
 * @property integer $id
 * @property string $title
 * @property string $description
 * @property integer $manager_id
 * @property integer $state_id
 * @property integer $type_id
 * @property string $planned_start_date
 * @property string $planned_end_date
 * @property string $actual_start_date
 * @property string $actual_end_date
 * @property string $conclusion
 * @property integer $company_id
 * @property integer $progress_id
 * @property string $avg_rate
 * @property string $total_time
 * @property integer $is_public
 * @property integer $is_archived
 * @property string $created_on
 * @property string $updated_on
 * @property integer $created_by_id
 
 * === Related data ===
 * @property Feed[] $feeds
 * @property User $createdBy
 * @property User $manager
 * @property ProjectType $type
 * @property ProjectAgreement[] $projectAgreements
 * @property ProjectFeedback[] $projectFeedbacks
 * @property ProjectInvoice[] $projectInvoices
 * @property ProjectMilestone[] $projectMilestones
 * @property ProjectPlatform[] $projectPlatforms
 * @property ProjectSkill[] $projectSkills
 * @property ProjectStatus[] $projectStatuses
 * @property ProjectTeam[] $projectTeams
 * @property Task[] $tasks
 */
namespace app\models;

use app\modules\emailreader\helpers\RuleActionHelper;
use app\modules\emailreader\models\Email;
use app\modules\massemailer\helpers\EmailImportHelper;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Inflector;

class Project extends \app\components\TActiveRecord implements EmailImportHelper, RuleActionHelper
{

    public $files;

    const STATE_NSY = 0;

    const STATE_PLAN = 1;

    const STATE_DEV = 2;

    const STATE_MAINTANCE = 3;

    const STATE_HOLD = 4;

    const STATE_CLOSED = 5;

    const STATE_FAILED = 6;

    const STATE_ARCHIVED = 7;

    public function __toString()
    {
        return 'Project-' . $this->id . ':' . $this->title;
    }

    public function addOwner()
    {
        $projectteam = new ProjectTeam();
        $user = \Yii::$app->user->identity;
        $projectteam->user_id = $user->id;
        $projectteam->role_id = 1;
        $projectteam->project_id = $this->id;
        $projectteam->save();
    }

    public function getProjectTeamList()
    {
        return ProjectTeam::find()->where([
            'project_id' => $this->id
        ])->all();
    }

    public function getProjectPlatformsSelected()
    {
        return ProjectPlatform::find()->where([
            'project_id' => $this->id
        ])->all();
    }

    public static function getManagerOptions()
    {
        return ArrayHelper::Map(User::findActive()->where([
            'role_id' => User::ROLE_MANAGER
        ])->all(), 'id', 'full_name');
    }

    public static function getStateOptions()
    {
        return [
            self::STATE_NSY => "New",
            self::STATE_PLAN => "Planning",
            self::STATE_DEV => "In-Progress",
            self::STATE_MAINTANCE => "Maintenance",
            self::STATE_HOLD => "OnHold",
            self::STATE_CLOSED => "Completed",
            self::STATE_FAILED => "Failed",
            self::STATE_ARCHIVED => "Archived"
        ];
    }

    public function getStateName($state_id)
    {
        $list = self::getStateOptions();
        return isset($list[$state_id]) ? $list[$state_id] : 'Not Defined';
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public function getStateBadge()
    {
        $list = [
            self::STATE_NSY => "default",
            self::STATE_PLAN => "info",
            self::STATE_DEV => "success",
            self::STATE_MAINTANCE => "primary",
            self::STATE_HOLD => "warning",
            self::STATE_CLOSED => "danger",
            self::STATE_FAILED => "danger",
            self::STATE_ARCHIVED => "warning"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getTypeOptions()
    {
        return ArrayHelper::Map(ProjectType::findActive()->all(), 'id', 'title');
    }

    public static function getCompanyOptions()
    {
        return ArrayHelper::Map(Company::findActive()->all(), 'id', 'title');
    }

    public function getCompany()
    {
        $list = self::getCompanyOptions();
        return isset($list[$this->company_id]) ? $list[$this->company_id] : 'Not Defined';
    }


    public function getProgress()
    {
        $list = self::getProgressOptions();
        return isset($list[$this->progress_id]) ? $list[$this->progress_id] : 'Not Defined';
    }

  

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (! isset($this->manager_id))
                $this->manager_id = Yii::$app->user->id;
            if (! isset($this->planned_start_date))
                $this->planned_start_date = date('Y-m-d');
            if (! isset($this->planned_end_date))
                $this->planned_end_date = date('Y-m-d');
            if (! isset($this->actual_start_date))
                $this->actual_start_date = date('Y-m-d');
            if (! isset($this->actual_end_date))
                $this->actual_end_date = date('Y-m-d');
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
        return '{{%project}}';
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['add'] = [
            'planned_start_date',
            'planned_end_date',
            'title',
            'type_id',
            'created_on',
            'description'
        ];
        return $scenarios;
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
                    'type_id',
                    'created_on'
                ],
                'required'
            ],
            [
                'title',
                'unique'
            ],
            [
                [
                    'description'
                ],
                'string'
            ],
            [
                [
                    'company_id',
                    'manager_id',
                    'state_id',
                    'type_id',
                    'company_id',
                    'progress_id',
                    'is_public',
                    'is_archived',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'planned_start_date',
                    'planned_end_date',
                    'actual_start_date',
                    'actual_end_date',
                    'created_on',
                    'updated_on',
                    'files'
                ],
                'safe'
            ],
            [
                'planned_start_date',
                'compare',
                'compareValue' => date("Y-m-d"),
                'operator' => '>=',
                'on' => 'add'
            ],
            
            [
                'planned_end_date',
                'compare',
                'compareValue' => 'planned_start_date',
                'operator' => '<=',
                'on' => 'add'
            ],
            
            [
                [
                    'title',
                    'avg_rate',
                    'total_time'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'conclusion'
                ],
                'string',
                'max' => 1000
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
                    'manager_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'manager_id' => 'id'
                ]
            ],
            [
                [
                    'type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => ProjectType::className(),
                'targetAttribute' => [
                    'type_id' => 'id'
                ]
            ],
            [
                [
                    'title',
                    'avg_rate',
                    'total_time',
                    'conclusion'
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
            'manager_id' => Yii::t('app', 'Manager'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'planned_start_date' => Yii::t('app', 'Planned Start Date'),
            'planned_end_date' => Yii::t('app', 'Planned End Date'),
            'actual_start_date' => Yii::t('app', 'Actual Start Date'),
            'actual_end_date' => Yii::t('app', 'Actual End Date'),
            'conclusion' => Yii::t('app', 'Conclusion'),
            'company_id' => Yii::t('app', 'Company'),
            'progress_id' => Yii::t('app', 'Progress'),
            'avg_rate' => Yii::t('app', 'Avg Rate'),
            'total_time' => Yii::t('app', 'Total Time'),
            'is_public' => Yii::t('app', 'Is Public'),
            'is_archived' => Yii::t('app', 'Is Archived'),
            'created_on' => Yii::t('app', 'Created On'),
            'updated_on' => Yii::t('app', 'Updated On'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'files' => Yii::t('app', 'Files')
        
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFeeds()
    {
        return $this->hasMany(Feed::className(), [
            'project_id' => 'id'
        ]);
    }

    public static function getProjectFeeds($id = null)
    {
        $query = Feed::find()->where([
            'project_id' => $id
        ]);
        return new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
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
    public function getManager()
    {
        return $this->hasOne(User::className(), [
            'id' => 'manager_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(ProjectType::className(), [
            'id' => 'type_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjectAgreements()
    {
        return $this->hasMany(ProjectAgreement::className(), [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjectFeedbacks()
    {
        return $this->hasMany(ProjectFeedback::className(), [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjectInvoices()
    {
        return $this->hasMany(ProjectInvoice::className(), [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjectMilestones()
    {
        return $this->hasMany(ProjectMilestone::className(), [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjectPlatforms()
    {
        return $this->hasMany(ProjectPlatform::className(), [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjectSkills()
    {
        return $this->hasMany(ProjectSkill::className(), [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjectStatuses()
    {
        return $this->hasMany(ProjectStatus::className(), [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjectTeams()
    {
        return $this->hasMany(ProjectTeam::className(), [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTasks()
    {
        return $this->hasMany(Task::className(), [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFiles()
    {
        return $this->hasMany(File::className(), [
            'project_id' => 'id'
        ]);
    }

    public function getProjectInvitation()
    {
        return $this->hasMany(ProjectInvitation::className(), [
            'project_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
        
        $relations['Files'] = [
            'files',
            'File',
            'id',
            'project_id'
        ];
        
        $relations['Feeds'] = [
            'feeds',
            'Feed',
            'id',
            'project_id'
        ];
        $relations['ProjectInvitation'] = [
            'projectInvitation',
            'ProjectInvitation',
            'id',
            'project_id'
        ];
        $relations['ProjectAgreements'] = [
            'projectAgreements',
            'ProjectAgreement',
            'id',
            'project_id'
        ];
        $relations['ProjectFeedbacks'] = [
            'projectFeedbacks',
            'ProjectFeedback',
            'id',
            'project_id'
        ];
        $relations['ProjectInvoices'] = [
            'projectInvoices',
            'ProjectInvoice',
            'id',
            'project_id'
        ];
        $relations['ProjectMilestones'] = [
            'projectMilestones',
            'ProjectMilestone',
            'id',
            'project_id'
        ];
        $relations['ProjectPlatforms'] = [
            'projectPlatforms',
            'ProjectPlatform',
            'id',
            'project_id'
        ];
        $relations['ProjectSkills'] = [
            'projectSkills',
            'ProjectSkill',
            'id',
            'project_id'
        ];
        $relations['ProjectStatuses'] = [
            'projectStatuses',
            'ProjectStatus',
            'id',
            'project_id'
        ];
        $relations['ProjectTeams'] = [
            'projectTeams',
            'ProjectTeam',
            'id',
            'project_id'
        ];
        $relations['Tasks'] = [
            'tasks',
            'Task',
            'id',
            'project_id'
        ];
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
        $relations['manager_id'] = [
            'manager',
            'User',
            'id'
        ];
        $relations['type_id'] = [
            'type',
            'ProjectType',
            'id'
        ];
        return $relations;
    }

    public function beforeDelete()
    {
        Feed::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        ProjectMilestone::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        ProjectStatus::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        ProjectPlatform::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        ProjectTeam::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        ProjectInvitation::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        Message::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        Task::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        ProjectInvoice::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        ProjectFeedback::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        
        return parent::beforeDelete();
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['description'] = $this->description;
        $json['manager_id'] = $this->manager_id;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['planned_start_date'] = $this->planned_start_date;
        $json['planned_end_date'] = $this->planned_end_date;
        $json['conclusion'] = $this->conclusion;
        $json['company_id'] = $this->company_id;
        $json['progress_id'] = $this->progress_id;
        $json['avg_rate'] = $this->avg_rate;
        $json['total_time'] = $this->total_time;
        $json['is_public'] = $this->is_public;
        $json['is_archived'] = $this->is_archived;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // feeds
            $list = $this->feeds;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['feeds'] = $relationData;
            } else {
                $json['Feeds'] = $list;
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
            // manager
            $list = $this->manager;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['manager'] = $relationData;
            } else {
                $json['Manager'] = $list;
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
            // projectAgreements
            $list = $this->projectAgreements;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['projectAgreements'] = $relationData;
            } else {
                $json['ProjectAgreements'] = $list;
            }
            // projectFeedbacks
            $list = $this->projectFeedbacks;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['projectFeedbacks'] = $relationData;
            } else {
                $json['ProjectFeedbacks'] = $list;
            }
            // projectInvoices
            $list = $this->projectInvoices;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['projectInvoices'] = $relationData;
            } else {
                $json['ProjectInvoices'] = $list;
            }
            // projectMilestones
            $list = $this->projectMilestones;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['projectMilestones'] = $relationData;
            } else {
                $json['ProjectMilestones'] = $list;
            }
            // projectPlatforms
            $list = $this->projectPlatforms;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['projectPlatforms'] = $relationData;
            } else {
                $json['ProjectPlatforms'] = $list;
            }
            // projectSkills
            $list = $this->projectSkills;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['projectSkills'] = $relationData;
            } else {
                $json['ProjectSkills'] = $list;
            }
            // projectStatuses
            $list = $this->projectStatuses;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['projectStatuses'] = $relationData;
            } else {
                $json['ProjectStatuses'] = $list;
            }
            // projectTeams
            $list = $this->projectTeams;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['projectTeams'] = $relationData;
            } else {
                $json['ProjectTeams'] = $list;
            }
            // tasks
            $list = $this->tasks;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['tasks'] = $relationData;
            } else {
                $json['Tasks'] = $list;
            }
        }
        return $json;
    }

    public static function getEmails($states, $types)
    {}

    public static function getExtUrlBase()
    {}

    public static function checkExt($file)
    {}

    public static function handleAction($rule, $data)
    {}

    public static function findByEmail($email)
    {}

    /*
     * public function getMessage()
     * {
     * $str = 'Hii <br><br> I am inviting you as a owner to join<b><br><h1>' . Html::a($this->title, \Yii::$app->urlManager->createAbsoluteUrl([
     * 'project/view',
     * 'id' => $this->id
     * ])) . '</h1></b> project.' . 'It would be our honor to have your joining in this project <br>' . 'I do hope that you will be able to confirm your joining to this invitation.<br><br>Thank You';
     * return $str;
     * }
     */
    public function beforeSave($insert)
    {
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_NSY:
                    if (! $this->isAllowed())
                        return false;
                    
                    break;
                case self::STATE_MAINTANCE:
                    $this->actual_end_date = date('Y-m-d H:i:s');
                    if (! $this->isAllowed())
                        return false;
                    break;
                case self::STATE_FAILED:
                case self::STATE_CLOSED:
                    $this->actual_end_date = date('Y-m-d H:i:s');
                    if (! $this->isAllowed())
                        return false;
                    
                    else if (! isset($this->conclusion))
                        Yii::$app->response->redirect([
                            '/project/view',
                            'id' => $this->id
                        ])->send();
                    break;
                case self::STATE_DEV:
                case self::STATE_PLAN:
                    $this->actual_start_date = date('Y-m-d H:i:s');
                    break;
            }
        }
        
        return parent::beforeSave($insert);
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        $old_manager_id = isset($this->oldAttributes['manager_id']) ? $this->oldAttributes['manager_id'] : $this->manager_id;
        
        if ($old_state != $this->state_id) {
            $subject = $this->getSubject();
            $content = $this->getContent($old_state);
            switch ($this->state_id) {
                case self::STATE_CLOSED:
                    $this->taskClose();
                    break;
                
                case self::STATE_MAINTANCE:
                    break;
                
                case self::STATE_HOLD:
                    $this->getProgressTasks();
                    break;
                
                case self::STATE_FAILED:
                    $this->taskClose();
                    break;
                
                case self::STATE_PLAN:
                case self::STATE_DEV:
                default:
                    break;
            }
            $this->sendMailToTeam($subject, $content);
            $this->updateFeeds($subject);
        }
        
        return parent::afterSave($insert, $changedAttributes);
    }

    public function getSubject()
    {
        $subject = '[' . $this . ']' . $this->title . ' moved to state:' . $this->getState();
        return $subject;
    }

    public function getContent($old_state)
    {
        $msg = ' State Changed : from ' . $this->getStateName($old_state) . ' to ' . $this->getStateName($this->state_id);
        return $msg;
    }

    public function taskClose()
    {
        $models = Task::find()->where([
            'project_id' => $this->id
        ]);
        foreach ($models->each() as $model) {
            $model->state_id = Task::STATE_CLOSED;
            $model->conclusion = "Task is Completed";
            $model->updateAttributes([
                'state_id',
                'conclusion'
            ]);
        }
    }

    public function getProgressTasks()
    {
        $models = Task::find()->where([
            'project_id' => $this->id
        ])->andWhere([
            'state_id' => Task::STATE_INPROGRESS || Task::STATE_ASSIGNED
        ]);
        foreach ($models->each() as $model) {
            $model->state_id = Task::STATE_HOLD;
            $model->updateAttributes([
                'state_id'
            ]);
        }
    }

    public function getProjectProgress()
    {
        $total = ProjectMilestone::find()->where([
            'project_id' => $this->id
        ])->count();
        
        $completed = ProjectMilestone::find()->where([
            'project_id' => $this->id
        ])
            ->andWhere([
            'state_id' => ProjectMilestone::STATE_COMPLETED
        ])
            ->count();
        $progress = 0;
        if (! empty($total)) {
            $progress = ($completed / $total) * 100;
        }
        $this->progress_id = $progress;
    }

    public function getProjectPerformance()
    {
        $per = 0;
        $paid_amount = ProjectInvoice::getPaid($this->id);
        $total_hr = $this->getTotalTime();
        
        if ($total_hr == 0) {
            $per = 0;
        } else {
            $per = ($paid_amount / $total_hr) * 10;
        }
        return round($per);
    }

    public function getCompletedMilestone()
    {
        $amount = 0;
        $models = ProjectMilestone::find()->select('amount')
            ->where([
            'project_id' => $this->id,
            'state_id' => ProjectMilestone::STATE_COMPLETED
        ])
            ->all();
        if (! empty($models)) {
            foreach ($models as $model) {
                $amount += $model->amount;
            }
        }
        return $amount;
    }

    public function getPendingMilestone()
    {
        $amount = 0;
        $models = ProjectMilestone::find()->select('amount')
            ->where([
            'project_id' => $this->id
        ])
            ->andWhere([
            '!=',
            'state_id',
            ProjectMilestone::STATE_COMPLETED
        ])
            ->all();
        if (! empty($models)) {
            foreach ($models as $model) {
                $amount += $model->amount;
            }
        }
        return $amount;
    }

    public function getPaidInvoice()
    {
        $model = ProjectInvoice::find()->select('amount')
            ->where([
            'project_id' => $this->id,
            'state_id' => ProjectInvoice::STATE_PAID
        ])
            ->one();
        if (! empty($model))
            return $model->amount;
        return 0;
    }

    public function getPendingInvoice()
    {
        $model = ProjectInvoice::find()->select('amount')
            ->where([
            'project_id' => $this->id
        ])
            ->andWhere([
            'not',
            [
                'state_id' => ProjectInvoice::STATE_PAID
            ]
        ])
            ->one();
        if (! empty($model))
            return $model->amount;
        return 0;
    }

    public function getPendingTask()
    {
        $models = Task::findActive(Task::STATE_ASSIGNED)->where([
            'project_id' => $this->id
        ])->count();
        
        return $models;
    }

    public function getUser()
    {
        return $this->hasOne(User::className(), [
            'id' => 'created_by_id'
        ]);
    }

    public function checkRelatedData($models = null)
    {
        if ($models == null)
            $models = self::getHasOneRelations();
        foreach ($models as $key => $class) {
            $class = is_array($class) ? $class[1] : $class;
            if ($class::find()->count() == 0) {
                $this->addError($key, $class::label() . ' atleast 1 record required');
            }
        }
    }

    public static function MonthlyProjects()
    {
        $date = new \DateTime();
        $date->modify('-12 months');
        $last = $date;
        $dates = [];
        $count = [];
        for ($i = 1; $i <= 12; $i ++) {
            $date->modify('+1 months');
            $month = $date->format('Y-m');
            $count[$month] = (int) Project::find()->where([
                'like',
                'created_on',
                $month
            ])->count();
        }
        return $count;
    }

    public function sendMailToTeam($sub, $content, $model = null, $view = null)
    {
        $teams = ProjectTeam::find()->where([
            'project_id' => $this->id
        ]);
        foreach ($teams->each() as $team) {
            $team->sendMail($sub, $content, $model, $view);
        }
    }

    public function handleReply(Email $email)
    {
        $email = Email::cleanEmailAddress($email->from);
        
        $user = User::findByEmail($email);
        
        if ($user != null) {
            
            $message = new Message();
            $message->project_id = $this->id;
            
            $message->created_by_id = $user->id;
            $message->message = $email->subject;
            
            if ($message->save()) {
                
                File::add($message, $email->getFiles()->all());
            }
            
            /* $message = $email-> */
        }
    }

    public function isProjectOwner()
    {
        return ($this->created_by_id == \Yii::$app->user->id);
    }

    public function videoCallSetup()
    {
        $videoCallUrl = "https://call.jirtc.com/" . md5($this->id) . time();
        $message = new Message();
        $message->project_id = $this->id;
        
        $message->message = 'Video call started . Open link :' . Html::a($videoCallUrl, $videoCallUrl);
        if ($message->save()) {
            return $videoCallUrl;
        }
        return null;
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
