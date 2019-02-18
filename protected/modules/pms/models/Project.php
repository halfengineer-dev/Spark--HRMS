<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_pms_project".
 *
 * @property integer $id
 * @property string $title
 * @property string $description
 * @property integer $client_id
 * @property integer $type_id
 * @property integer $is_public
 * @property integer $is_archived
 * @property string $planned_start_date
 * @property string $planned_end_date
 * @property string $actual_start_date
 * @property string $actual_end_date
 * @property integer $lead_id
 * @property integer $old_project_id
 * @property string $conclusion
 * @property integer $state_id
 * @property integer $company_id
 * @property integer $progress_id
 * @property string $avg_rate
 * @property string $total_time
 * @property integer $manager_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property Agreement[] $agreements
 * @property ClientFeedback[] $clientFeedbacks
 * @property ClientStatus[] $clientStatuses
 * @property DevPlatform[] $devPlatforms
 * @property Invoice[] $invoices
 * @property Milestone[] $milestones
 * @property User $createdBy
 * @property ProjectType $type
 * @property ProjectStatus[] $projectStatuses
 * @property ReleaseSheetItem[] $releaseSheetItems
 * @property Task[] $tasks
 * @property Team[] $teams
 */
namespace app\modules\pms\models;

use app\models\Feed;
use app\models\User;
use Yii;

class Project extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getClientOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getClient()
    {
        $list = self::getClientOptions();
        return isset($list[$this->client_id]) ? $list[$this->client_id] : 'Not Defined';
    }

    public static function getTypeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public static function getLeadOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getLead()
    {
        $list = self::getLeadOptions();
        return isset($list[$this->lead_id]) ? $list[$this->lead_id] : 'Not Defined';
    }

    public static function getOldProjectOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getOldProject()
    {
        $list = self::getOldProjectOptions();
        return isset($list[$this->old_project_id]) ? $list[$this->old_project_id] : 'Not Defined';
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

    public static function getCompanyOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getCompany()
    {
        $list = self::getCompanyOptions();
        return isset($list[$this->company_id]) ? $list[$this->company_id] : 'Not Defined';
    }

    public static function getProgressOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getProgress()
    {
        $list = self::getProgressOptions();
        return isset($list[$this->progress_id]) ? $list[$this->progress_id] : 'Not Defined';
    }

    public static function getManagerOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getManager()
    {
        $list = self::getManagerOptions();
        return isset($list[$this->manager_id]) ? $list[$this->manager_id] : 'Not Defined';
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
                $this->manager_id = Yii::$app->user->id;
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
                    'is_archived',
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
                    'type_id',
                    'is_public',
                    'is_archived',
                    'lead_id',
                    'old_project_id',
                    'state_id',
                    'company_id',
                    'progress_id',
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
                    'created_on'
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
            'type_id' => Yii::t('app', 'Type'),
            'is_public' => Yii::t('app', 'Is Public'),
            'is_archived' => Yii::t('app', 'Is Archived'),
            'planned_start_date' => Yii::t('app', 'Planned Start Date'),
            'planned_end_date' => Yii::t('app', 'Planned End Date'),
            'actual_start_date' => Yii::t('app', 'Actual Start Date'),
            'actual_end_date' => Yii::t('app', 'Actual End Date'),
            'lead_id' => Yii::t('app', 'Lead'),
            'old_project_id' => Yii::t('app', 'Old Project'),
            'conclusion' => Yii::t('app', 'Conclusion'),
            'state_id' => Yii::t('app', 'State'),
            'company_id' => Yii::t('app', 'Company'),
            'progress_id' => Yii::t('app', 'Progress'),
            'avg_rate' => Yii::t('app', 'Avg Rate'),
            'total_time' => Yii::t('app', 'Total Time'),
            'manager_id' => Yii::t('app', 'Manager'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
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
    public function getDevPlatforms()
    {
        return $this->hasMany(DevPlatform::className(), [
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
    public function getTeams()
    {
        return $this->hasMany(Team::className(), [
            'project_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
        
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
        $relations['DevPlatforms'] = [
            'devPlatforms',
            'DevPlatform',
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
        $relations['created_by_id'] = [
            'createdBy',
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
        // Agreement::deleteRelatedAll(['project_id'=>$this->id]);
        // ClientFeedback::deleteRelatedAll(['project_id'=>$this->id]);
        // ClientStatus::deleteRelatedAll(['project_id'=>$this->id]);
        // DevPlatform::deleteRelatedAll(['project_id'=>$this->id]);
        // Invoice::deleteRelatedAll(['project_id'=>$this->id]);
        // Milestone::deleteRelatedAll(['project_id'=>$this->id]);
        // ProjectStatus::deleteRelatedAll(['project_id'=>$this->id]);
        // ReleaseSheetItem::deleteRelatedAll(['project_id'=>$this->id]);
        // Task::deleteRelatedAll(['project_id'=>$this->id]);
        // Team::deleteRelatedAll(['project_id'=>$this->id]);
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
        $json['client_id'] = $this->client_id;
        $json['type_id'] = $this->type_id;
        $json['is_public'] = $this->is_public;
        $json['is_archived'] = $this->is_archived;
        $json['planned_start_date'] = $this->planned_start_date;
        $json['planned_end_date'] = $this->planned_end_date;
        $json['lead_id'] = $this->lead_id;
        $json['old_project_id'] = $this->old_project_id;
        $json['conclusion'] = $this->conclusion;
        $json['state_id'] = $this->state_id;
        $json['company_id'] = $this->company_id;
        $json['progress_id'] = $this->progress_id;
        $json['avg_rate'] = $this->avg_rate;
        $json['total_time'] = $this->total_time;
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
            // devPlatforms
            $list = $this->devPlatforms;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['devPlatforms'] = $relationData;
            } else {
                $json['DevPlatforms'] = $list;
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
            $model->client_id = 1;
            $model->type_id = 0;
            $model->is_public = \Helper::faker()->text(10);
            $model->is_archived = \Helper::faker()->boolean;
            $model->planned_start_date = \Helper::faker()->date($format = 'Y-m-d', $max = 'now');
            $model->planned_end_date = \Helper::faker()->date($format = 'Y-m-d', $max = 'now');
            $model->lead_id = 1;
            $model->old_project_id = 1;
            $model->conclusion = \Helper::faker()->text;
            $model->state_id = 0;
            $model->company_id = 1;
            $model->progress_id = 1;
            $model->avg_rate = \Helper::faker()->text(10);
            $model->total_time = \Helper::faker()->text(10);
            $model->manager_id = 1;
            $model->save();
        }
    }
}
