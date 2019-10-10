<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
namespace app\modules\pms\models;

use app\models\EmailQueue;
use app\models\Feed;
use app\models\File;
use app\models\User;
use app\models\UserRole;
use app\modules\company\models\Company;
use app\modules\emailreader\models\Email;
use app\modules\favorite\models\Item;
use app\modules\gitlab\models\Event;
use app\modules\pms\models\search\Project as ProjectSearch;
use app\modules\qa\models\Request;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;
use yii\helpers\Inflector;

/**
 * This is the model class for table "tbl_pms_project".
 *
 * @property integer $id
 * @property string $title
 * @property string $description
 * @property integer $client_id
 * @property integer $is_public
 * @property integer $is_archived
 * @property string $planned_start_date
 * @property string $planned_end_date
 * @property string $actual_start_date
 * @property string $actual_end_date
 * @property string $conclusion
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $company_id
 * @property integer $progress_id
 * @property string $avg_rate
 * @property string $total_time
 * @property integer $lead_id
 * @property integer $old_project_id
 * @property integer $manager_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property Agreement[] $agreements
 * @property ClientFeedback[] $clientFeedbacks
 * @property ClientStatus[] $clientStatuses
 * @property Invoice[] $invoices
 * @property Milestone[] $milestones
 * @property Client $client
 * @property Company $company
 * @property User $createdBy
 * @property ProjectType $type
 * @property ProjectPlatform[] $projectPlatforms
 * @property ProjectStatus[] $projectStatuses
 * @property ReleaseSheetItem[] $releaseSheetItems
 * @property SkillProject[] $skillProjects
 * @property Task[] $tasks
 * @property Team[] $teams
 */
class Project extends \app\components\TActiveRecord
{
    
    public $files;
    
    public $platform;
    
    public $total;
    
    const STATE_NSY = 0;
    
    const STATE_PLAN = 1;
    
    const STATE_DEV = 2;
    
    const STATE_MAINTANCE = 3;
    
    const STATE_HOLD = 4;
    
    const STATE_CLOSED = 5;
    
    const STATE_FAILED = 6;
    
    const STATE_ARCHIVED = 7;
    
    const IS_ARCHIVED = 1;
    
    const IS_NOT_ARCHIVED = 0;
    
    const IS_PUBLIC = 0;
    
    const IS_PRIVATE = 1;
    
    public function __toString()
    {
        return 'Project-' . $this->id . ':' . $this->title;
    }
    
    public function addOwner()
    {
        $projectteam = new Team();
        $user = \Yii::$app->user->identity;
        $projectteam->user_id = $user->id;
        $projectteam->role_id = 1;
        $projectteam->project_id = $this->id;
        $projectteam->save();
    }
    
    public function isAllowed($manager = false)
    {
        if (User::hasRole("Directors"))
            return true;
            $query = Team::find()->where([
                'user_id' => \Yii::$app->user->identity->id
            ])->andWhere([
                'project_id' => $this->id
            ]);
            
            $count = $query->count();
            if ($count > 0)
                return true;
                
                if (! User::hasRole("Directors") && $this->is_public == self::IS_PRIVATE)
                    return false;
                    
                    return parent::isAllowed();
    }
    
    public static function getClientOptions()
    {
        return ArrayHelper::Map(Client::findActive()->all(), 'id', 'name');
    }
    
    public static function getTypeOptions()
    {
        return ArrayHelper::Map(ProjectType::findActive()->all(), 'id', 'title');
    }
    
    public function getTeamList()
    {
        return Team::find()->where([
            'project_id' => $this->id
        ])->all();
    }
    
    public function getPlatformsSelected()
    {
        return ProjectPlatform::find()->where([
            'project_id' => $this->id
        ]);
    }
    
    public static function getPlatformsOptions($id)
    {
        return ArrayHelper::Map(Platform::find()->joinWith('project as p')
            ->andWhere([
                'p.project_id' => $id
            ])
            ->all(), 'id', 'title');
    }
    
    public static function getTrainerOptions()
    {
        return ArrayHelper::Map(User::findActive()->all(), 'id', 'full_name');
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
    
    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }
    
