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

use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\Feed;
use app\models\File;
use app\models\User;
use app\modules\calling\models\Log;
use app\modules\calling\models\Message;
use app\modules\chat\models\Channel;
use app\modules\company\models\Company;
use app\modules\emailreader\models\Email;
use app\modules\gitlab\models\Event;
use app\modules\gitlab\models\Merge;
use app\modules\qa\models\Issue;
use app\modules\qa\models\Request as TestRequest;
use app\modules\videocall\models\Session;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\ActiveQuery;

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
 * @property integer $is_lock
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $company_id
 * @property integer $progress_id
 * @property string $avg_rate
 * @property string $total_time
 * @property integer $lead_id
 * @property integer $old_project_id
 * @property integer $manager_id
 * @property integer $git_enabled
 * @property integer $track_budget
 * @property integer $time_tracker_required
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

    private $_performance = null;

    public $files;

    public $platform;

    public $total;

    public $mtotal;

    public $currency_type_id;

    public $transfer_task;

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

    const PRIORITY_LOW = 0;

    const PRIORITY_MEDIUM = 1;

    const PRIORITY_HIGH = 2;

    const IS_LOCK = 1;

    const IS_UNLOCK = 0;

    public function __toString()
    {
        return 'Project-' . $this->id . ':' . $this->title . '  [' . $this->getState() . ']';
    }

    public function addOwner()
    {
        $this->addTeam(\Yii::$app->user->identity, 0);
    }

    public function addTeam($user, $role = 1)
    {
        if (! $user->isActive() || $this->isInTeam($user->id)) {
            return;
        }
        self::log($this . ' :project   added   user: ' . $user);
        $projectteam = new Team();
        $projectteam->loadDefaultValues();
        $projectteam->user_id = $user->id;
        $projectteam->role_id = $role;
        $projectteam->project_id = $this->id;
        return $projectteam->save();
    }

    public function isInTeam($user_id = null)
    {
        if (\Yii::$app->user->isGuest) {
            return false;
        }
        if ($user_id == null) {
            $user_id = \Yii::$app->user->identity->id;
        }
        $query = Team::find()->cache(60)->where([
            'user_id' => $user_id,
            'project_id' => $this->id
        ]);
        $count = $query->count();
        if ($count > 0) {
            return true;
        }

        return false;
    }

    public function isAllowed($manager = false)
    {
        if (User::isGuest()) {
            return false;
        }
        if (User::isAdmin()) {
            return true;
        }
        if ($this->isInTeam()) {
            return true;
        }
        if ($this->hasAttribute('manager_id') && ($this->manager_id == Yii::$app->user->id)) {
            return true;
        }
        if (! User::isAdmin() && $this->is_public == self::IS_PRIVATE) {
            return false;
        }
        
        //testing
        if (User::hasRankGreaterThan(5000)) {
            return true;
        }
        
        if (Yii::$app->user->identity->department->type_id == 0 && in_array($this->type_id, [
            5,
            6
        ])) {
            return false;
        }
        if (User::hasRankGreaterThan(5000)) {
            return true;
        }

        return false;
    }

    public static function getClientOptions()
    {
        return self::listData(Client::findActive()->orderBy('name ASC')->all());
    }

    public static function getTypeOptions()
    {
        return self::listData(ProjectType::findActive()->all());
    }

    public static function getPriorityOptions()
    {
        return [
            self::PRIORITY_LOW => "Low",
            self::PRIORITY_MEDIUM => "Medium",
            self::PRIORITY_HIGH => "High"
        ];
    }

    public function getPriority()
    {
        $list = self::getPriorityOptions();
        return isset($list[$this->priority_id]) ? $list[$this->priority_id] : 'Not Defined';
    }

    public static function getLockOptions()
    {
        return [
            self::IS_LOCK => "Locked",
            self::IS_UNLOCK => "Unlocked"
        ];
    }

    public function getLock()
    {
        $list = self::getLockOptions();
        return isset($list[$this->is_lock]) ? $list[$this->is_lock] : 'Not Defined';
    }

    public function getLockBadge()
    {
        $list = [
            self::IS_UNLOCK => "success",
            self::IS_LOCK => "warning"
        ];
        return isset($list[$this->is_lock]) ? \yii\helpers\Html::tag('span', $this->getLock(), [
            'class' => 'badge bg-' . $list[$this->is_lock]
        ]) : 'Not Defined';
    }

    public function getPriorityBadge()
    {
        $list = [
            self::PRIORITY_LOW => "secondary",
            self::PRIORITY_MEDIUM => "success",
            self::PRIORITY_HIGH => "warning"
        ];
        return isset($list[$this->priority_id]) ? \yii\helpers\Html::tag('span', $this->getPriority(), [
            'class' => 'badge bg-' . $list[$this->priority_id]
        ]) : 'Not Defined';
    }

    public function getManagedByBadge()
    {
        return \yii\helpers\Html::tag('span', $this->manager, [
            'class' => 'badge bg-success'
        ]);
    }

    public function getTeamListQuery()
    {
        $query = User::find()->alias('u')
            ->joinWith('pmsTeams as team')
            ->orderBy('full_name ASC');
        $query->andWhere([
            'team.project_id' => $this->id,
            'u.state_id' => User::STATE_ACTIVE
        ]);
        return $query;
    }

    public function getTeamList()
    {
        return $this->getTeamListQuery()->all();
    }

    public function getProjectPlatformOptions()
    {
        return self::listData(Platform::find()->all(), 'id', 'title');
    }

    public function getPlatformsOptions()
    {
        return self::listData(Platform::find()->joinWith('project as p')
            ->andWhere([
            'p.project_id' => $this->id
        ])
            ->all());
    }

    public function getProjectPlatformsList()
    {
        $html = '';
        $query = $this->getProjectPlatforms()->active();
        foreach ($query->each() as $pl) {
            $html .= $pl->type->getTitleBadge();
            $html .= '<br>' . PHP_EOL;
        }
        return $html;
    }

    public function getProjectPlatformsListArray()
    {
        $platforms = [];
        $query = $this->getProjectPlatforms()->active();
        foreach ($query->each() as $pl) {
            $platforms[] = $pl->type->getTitleBadge();
        }

        return $platforms;
    }

    public function getBugs()
    {
        return $this->hasMany(Task::class, [
            'project_id' => 'id'
        ])->andOnCondition([
            'type_id' => Task::TYPE_ISSUE
        ]);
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

    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_NSY => "secondary",
            self::STATE_PLAN => "success",
            self::STATE_DEV => "primary",
            self::STATE_MAINTANCE => "info",
            self::STATE_HOLD => "warning",
            self::STATE_CLOSED => "success",
            self::STATE_FAILED => "danger",
            self::STATE_ARCHIVED => "warning"
        ];
    }

    public function getStateBadge($onlyClass = false)
    {
        $list = self::getStateBadgeClassList();
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getStateWorkflow()
    {
        $states = [
            self::STATE_NSY => [
                self::STATE_PLAN,
                self::STATE_FAILED
            ],
            self::STATE_PLAN => [
                self::STATE_DEV,
                self::STATE_HOLD,
                self::STATE_FAILED,
                self::STATE_CLOSED
            ],
            self::STATE_DEV => [
                self::STATE_MAINTANCE,
                self::STATE_HOLD,
                self::STATE_FAILED,
                self::STATE_CLOSED
            ],
            self::STATE_MAINTANCE => [
                self::STATE_DEV,
                self::STATE_HOLD,
                self::STATE_FAILED,
                self::STATE_CLOSED
            ],
            self::STATE_HOLD => [
                self::STATE_DEV,
                self::STATE_CLOSED,
                self::STATE_MAINTANCE,
                self::STATE_FAILED
            ],
            self::STATE_CLOSED => [
                self::STATE_DEV,
                self::STATE_MAINTANCE,
                self::STATE_FAILED
            ],
            self::STATE_FAILED => [
                self::STATE_PLAN,
                self::STATE_DEV,
                self::STATE_MAINTANCE,
                self::STATE_CLOSED
            ]
        ];
        if (User::isAdmin()) {
            $states[self::STATE_HOLD][] = self::STATE_PLAN;
        }
        return $states;
    }

    public function getActionOptions()
    {
        $states = self::getStateOptions();
        $allowed_states = [];
        foreach (self::getStateWorkflow()[$this->state_id] as $id) {
            $allowed_states[$id] = $states[$id];
        }
        return $allowed_states;
    }

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {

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
                    'priority_id',
                    'lead_id',
                    'old_project_id',
                    'manager_id',
                    'created_by_id',
                    'git_enabled',
                    'time_tracker_required',
                    'track_budget',
                    'is_lock'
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
                    'platform',
                    'transfer_task',
                    'track_budget'
                ],
                'safe'
            ],
            [
                [
                    'planned_start_date',
                    'planned_end_date'
                ],
                'date'
            ],
            [
                [
                    'planned_start_date'
                ],
                function ($attribute, $params, $validator) {
                    if ($this->isNewRecord && $this->$attribute < date('Y-m-d')) {
                        $this->addError($attribute, 'Date should not be less than current date');
                    }
                }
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
                'targetClass' => Client::class,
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
                'targetClass' => Company::class,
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
                'targetClass' => User::class,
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
                'targetClass' => ProjectType::class,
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
            'is_public' => Yii::t('app', 'Is Private'),
            'is_archived' => Yii::t('app', 'Is Archived'),
            'planned_start_date' => Yii::t('app', 'Planned Start Date'),
            'planned_end_date' => Yii::t('app', 'Planned End Date'),
            'actual_start_date' => Yii::t('app', 'Actual Start Date'),
            'actual_end_date' => Yii::t('app', 'Actual End Date'),
            'conclusion' => Yii::t('app', 'Conclusion'),
            'is_lock' => Yii::t('app', 'Is Lock'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'company_id' => Yii::t('app', 'Company'),
            'progress_id' => Yii::t('app', 'Progress'),
            'avg_rate' => Yii::t('app', 'Avg Rate'),
            'priority_id' => Yii::t('app', 'Priority'),
            'total_time' => Yii::t('app', 'Total Time'),
            'lead_id' => Yii::t('app', 'Lead'),
            'old_project_id' => Yii::t('app', 'Old Project'),
            'manager_id' => Yii::t('app', 'Manager'),
            'git_enabled' => Yii::t('app', 'Is Git Enabled'),
            'track_budget' => Yii::t('app', 'Track Budget'),
            'time_tracker_required' => Yii::t('app', 'Is Time Tracker Required'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    public function getFeeds()
    {
        return $this->hasMany(Feed::class, [
            'project_id' => 'id'
        ])->cache(10);
    }

    public function getManager()
    {
        return $this->hasOne(User::class, [
            'id' => 'manager_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAgreements()
    {
        return $this->hasMany(Agreement::class, [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSessions()
    {
        return $this->hasMany(Session::class, [
            'model_id' => 'id'
        ]);
    }

    public function getTestRequests()
    {
        return $this->hasMany(TestRequest::class, [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClientFeedbacks()
    {
        return $this->hasMany(ClientFeedback::class, [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClientStatuses()
    {
        return $this->hasMany(ClientStatus::class, [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInvoices()
    {
        return $this->hasMany(Invoice::class, [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMilestones()
    {
        return $this->hasMany(Milestone::class, [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMilestonesCompleted()
    {
        return $this->getMilestones()->andWhere([
            'in',
            'state_id',
            [
                Milestone::STATE_COMPLETED
            ]
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMilestonesPending()
    {
        return $this->getMilestones()->andWhere([
            'in',
            'state_id',
            [
                Milestone::STATE_NSY,
                Milestone::STATE_ONGOING
            ]
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveMilestones()
    {
        return $this->getMilestones()->andWhere([
            'not in',
            'state_id',
            [
                Milestone::STATE_CANCELLED
            ]
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::class, [
            'id' => 'client_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompany()
    {
        return $this->hasOne(Company::class, [
            'id' => 'company_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, [
            'id' => 'created_by_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(ProjectType::class, [
            'id' => 'type_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjectPlatforms()
    {
        return $this->hasMany(ProjectPlatform::class, [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjectStatusesSince($date)
    {
        $query = $this->hasMany(ProjectStatus::class, [
            'project_id' => 'id'
        ]);

        if ($date) {
            $query->onCondition([
                '>',
                'date',
                date('Y-m-d', strtotime($date))
            ]);
        }
        return $query->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjectStatuses($days = null)
    {
        $query = $this->hasMany(ProjectStatus::class, [
            'project_id' => 'id'
        ]);

        if ($days) {
            $query->onCondition([
                '>',
                'date',
                date('Y-m-d', strtotime('-' . $days . ' days'))
            ]);
        }

        return $query->cache();
    }

    public function getApprovedAgreements()
    {
        $query = $this->getAgreements()->andWhere([
            'in',
            'state_id',
            [
                Agreement::STATE_ACTIVE
            ]
        ]);
        return $query;
    }

    public function getPendingStatuses()
    {
        return $this->hasMany(ProjectStatus::class, [
            'manager_id' => 'id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReleaseSheetItems()
    {
        return $this->hasMany(ReleaseSheetItem::class, [
            'project_id' => 'id'
        ])
            ->cache(60)
            ->orderBy('release_date DESC');
    }

    public function getNextReleaseDates()
    {
        $query = $this->getReleaseSheetItems();
        $query->orderBy('release_date ASC');
        $query->andWhere([
            'state_id' => ReleaseSheetItem::STATE_PENDING
        ]);
        $query->andWhere([
            '>=',
            'release_date',
            date('Y-m-d')
        ]);
        return $query;
    }

    public function inReleaseToday($release_date = null)
    {
        if ($release_date == null) {
            $release_date = date('Y-m-d');
        }
        return $this->getReleaseSheetItems()
            ->andWhere([
            'like',
            'release_date',
            $release_date
        ])
            ->andWhere([
            'not in',
            'state_id',
            [
                ReleaseSheetItem::STATE_DRAFT,
                ReleaseSheetItem::STATE_CANCELLED
            ]
        ]);
    }

    public function nextRelease($release_date = null)
    {
        if ($release_date == null) {
            $release_date = date('Y-m-d');
        }
        return $this->getReleaseSheetItems()
            ->andWhere([
            '>=',
            'release_date',
            $release_date
        ])
            ->andWhere([
            'not in',
            'state_id',
            [
                ReleaseSheetItem::STATE_DRAFT,
                ReleaseSheetItem::STATE_CANCELLED
            ]
        ])
            ->orderBy('release_date ASC');
    }

    public function nextReleaseCount($release_date = null)
    {
        return $this->nextRelease($release_date)->count();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSkillProjects()
    {
        return $this->hasMany(SkillProject::class, [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTasks()
    {
        return $this->hasMany(Task::class, [
            'project_id' => 'id'
        ]);
    }

    public function getTasksCount()
    {
        return $this->getTasks()->count();
    }

    public function getMeetings()
    {
        return $this->hasMany(Meeting::class, [
            'project_id' => 'id'
        ]);
    }

    public function getMeetingsCount()
    {
        return $this->getMeetings()->count();
    }

    public function getRooms()
    {
        return $this->hasMany(ProjectRoom::class, [
            'project_id' => 'id'
        ]);
    }

    public function getUnderReview()
    {
        return $this->getTasks()->andWhere([
            'state_id' => Task::STATE_UNDERREVIEW
        ]);
    }

    public function getTeamUsers()
    {
        return self::listData($this->getTeamList());
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTeams()
    {
        return $this->hasMany(Team::class, [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjectReports()
    {
        return $this->hasMany(ProjectReport::class, [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjectReportsInLast15Days()
    {
        return $this->getProjectReports()
            ->andWhere([
            '>',
            'created_on',
            date('Y-m-d', strtotime('-15 days'))
        ])
            ->orderBy('id DESC');
    }

    public function getEvents()
    {
        return $this->hasMany(Event::class, [
            'project_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGitMerges()
    {
        return $this->hasMany(Merge::class, [
            'git_project_id' => 'id'
        ]);
    }

    public function getUnapprovedGitMergesCount()
    {
        return $this->getGitMerges()
            ->andWhere([
            'in',
            'state_id',
            [
                Merge::STATE_NEW
            ]
        ])
            ->count();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFiles()
    {
        $query = File::find();
        $query->andWhere([
            'project_id' => $this->id
        ]);
        return $query;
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
        ProjectReport::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        ProjectRoom::deleteRelatedAll([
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
        TestRequest::deleteRelatedAll([
            'project_id' => $this->id
        ]);

        Event::deleteRelatedAll([
            'project_id' => $this->id
        ]);

        Merge::deleteRelatedAll([
            'git_project_id' => $this->id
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
        $json['git_enabled'] = $this->git_enabled;
        $json['track_budget'] = $this->track_budget;
        $json['time_tracker_required'] = $this->time_tracker_required;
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

        $this->getProgress();

        if (\Yii::$app instanceof \yii\console\Application) {

            return true;
        }

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            $this->priority_id = self::PRIORITY_MEDIUM;
            switch ($this->state_id) {
                case self::STATE_NSY:
                    if (! User::isAdmin())
                        return false;
                    $this->actual_end_date = null;
                    $this->actual_start_date = null;
                    break;
                case self::STATE_MAINTANCE:
                    $this->actual_end_date = date('Y-m-d H:i:s');
                    break;
                case self::STATE_FAILED:
                case self::STATE_CLOSED:

                    if ($this->git_enabled && $this->getProjectReports()->count() == 0) {
                        Yii::$app->response->redirect([
                            'pms/project-report/add',
                            'id' => $this->id
                        ])->send();
                        return false;
                    }
                    $this->actual_end_date = date('Y-m-d H:i:s');
                    break;
                case self::STATE_DEV:
                    if ($this->git_enabled && $this->track_budget && $this->getApprovedAgreements()->count() == 0) {
                        \Yii::$app->session->setFlash('danger', 'You cannot move project to In-Progress State.!!!');
                        return false;
                    }
                case self::STATE_PLAN:
                    $this->actual_end_date = null;
                    $this->actual_start_date = date('Y-m-d H:i:s');
                    break;
            }
        }

        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        if (defined('MIGRATION_IN_PROGRESS') || \Yii::$app instanceof \yii\console\Application) {
            return parent::afterSave($insert, $changedAttributes);
        }

        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

        if ($insert || $old_state != $this->state_id) {
            $sub = $this->getSubject();
            $content = $this->getBodyContent($old_state);
            switch ($this->state_id) {
                case self::STATE_FAILED:
                case self::STATE_CLOSED:
                    $this->archiveAndClose();
                    break;

                case self::STATE_HOLD:
                    if ($this->priority_id == self::PRIORITY_HIGH) {
                        $this->updateAttributes([
                            'priority_id' => self::PRIORITY_MEDIUM
                        ]);
                    }
                    $this->autoSubmitProjectStatus();
                    $this->holdProgressTasks();
                    $this->closeReleaseSheetItems();
                    $this->closeTestRequests();
                    break;
                case self::STATE_MAINTANCE:
                case self::STATE_PLAN:
                case self::STATE_DEV:
                    $this->unholdTasks();
                default:
                    break;
            }

            $this->sendMailToTeam($sub, $content);
            Yii::$app->cache->flush();
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function archiveAndClose($close = false)
    {
        if ($close) {
            $this->closeTasks();
            // $this->closeMilestones();
            // $this->closeInvoices();
            $this->closeWithdrawal();
            $this->closeReleaseSheetItems();
            $this->closeTestRequests();
            $this->cancelMeetings();
            $this->updateStatus();
            $this->deleteOldFiles();
            $this->is_archived = 2;
            $this->updateAttributes([
                'is_archived'
            ]);
        } else {
            $this->is_archived = 1;
            $this->updateAttributes([
                'is_archived'
            ]);
        }
    }

    public function getSubject()
    {
        $subject = $this . ' :moved to state:' . $this->getState();
        return $subject;
    }

    public function getBodyContent($old_state)
    {
        $msg = ' State Changed : from ' . $this->getStateOptions()[$old_state] . ' to ' . $this->getStateOptions()[$this->state_id];
        $msg .= $this->linkify(null, true);
        return $msg;
    }

    public function closeTasks()
    {
        $query = $this->getTasks()->andWhere([
            '!=',
            'state_id',
            Task::STATE_CLOSED
        ]);
        self::log('Task count   :' . $query->count());
        foreach ($query->each() as $model) {
            self::log('closing Task :' . $model);
            $model->state_id = Task::STATE_CLOSED;
            $model->conclusion = "Project  is Closed";
            $model->save(false);
        }
    }

    public function closeMilestones()
    {
        $query = $this->getMilestones()->andWhere([
            '!=',
            'state_id',
            Milestone::STATE_COMPLETED
        ]);
        self::log('Milestone count   :' . $query->count());
        foreach ($query->each() as $model) {
            self::log('closing Milestone :' . $model);
            $model->state_id = Milestone::STATE_CANCELLED;
            $model->save();
        }
    }

    public function closeInvoices()
    {
        $query = $this->getInvoices()->andWhere([
            '!=',
            'state_id',
            Invoice::STATE_PAID
        ]);
        self::log('Invoice count   :' . $query->count());
        foreach ($query->each() as $model) {
            self::log('closing Invoice :' . $model);
            $model->state_id = Invoice::STATE_CANCELLED;
            $model->save();
        }
    }

    public function closeWithdrawal()
    {
        $query = Withdrawal::find()->alias('w')
            ->joinWith('invoice as i')
            ->andWhere([
            'i.project_id' => $this->id
        ])
            ->andWhere([
            '!=',
            'w.state_id',
            Withdrawal::STATE_RECIEVED
        ]);
        self::log('Withdrawal count   :' . $query->count());
        foreach ($query->each() as $model) {
            self::log('closing Withdrawal :' . $model);
            $model->state_id = Withdrawal::STATE_CANCELLED;
            $model->save();
        }
    }

    public function closeReleaseSheetItems()
    {
        $query = $this->getReleaseSheetItems()->andWhere([
            'in',
            'state_id',
            [
                ReleaseSheetItem::STATE_DRAFT,
                ReleaseSheetItem::STATE_PENDING
            ]
        ]);
        self::log('ReleaseSheetItem count   :' . $query->count());
        foreach ($query->each() as $model) {
            self::log('closing ReleaseSheetItem :' . $model);
            $model->state_id = ReleaseSheetItem::STATE_CANCELLED;
            $model->save();
        }
    }

    public function closeTestRequests()
    {
        $query = $this->getTestRequests()->andWhere([
            'in',
            'state_id',
            [
                TestRequest::STATE_INPROGRESS,
                TestRequest::STATE_ASSIGNED,
                TestRequest::STATE_REJECTED
            ]
        ]);
        self::log('TestRequest count   :' . $query->count());
        foreach ($query->each() as $model) {
            self::log('closing :' . $model);
            $model->state_id = TestRequest::STATE_CLOSED;
            $model->save(false);
        }
    }

    public function cancelMeetings()
    {
        $query = $this->getMeetings()->andWhere([
            '!=',
            'state_id',
            Meeting::STATE_COMPLETED
        ]);
        self::log('Meeting count   :' . $query->count());
        foreach ($query->each() as $model) {
            self::log('closing Meeting :' . $model);
            $model->state_id = Meeting::STATE_CANCELLED;
            $model->save();
        }
    }

    public function updateStatus()
    {
        $query = $this->getPendingProjectStatuses();
        self::log('ProjectStatus count   :' . $query->count());
        foreach ($query->each() as $model) {
            self::log('updateStatus  :' . $model);
            $model->state_id = ProjectStatus::STATE_REJECTED;
            $model->save(false);
        }
    }

    public function holdProgressTasks()
    {
        $query = $this->getOpenTasks();
        self::log('Task count   :' . $query->count());
        foreach ($query->each() as $model) {
            self::log('hold Task  :' . $model);
            $model->state_id = Task::STATE_HOLD;
            $model->updateAttributes([
                'state_id'
            ]);
        }
    }

    public function unholdTasks()
    {
        $query = $this->getTasks()->andWhere([
            'in',
            'state_id',
            [
                Task::STATE_HOLD
            ]
        ]);
        self::log('Task count   :' . $query->count());
        foreach ($query->each() as $model) {
            self::log('unhold Task  :' . $model);
            $model->milestone->planned_end_date = date('Y-m-d H:i:s', strtotime("+7 day"));
            $model->milestone->save();

            $model->assign_to_id = $this->manager_id;
            $model->planned_start_date = date('Y-m-d H:i:s');
            $model->planned_end_date = date('Y-m-d H:i:s', strtotime("+1 day"));
            $model->state_id = Task::STATE_ASSIGNED;
            $model->save();
        }
    }

    public function getOpenTasks()
    {
        $query = $this->getTasks()->andWhere([
            'in',
            'state_id',
            [
                Task::STATE_NEW,
                Task::STATE_INPROGRESS,
                Task::STATE_ASSIGNED
            ]
        ]);

        return $query;
    }

    public function getOpenTasksCount()
    {
        $query = $this->getOpenTasks();

        return $query->count();
    }

    public function getProgress()
    {
        $total = $this->getMilestones()->count();

        $completed = $this->getMilestones()
            ->andWhere([
            'state_id' => Milestone::STATE_COMPLETED
        ])
            ->count();
        $progress = 0;
        if (! empty($total)) {
            $progress = ($completed / $total) * 100;
        }
        $this->progress_id = intval($progress);

        return (int) $this->progress_id;
    }

    public function getPerformance()
    {
        if ($this->_performance == null) {

            $per = 0;
            $paid_amount = $this->getPaidInvoices();

            $total_hr = $this->getTotalTime();

            $per = 100;
            if ($total_hr != 0) {

                $per = ($paid_amount / $total_hr) * 5;
            }
            $this->_performance = intval($per);
        }

        return (int) $this->_performance;
    }

    public function getLastRelease()
    {
        $query = $this->getReleaseSheetItems()->andwhere([
            'state_id' => ReleaseSheetItem::STATE_RELEASED
        ]);

        return $query->one();
    }

    public function getLastPaymentDate()
    {
        $query = $this->getInvoices()
            ->andwhere([
            'state_id' => Invoice::STATE_PAID
        ])
            ->orderBy('paid_on DESC');
        return $query->one();
    }

    public function getMilestonesTotal()
    {
        return $this->getMilestonesAmountWithStates([
            Milestone::STATE_NSY,
            Milestone::STATE_ONGOING,
            Milestone::STATE_COMPLETED,
            Milestone::STATE_INCOMPLETE
        ]);
    }

    public function getMilestonesAmountWithStates($states = [
        Milestone::STATE_COMPLETED
    ])
    {
        $query = $this->getMilestones();
        $query->andWhere([
            'in',
            'state_id',
            $states
        ]);
        return Milestone::getTotalAmount($query);
    }

    public function getPendingMilestones()
    {
        return $this->getMilestonesAmountWithStates([
            Milestone::STATE_NSY,
            Milestone::STATE_ONGOING
        ]);
    }

    public function getPaidInvoiceAmmountWithDates($days = null)
    {
        $query = $this->getInvoices();
        $query->andWhere([
            'in',
            'state_id',
            [
                Invoice::STATE_PAID
            ]
        ]);
        if ($days !== null) {
            $startDate = date('Y-m-d', strtotime('-' . $days . ' days'));
            $query->where([
                '>',
                'paid_on',
                $startDate
            ]);
        }

        return Invoice::getTotalAmount($query);
    }

    public function getPendingTaskHours()
    {
        $query = Task::find()->where([
            'project_id' => $this->id
        ])->andWhere([
            'in',
            'state_id',
            [
                Task::STATE_NEW,
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS
            ]
        ]);

        $sec = $query->sum('estimated_time');
        $hours = $sec / 3600;
        return round($hours);
    }

    public function getPaidInvoiceAmmountWithStates($states = [
        Invoice::STATE_PAID
    ])
    {
        $query = $this->getInvoices();
        $query->andWhere([
            'in',
            'state_id',
            $states
        ]);

        return Invoice::getTotalAmount($query);
    }

    public function getPaidInvoices()
    {
        $states = [
            Invoice::STATE_PAID
        ];
        return $this->getPaidInvoiceAmmountWithStates($states);
    }

    public function getInvoicesTotal()
    {
        $states = [
            Invoice::STATE_PAID,
            Invoice::STATE_SUBMITTED
        ];
        return $this->getPaidInvoiceAmmountWithStates($states);
    }

    public function getPendingInvoices()
    {
        $states = [
            Invoice::STATE_SUBMITTED
        ];
        return $this->getPaidInvoiceAmmountWithStates($states);
    }

    public function getPendingTasks($type = null)
    {
        $query = Task::find()->where([
            'project_id' => $this->id
        ]);

        if ($type !== null) {
            $query->andWhere([
                'type_id' => $type
            ]);
        }

        return $query->andWhere([
            'in',
            'state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS,
                Task::STATE_NEW
            ]
        ])->count();
    }

    public static function monthlyReport($state = null, $dateAttribute = 'created_on', $company_id = null, $years = 0)
    {
        $date = new \DateTime(date('Y-m'));

        $years += 1;
        $date->modify('-' . $years . 'years');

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

    public static function monthlyInprogress($company_id = null, $years = 0)
    {
        $date = new \DateTime(date('Y-m'));

        $years += 1;
        $date->modify('-' . $years . 'years');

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
                    self::STATE_MAINTANCE,
                    self::STATE_DEV,
                    self::STATE_PLAN
                ]
            ]);

            $count[$month] = (int) $query->count();
        }

        return $count;
    }

    public function teamMail($sub, $model = null, $view = null)
    {
        foreach ($this->getTeamListQuery()->each() as $user) {
            $content = TEmailTemplateHelper::renderFile($view, [
                'model' => $this,
                'user' => $user
            ]);
            EmailQueue::add([
                'to' => $user->email,
                'subject' => $sub,
                'html' => $content
            ]);
        }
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

    public static function getManagerOptions()
    {
        $query = User::getUsersByRank(9000);
        $users = $query->cache()->all();

        return self::listData($users);
    }

    public function sendMailToTeam($sub, $content, $model = null, $view = null)
    {
        if ($view) {
            $content = TEmailTemplateHelper::renderFile($view, [
                'model' => $this
            ]);
        }
        foreach ($this->getTeamListQuery()->each() as $user) {
            EmailQueue::add([
                'to' => $user->email,
                'subject' => $sub,
                'html' => $content
            ], true);
        }
        $this->getProgress();
        $this->updateAttributes([
            'progress_id'
        ]);
    }

    protected function processFeed($insert, $changedAttributes)
    {
        if ($insert)
            $msg = 'Create new ' . $this->label();
        else {
            $msg = 'Modified ' . $this->label();

            foreach ($changedAttributes as $key => $change) {
                if (! empty($change)) {
                    if ($key == 'state_id') {
                        $change = $this->getState();
                    }
                    if ($key == 'type_id') {
                        $change = $this->type;
                    }
                    $list = self::attributeLabels();
                    $msg .= " " . $list[$key] . " : $change ,";
                }
            }
        }

        if ($this->hasAttribute('id')) {
            $this->updateFeeds($msg);
        }
    }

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

    public function getTotalTime($days = null)
    {
        $query = $this->getProjectStatuses($days);
        $sec = $query->sum('work_time');
        $hours = $sec / 3600;
        return round($hours);
    }

    public function getUserTotalTime($user)
    {
        $query = $this->getProjectStatuses()->andWhere([
            'created_by_id' => $user
        ]);
        $sec = $query->sum('work_time');
        $hours = $sec / 3600;
        return round($hours);
    }

    public function getTotalUnbilledHours($lastPaid = null)
    {
        if ($lastPaid == null) {

            $invoice = $this->getLastPaymentDate();
            $lastPaid = $invoice ? $invoice->paid_on : $this->actual_start_date;
        }

        $query = $this->getProjectStatusesSince($lastPaid);
        $sec = $query->sum('work_time');
        $hours = $sec / 3600;
        return round($hours);
    }

    public function getTotalProjectTime()
    {
        $query = $this->getTasks();
        $sec = $query->sum('actual_time');
        $hours = $sec / 3600;
        return round($hours);
    }

    public function getTotalEstimatedTime()
    {
        $query = $this->getActiveMilestones();
        $hours = $query->sum('estimated_time');
        return round($hours);
    }

    public function getBugsTotalTime()
    {
        $query = $this->getTasks()->andWhere([
            'type_id' => Task::TYPE_ISSUE
        ]);
        $sec = $query->sum('actual_time');
        $hours = $sec / 3600;
        return round($hours);
    }

    public function getTraineeTotalTime($days = null)
    {
        $query = ProjectStatus::find();
        $query->joinWith('createdBy as user');
        $query->where([
            'project_id' => $this->id
        ]);
        $query->andwhere([
            'user.role_id' => 6
        ]);

        if ($days != null) {
            $query->andWhere([
                '>',
                'date',
                date('Y-m-d', strtotime('-' . $days . ' days'))
            ]);
        }
        $sec = $query->sum('work_time');
        $hours = $sec / 3600;
        return round($hours);
    }

    public function getLastReleases($data = false)
    {
        $dataProvider = new ActiveDataProvider([
            'query' => $this->getReleaseSheetItems(),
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
                $message = TEmailTemplateHelper::renderFile('@app/modules/pms/template/projectRemoveTeam.php', [
                    'model' => $this
                ]);

                EmailQueue::add([
                    'to' => $to,
                    'subject' => $subject,
                    'html' => $message
                ], true);
            }
            return true;
        }
        return false;
    }

    public function getSkills()
    {
        $list = [];

        foreach ($this->skillProjects as $skill) {

            $list[$skill->id] = $skill->skill->title;
        }
        return implode(',', $list);
    }

    public function getPendingProjectStatuses()
    {
        return $this->getProjectStatuses()->andWhere([
            'in',
            'state_id',
            [
                ProjectStatus::STATE_REJECTED,
                ProjectStatus::STATE_SUBMITTED
            ]
        ]);
    }

    public function deleteZeroHoursMembers()
    {
        $count = 0;

        $teamQuery = $this->getTeams();

        $time15Days = strtotime('-15 days');

        foreach ($teamQuery->each() as $team) {

            self::log('Checking User ' . $team->user);

            if ($team->user->isActive() && $team->user->hasRank(5000)) {
                continue;
            }

            $projectTaskTime = $this->getOpenTasks()
                ->andWhere([
                'assign_to_id' => $team->user_id
            ])
                ->sum('estimated_time');

            if ($team->user->isActive() && $projectTaskTime > 0) {
                self::log('Pending Work ' . $projectTaskTime);
                continue;
            }

            $status = $team->getLastWorkDay();

            if ($status != 'never') {

                self::log('Last Worked on ' . $status);

                if (strtotime($status) > $time15Days) {
                    continue;
                }
            }

            /*
             * $teamDuplicacy = Team::find()->where([
             * 'project_id' => $this->id,
             * 'user_id' => $team->user_id
             * ])->count();
             *
             * self::log($teamDuplicacy . " teamDuplicacy");
             * if ($team->user->isActive() && $teamDuplicacy <= 1) {
             * continue;
             * }
             */
            self::log($team->user . " user will be deleted");
            $count ++;
            $team->delete();
        }

        return $count;
    }

    public static function getMy($user_id = null)
    {
        $projects = self::find()->alias('t')->where([
            'in',
            'state_id',
            [
                self::STATE_MAINTANCE,
                self::STATE_PLAN,
                self::STATE_DEV
            ]
        ]);
        $projects->andWhere([
            'in',
            't.id',
            Team::myProjects($user_id)
        ]);

        return $projects;
    }

    public static function getMyProvider()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => self::getMy()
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

    public function getProgressContext()
    {
        $per = $this->progress;
        if ($per >= 80) {
            $context = 'progress-bar-success';
        } elseif ($per >= 40 && $per < 80) {
            $context = 'progress-bar-warning';
        } else {
            $context = 'progress-bar-danger';
        }
        return $context;
    }

    public function getContext()
    {
        $per = $this->getPerformance();
        if ($per >= 80) {
            $context = 'progress-bar-success';
        } elseif ($per >= 50 && $per < 80) {
            $context = 'progress-bar-warning';
        } else {
            $context = 'progress-bar-danger';
        }
        return $context;
    }

    public static function getActiveQuery()
    {
        $query = self::find()->alias('t')->where([
            'in',
            'state_id',
            [
                self::STATE_MAINTANCE,
                self::STATE_PLAN,
                self::STATE_DEV
            ]
        ]);

        return $query;
    }

    public function isActive()
    {
        return in_array($this->state_id, [
            self::STATE_PLAN,
            self::STATE_DEV,
            self::STATE_MAINTANCE
        ]);
    }

    public function isNotClosed()
    {
        return in_array($this->state_id, [
            self::STATE_PLAN,
            self::STATE_DEV,
            self::STATE_MAINTANCE,
            self::STATE_HOLD
        ]);
    }

    public function getEstimatedHours()
    {
        $query = $this->getTasks();
        $time = $query->sum('estimated_time');

        if ($time > 0) {
            return round($time / 3600);
        }

        return 0;
    }

    public function deleteOldFiles($delete = true)
    {
        $totalSize = 0;

        $query = Issue::find()->alias('i')
            ->joinWith('createdBy as cb')
            ->joinWith('testRequest as tr');

        $query->where([
            'tr.project_id' => $this->id
        ]);

        $totalSize += Issue::deleteRelatedFiles($query, $delete);

        $totalSize += TestRequest::deleteRelatedFiles([
            'project_id' => $this->id
        ], $delete);

        // TODO
        // timers
        // Git merge requests
        Event::deleteRelatedAll([
            'project_id' => $this->id
        ]);
        Merge::deleteRelatedAll([
            'git_project_id' => $this->id
        ]);

        self::log($this . ':Total Size: ' . Yii::$app->formatter->asSize($totalSize));

        return $totalSize;
    }

    public function updateClientFeedback($content)
    {
        $model = ClientFeedback::find()->where([
            'DATE(created_on)' => date('Y-m-d'),
            'state_id' => ClientFeedback::STATE_INACTIVE
        ])->one();
        if ($model == null) {
            $model = new ClientFeedback();
            $model->loadDefaultValues();
            $model->project_id = $this->id;
            $model->content = '';
            $model->state_id = ClientFeedback::STATE_INACTIVE;
            $model->type_id = 0;
            $model->created_by_id = User::getCurrentUser();
        }
        $model->content .= $content . "\n<br/>";
        return $model->save();
    }

    public function getRecentFeeds($page = 20)
    {
        $query = Feed::find()->cache();

        if (! User::hasRankGreaterThan(9000)) {

            $query->where([
                'created_by_id' => \Yii::$app->user->id
            ])->andWhere([
                'not in',
                'model_type',
                [
                    Milestone::class,
                    Invoice::class
                ]
            ]);
        }

        $query->andWhere([
            'project_id' => $this->id
        ]);
        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $page
            ],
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
    public function getTimers()
    {
        $timersQuery = Timer::find()->alias('t');
        $timersQuery->joinWith('task as ta');
        $timersQuery->andWhere([
            'ta.project_id' => $this->id
        ]);
        return $timersQuery;
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWorkingUsers()
    {
        return $this->getTimers()->andWhere([
            't.state_id' => Timer::STATE_START
        ]);
    }

    public function getWorkingUsersCount()
    {
        return $this->getWorkingUsers()->count();
    }

    public function getCallHistory()
    {
        return $this->hasMany(Log::class, [
            'to_mobile' => 'phone'
        ])->via('client');
    }

    public function getMessages()
    {
        return $this->hasMany(Message::class, [
            'to_mobile' => 'phone'
        ])->via('client');
    }

    public function showAmount()
    {
        $hideCost = \Yii::$app->session->get('hide-cost', 0);
        if (User::hasRankGreaterThan(9000) && ! $hideCost) {

            return $this->track_budget;
        }
        return false;
    }

    public function autoSubmitProjectStatus()
    {
        self::log($this . ' :project   working  users: ' . $this->getWorkingUsers()->count());
        foreach ($this->getWorkingUsers()->each() as $timer) {
            self::log($this . ' :project   working  user timer: ' . $timer);
            $timer->stopTimer();
            $today_status = ProjectStatus::find()->where([
                'date' => date('Y-m-d', strtotime('-8 hours')),
                'project_id' => $this->id,
                'created_by_id' => $timer->created_by_id
            ])->one();

            if ($today_status == null) {

                $model = new ProjectStatus();
                $model->loadDefaultValues();
                $model->state_id = ProjectStatus::STATE_SUBMITTED;
                $model->date = date('Y-m-d', strtotime('-8 hours'));
                $model->created_by_id = $timer->created_by_id;
                $model->project_id = $this->id;
                $model->type_id = $this->type_id;
                $work_time = $model->todayProjectWorkTime();
                $work_time += $model->todayRequestWorkTime();
                $model->work_time = $work_time;
                $model->release_info = '';
                $model->save();
            }
        }
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChannel()
    {
        return $this->hasOne(Channel::class, [
            'project_id' => 'id'
        ]);
    }
}