    public function getStateBadge()
    {
        $list = [
            self::STATE_NSY => "default",
            self::STATE_PLAN => "success",
            self::STATE_DEV => "primary",
            self::STATE_MAINTANCE => "info",
            self::STATE_HOLD => "warning",
            self::STATE_CLOSED => "success",
            self::STATE_FAILED => "danger",
            self::STATE_ARCHIVED => "warning"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }
    
    public static function getActionOptions()
    {
        return [
            self::STATE_NSY => "New",
            self::STATE_PLAN => "Planning",
            self::STATE_DEV => "In-Progress",
            self::STATE_MAINTANCE => "Maintenance",
            self::STATE_HOLD => "OnHold",
            self::STATE_CLOSED => "Complete",
            self::STATE_FAILED => "Fail",
            self::STATE_ARCHIVED => "Archived"
        ];
    }
    
    public static function getCompanyOptions()
    {
        return ArrayHelper::Map(Company::findActive()->all(), 'id', 'title');
    }
    
    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->planned_start_date)) {
                $this->planned_start_date = date('Y-m-d');
            }
            if (empty($this->planned_end_date)) {
                $this->planned_end_date = date('Y-m-d');
            }
            if (empty($this->actual_start_date)) {
                $this->actual_start_date = date('Y-m-d');
            }
            if (empty($this->actual_end_date)) {
                $this->actual_end_date = date('Y-m-d');
            }
            if (empty($this->manager_id)) {
                $this->manager_id = User::getCurrentUser();
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = User::getCurrentUser();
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
        return '{{%pms_project}}';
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
                    'client_id',
                    'manager_id',
                    'created_on',
                    'created_by_id'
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
                    'client_id',
                    'is_public',
                    'is_archived',
                    'type_id',
                    'state_id',
                    'company_id',
                    'progress_id',
                    'lead_id',
                    'old_project_id',
                    'manager_id',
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
                    'files',
                    'platform'
                ],
                'safe'
            ],
            [
                [
                    'title'
                ],
                'string',
                'max' => 128
            ],
            [
                [
                    'avg_rate',
                    'total_time'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'planned_end_date'
                ],
                'compare',
                'compareAttribute' => 'planned_start_date',
                'operator' => '>='
            ],
            [
                [
                    'client_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Client::className(),
                'targetAttribute' => [
                    'client_id' => 'id'
                ]
            ],
            [
                [
                    'company_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Company::className(),
                'targetAttribute' => [
                    'company_id' => 'id'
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
                    'is_archived',
                    'avg_rate',
                    'total_time'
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
            'client_id' => Yii::t('app', 'Client'),
            'is_public' => Yii::t('app', 'Is Public'),
            'is_archived' => Yii::t('app', 'Is Archived'),
            'planned_start_date' => Yii::t('app', 'Planned Start Date'),
            'planned_end_date' => Yii::t('app', 'Planned End Date'),
            'actual_start_date' => Yii::t('app', 'Actual Start Date'),
            'actual_end_date' => Yii::t('app', 'Actual End Date'),
            'conclusion' => Yii::t('app', 'Conclusion'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'company_id' => Yii::t('app', 'Company'),
            'progress_id' => Yii::t('app', 'Progress'),
            'avg_rate' => Yii::t('app', 'Avg Rate'),
            'total_time' => Yii::t('app', 'Total Time'),
            'lead_id' => Yii::t('app', 'Lead'),
            'old_project_id' => Yii::t('app', 'Old Project'),
            'manager_id' => Yii::t('app', 'Manager'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }
    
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
    public function getAgreements()
    {
        return $this->hasMany(Agreement::className(), [
            'project_id' => 'id'
        ]);
    }
    
    public function getTestRequests()
    {
        return $this->hasMany(Request::className(), [
            'project_id' => 'id'
        ]);
    }
    
    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClientFeedbacks()
    {
        return $this->hasMany(ClientFeedback::className(), [
            'project_id' => 'id'
        ]);
    }
    
    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClientStatuses()
    {
        return $this->hasMany(ClientStatus::className(), [
            'project_id' => 'id'
        ]);
    }
    
    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInvoices()
    {
        return $this->hasMany(Invoice::className(), [
            'project_id' => 'id'
        ]);
    }
    
    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMilestones()
    {
        return $this->hasMany(Milestone::className(), [
            'project_id' => 'id'
        ]);
    }
    
    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::className(), [
            'id' => 'client_id'
        ]);
    }
    
    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompany()
    {
        return $this->hasOne(Company::className(), [
            'id' => 'company_id'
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
    public function getReleaseSheetItems()
    {
        return $this->hasMany(ReleaseSheetItem::className(), [
            'project_id' => 'id'
        ]);
    }
    
    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSkillProjects()
    {
        return $this->hasMany(SkillProject::className(), [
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
    
    public function getTasksCount()
    {
        return $this->hasMany(Task::className(), [
            'project_id' => 'id'
        ])
        ->andWhere([
            '!=',
            'type_id',
            Task::TYPE_ISSUE
        ])
        ->count();
    }
    
    public function getIssues()
    {
        return $this->hasMany(Task::className(), [
            'project_id' => 'id'
        ])->andWhere([
            'type_id' => Task::TYPE_ISSUE
        ]);
    }
    
    public function getUnderReview()
    {
        return $this->hasMany(Task::className(), [
            'project_id' => 'id'
        ])->andWhere([
            'state_id' => Task::STATE_UNDERREVIEW
        ]);
    }
    
    public function getTeamUsers()
    {
        $data = [];
        $models = Team::findActive()->andWhere([
            'project_id' => $this->id
        ])->all();
        if (! empty($models)) {
            foreach ($models->batch() as $models) {
                foreach ($models as $model) {
                    $data[$model->user_id] = $model->user;
                }
            }
        }
        return $data;
    }
    
    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTeams()
    {
        return $this->hasMany(Team::className(), [
            'project_id' => 'id'
        ]);
    }
    
    public function getEvents()
    {
        return $this->hasMany(Event::className(), [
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
    
    public function getFavorite()
    {
        return $this->hasMany(Item::className(), [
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
        
        $relations['Agreements'] = [
            'agreements',
            'Agreement',
            'id',
            'project_id'
        ];
        $relations['ClientFeedbacks'] = [
            'clientFeedbacks',
            'ClientFeedback',
            'id',
            'project_id'
        ];
        $relations['ClientStatuses'] = [
            'clientStatuses',
            'ClientStatus',
            'id',
            'project_id'
        ];
        $relations['Invoices'] = [
            'invoices',
            'Invoice',
            'id',
            'project_id'
        ];
        $relations['Milestones'] = [
            'milestones',
            'Milestone',
            'id',
            'project_id'
        ];
        $relations['ProjectPlatforms'] = [
            'projectPlatforms',
            'ProjectPlatform',
            'id',
            'project_id'
        ];
        $relations['ProjectStatuses'] = [
            'projectStatuses',
            'ProjectStatus',
            'id',
            'project_id'
        ];
        $relations['ReleaseSheetItems'] = [
            'releaseSheetItems',
            'ReleaseSheetItem',
            'id',
            'project_id'
        ];
        $relations['SkillProjects'] = [
            'skillProjects',
            'SkillProject',
            'id',
            'project_id'
        ];
        $relations['Tasks'] = [
            'tasks',
            'Task',
            'id',
            'project_id'
        ];
        $relations['Teams'] = [
            'teams',
            'Team',
            'id',
            'project_id'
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
        $relations['client_id'] = [
            'client',
            'Client',
            'id'
        ];
        $relations['company_id'] = [
            'company',
            'Company',
            'id'
        ];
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
        if (! parent::beforeDelete()) {
            return false;
        }
        // TODO : start here
        Agreement::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        ClientFeedback::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        ClientStatus::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        Invoice::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        Milestone::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        ProjectPlatform::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        ProjectStatus::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        ReleaseSheetItem::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        SkillProject::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        Task::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        Team::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        return true;
    }
    
    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['description'] = $this->description;
        $json['client_id'] = $this->client_id;
        $json['is_public'] = $this->is_public;
        $json['is_archived'] = $this->is_archived;
        $json['planned_start_date'] = $this->planned_start_date;
        $json['planned_end_date'] = $this->planned_end_date;
        $json['conclusion'] = $this->conclusion;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['company_id'] = $this->company_id;
        $json['progress_id'] = $this->progress_id;
        $json['avg_rate'] = $this->avg_rate;
        $json['total_time'] = $this->total_time;
        $json['lead_id'] = $this->lead_id;
        $json['old_project_id'] = $this->old_project_id;
        $json['manager_id'] = $this->manager_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // agreements
            $list = $this->agreements;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['agreements'] = $relationData;
            } else {
                $json['Agreements'] = $list;
            }
            // clientFeedbacks
            $list = $this->clientFeedbacks;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['clientFeedbacks'] = $relationData;
            } else {
                $json['ClientFeedbacks'] = $list;
            }
            // clientStatuses
            $list = $this->clientStatuses;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['clientStatuses'] = $relationData;
            } else {
                $json['ClientStatuses'] = $list;
            }
            // invoices
            $list = $this->invoices;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['invoices'] = $relationData;
            } else {
                $json['Invoices'] = $list;
            }
            // milestones
            $list = $this->milestones;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['milestones'] = $relationData;
            } else {
                $json['Milestones'] = $list;
            }
            // client
            $list = $this->client;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['client'] = $relationData;
            } else {
                $json['Client'] = $list;
            }
            // company
            $list = $this->company;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['company'] = $relationData;
            } else {
                $json['Company'] = $list;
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
            // releaseSheetItems
            $list = $this->releaseSheetItems;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['releaseSheetItems'] = $relationData;
            } else {
                $json['ReleaseSheetItems'] = $list;
            }
            // skillProjects
            $list = $this->skillProjects;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['skillProjects'] = $relationData;
            } else {
                $json['SkillProjects'] = $list;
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
            // teams
            $list = $this->teams;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['teams'] = $relationData;
            } else {
                $json['Teams'] = $list;
            }
        }
        return $json;
    }
    
    public function getControllerID()
    {
        return '/pms/' . parent::getControllerID();
    }
    
    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        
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
                    if (! ($this->conclusion))
                        Yii::$app->response->redirect([
                            'pms/project/conclusion',
                            'id' => $this->id
                        ])->send();
                        break;
                case self::STATE_DEV:
                case self::STATE_PLAN:
                    $this->actual_start_date = date('Y-m-d H:i:s');
                    break;
            }
        }
        
        return true;
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        // $old_manager_id = isset($this->oldAttributes['manager_id']) ? $this->oldAttributes['manager_id'] : $this->manager_id;
        
        if ($insert || $old_state != $this->state_id) {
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
        $msg = ' State Changed : from ' . $this->getStateOptions()[$old_state] . ' to ' . $this->getStateOptions()[$this->state_id];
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
    
    public function getOpenTasksCount()
    {
        $models = Task::find()->where([
            'project_id' => $this->id
        ])->andWhere([
            'state_id' => Task::STATE_INPROGRESS
        ]);
        
        return $models->count();
    }
    
    public function getProgress()
    {
        $total = Milestone::find()->where([
            'project_id' => $this->id
        ])->count();
        
        $completed = Milestone::find()->where([
            'project_id' => $this->id
        ])
        ->andWhere([
            'state_id' => Milestone::STATE_COMPLETED
        ])
        ->count();
        $progress = 0;
        if (! empty($total)) {
            $progress = ($completed / $total) * 100;
        }
        $this->progress_id = $progress;
    }
    
    public function getPerformance()
    {
        $per = 0;
        $paid_amount = $this->getPaidInvoices();
        
        $total_hr = $this->getTotalTime();
        
        if ($total_hr == 0) {
            $total_hr = 1;
        }
        $per = ($paid_amount / $total_hr) * 10;
        
        return round($per);
    }
    
    public function getReleaseCount()
    {
        $query = self::find()->alias('t')
        ->where([
            't.id' => $this->id
        ])
        ->andwhere([
            't.state_id' => self::STATE_HOLD
        ]);
        $query->joinWith('releaseSheetItems as rsi');
        $query->join('LEFT JOIN', 'tbl_pms_release_sheet as rs', 'rs.id = rsi.release_sheet_id');
        
        return $query->count();
    }
    
    public function getAllMilestone()
    {
        $query = Milestone::find()->where([
            'project_id' => $this->id
        ])->andWhere([
            'not in',
            'state_id',
            [
                Milestone::STATE_INCOMPLETE
            ]
        ]);
        $total = $query->sum('amount');
        $milestone = $query->one();
        if (! empty($milestone) && $total > 0) {
            $total = $total / $milestone->currency->getCurrencyLog();
        }
        
        return round($total);
    }
    
    public function getMilestonesAmount($state = Milestone::STATE_COMPLETED)
    {
        return Milestone::find()->where([
            'project_id' => $this->id,
            'state_id' => $state
        ])->sum('amount');
    }
    
    public function getPendingMilestones()
    {
        return Milestone::find()->where([
            'project_id' => $this->id
        ])
        ->andWhere([
            'in',
            'state_id',
            [
                Milestone::STATE_NSY,
                Milestone::STATE_ONGOING
            ]
        ])
        ->sum('amount');
    }
    
    public function getPaidInvoices()
    {
        $query = Invoice::find()->where([
            'project_id' => $this->id,
            'state_id' => Invoice::STATE_PAID
        ]);
        
        $total = $query->sum('amount');
        $invoice = $query->one();
        if (! empty($invoice) && $total > 0) {
            $total = $total / $invoice->currency->getCurrencyLog();
        }
        return round($total);
    }
    
    public function getInvoicesTotalExpected()
    {
        $total = 0;
        $query = Invoice::find()->where([
            'project_id' => $this->id
        ]);
        $query->andWhere([
            'state_id' => Invoice::STATE_SUBMITTED
        ]);
        
        $total = $query->sum('amount');
        $invoice = $query->one();
        if (! empty($invoice) && $total > 0) {
            $total = $total / $invoice->currency->ex_rate;
        }
        return $total;
    }
    
    public function getPendingInvoices()
    {
        $query = Invoice::find()->where([
            'project_id' => $this->id
        ])->andWhere([
            'in',
            
            'state_id',
            [
                Invoice::STATE_SUBMITTED
            ]
        ]);
        $total = $query->sum('amount');
        $invoice = $query->one();
        if (! empty($invoice) && $total > 0) {
            $total = $total / $invoice->currency->ex_rate;
        }
        return $total;
    }
    
    public function getPendingTasks()
    {
        return Task::find()->where([
            'project_id' => $this->id
        ])
        ->andWhere([
            '<=',
            'state_id',
            Task::STATE_UNDERREVIEW
        ])
        ->count();
    }
    
    public static function monthlyReport($state = null, $dateAttribute = 'created_on', $company_id = null)
    {
        $date = new \DateTime(date('Y-m'));
        
        $date->modify('-1 year');
        
        $count = [];
        $query = self::find();
        for ($i = 1; $i <= 12; $i ++) {
            $date->modify('+1 months');
            $month = $date->format('Y-m');
            
            $query->where([
                'like',
                $dateAttribute,
                $month
            ]);
            if ($company_id != null) {
                $query->andWhere([
                    'company_id' => $company_id
                ]);
            }
            if ($state !== null) {
                $state = is_array($state) ? $state : [
                    $state
                ];
                $query->andWhere([
                    'in',
                    'state_id',
                    $state
                ]);
            }
            $count[$month] = (int) $query->count();
        }
        return $count;
    }
    
    public static function monthlyInprogress($company_id = null)
    {
        $date = new \DateTime(date('Y-m'));
        
        $date->modify('-1 year');
        
        $count = [];
        $query = self::find();
        for ($i = 1; $i <= 12; $i ++) {
            $date->modify('+1 months');
            $month = $date->format('Y-m');
            
            $query->where([
                'like',
                'actual_start_date',
                $month
            ]);
            if ($company_id != null) {
                $query->andWhere([
                    'company_id' => $company_id
                ]);
            }
            $query->andWhere([
                'in',
                'state_id',
                [
                    self::STATE_DEV,
                    self::STATE_PLAN
                ]
            ]);
            
            $count[$month] = (int) $query->count();
        }
        
        return $count;
    }
    
    public static function projectData($company_id = null, $new = false, $late = false, $onTime = false, $fail = false)
    {
        $query = self::find()->alias('t');
        
        $date = date('Y-m-d');
        if ($new) {
            $query->where([
                't.state_id' => self::STATE_NSY
            ]);
        } elseif ($late) {
            $query->andWhere([
                '<',
                't.state_id',
                self::STATE_MAINTANCE
            ]);
            
            $query->andWhere([
                '<',
                't.planned_end_date',
                $date
            ]);
        } elseif ($onTime) {
            $query->andWhere([
                '<',
                't.state_id',
                self::STATE_MAINTANCE
            ]);
            $query->andWhere([
                '>',
                't.planned_end_date',
                $date
            ]);
        } elseif ($fail) {
            $query->andWhere([
                't.state_id' => self::STATE_FAILED
            ]);
        }
        
        if ($company_id != null) {
            $query->andWhere([
                "t.company_id" => $company_id
            ]);
        }
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        return $dataProvider;
    }
    
    public static function favoriteProject()
    {
        $model = new Project();
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        
        $subQuery = Item::find()->select('project_id')->where([
            'created_by_id' => \Yii::$app->user->id,
            'state_id' => Item::STATE_ACTIVE,
            'model_type' => get_class($model)
        ]);
        
        $dataProvider->query->andWhere([
            'in',
            't.id',
            $subQuery
        ]);
        
        return $dataProvider;
    }
    
    public static function getManagerOptions()
    {
        return ArrayHelper::Map(User::findActive()->andWhere([
            'role_id' => UserRole::findByRank('1000')->id
        ])->all(), 'id', 'full_name');
    }
    
    public function sendMailToTeam($sub, $content, $model = null, $view = null)
    {
        $teams = Team::find()->where([
            'project_id' => $this->id
        ]);
        foreach ($teams->each() as $team) {
            $team->sendMail($sub, $content, $model, $view);
        }
    }
    
//     protected function processFeed($insert, $changedAttributes)
//     {
//         if ($insert)
//             $msg = 'Create new ' . $this->label() . ' : ' . $this->linkify();
//             else {
//                 $msg = 'Modified ' . $this->label();
//                 foreach ($changedAttributes as $key => $change) {
//                     if (! empty($change)) {
//                         if ($key == 'state_id') {
//                             $change = $this->getState();
//                         }
//                         if ($key == 'type_id') {
//                             $change = $this->type;
//                         }
//                         $msg .= " " . Inflector::camel2words($key) . " : $change ,";
//                     }
//                 }
//             }
            
//             if ($this->hasAttribute('id')) {
//                 $this->updateFeeds($msg);
//             }
//     }
    
    public static function findActive($state_id = 1)
    {
        return Yii::createObject(ActiveQuery::class, [
            get_called_class()
        ])->andWhere([
            'in',
            'state_id',
            [
                self::STATE_NSY,
                self::STATE_PLAN,
                self::STATE_DEV,
                self::STATE_MAINTANCE,
                self::STATE_HOLD
            ]
        ]);
    }
    
    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        $types = array_keys(self::getTypeOptions());
        $clients = array_keys(self::getClientOptions());
        $companies = array_keys(self::getCompanyOptions());
        $managers = array_keys(self::getManagerOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            
            $model->title = $faker->text(10);
            $model->description = $faker->text;
            
            $model->client_id = $clients[rand(0, count($clients) - 1)];
            
            $model->type_id = $types[rand(0, count($types) - 1)];
            
            $model->is_public = 1;
            $model->is_archived = 1;
            $model->planned_start_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->planned_end_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->conclusion = $faker->text;
            
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->company_id = $companies[rand(0, count($companies) - 1)];
            
            $model->progress_id = 1;
            $model->avg_rate = $faker->text(10);
            $model->total_time = $faker->timezone;
            $model->lead_id = 1;
            $model->old_project_id = 1;
            $model->manager_id = $managers[rand(0, count($managers) - 1)];
            $model->created_by_id = User::getCurrentUser();
            
            $model->save();
        }
    }
    
    public static function addData($count = 1)
    {
        $faker = \Faker\Factory::create();
        if (self::find()->count() != 0)
            return;
            foreach ($data as $item) {
                $model = new self();
                
                $model->title = isset($item['title']) ? $item['title'] : $faker->text(10);
                
                $model->description = isset($item['description']) ? $item['description'] : $faker->text;
                
                $model->client_id = isset($item['client_id']) ? $item['client_id'] : 1;
                
                $model->type_id = isset($item['type_id']) ? $item['type_id'] : 1;
                
                $model->is_public = isset($item['is_public']) ? $item['is_public'] : 1;
                
                $model->is_archived = isset($item['is_archived']) ? $item['is_archived'] : 1;
                
                $model->planned_start_date = isset($item['planned_start_date']) ? $item['planned_start_date'] : $faker->date($format = 'Y-m-d', $max = 'now');
                
                $model->planned_end_date = isset($item['planned_end_date']) ? $item['planned_end_date'] : $faker->date($format = 'Y-m-d', $max = 'now');
                
                $model->conclusion = isset($item['conclusion']) ? $item['conclusion'] : $faker->text;
                $model->state_id = self::STATE_ACTIVE;
                
                $model->company_id = isset($item['company_id']) ? $item['company_id'] : 1;
                
                $model->progress_id = isset($item['progress_id']) ? $item['progress_id'] : 1;
                
                $model->avg_rate = isset($item['avg_rate']) ? $item['avg_rate'] : $faker->text(10);
                
                $model->total_time = isset($item['total_time']) ? $item['total_time'] : $faker->timezone;
                
                $model->lead_id = isset($item['lead_id']) ? $item['lead_id'] : 1;
                
                $model->old_project_id = isset($item['old_project_id']) ? $item['old_project_id'] : 1;
                
                $model->manager_id = isset($item['manager_id']) ? $item['manager_id'] : 1;
                $model->save();
            }
    }
    
    public function handleReply(Email $email)
    {
        $email = Email::cleanEmailAddress($email->from);
        
        $client = Client::findByEmail($email);
        
        if ($client != null) {
            
            $feedback = new ClientFeedback();
            $feedback->project_id = $this->id;
            
            $feedback->created_by_id = User::getCurrentUser();
            $feedback->content = $email->subject;
            
            if ($feedback->save()) {
                
                File::add($feedback, $email->getFiles()->all());
            }
            $feedback->save();
        }
    }
    
    public function getTotalTime()
    {
        $projectStatus = ProjectStatus::find()->select('SUM(work_time) as totalTime')->where([
            'project_id' => $this->id
        ]);
        if ($projectStatus) {
            foreach ($projectStatus->each() as $project) {
                return round($project->totalTime / 3600);
            }
        } else {
            return 0;
        }
    }
    
    public function getLastReleases($data = false)
    {
        $query = ReleaseSheetItem::find();
        $query->andWhere([
            'project_id' => $this->id
        ]);
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        
        if ($data) {
            return $dataProvider;
        } else {
            return $dataProvider->getCount();
        }
    }
    
    public function removeTeam($user_id, $role_id = 0)
    {
        $team = Team::find()->where([
            'project_id' => $this->id,
            'user_id' => $user_id
        ])->one();
        if ($team == null) {
            return true;
        }
        
        if ($team->delete()) {
            $user = User::findIdentity($user_id);
            if ($user) {
                $to = $user->email;
                $subject = '[Project Unassigned] : ' . $this->id . '-' . $this->title . '[' . $this->getState() . ']';
                $this->sendMail($to, $subject);
            }
            return true;
        }
        return false;
    }
    
    public function sendMail($to, $sub)
    {
        $message = \yii::$app->view->renderFile('@app/modules/pms/template/projectRemoveTeam.php', [
            'model' => $this
        ]);
        
        EmailQueue::add([
            'to' => $to,
            'subject' => $sub,
            'html' => $message
        ], true);
    }
    
    public function getSkills()
    {
        $list = [];
        
        foreach ($this->skillProjects as $skill) {
            
            $list[$skill->id] = $skill->skill->title;
        }
        return implode(',', $list);
    }
    
    public function deleteZeroHoursMembers()
    {
        $count = 0;
        
        $team_members = Team::getTeamUsers($this->id)->getModels();
        
        if (! empty($team_members)) {
            foreach ($team_members as $team_member) {
                
                $work_time = $team_member->getWorkTime();
                $zero_time = 0;
                $user = User::findIdentity($team_member->user_id);
                
                if (($work_time == $zero_time || $work_time == null)) {
                    $count += 1;
                    $error = '';
                    if (! $team_member->delete()) {
                        foreach ($team_member->errors as $e) {
                            $error .= implode(', ', $e);
                        }
                        Yii::$app->session->setFlash('error', "Task id : " . $task->id . " Error : " . $error);
                    }
                }
            }
            
            if ($count > 0) {
                Yii::$app->session->setFlash('success', 'Team Members with zero working hours are successfully removed from the project team!');
            } else {
                Yii::$app->session->setFlash('error', 'No Team member with zero working hour found!');
            }
        }
    }
    
    public function getMilestonesTotal()
    {
        $total = 0;
        $query = Milestone::find()->select('sum(amount) as sum');
        $query->andWhere([
            'project_id' => $this->id
        ]);
        if ($query) {
            foreach ($query->each() as $data) {
                $total += $data->sum;
            }
        }
        
        return $total;
    }
    
    public static function getMy()
    {
        $projects = self::find()->alias('t')
        ->joinWith('teams as u')
        ->andWhere([
            'u.user_id' => \Yii::$app->user->id
        ]);
        $projects = self::find()->alias('t')->where([
            'in',
            'state_id',
            [
                self::STATE_PLAN,
                self::STATE_DEV
            ]
        ]);
        if (! User::isAdmin() && ! User::hasRole('Manager')) {
            $projects->andWhere([
                'in',
                't.id',
                Team::myProjects()
            ]);
        }
        
        $dataProvider = new ActiveDataProvider([
            'query' => $projects,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        return $dataProvider;
    }
    
    public static function getWeeklyProjects($start_date, $end_date, $state_id = null)
    {
        $project = self::find();
        if ($start_date == null || $end_date == null) {
            $start_date = date('Y-m-d', strtotime('monday this week'));
            $end_date = date('Y-m-d', strtotime('+6 days' . $start_date));
        }
        if ($state_id != null) {
            $project->andWhere([
                '>=',
                'DATE(`actual_end_date`)',
                $start_date
            ]);
            $project->andWhere([
                '<=',
                'DATE(`actual_end_date`)',
                $end_date
            ]);
            $project->andWhere([
                'state_id' => $state_id
            ]);
        } else {
            $project->andWhere([
                '>=',
                'DATE(`created_on`)',
                $start_date
            ]);
            $project->andWhere([
                '<=',
                'DATE(`created_on`)',
                $end_date
            ]);
        }
        return isset($project) ? (int) $project->count() : 0;
    }
    
    public static function getProjectSummary($date, $state_id = null, $company_id = null)
    {
        $project = self::find();
        
        if ($state_id != null) {
            $project->where([
                'like',
                'actual_end_date',
                $date
            ])->andWhere([
                'state_id' => $state_id
            ]);
        } else {
            $project->where([
                'like',
                'created_on',
                $date
            ]);
        }
        if ($company_id != null) {
            $project->andWhere([
                'company_id' => $company_id
            ]);
        }
        return isset($project) ? (int) $project->count() : 0;
    }
    
    public static function getLast12Months()
    {
        $date = new \DateTime(date('Y-m'));
        $date->modify('-1 year');
        $months = [];
        for ($i = 0; $i < 12; $i ++) {
            $date->modify('+1 months');
            $months[] = $date->format('Y-m');
        }
        return $months;
    }
    
    public function getProgressContext()
    {
        $per = $this->progress_id;
        if ($per >= 100) {
            $context = 'progress-bar-success';
        } elseif ($per >= 40 && $per < 100) {
            $context = 'progress-bar-warning';
        } else {
            $context = 'progress-bar-danger';
        }
        return $context;
    }
    
    public function getContext()
    {
        $per = $this->getPerformance();
        if ($per >= 100) {
            $context = 'progress-bar-success';
        } elseif ($per >= 50 && $per < 100) {
            $context = '';
        } else {
            $context = 'progress-bar-danger';
        }
        return $context;
    }
}
