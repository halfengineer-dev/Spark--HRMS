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

namespace app\models;

use app\components\helpers\TArrayHelper;
use app\components\helpers\TEmailTemplateHelper;
use app\components\helpers\TStringHelper;
use app\models\File as UserFiles;
use app\modules\asset\models\Log;
use app\modules\attendance\models\AccessCard;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\LeaveRequest as AttendanceLeaveRequest;
use app\modules\attendance\models\Record;
use app\modules\attendance\models\Record as AttendanceRecord;
use app\modules\comment\models\Comment;
use app\modules\employee\models\Package;
use app\modules\employee\models\Profile;
use app\modules\employee\models\Relieve;
use app\modules\employee\models\Skill;
use app\modules\employee\models\Vehicle;
use app\modules\employee\models\WorkHistory;
use app\modules\gitlab\models\Commit as GitCommit;
use app\modules\gitlab\models\Merge as GitMerge;
use app\modules\gitlab\models\Node;
use app\modules\helpdesk\models\Ticket;
use app\modules\helpdesk\models\Ticket as HelpdeskTicket;
use app\modules\employee\models\Benefit;
use app\modules\employee\models\Claim;
use app\modules\ldap\components\LdapUserTrait;
use app\modules\pms\models\Agreement as PmsAgreement;
use app\modules\pms\models\Client as PmsClient;
use app\modules\pms\models\ClientFeedback as PmsClientFeedback;
use app\modules\pms\models\ClientStatus as PmsClientStatus;
use app\modules\pms\models\Invoice as PmsInvoice;
use app\modules\pms\models\Milestone as PmsMilestone;
use app\modules\pms\models\Platform as PmsPlatform;
use app\modules\pms\models\Project;
use app\modules\pms\models\ProjectPlatform as PmsProjectPlatform;
use app\modules\pms\models\ProjectStatus;
use app\modules\pms\models\ProjectStatus as PmsProjectStatus;
use app\modules\pms\models\ProjectType as PmsProjectType;
use app\modules\pms\models\ReleaseSheetItem;
use app\modules\pms\models\ReleaseSheetItem as PmsReleaseSheetItem;
use app\modules\pms\models\Task as PmsTask;
use app\modules\pms\models\TaskType as PmsTaskType;
use app\modules\pms\models\Team as PmsTeam;
use app\modules\pms\models\Timer as PmsTimer;
use app\modules\qa\models\Request as QaRequest;
use app\modules\qa\models\Timer as QaTimer;
use app\modules\review\models\Feedback;
use app\modules\review\models\Feedback as ReviewFeedback;
use app\modules\review\models\Goal as ReviewGoal;
use app\modules\review\models\My as ReviewMy;
use app\modules\target\models\Goal as TargetGoal;
use app\modules\wiki\models\Document as WikiDocument;
use app\modules\training\models\Attendee as TrainingAttendee;
use Yii;
use yii\caching\TagDependency;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\helpers\VarDumper;
use yii\httpclient\Client;
use yii\web\NotFoundHttpException;

/**
 * This is the model class for table "tbl_user".
 *
 * @property integer $id
 * @property string $full_name
 * @property string $email
 * @property string $password
 * @property string $date_of_birth
 * @property integer $gender
 * @property string $about_me
 * @property string $contact_no
 * @property string $address
 * @property string $latitude
 * @property string $longitude
 * @property string $city
 * @property string $country
 * @property string $zipcode
 * @property string $language
 * @property string $profile_file
 * @property integer $tos
 * @property integer $role_id
 * @property integer $state_id
 * @property integer $type_id
 * @property string $last_visit_time
 * @property string $last_action_time
 * @property string $last_password_change
 * @property integer $login_error_count
 * @property string $activation_key
 * @property string $timezone
 * @property string $created_on
 * @property string $updated_on
 * @property integer $created_by_id === Related data ===
 * @property EmailAccount[] $emailAccounts
 * @property EmailAccountRule[] $emailAccountRules
 * @property LoginHistory[] $loginHistories
 * @property Page[] $pages
 * @property Rule[] $rules
 * @property Template[] $templates
 * @property HelpdeskTicket[] $helpdeskTickets
 * @property UserStatus[] $userStatuses
 * @property PmsProjectStatus[] $pmsProjectStatuses
 * @property PmsTask[] $pmsTasks
 * @property PmsProject[] $pmsProjects
 * @property PmsClientFeedback[] $pmsClientFeedbacks
 * @property AttendanceRecord[] $attendanceRecords
 * @property AttendanceLeaveRequest[] $attendanceLeaveRequests
 * @property WikiDocument[] $wikiDocuments
 * @property TrainigSession[] $trainigSessions
 */
class User extends \app\components\TActiveRecord implements \yii\web\IdentityInterface
{
    use LdapUserTrait;

    public $search;

    public $task_time;

    public $work_time;

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_BANNED = 2;

    const STATE_DELETED = 3;

    const MALE = 0;

    const FEMALE = 1;

    const ROLE_ADMIN = 1;

    const ROLE_MANAGER = 2;

    const TYPE_ON = 0;

    const TYPE_OFF = 1;

    public $confirm_password;

    public $newPassword;

    public static function getGenderOptions($id = null)
    {
        $list = array(
            self::MALE => "Male",
            self::FEMALE => "Female"
        );
        if ($id === null)
            return $list;
        return isset($list[$id]) ? $list[$id] : 'Not Defined';
    }

    public function __toString()
    {
        $name = $this->full_name . ' [' . $this->department . ']';
        if (! $this->isActive()) {
            $name .= ' [' . $this->getState() . ']';
        }
        return (string) $name;
    }

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "Inactive",
            self::STATE_ACTIVE => "Active",
            self::STATE_BANNED => "Banned",
            self::STATE_DELETED => "Deleted"
        ];
    }
    public static function getStateActionList()
    {
        return [
            self::STATE_INACTIVE => "Set Inactive",
            self::STATE_ACTIVE => "Set Active",
            self::STATE_BANNED => "Ban",
            self::STATE_DELETED => "Delete"
        ];
    }
    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public function getActionOptions()
    {
        $states = self::getStateActionList();
        $allowed_states = [];
        foreach (self::getStateWorkflow()[$this->state_id] as $id) {
            $allowed_states[$id] = $states[$id];
        }
        return $allowed_states;
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_INACTIVE => [
                self::STATE_ACTIVE,
                self::STATE_BANNED,
                self::STATE_DELETED
            ],
            self::STATE_ACTIVE => [
                self::STATE_INACTIVE,
                self::STATE_BANNED,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE
            ],
            self::STATE_BANNED => [
                self::STATE_ACTIVE,
                self::STATE_INACTIVE,
                self::STATE_DELETED
            ]
        ];
    }

    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_BANNED => "secondary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger",
            self::STATE_INACTIVE => "primary"
        ];
    }

    public function getStateBadge($onlyClass = false)
    {
        $list = self::getStateBadgeClassList();
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getRoleOptions()
    {
        return self::listData(UserRole::findActive()->OrderBy('rank_id DESC')->all());
    }

    public function getRole()
    {
        return $this->hasOne(UserRole::class, [
            'id' => 'role_id'
        ])->cache();
    }

    public static function getDepartmentOptions()
    {
        return self::listData(Department::findActive()->orderBy('id DESC')
            ->cache()
            ->all());
    }

    public function getDepartment()
    {
        return $this->hasOne(Department::class, [
            'id' => 'type_id'
        ])->cache();
    }

    public function getLogs()
    {
        $query = Log::find()->where([
            'user_id' => $this->id
        ])->andWhere([
            'in',
            'state_id',
            [
                Log::STATE_ACTIVE
            ]
        ]);
        return $query;
    }

    /**
     * Returns the total experience of users
     *
     * @return string
     */
    public function getCurrentExperience()
    {
        if (! isset($this->profile)) {
            return null;
        }
        $releive = $this->profile->getRelieves()
            ->andWhere([
                'state_id' => Relieve::STATE_EXIT
            ])
            ->orderBy('id desc')
            ->one();
        if ($releive && ! empty($releive->last_working_date)) {
            $current = date_diff(date_create($this->profile->joining_date), date_create($releive->last_working_date));

            return $current->y . " Years " . $current->m . ' months';
        }
        $current = date_diff(date_create($this->profile->joining_date), date_create(date('Y-m-d')));

        return $current->y . " Years " . $current->m . ' months';
    }

    /**
     * Returns the total experience of users
     *
     * @return string
     */
    public function getExperience()
    {
        if (! isset($this->profile)) {
            return null;
        }
        $months = 0;
        $months = WorkHistory::getTotalExperience($this->id);
        $releive = $this->profile->getRelieves()
            ->andWhere([
                'state_id' => Relieve::STATE_EXIT
            ])
            ->orderBy('id desc')
            ->one();
        if ($releive && ! empty($releive->last_working_date)) {
            $current = date_diff(date_create($this->profile->joining_date), date_create($releive->last_working_date));
            $months += $current->m + ($current->y * 12);
            if (floor($months / 12) == 0) {
                return $months % 12 . ' months';
            } else {
                return floor($months / 12) . " Years " . $months % 12 . ' months';
            }
        }
        $current = date_diff(date_create($this->profile->joining_date), date_create(date('Y-m-d')));
        $months += $current->m + ($current->y * 12);
        if (floor($months / 12) == 0) {
            return $months % 12 . ' months';
        } else {
            return floor($months / 12) . " Years " . $months % 12 . ' months';
        }
    }

    public static function getActiveUsers()
    {
        return self::listData(User::findActive()->orderBy('full_name ASC')
            ->cache()
            ->all());
    }

    public static function getUsers($role_id = 1)
    {
        if ($role_id > 0) {

            return ArrayHelper::Map(User::find()->joinWith('role as r')
                ->andWhere([
                    '>=',
                    'r.rank_id',
                    $role_id
                ])
                ->orderBy('full_name ASC')
                ->all(), 'id', 'full_name');
        }
        return [];
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (! isset($this->created_on))
                $this->created_on = date('Y-m-d H:i:s');
            if (! isset($this->updated_on))
                $this->updated_on = date('Y-m-d H:i:s');
            if (! isset($this->created_by_id))
                $this->created_by_id = User::getCurrentUser();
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
        return '{{%user}}';
    }

    /**
     *
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'full_name' => Yii::t('app', 'Full Name'),
            'email' => Yii::t('app', 'Email'),
            'password' => Yii::t('app', 'Password'),
            'date_of_birth' => Yii::t('app', 'Date Of Birth'),
            'gender' => Yii::t('app', 'Gender'),
            'about_me' => Yii::t('app', 'About Me'),
            'contact_no' => Yii::t('app', 'Contact No'),
            'address' => Yii::t('app', 'Address'),
            'latitude' => Yii::t('app', 'Latitude'),
            'longitude' => Yii::t('app', 'Longitude'),
            'city' => Yii::t('app', 'City'),
            'country' => Yii::t('app', 'Country'),
            'zipcode' => Yii::t('app', 'Zipcode'),
            'language' => Yii::t('app', 'Language'),
            'profile_file' => Yii::t('app', 'Profile File'),
            'tos' => Yii::t('app', 'Tos'),
            'role_id' => Yii::t('app', 'Role'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'last_visit_time' => Yii::t('app', 'Last Visit Time'),
            'last_action_time' => Yii::t('app', 'Last Action Time'),
            'last_password_change' => Yii::t('app', 'Last Password Change'),
            'login_error_count' => Yii::t('app', 'Login Error Count'),
            'activation_key' => Yii::t('app', 'Activation Key'),
            'timezone' => Yii::t('app', 'Timezone'),
            'created_on' => Yii::t('app', 'Created On'),
            'updated_on' => Yii::t('app', 'Updated On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLoginHistories()
    {
        return $this->hasMany(LoginHistory::class, [
            'user_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPages()
    {
        return $this->hasMany(Page::class, [
            'created_by_id' => 'id'
        ]);
    }

    public function getProjects()
    {
        return $this->hasMany(Project::class, [
            'created_by_id' => 'id'
        ])->cache(100);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTasks()
    {
        return $this->hasMany(PmsTask::class, [
            'assign_to_id' => 'id'
        ])->cache(100);
    }

    public function getBugs()
    {
        return $this->hasMany(PmsTask::class, [
            'responsible_user_id' => 'id'
        ])->cache(100);
    }

    public function getPendingTasks()
    {
        return $this->getTasks()
            ->onCondition([
                'in',
                'state_id',
                [
                    PmsTask::STATE_ASSIGNED,
                    PmsTask::STATE_INPROGRESS,
                    PmsTask::STATE_NEW
                ]
            ])
            ->orderBy([
                'id' => SORT_DESC
            ]);
    }

    public function getCompletedTasks()
    {
        return $this->getTasks()
            ->onCondition([
                'in',
                'state_id',
                [
                    PmsTask::STATE_UNDERREVIEW
                ]
            ])
            ->orderBy([
                'id' => SORT_DESC
            ]);
    }

    public function getRequests()
    {
        return $this->hasMany(QaRequest::class, [
            'assign_to_id' => 'id'
        ]);
    }

    public function getPendingRequests()
    {
        return $this->getRequests()
            ->andWhere([
                'in',
                'state_id',
                [
                    QaRequest::STATE_INPROGRESS,
                    QaRequest::STATE_HOLD,
                    QaRequest::STATE_ASSIGNED
                ]
            ])
            ->orderBy([
                'id' => SORT_DESC
            ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTicket()
    {
        return $this->hasMany(Ticket::class, [
            'assign_to_id' => 'id'
        ]);
    }

    public function getPendingTickets()
    {
        return $this->getTicket()->andWhere([
            'in',
            'state_id',
            [
                Ticket::STATE_ASSIGNED,
                Ticket::STATE_INPROGRESS,
                Ticket::STATE_NEW
            ]
        ]);
    }

    public function getPendingTicketHours()
    {
        $query = $this->getPendingTickets();
        $sec = $query->sum('estimated_time');
        $hours = $sec / 3600;
        return round($hours);
    }

    public function getCompletedTicketHours()
    {
        $query = $this->getTicket()->andWhere([
            'in',
            'state_id',
            [
                Ticket::STATE_UNDERREVIEW
            ]
        ]);
        $sec = $query->sum('estimated_time');
        $hours = $sec / 3600;
        return round($hours);
    }

    public function getProjectsManaged()
    {
        return $this->hasMany(Project::class, [
            'manager_id' => 'id'
        ])->andWhere([
            'not in',
            'state_id',
            [
                Project::STATE_CLOSED,
                Project::STATE_FAILED
            ]
        ]);
    }

    public function getProjectsManagedActive()
    {
        return $this->hasMany(Project::class, [
            'manager_id' => 'id'
        ])->andWhere([
            'in',
            'state_id',
            [
                Project::STATE_PLAN,
                Project::STATE_DEV,
                Project::STATE_MAINTANCE
            ]
        ]);
    }

    public function myReleases($dates = null)
    {
        if ($dates == null) {
            $dates = date('Y-m-d');
        }
        $dateStart = TArrayHelper::first($dates);
        $dateEnd = TArrayHelper::last($dates);

        return ReleaseSheetItem::find()->andWhere([
            'in',
            'project_id',
            $this->getProjectsManagedActive()
                ->select('id')
        ])
            ->andWhere([
                'between',
                'release_date',
                $dateStart,
                $dateEnd
            ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
        $relations['created_by_id'] = [
            'templates',
            'Template',
            'id'
        ];
        $relations['user_id'] = [
            'loginHistories',
            'LoginHistory',
            'id'
        ];
        $relations['created_by_id'] = [
            'projects',
            'Project',
            'id'
        ];
        $relations['assigned_to_id'] = [
            'tasks',
            'PmsTask',
            'id'
        ];
        $relations['AnnouncementPosts'] = [
            'announcementPosts',
            'AnnouncementPost',
            'id',
            'created_by_id'
        ];

        $relations['AttendanceAccessCards'] = [
            'attendanceAccessCards',
            'AttendanceAccessCard',
            'id',
            'user_id'
        ];

        $relations['AttendanceLeaveRequests'] = [
            'attendanceLeaveRequests',
            'AttendanceLeaveRequest',
            'id',
            'created_by_id'
        ];

        $relations['AttendanceRecords'] = [
            'attendanceRecords',
            'AttendanceRecord',
            'id',
            'user_id'
        ];

        $relations['BlogPosts'] = [
            'blogPosts',
            'BlogPost',
            'id',
            'created_by_id'
        ];

        $relations['EmailreaderEmailAccounts'] = [
            'emailreaderEmailAccounts',
            'EmailreaderEmailAccount',
            'id',
            'created_by_id'
        ];
        $relations['EmailreaderEmailAccountRules'] = [
            'emailreaderEmailAccountRules',
            'EmailreaderEmailAccountRule',
            'id',
            'created_by_id'
        ];
        $relations['EmailreaderEmailTemplates'] = [
            'emailreaderEmailTemplates',
            'EmailreaderEmailTemplate',
            'id',
            'created_by_id'
        ];
        $relations['EmailreaderRules'] = [
            'emailreaderRules',
            'EmailreaderRule',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeAddresses'] = [
            'employeeAddresses',
            'EmployeeAddress',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeAttributes'] = [
            'employeeAttributes',
            'EmployeeAttributes',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeAwards'] = [
            'employeeAwards',
            'EmployeeAward',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeAwardTypes'] = [
            'employeeAwardTypes',
            'EmployeeAwardType',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeBanks'] = [
            'employeeBanks',
            'EmployeeBank',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeDesignations'] = [
            'employeeDesignations',
            'EmployeeDesignation',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeDocuments'] = [
            'employeeDocuments',
            'EmployeeDocument',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeEducations'] = [
            'employeeEducations',
            'EmployeeEducation',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeFamilies'] = [
            'employeeFamilies',
            'EmployeeFamily',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeFitnesses'] = [
            'employeeFitnesses',
            'EmployeeFitness',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeHealthCards'] = [
            'employeeHealthCards',
            'EmployeeHealthCard',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeIdentities'] = [
            'employeeIdentities',
            'EmployeeIdentity',
            'id',
            'created_by_id'
        ];
        $relations['EmployeePackages'] = [
            'employeePackages',
            'EmployeePackage',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeProfiles'] = [
            'employeeProfiles',
            'EmployeeProfile',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeReferences'] = [
            'employeeReferences',
            'EmployeeReference',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeRelieves'] = [
            'employeeRelieves',
            'EmployeeRelieve',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeSkills'] = [
            'employeeSkills',
            'EmployeeSkill',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeTemplates'] = [
            'employeeTemplates',
            'EmployeeTemplate',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeWarnings'] = [
            'employeeWarnings',
            'EmployeeWarning',
            'id',
            'created_by_id'
        ];
        $relations['EmployeeWorkHistories'] = [
            'employeeWorkHistories',
            'EmployeeWorkHistory',
            'id',
            'created_by_id'
        ];

        $relations['FavoriteItems'] = [
            'favoriteItems',
            'FavoriteItem',
            'id',
            'created_by_id'
        ];
        $relations['FavoriteQuickLinks'] = [
            'favoriteQuickLinks',
            'FavoriteQuickLink',
            'id',
            'created_by_id'
        ];

        $relations['HelpdeskTickets'] = [
            'helpdeskTickets',
            'HelpdeskTicket',
            'id',
            'created_by_id'
        ];
        $relations['Notices'] = [
            'notices',
            'Notice',
            'id',
            'created_by_id'
        ];
        $relations['Pages'] = [
            'pages',
            'Page',
            'id',
            'created_by_id'
        ];
        $relations['PmsClients'] = [
            'pmsClients',
            'PmsClient',
            'id',
            'created_by_id'
        ];
        $relations['PmsClientStatuses'] = [
            'pmsClientStatuses',
            'PmsClientStatus',
            'id',
            'created_by_id'
        ];
        $relations['PmsInvoices'] = [
            'pmsInvoices',
            'PmsInvoice',
            'id',
            'created_by_id'
        ];
        $relations['PmsMilestones'] = [
            'pmsMilestones',
            'PmsMilestone',
            'id',
            'created_by_id'
        ];
        $relations['PmsPlatforms'] = [
            'pmsPlatforms',
            'PmsPlatform',
            'id',
            'created_by_id'
        ];
        $relations['PmsProjects'] = [
            'pmsProjects',
            'PmsProject',
            'id',
            'created_by_id'
        ];
        $relations['PmsProjectStatuses'] = [
            'pmsProjectStatuses',
            'PmsProjectStatus',
            'id',
            'created_by_id'
        ];
        $relations['PmsTasks'] = [
            'pmsTasks',
            'PmsTask',
            'id',
            'created_by_id'
        ];
        $relations['QaRequests'] = [
            'qaRequests',
            'QaRequest',
            'id',
            'created_by_id'
        ];
        $relations['ReviewFeedbacks'] = [
            'reviewFeedbacks',
            'ReviewFeedback',
            'id',
            'created_by_id'
        ];
        $relations['ReviewGoals'] = [
            'reviewGoals',
            'ReviewGoal',
            'id',
            'user_id'
        ];
        $relations['ReviewMonthlyFeedbacks'] = [
            'reviewMonthlyFeedbacks',
            'ReviewMonthlyFeedback',
            'id',
            'user_id'
        ];
        $relations['Tickets'] = [
            'tickets',
            'Ticket',
            'id',
            'created_by_id'
        ];
        $relations['UserStatuses'] = [
            'userStatuses',
            'UserStatus',
            'id',
            'created_by_id'
        ];
        $relations['WikiDocuments'] = [
            'wikiDocuments',
            'WikiDocument',
            'id',
            'created_by_id'
        ];
        $relations['WorkflowApprovals'] = [
            'workflowApprovals',
            'WorkflowApproval',
            'id',
            'user_id'
        ];
        return $relations;
    }

    public static function getHasOneRelations()
    {
        $relations = [];
        $relations['role_id'] = [
            'role',
            'UserRole',
            'id'
        ];
        $relations['type_id'] = [
            'department',
            'Department',
            'id'
        ];
        return $relations;
    }

    public function sendRegistrationMailtoAdmin()
    {
        $sub = 'New User Registerd Successfully';
        $admin = User::find()->where([
            'role_id' => User::ROLE_ADMIN
        ])->one();
        $from = $this->email;
        EmailQueue::sendEmailToAdmins([
            'from' => $from,
            'subject' => $sub,
            'view' => 'newUser',
            'viewArgs' => [
                'admin' => $admin,
                'user' => $this
            ]
        ], true);
    }

    public function beforeDelete()
    {
        $this->softDelete();

        if ($this->id == \Yii::$app->user->id)
            return false;

        if (self::find()->count() <= 1)
            return false;

        if (! parent::beforeDelete()) {
            return false;
        }

        if (Yii::$app->has('xsHelperUser')) {
            Yii::$app->xsHelperUser->deleteUser($this->id);
        }

        LoginHistory::deleteRelatedAll([
            'user_id' => $this->id
        ]);

        Comment::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);

        File::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);

        Feed::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);

        UserStatus::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);

        \app\modules\pms\Module::beforeDelete($this->id);

        \app\modules\announcement\Module::beforeDelete($this->id);
        \app\modules\favorite\Module::beforeDelete($this->id);
        \app\modules\helpdesk\Module::beforeDelete($this->id);
        \app\modules\poll\Module::beforeDelete($this->id);
        \app\modules\review\Module::beforeDelete($this->id);

        \app\modules\training\Module::beforeDelete($this->id);
        // \app\modules\company\Module::beforeDelete($this->id);

        \app\modules\attendance\Module::beforeDelete($this->id);
        \app\modules\wiki\Module::beforeDelete($this->id);
        \app\modules\comment\Module::beforeDelete($this->id);
        \app\modules\help\Module::beforeDelete($this->id);
        \app\modules\mailer\Module::beforeDelete($this->id);
        \app\modules\emailreader\Module::beforeDelete($this->id);
        \app\modules\employee\Module::beforeDelete($this->id);

        return true;
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $scenarios['register'] = [
            'full_name',
            'email',
            'confirm_password',
            'password'
        ];

        $scenarios['update'] = [
            'full_name',
            'email',
            'password',
            'role_id',
            'state_id',
            'type_id'
        ];

        $scenarios['add'] = [
            'full_name',
            'email',
            'password',
            'role_id',
            'state_id',
            'type_id'
        ];

        $scenarios['signup'] = [
            'full_name',
            'email',
            // 'city',
            // 'country',
            'password',
            'confirm_password'
        ];
        $scenarios['changepassword'] = [
            'password',
            'newPassword',
            'confirm_password'
        ];
        $scenarios['resetpassword'] = [
            'password'
        ];

        return $scenarios;
    }

    /**
     *
     * @inheritdoc
     */
    /**
     *
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'full_name',
                    'email',
                    // 'password',
                    'role_id',
                    'state_id',
                    'created_on'
                ],
                'required'
            ],
            [
                'email',
                'unique'
            ],
            [
                'email',
                'filter',
                'filter' => 'strtolower'
            ],
            [
                [
                    'password',
                    'newPassword',
                    'confirm_password'
                ],
                'required',
                'on' => 'changepassword'
            ],
            [
                'confirm_password',
                'compare',
                'compareAttribute' => 'newPassword',
                'message' => "Passwords don't match",
                'on' => [
                    'changepassword'
                ]
            ],
            [
                'newPassword',
                'app\components\validators\TPasswordValidator'
            ],
            [
                [
                    'full_name',
                    'email',
                    'password',
                    'confirm_password'
                ],
                'required',
                'on' => 'signup'
            ],
            [
                'confirm_password',
                'compare',
                'compareAttribute' => 'password',
                'message' => "Passwords don't match",
                'on' => [
                    'signup'
                ]
            ],
            [
                'password',
                'app\components\validators\TPasswordValidator'
            ],

            // [
            //     [
            //         'full_name'
            //     ],
            //     'app\components\validators\TNameValidator'
            // ],
            [
                'email',
                'email'
            ],
            [
                [
                    'full_name'
                ],
                'filter',
                'filter' => 'ucwords'
            ],
            [
                [
                    'search',
                    'date_of_birth',
                    'last_visit_time',
                    'last_action_time',
                    'last_password_change',
                    'created_on',
                    'updated_on'
                ],
                'safe'
            ],
            [
                [
                    'gender',
                    'tos',
                    'role_id',
                    'state_id',
                    'type_id',
                    'login_error_count',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'full_name',
                    'email',
                    'about_me',
                    'contact_no',
                    'city',
                    'country',
                    'zipcode',
                    'language',
                    'profile_file',
                    'timezone'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'full_name',
                    'email',
                    'about_me',
                    'contact_no',
                    'city',
                    'country',
                    'zipcode',
                    'language',
                    'profile_file',
                    'timezone',
                    // 'password',
                    'activation_key',
                    'address',
                    'latitude',
                    'longitude'
                ],
                'trim'
            ],
            [
                [
                    'password',
                    'activation_key'
                ],
                'string',
                'max' => 128
            ],
            [
                [
                    'address',
                    'latitude',
                    'longitude'
                ],
                'string',
                'max' => 512
            ]
        ];
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['full_name'] = $this->full_name;
        $json['email'] = $this->email;
        /*
         * $json['date_of_birth'] = $this->date_of_birth;
         * $json['gender'] = $this->gender;
         * $json['about_me'] = $this->about_me;
         * $json['contact_no'] = $this->contact_no;
         * $json['address'] = $this->address;
         * $json['latitude'] = $this->latitude;
         * $json['longitude'] = $this->longitude;
         * $json['city'] = $this->city;
         * $json['country'] = $this->country;
         * $json['zipcode'] = $this->zipcode;
         * $json['timezone'] = $this->timezone;
         * $json['language'] = $this->language;
         */
        $json['profile_file'] = (! empty($this->profile->profile_image)) ? $this->getUrl('image') : $this->profile_file;
        $json['tos'] = $this->tos;
        $json['role_id'] = $this->role_id;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['last_visit_time'] = $this->last_visit_time;
        $json['last_action_time'] = $this->last_action_time;
        $json['last_password_change'] = $this->last_password_change;
        $json['login_error_count'] = $this->login_error_count;

        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // EmailAccounts
            $list = $this->getEmailAccounts()->all();

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['EmailAccounts'] = $relationData;
            } else {
                $json['EmailAccounts'] = $list;
            }
            // EmailAccountRules
            $list = $this->getEmailAccountRules()->all();

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['EmailAccountRules'] = $relationData;
            } else {
                $json['EmailAccountRules'] = $list;
            }
            // LoginHistories
            $list = $this->getLoginHistories()->all();

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['LoginHistories'] = $relationData;
            } else {
                $json['LoginHistories'] = $list;
            }
            // Pages
            $list = $this->getPages()->all();

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['Pages'] = $relationData;
            } else {
                $json['Pages'] = $list;
            }
            // Rules
            $list = $this->getRules()->all();

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['Rules'] = $relationData;
            } else {
                $json['Rules'] = $list;
            }
            // Templates
            $list = $this->getTemplates()->all();

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['Templates'] = $relationData;
            } else {
                $json['Templates'] = $list;
            }
        }
        return $json;
    }

    /**
     *
     * @inheritdoc
     */
    public static function findIdentity($id)
    {
        return static::findOne([
            'id' => $id,
            'state_id' => self::STATE_ACTIVE
        ]);
    }

    /**
     *
     * @inheritdoc
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne([
            'activation_key' => $token,
            'state_id' => self::STATE_ACTIVE
        ]);
    }

    /**
     * Finds user by email
     *
     * @param string $email
     * @return static|null
     */
    public function getUsername()
    {
        return substr($this->email, 0, strpos($this->email, '@'));
    }

    /**
     * Finds user by email
     *
     * @param string $email
     * @return static|null
     */
    public static function findByEmail($email)
    {
        return static::findOne([
            'email' => $email,
            'state_id' => self::STATE_ACTIVE
        ]);
    }

    /**
     * Finds user by email
     *
     * @param string $email
     * @return static|null
     */
    public static function findByUsername($username)
    {
        if (empty($username)) {
            return null;
        }
        if (defined('ENABLE_LDAP')) {
            if (! strstr($username, '@')) {
                $username = $username . '@' . ENABLE_LDAP;
            }
        }
        return static::findByEmail($username);
    }

    /**
     * Finds user by password reset token
     *
     * @param string $token
     *            password reset token
     * @return static|null
     */
    public static function findByPasswordResetToken($token)
    {
        if (! static::isPasswordResetTokenValid($token)) {
            return null;
        }
        return static::findOne([
            'activation_key' => $token,
            'state_id' => self::STATE_ACTIVE
        ]);
    }

    /**
     * Finds out if password reset token is valid
     *
     * @param string $token
     *            password reset token
     * @return boolean
     */
    public function getResetUrl()
    {
        return Yii::$app->urlManager->createAbsoluteUrl([
            'user/resetpassword',
            'token' => $this->activation_key
        ]);
    }

    public function getVerified()
    {
        return Yii::$app->urlManager->createAbsoluteUrl([
            'user/login-user',
            'token' => $this->activation_key
        ]);
    }

    /**
     *
     * @param boolean $thumbnail
     * @return string
     */
    public function getImageUrl($thumbnail = false)
    {
        $params = [
            $this->getControllerID() . '/image'
        ];
        $params['id'] = $this->id;

        $params['file'] = $this->profile_file;
        if ($thumbnail)
            $params['thumbnail'] = is_numeric($thumbnail) ? $thumbnail : 150;

        return Yii::$app->getUrlManager()->createUrl($params);
    }

    /**
     * Sends mail to update user about password change
     */
    public function sendPasswordChangeMailtoUser()
    {
        $sub = 'Password Changed!!';
        $to = $this->email;
        $message = TEmailTemplateHelper::renderFile('@app/mail/password-changed.php', [
            'user' => $this
        ]);
        EmailQueue::add([
            'to' => $to,
            'from' => \Yii::$app->params['adminEmail'],
            'subject' => $sub,
            'html' => $message
        ], true);
    }

    public static function isPasswordResetTokenValid($token)
    {
        if (empty($token)) {
            return false;
        }
        $expire = Yii::$app->params['user.passwordResetTokenExpire'];
        $parts = explode('_', $token);
        $timestamp = (int) end($parts);
        return $timestamp + $expire >= time();
    }

    /**
     *
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     *
     * @inheritdoc
     */
    public function getAuthKey()
    {
        return $this->activation_key;
    }

    /**
     *
     * @inheritdoc
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password = $this->hashPassword($password);
    }

    public function hashPassword($password)
    {
        $password = Yii::$app->security->generatePasswordHash(yii::$app->name . $password);
        return $password;
    }

    /**
     * Validates password
     *
     * @param string $password
     *            password to validate
     * @return boolean if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword(yii::$app->name . $password, $this->password);
    }

    /**
     * convert normal password to hash password before saving it to database
     */

    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->activation_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Generates new password reset token
     */
    public function generatePasswordResetToken()
    {
        $this->activation_key = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->activation_key = null;
    }

    public function isUserTechnical()
    {
        return $this->department->type_id == Department::TYPE_TECHNICAL;
    }

    public static function isUser()
    {
        $user = Yii::$app->user->identity;
        if ($user == null)
            return false;

        return $user->isActive();
    }

    public static function isManager()
    {
        $user = Yii::$app->user->identity;
        if ($user == null)
            return false;
        return ($user->isActive() && $user->hasRank(5000));
    }

    public function isSelf()
    {
        if (Yii::$app->user->isGuest) {
            return false;
        }
        if ($this->id == Yii::$app->user->identity->id)
            return true;

        return false;
    }

    public static function isAdmin()
    {
        if (\Yii::$app instanceof \yii\console\Application)
            return true;
        $user = Yii::$app->user->identity;
        if ($user == null)
            return false;

        return ($user->isActive() && $user->hasRank(100000));
    }

    public static function isGuest()
    {
        if (Yii::$app->user->isGuest) {
            return true;
        }
        return false;
    }

    public function sendProfileImage()
    {
        $user = Yii::$app->user->identity;
        $image_path = UPLOAD_PATH . $user->profile_file;

        if (! isset($user->profile_file) || ! file_exists($image_path))
            throw new NotFoundHttpException(Yii::t('app', "File not found"));

        return Yii::$app->response->sendFile($image_path, $user->profile_file);
    }

    public function isActive()
    {
        return ($this->state_id == User::STATE_ACTIVE);
    }

    public function getSkills()
    {
        return $this->hasMany(Skill::class, [
            'employee_id' => 'id'
        ]);
    }

    public function getUserSkills()
    {
        $data = [];
        $skill = $this->skills;
        if (! empty($skill)) {
            foreach ($skill as $value) {
                $data[] = $value->skill;
            }
        }
        return implode(', ', $data);
    }

    public function getMyFeeds()
    {
        return $this->hasMany(Feed::class, [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssignedDevices()
    {
        return $this->hasMany(Log::class, [
            'user_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveDevices()
    {
        return $this->getAssignedDevices()->andWhere([
            'state_id' => Log::STATE_ACTIVE
        ]);
    }

    public function sendRegistrationMailtoUser()
    {
        $email = $this->email;
        $sub = "Welcome! Your new account is ready " . \Yii::$app->name;
        $message = TEmailTemplateHelper::renderFile('@app/mail/sendPassword.php', [
            'user' => $this
        ]);
        EmailQueue::add([
            'to' => $email,
            'from' => \Yii::$app->params['adminEmail'],
            'subject' => $sub,
            'html' => $message
        ], true);
    }

    public function getLoginUrl()
    {
        return Yii::$app->urlManager->createAbsoluteUrl([
            'user/login'
        ]);
    }

    public static function getEmails($states, $types)
    {
        $query = self::find()->cache();

        if (! empty($states)) {
            $query->where([
                'in',
                'state_id',
                $states
            ]);
        }
        if (! empty($types)) {
            $query->andWhere([
                'in',
                'role_id',
                $types
            ]);
        }
    }

    public static function checkExt($file) {}

    public static function getTypeOptions()
    {
        return ArrayHelper::Map(Department::findActive()->all(), 'id', 'title');
    }

    public function getType()
    {
        return $this->department;
    }

    public static function getChartData()
    {
        $departmentArray = [];
        $departmentModel = ArrayHelper::Map(Department::findActive()->all(), 'id', 'title');

        // get unique array

        $departmentModel = array_unique($departmentModel);

        if (! empty($departmentModel)) {
            foreach ($departmentModel as $key => $department) {
                $userCount = User::find()->where([
                    'type_id' => $key
                ])->count();

                $departmentArray[$department] = [
                    'name' => $department,
                    // 'color' => '#0096ff',
                    'y' => (int) $userCount
                    // 'selected' => true
                ];
            }
        }

        // for change keys
        sort($departmentArray);

        return $departmentArray;
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i++) {
            $model = new self();

            $model->full_name = $faker->name;
            $model->email = $faker->email;
            $model->date_of_birth = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->gender = 0;
            $model->about_me = $faker->text(10);
            $model->contact_no = $faker->text(10);
            $model->address = $faker->text(10);
            $model->latitude = $faker->text(10);
            $model->longitude = $faker->text(10);
            $model->city = $faker->text(10);
            $model->country = $faker->text(10);
            $model->zipcode = $faker->text(10);
            $model->language = $faker->text(10);
            $model->profile_file = $faker->text(10);
            $model->tos = 0;
            $model->role_id = 1;
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
            $model->last_visit_time = $faker->dateTime($max = 'now', $timezone = null);
            $model->last_action_time = $faker->dateTime($max = 'now', $timezone = null);
            $model->last_password_change = $faker->dateTime($max = 'now', $timezone = null);
            $model->login_error_count = 0;
            // $model->timezone = $faker->text(10);
            $model->save();
        }
    }

    public static function addData($data)
    {
        $faker = \Faker\Factory::create();
        if (self::find()->count() != 0)
            return;
        foreach ($data as $item) {
            $model = new self();

            $model->full_name = isset($item['full_name']) ? $item['full_name'] : $faker->name;

            $model->email = isset($item['email']) ? $item['email'] : $faker->email;

            $model->date_of_birth = isset($item['date_of_birth']) ? $item['date_of_birth'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->gender = isset($item['gender']) ? $item['gender'] : 0;
            $model->password = isset($item['password']) ? $item['password'] : 'admin';

            $model->about_me = isset($item['about_me']) ? $item['about_me'] : $faker->text(10);

            $model->contact_no = isset($item['contact_no']) ? $item['contact_no'] : $faker->text(10);

            $model->address = isset($item['address']) ? $item['address'] : $faker->text(10);

            $model->latitude = isset($item['latitude']) ? $item['latitude'] : $faker->text(10);

            $model->longitude = isset($item['longitude']) ? $item['longitude'] : $faker->text(10);

            $model->city = isset($item['city']) ? $item['city'] : $faker->text(10);

            $model->country = isset($item['country']) ? $item['country'] : $faker->text(10);

            $model->zipcode = isset($item['zipcode']) ? $item['zipcode'] : $faker->text(10);

            $model->language = isset($item['language']) ? $item['language'] : $faker->text(10);

            $model->profile_file = isset($item['profile_file']) ? $item['profile_file'] : $faker->text(10);

            $model->tos = isset($item['tos']) ? $item['tos'] : 1;

            $model->role_id = isset($item['role_id']) ? $item['role_id'] : 1;
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;

            $model->last_visit_time = isset($item['last_visit_time']) ? $item['last_visit_time'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->last_action_time = isset($item['last_action_time']) ? $item['last_action_time'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->last_password_change = isset($item['last_password_change']) ? $item['last_password_change'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->login_error_count = isset($item['login_error_count']) ? $item['login_error_count'] : $faker->numberBetween();

            // $model->timezone = isset($item['timezone']) ? $item['timezone'] : $faker->text(10);

            $model->setPassword($model->password);

            $model->save();
        }
    }

    public function getProfile()
    {
        return $this->hasOne(Profile::class, [
            'id' => 'id'
        ]);
    }

    public function getEmployeePackages()
    {
        return $this->hasOne(Package::class, [
            'employee_id' => 'id'
        ]);
    }

    public function getEmployee()
    {
        return $this->hasOne(Profile::class, [
            'id' => 'id'
        ]);
    }

    public function getAccessCards()
    {
        return $this->hasOne(AccessCard::class, [
            'user_id' => 'id'
        ]);
    }

    public function getTeam()
    {
        return $this->hasMany(PmsTeam::class, [
            'user_id' => 'id'
        ]);
    }

    public function hasRank($l = 0, $h = 100000)
    {
        if ($this->role->rank_id >= $l && $this->role->rank_id <= $h) {
            return true;
        }
        return false;
    }

    public static function hasRankGreaterThan($rank_id)
    {
        if (Yii::$app->user->isGuest) {
            return false;
        }
        if (Yii::$app->user->identity->role && Yii::$app->user->identity->role->rank_id >= $rank_id) {
            return true;
        }
        return false;
    }

    public static function hasRole($name)
    {
        $user = Yii::$app->user->identity;
        $role = UserRole::findByTitle($name);

        if ($user == null || $role == null) {
            return false;
        }

        if ($user->role->rank_id >= $role->rank_id) {
            return true;
        }
        return false;
    }

    public static function hasDepartment($name)
    {
        $user = Yii::$app->user->identity;

        if ($user == null) {
            return false;
        }

        if (User::isAdmin()) {
            return true;
        }

        $department = Department::findByTitle($name);

        if ($department == null) {
            return false;
        }

        Yii::info($user . ' checking if part of group ' . $department);
        return $department->isAllowedSubDepartments($user->type_id);
    }

    public static function hasAccess($rank, $department = '*', $any = false)
    {
        if (\Yii::$app instanceof \yii\console\Application) {
            return true;
        }
        $outRank = self::hasRankGreaterThan($rank);

        $outDepartment = $department != '*' ? self::hasDepartment($department) : true;

        if ($any) {
            return $outRank || $outDepartment;
        }
        return $outRank && $outDepartment;
    }

    public function sendTimerReminder()
    {
        $sub = "Timer not running reminder";
        EmailQueue::add([
            'to' => $this->email,
            'subject' => $sub,
            'html' => $sub
        ], false);
    }

    public function getMyTests()
    {
        return $this->hasMany(QaRequest::class, [
            'assign_to_id' => 'id'
        ])->andOnCondition([
            '>',
            'state_id',
            QaRequest::STATE_CLOSED
        ]);
    }

    public function getCountMyTests()
    {
        return $this->getMyTests()->count();
    }

    public function getPresent($date = null)
    {
        return $this->getIsPresent(true, $date);
    }

    public function getIsPresent($badge = true, $date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }
        $modelQuery = Record::find()->where([
            'user_id' => $this->id,
            'DATE(`day`)' => $date
        ]);
        // self::logQuery($modelQuery);
        if ($modelQuery->count() == 0) {

            return 'Absent';
        }
        $model = $modelQuery->one();

        if ($badge) {
            return $model->getStateBadge();
        }
        return $model->getState();
    }

    public function isPresentToday()
    {
        return $this->getIsPresent(false);
    }

    public function getTimer()
    {
        $timer = $this->getTodayTimersQuery()->one();
        if ($timer != null) {
            return $timer->linkify();
        } else {
            return null;
        }
    }

    public function getTodayTimersCount()
    {
        return $this->getTodayTimersQuery()->count() + $this->getTodayQaTimersQuery()->count();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTodayTimersQuery()
    {
        return $this->hasOne(PmsTimer::class, [
            'created_by_id' => 'id'
        ])->andOnCondition([
            'state_id' => PmsTimer::STATE_START,
            'DATE(`created_on`)' => date('Y-m-d')
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTodayQaTimersQuery()
    {
        return $this->hasOne(QaTimer::class, [
            'created_by_id' => 'id'
        ])->andOnCondition([
            'state_id' => QaTimer::STATE_START,
            'DATE(`created_on`)' => date('Y-m-d')
        ]);
    }

    public function stopAllTimers()
    {
        foreach ($this->getTodayTimersQuery()->each() as $timer) {
            $timer->stopTimer();
        }
        foreach ($this->getTodayQaTimersQuery()->each() as $timer) {
            $timer->stopTimer();
        }
    }

    public function getPrevEvents($date)
    {
        $start_date = date("Y-m-d 08:00:00", strtotime($date));
        $end_date = date("Y-m-d 08:30:00", strtotime(' +1 day', strtotime($start_date)));

        $query = Event::find()->where([
            'user_id' => $this->id
        ])->andWhere([
            'between',
            'created_on',
            $start_date,
            $end_date
        ]);
        // / orderBy('created_on ASC');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'created_on' => SORT_ASC
                ]
            ]
        ]);

        return $dataProvider->getModels();
    }

    public function getUserAttendance($date)
    {
        return Record::findOne([
            'user_id' => $this->id,
            'day' => $date
        ]);
    }

    public function getUserWorkTime($date)
    {
        $attendance = $this->getUserAttendance($date);
        if ($attendance != null) {
            return $attendance->getTotalTime();
        }
        return "00:00";
    }

    public function hasJoinedBeforeDate($date)
    {
        if ($this->profile != null && strtotime($this->profile->joining_date) <= strtotime($date)) {
            return true;
        }
        return false;
    }

    public function isAfterJoinDate($year, $month, $date = '20')
    {
        if (isset($this->profile->joining_date) && ! empty($this->profile->joining_date)) {
            $join_date = $this->profile->joining_date;
            $valid_date = date("$year-$month-$date");
            return (strtotime($join_date) > strtotime($valid_date));
        }
    }

    public function getAttandanceState($day, $month, $year, $user_id)
    {
        $date = date('Y-m-d', strtotime($year . '-' . $month . '-' . $day));
        $weekday = date('w', strtotime($year . '-' . $month . '-' . $day));

        $profile = $this->profile;
        $month_year = date('Y-m', strtotime($date));
        if ($profile != null) {

            if ($profile->joining_date != null) {
                $join_month_year = date('Y-m', strtotime($profile->joining_date));
                if ($join_month_year == $month_year && $date < $profile->joining_date)
                    return "J";
            }

            if ($profile->exit_date != "0000-00-00") {
                $exit_month_year = date('Y-m', strtotime($profile->exit_date));
                if ($exit_month_year == $month_year && $date > $profile->exit_date)
                    return "E";
            }
        }

        $attendance = Record::findOne([
            'user_id' => $user_id,
            'day' => $date
        ]);

        if ($attendance != null) {
            $acronym = '';
            $state = $attendance->getState();
            $words = explode(' ', $state);
            foreach ($words as $word) {
                $acronym .= $word[0];
            }
            return $acronym;
        } else {
            return null;
        }
    }

    public function getAttendanceRecord($date)
    {
        return Record::findOne([
            'user_id' => $this->id,
            'day' => $date
        ]);
    }

    public function getPresentDays($month, $year)
    {
        $present_count = 0;
        $presentdays = Record::find()->andWhere([
            'user_id' => $this->id,
            'MONTH(`day`)' => $month,
            'YEAR(`day`)' => $year
        ])->andWhere([
            'in',
            'state_id',
            [
                Record::STATE_PRESENT,
                Record::STATE_HALFDAY,
                Record::STATE_UNAPPROVED_HD,
                Record::STATE_SHORTLEAVE
            ]
        ]);
        if (! empty($presentdays)) {
            foreach ($presentdays->each() as $presentday) {
                if ($presentday->state_id == Record::STATE_PRESENT) {
                    $present_count += 1;
                } else if ($presentday->state_id == Record::STATE_HALFDAY || $presentday->state_id == Record::STATE_UNAPPROVED_HD) {
                    $present_count += 0.5;
                } elseif ($presentday->state_id == Record::STATE_SHORTLEAVE) {
                    $present_count += 0.75;
                }
            }
        }
        return $present_count;
    }

    public function getWeeklyOff($month, $year)
    {
        $weekoff_count = Record::find()->andWhere([
            'MONTH(`day`)' => $month,
            'YEAR(`day`)' => $year,
            'state_id' => Record::STATE_WEEKLY_OFF,
            'user_id' => $this->id
        ])->count();
        return $weekoff_count;
    }

    public function getOfficialOff($month, $year)
    {
        $officialoff_count = Record::find()->andWhere([
            'MONTH(`day`)' => $month,
            'YEAR(`day`)' => $year,
            'user_id' => $this->id
        ])
            ->andWhere([
                'in',
                'state_id',
                [
                    Record::STATE_OFFICIAL_OFF,
                    Record::STATE_EXTRA_PAYABLE,
                    Record::STATE_EPH,
                    Record::STATE_EPSL
                ]
            ])
            ->count();

        return $officialoff_count;
    }

    public function getAbsentDays($month, $year, $range = false)
    {
        $absent_count = 0;
        $absentees = Record::find()->where([
            'user_id' => $this->id
        ])->andWhere([
            'in',
            'state_id',
            [
                Record::STATE_ABSENT,
                Record::STATE_UNAPPROVED_HD
            ]
        ]);

        if ($range) {
            $absentees->andFilterWhere([
                'between',
                'day',
                $month,
                $year
            ]);
        } else {
            $absentees->andWhere([
                'MONTH(`day`)' => $month,
                'YEAR(`day`)' => $year
            ]);
        }
        foreach ($absentees->each() as $absent) {
            if ($absent->state_id == Record::STATE_ABSENT) {
                $absent_count += 1;
            } else {
                $absent_count += 0.5;
            }
        }

        return $absent_count;
    }

    public function getSick($month, $year, $range = false)
    {
        $record = Record::find()->where([
            'user_id' => $this->id
        ])->andWhere([
            'is_sick' => Record::IS_SICK
        ]);

        if ($range) {
            $record->andFilterWhere([
                'between',
                'day',
                $month,
                $year
            ]);
        } else {
            $record->andWhere([
                'MONTH(`day`)' => $month,
                'YEAR(`day`)' => $year
            ]);
        }

        return $record;
    }

    public function getTotalLeaves($month, $year)
    {
        $absent = $this->getAbsentDays($month, $year);
        $leaves = $this->getLeaveDays($month, $year);
        return $absent + $leaves;
    }

    public function getLeaveDays($month, $year, $range = false)
    {
        $leaves_count = 0;
        $absentees = Record::find()->where([
            'user_id' => $this->id
        ])->andWhere([
            'in',
            'state_id',
            [
                Record::STATE_LEAVE,
                Record::STATE_HALFDAY,
                Record::STATE_SHORTLEAVE
            ]
        ]);

        if ($range) {
            $absentees->andFilterWhere([
                'between',
                'day',
                $month,
                $year
            ]);
        } else {
            $absentees->andWhere([
                'MONTH(`day`)' => $month,
                'YEAR(`day`)' => $year
            ]);
        }
        foreach ($absentees->each() as $absent) {
            if ($absent->state_id == Record::STATE_LEAVE) {
                $leaves_count += 1;
            } elseif ($absent->state_id == Record::STATE_HALFDAY) {
                $leaves_count += 0.5;
            } else {
                $leaves_count += 0.25;
            }
        }
        return $leaves_count;
    }

    public function getExtraPayable($month, $year)
    {
        $extrapay_count = 0;
        $extradays = Record::find()->where([
            'user_id' => $this->id,
            'MONTH(`day`)' => $month,
            'YEAR(`day`)' => $year
        ])->andWhere([
            'in',
            'state_id',
            [
                Record::STATE_EXTRA_PAYABLE,
                Record::STATE_EPH,
                Record::STATE_EPSL
            ]
        ]);

        foreach ($extradays->each() as $extraday) {
            if ($extraday->state_id == Record::STATE_EXTRA_PAYABLE) {
                $extrapay_count += 1;
            } elseif ($extraday->state_id == Record::STATE_EPH) {
                $extrapay_count += 0.5;
            } else {
                $extrapay_count += 0.75;
            }
        }
        return $extrapay_count;
    }

    public function getExtraNotPayable($month, $year)
    {
        $extradays = Record::find()->where([
            'user_id' => $this->id,
            'MONTH(`day`)' => $month,
            'YEAR(`day`)' => $year
        ])->andWhere([
            'in',
            'state_id',
            [
                Record::STATE_NOT_EXTRA_PAYABLE
            ]
        ]);

        return $extradays->count();
    }

    public function getTotalDays($month, $year)
    {
        $present = $this->getPresentDays($month, $year);
        $weekly_off = $this->getWeeklyOff($month, $year);
        $official_off = $this->getOfficialOff($month, $year);
        $leaves = $this->getTotalLeaves($month, $year);

        return $present + $weekly_off + $official_off + $leaves;
    }

    public function lastSalary()
    {
        if (! empty($this->profile)) {
            return $this->profile->getCurrentPackage();
        }
        return null;
    }

    public static function userReport($state = null, $dateAttribute = 'created_on', $year = null, $company_id = null)
    {
        $query = self::find()->alias('u');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        if ($state !== null) {
            $query->andWhere([
                'u.state_id' => $state
            ]);
        }

        if ($year !== null) {
            $query->andWhere([
                'like',
                'u.' . $dateAttribute,
                $year
            ]);
        }

        if ($company_id != null) {
            $query->joinWith('profile as p')->andWhere([
                'p.company_id' => $company_id
            ]);
        }
        return $dataProvider;
    }

    public static function monthly($state = null, $created_by_id = null, $dateAttribute = 'created_on', $date = null)
    {
        if ($date !== null) {
            $date = new \DateTime($date);
        } else {
            $date = new \DateTime();
        }

        $date->modify('-1 year');

        $count = [];
        $query = self::find();
        for ($i = 1; $i <= 12; $i++) {
            $date->modify('+1 months');
            $year = $date->format('Y');
            $month = $date->format('m');

            $query->where([
                "MONTH($dateAttribute)" => $month,
                "YEAR($dateAttribute)" => $year
            ]);

            if ($created_by_id !== null) {
                $query->andWhere([
                    'created_by_id' => $created_by_id
                ]);
            }

            if ($state !== null) {

                $query->andWhere([
                    'state_id' => $state
                ]);
            }
            $count["$year-$month"] = (int) $query->count();
        }
        return $count;
    }

    public static function daily($state = null, $created_by_id = null, $dateAttribute = 'created_on', $date = null)
    {
        if ($date !== null) {
            $date = new \DateTime($date);
        } else {
            $date = new \DateTime();
        }

        $date->modify('-30 days');

        $count = [];
        $query = self::find();
        for ($i = 1; $i <= 30; $i++) {
            $date->modify('+1 days');
            $day = $date->format('m-d');

            $query->where([
                'like',
                $dateAttribute,
                $day
            ]);

            if ($created_by_id !== null) {
                $query->andWhere([
                    'created_by_id' => $created_by_id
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
            $count[$day] = (int) $query->count();
        }
        return $count;
    }

    public function getApprovedLeaves($start_date = null, $end_date = null)
    {
        if (! empty($start_date) && ! empty($end_date)) {
            $leaves = LeaveRequest::find()->where([
                'created_by_id' => $this->id
            ])->andWhere([
                'in',
                'state_id',
                [
                    LeaveRequest::STATE_APPROVED
                ]
            ]);
            $leaves->andWhere([
                '<=',
                'start_date',
                $start_date
            ])->andWhere([
                '>=',
                'end_date',
                $end_date
            ]);

            return $leaves;
        } else {
            $leaves = LeaveRequest::find()->where([
                'created_by_id' => $this->id
            ])->andWhere([
                'in',
                'state_id',
                [
                    LeaveRequest::STATE_APPROVED
                ]
            ]);
            $leaves->andFilterWhere([
                'between',
                'day',
                $start_date,
                $end_date
            ]);

            return $leaves;
        }
    }

    public function getTask($start_date = null, $end_date = null)
    {
        $taskQuery = PmsTask::find()->where([
            'assign_to_id' => $this->id
        ])->andWhere([
            'in',
            'state_id',
            [
                PmsTask::STATE_UNDERREVIEW
            ]
        ]);

        if (! empty($start_date) && ! empty($end_date)) {

            $taskQuery->andWhere([
                'between',
                'end_date',
                $start_date,
                $end_date
            ]);
        }

        return $taskQuery;
    }

    public function getTaskTimeByDate($end_date)
    {
        $taskQuery = PmsTask::find()->cache()->where([
            'assign_to_id' => $this->id
        ]);

        $taskQuery->andWhere([
            'DATE(`end_date`)' => $end_date
        ]);

        return (int) $taskQuery->sum('actual_time');
    }

    public function getRequestTimeByDate($end_date)
    {
        $taskQuery = QaRequest::find()->cache()->where([
            'assign_to_id' => $this->id
        ]);

        $taskQuery->andWhere([
            'DATE(`end_date`)' => $end_date
        ]);

        return (int) $taskQuery->sum('actual_time');
    }

    public function getTaskEstimatedTimeByDate($end_date)
    {
        $taskQuery = PmsTask::find()->cache()->where([
            'assign_to_id' => $this->id
        ]);

        $taskQuery->andWhere([
            'DATE(`end_date`)' => $end_date
        ]);

        return (int) $taskQuery->sum('estimated_time');
    }

    public function getRequestEstimatedTimeByDate($end_date)
    {
        $taskQuery = QaRequest::find()->cache()->where([
            'assign_to_id' => $this->id
        ]);

        $taskQuery->andWhere([
            'DATE(`end_date`)' => $end_date
        ]);

        return (int) $taskQuery->sum('estimated_time');
    }

    public function getTotalEstimatedTime($date)
    {
        $totalEstimateTime = $this->getRequestEstimatedTimeByDate($date) + $this->getTaskEstimatedTimeByDate($date);

        if ($totalEstimateTime) {
            return $totalEstimateTime;
        } else {
            return 0;
        }
    }

    public function getTotalActualTime($date)
    {
        $totalActualTime = $this->getRequestTimeByDate($date) + $this->getTaskTimeByDate($date);

        if ($totalActualTime) {
            return $totalActualTime;
        } else {
            return 0;
        }
    }

    public function getTickets($start_date = null, $end_date = null)
    {
        if (! empty($start_date) && ! empty($end_date)) {
            $ticket = Ticket::find()->where([
                'created_by_id' => $this->id
            ]);
            $ticket->andWhere([
                '<=',
                'start_date',
                $start_date
            ])->andWhere([
                '>=',
                'end_date',
                $end_date
            ]);
            return $ticket;
        } else {

            $ticket = Ticket::find()->where([
                'created_by_id' => $this->id
            ]);
            return $ticket;
        }
    }

    public static function getWeeklyUserSummary($start_date, $end_date, $rank_id = null)
    {
        $count = 0;
        if ($start_date == null || $end_date == null) {
            $start_date = date('Y-m-d', strtotime('monday this week'));
            $end_date = date('Y-m-d', strtotime('+6 days' . $start_date));
        }
        $user = self::find()->where([
            '>=',
            'DATE(`created_on`)',
            $start_date
        ])->andWhere([
            '<=',
            'DATE(`created_on`)',
            $end_date
        ]);

        if ($rank_id != null) {
            $role_id = UserRole::findOne([
                'rank_id' => $rank_id
            ]);
            if (! empty($role_id)) {
                $user->andWhere([
                    'role_id' => $role_id->id
                ]);
                $count = $user->count();
            }
            return $count;
        }
        $count = $user->count();

        return $count;
    }

    public static function getWeeklyRemoved($start_date, $end_date)
    {
        if ($start_date == null || $end_date == null) {
            $start_date = date('Y-m-d', strtotime('monday this week'));
            $end_date = date('Y-m-d', strtotime('+6 days' . $start_date));
        }
        $user = Profile::find()->where([
            '>=',
            'DATE(`exit_date`)',
            $start_date
        ])->andWhere([
            '<=',
            'DATE(`exit_date`)',
            $end_date
        ]);
        return isset($user) ? (int) $user->count() : 0;
    }

    public static function getUserReport($month, $rank_id = null, $company_id = null)
    {
        $count = 0;
        $user = User::findActive()->andWhere([
            'like',
            'created_on',
            $month
        ]);
        if ($company_id != null) {
            $user->joinWith('profile');
            $user->andWhere([
                'profile.company_id' => $company_id
            ]);
        }
        if ($rank_id != null) {
            $role_id = UserRole::findOne([
                'rank_id' => $rank_id
            ]);
            if (! empty($role_id)) {
                $user->andWhere([
                    'role_id' => $role_id->id
                ]);
            }
            $count = $user->count();
            return $count;
        }

        $count = $user->count();

        return $count;
    }

    public static function getRemovedUserSummary($date, $company_id = null)
    {
        $user = Profile::findActive()->andWhere([
            'like',
            'exit_date',
            $date
        ]);

        if ($company_id != null) {
            $user->andWhere([
                'company_id' => $company_id
            ]);
        }
        return isset($user) ? (int) $user->count() : 0;
    }

    public function getUserProjects()
    {
        $query = Project::find()->where([
            'in',
            'id',
            PmsTeam::myProjects()
        ])->orderBy("id desc");
        return $query;
    }

    public function getUserStatuses()
    {
        return $this->hasMany(UserStatus::class, [
            'created_by_id' => 'id'
        ]);
    }

    public function getPendingUserStatuses()
    {
        return $this->getUserStatuses()->andWhere([
            'state_id' => UserStatus::STATE_SUBMITTED
        ]);
    }

    public function getAttendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class, [
            'user_id' => 'id'
        ]);
    }

    public function getAttendanceRecordsUserToday()
    {
        return $this->hasMany(AttendanceRecord::class, [
            'user_id' => 'id'
        ])
            ->onCondition([
                '=',
                'day',
                date('Y-m-d')
            ])
            ->orderBy('day DESC');
    }

    public function getAttendanceRecordsUser()
    {
        return $this->hasMany(AttendanceRecord::class, [
            'user_id' => 'id'
        ])->orderBy('day DESC');
    }

    public function getAttendanceLeaveRequests()
    {
        return $this->hasMany(AttendanceLeaveRequest::class, [
            'created_by_id' => 'id'
        ]);
    }

    public function getHelpdeskTickets()
    {
        return $this->hasMany(HelpdeskTicket::class, [
            'created_by_id' => 'id'
        ]);
    }

    public function getWikiDocuments()
    {
        return $this->hasMany(WikiDocument::class, [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTrainingAttendees()
    {
        return $this->hasMany(TrainingAttendee::class, [
            'user_id' => 'id'
        ]);
    }

    public function getUserFiles()
    {
        return $this->hasMany(UserFiles::class, [
            'created_by_id' => 'id'
        ]);
    }

    public function getHourlyRate()
    {
        $cache = Yii::$app->cache; // Could be Yii::$app->cache
        return $cache->getOrSet([
            'getHourlyRate',
            'id' => $this->id
        ], function () {
            $cost = 30000;
            $salary = $this->lastSalary();

            if (! is_null($salary)) {
                $cost = $salary->ctc;
            }

            $per_hour_amount = $cost / 160;
            return ceil($per_hour_amount) * 2; // multiplied by 2
        });
    }

    public function getTotalWorkingHours($start_date = null, $end_date = null)
    {
        if (! empty($start_date) && ! empty($end_date)) {

            $results = UserStatus::find()->where([
                'created_by_id' => $this->id
            ])->andWhere([
                'between',
                'date',
                $end_date,
                $start_date
            ]);
        } else {
            $results = UserStatus::find()->where([
                'created_by_id' => $this->id
            ]);
        }
        if ($results->count() != 0) {
            $total_time = $results->sum('final_time');
            return round($total_time / 3600);
        }
        return 0;
    }

    public function getAttendanceBadge()
    {
        $attendance = Record::find()->where([
            'user_id' => $this->id
        ])
            ->andWhere([
                'DATE(`day`)' => date('Y-m-d')
            ])
            ->one();

        if ($attendance != null) {
            return $attendance->getStateBadge();
        }
        return null;
    }

    public function getCurrentlyStatus($boolInOut = false)
    {
        $date = date('Y-m-d');

        $query = Event::find()->where([
            'created_by_id' => $this->id,
            'date' => $date
        ])->orderBy('created_on DESC');

        $event = $query->one();

        if ($boolInOut) {
            return $event && ($event->type_id == Event::TYPE_IN);
        }

        $status = "Absent";
        $class = "default";

        if (! empty($event)) {
            $type = $event->type_id;

            if ($type == Event::TYPE_IN) {
                $status = "In";
                $class = "success";
            }

            if ($type == Event::TYPE_OUT) {
                $status = "Out";
                $class = "danger";
            }
            if ($type == Event::TYPE_EXTRA) {
                $status = "Lunch Out";
                $class = "danger";
            }
        }

        return "<span class='badge bg-" . $class . "'>" . $status . "</span>";
    }

    public function checkPasswordDuration()
    {
        if (! empty($this->last_password_change)) {
            $last = strtotime($this->last_password_change);
            $last += Yii::$app->params['user.passwordchangeExpireDays'] * (3600 * 24);

            if (time() >= $last) {
                return false;
            }
            return true;
        }
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReviewFeedbacks()
    {
        return $this->hasMany(ReviewFeedback::class, [
            'created_by_id' => 'id'
        ]);
    }

    public function getFeedbacks()
    {
        $goal = ReviewGoal::find()->where([
            'user_id' => $this->id
        ])
            ->andWhere([
                '!=',
                'user_id',
                \Yii::$app->user->identity->id
            ])
            ->orderBy('id DESC')
            ->one();
        if ($goal) {
            $feedbacks = Feedback::find()->Where([
                'goal_id' => $goal->id
            ]);
            return $feedbacks;
        }
        return null;
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReviewGoals()
    {
        return $this->hasMany(ReviewGoal::class, [
            'user_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getManagedReviewGoals()
    {
        return $this->hasMany(ReviewGoal::class, [
            'manager_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getManagedDepartment()
    {
        return $this->hasOne(Department::class, [
            'manager_id' => 'id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getManagedUsers()
    {
        $d = $this->managedDepartment;
        if ($d == null) {
            return self::findActive()->alias('u')->andWhere([
                'u.id' => $this->id
            ]);
        }
        return $d->getUsers();
    }

    public function isManagedUser($id)
    {
        $d = $this->managedDepartment;
        if ($d == null) {
            return false;
        }
        return $d->getUsers()
            ->andWhere([
                'u.id' => $id
            ])
            ->cache()
            ->count();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMyReviewGoals()
    {
        return $this->hasMany(ReviewGoal::class, [
            'user_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReviewMies()
    {
        return $this->hasMany(ReviewMy::class, [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsAgreements()
    {
        return $this->hasMany(PmsAgreement::class, [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsClients()
    {
        return $this->hasMany(PmsClient::class, [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsClientFeedbacks()
    {
        return $this->hasMany(PmsClientFeedback::class, [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsClientStatuses()
    {
        return $this->hasMany(PmsClientStatus::class, [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsInvoices()
    {
        return $this->hasMany(PmsInvoice::class, [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsMilestones()
    {
        return $this->hasMany(PmsMilestone::class, [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsPlatforms()
    {
        return $this->hasMany(PmsPlatform::class, [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsProjects()
    {
        return Project::getMy($this->id);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserGoals()
    {
        return $this->hasOne(TargetGoal::class, [
            'user_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsProjectPlatforms()
    {
        return $this->hasMany(PmsProjectPlatform::class, [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsProjectStatuses()
    {
        return $this->hasMany(PmsProjectStatus::class, [
            'created_by_id' => 'id'
        ]);
    }

    public function getPmsLastProjectStatus()
    {
        return $this->getPmsProjectStatuses()
            ->orderBy('date DESC')
            ->one();
    }

    public function getPendingProjectStatuses()
    {
        return $this->getPmsProjectStatuses()->andWhere([
            'in',
            'state_id',
            [
                ProjectStatus::STATE_REJECTED,
                ProjectStatus::STATE_SUBMITTED
            ]
        ]);
    }

    public function getPmsProjectStatusTimeByDate($date)
    {
        $query = $this->getPmsProjectStatuses()->andWhere([
            'date' => $date
        ]);
        return (int) $query->sum('work_time');
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsProjectTypes()
    {
        return $this->hasMany(PmsProjectType::class, [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsReleaseSheetItems()
    {
        return $this->hasMany(PmsReleaseSheetItem::class, [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsTasksCreated()
    {
        return $this->hasMany(PmsTask::class, [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsTaskTypes()
    {
        return $this->hasMany(PmsTaskType::class, [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsTeams()
    {
        return $this->hasMany(PmsTeam::class, [
            'user_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsTimers()
    {
        return $this->hasMany(PmsTimer::class, [
            'created_by_id' => 'id'
        ]);
    }

    public function isAllowed($manager = false)
    {
        if (User::hasDepartment('HR') || User::hasRole('GeneralManager')) {
            return true;
        }
        if ($this instanceof User) {

            return ($this->id == Yii::$app->user->id);
        }
        return false;
    }

    public static function getUsersByRank($l = 0, $h = 100000)
    {
        $query = User::find()->active()
            ->cache()
            ->joinWith('role as r')
            ->andWhere([
                'between',
                'r.rank_id',
                $l,
                $h
            ])
            ->orderBy('full_name ASC');

        return $query;
    }


    public function afterSave($insert, $changedAttributes)
    {
        Yii::$app->cache->flush();

        if (Yii::$app->has('xsHelperUser')) {
            $payload = [
                'emp_code'   => "{$this->id}",
                'full_name'       => trim($this->full_name ?: ($this->first_name . ' ' . $this->last_name)),
                'state_id'   => $this->state_id,
            ];
            if (!empty($this->profile_file) || (!empty($this->profile) && !empty($this->profile->profile_image))) {
                $payload['image_url'] = $this->getImageAbsoluteUrl();
            }
            Yii::$app->xsHelperUser->saveUser($payload);
            self::log("employee data" . json_encode($payload));
        }

        parent::afterSave($insert, $changedAttributes);
    }

    public function afterStateChange($old_state_id, $state_id)
    {
        $this->updateHistory("after State Change from :$old_state_id  to :$state_id");
        if ($this->profile) {
            $this->profile->state_id = $this->state_id;
            $this->profile->save();
        }
        parent::afterStateChange($old_state_id, $state_id);
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }

        if ($insert) {
            $this->ldapAddUser();
        }

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;

        if ($old_state == $this->state_id) {
            return true;
        }

        if (\Yii::$app instanceof \yii\web\Application) {

            switch ($this->state_id) {
                case self::STATE_DELETED: {
                        $list = $this->getTranaferList();
                        $count = array_sum(array_values($list));
                        if ($count) {
                            Yii::$app->response->redirect($this->getUrl('transfer', [
                                'id' => $this->id,
                                'softdelete' => true
                            ]))
                                ->send();

                            return false;
                        }
                        if (! (User::isAdmin() || User::hasDepartment('HR'))) {
                            return false;
                        }
                    }
                    break;
                case self::STATE_ACTIVE:
                    if (! (User::isAdmin() || User::hasDepartment('HR'))) {
                        return false;
                    }
                    break;
            }
        }
        if (! $this->ldapStateUpdate()) {
            return false;
        }
        if ($this->state_id == User::STATE_ACTIVE) {
            $this->generateAuthKey();
        }

        return true;
    }

    /**
     * On soft delete auto approve user project-status,user-status and reject user leave and ticket
     *
     * @return boolean
     */
    public function softDelete()
    {
        $tickets = $this->getHelpdeskTickets()->andWhere([
            'not in',
            'state_id',
            [
                Ticket::STATE_FIXED,
                Ticket::STATE_UNDERREVIEW,
                Ticket::STATE_HOLD
            ]
        ]);

        foreach ($tickets->each() as $ticket) {
            $ticket->state_id = Ticket::STATE_REJECTED;
            $ticket->updateAttributes([
                'state_id'
            ]);
        }

        $leaveRequests = $this->getAttendanceLeaveRequests()->andWhere([
            'state_id' => LeaveRequest::STATE_PENDING
        ]);

        foreach ($leaveRequests->each() as $leaveRequest) {
            $leaveRequest->state_id = LeaveRequest::STATE_REJECTED;
            $leaveRequest->updateAttributes([
                'state_id'
            ]);
        }
        if ($this->profile) {
            $this->profile->softDelete();
        }

        $this->state_id = User::STATE_DELETED;
        $this->updateAttributes([
            'state_id'
        ]);

        Node::blockUser($this);
        $this->save();
    }

    public function getGitCommits()
    {
        return $this->hasMany(GitCommit::class, [
            'created_by_id' => 'id'
        ]);
    }

    public function getGitMerges()
    {
        return $this->hasMany(GitMerge::class, [
            'created_by_id' => 'id'
        ]);
    }

    public function getLatestRating()
    {
        $goal = ReviewGoal::find()->cache()
            ->where([
                'user_id' => $this->id
            ])
            ->orderBy('id DESC')
            ->one();
        if ($goal) {
            $feedback = Feedback::find()->cache()
                ->Where([
                    'goal_id' => $goal->id,
                    'state_id' => Feedback::STATE_COMPLETED
                ])
                ->orderBy('id DESC')
                ->one();
            if ($feedback) {
                return $feedback->getOverallRate();
            }
        }
        return null;
    }

    public function getWFHStatus()
    {
        $profile = $this->profile;
        if ($profile) {
            return $profile->getWFHStatus();
        }
        return false;
    }

    /**
     * Adds Claim for Birthday Coupon
     */
    public function addBirthdayClaim()
    {
        $benefit = Benefit::find()->where([
            'title' => 'Birthday Coupon'
        ])->one();
        $claim = new Claim();
        $claim->title = date('Y-m-d');
        $claim->user_id = $this->id;
        $claim->benefit_id = $benefit->id;
        $claim->amount = $benefit->amount;
        $claim->date = date('Y-m-d');
        $claim->state_id = Claim::STATE_DRAFT;
        if (! $claim->save()) {
            VarDumper::dump($claim->getErrorsString());
        }
    }

    /**
     * Return Target goals for the user
     */
    public function getGoals()
    {
        return TargetGoal::find()->alias('g')
            ->joinWith('userData.userData as u')
            ->where([
                'u.id' => $this->id
            ]);
    }

    /**
     * Returns Pending Project status of Team
     */
    public function getTeamPendingProjectStatus()
    {
        $query = $this->getManagedUsers();
        return ProjectStatus::find()->where([
            'in',
            'created_by_id',
            $query->select('u.id')
        ])
            ->andWhere([
                'state_id' => ProjectStatus::STATE_SUBMITTED
            ]);
    }

    /**
     * Fetches profile record form jitalent
     *
     * @param integer $profile_id
     * @return mixed|array
     */
    public static function getProfileData($profile_id)
    {
        $server = 'https://talent.toxsl.com/';
        $client = new Client();
        $request = $client->createRequest()
            ->setMethod('GET')
            ->setFormat(Client::FORMAT_JSON)
            ->setUrl($server . 'recruitment/application/send-profile?id=' . $profile_id);
        $response = $request->send();
        return $response->getData();
    }

    public function getUserDose()
    {
        $vaccinations = $this->getVaccinations();
        if ($vaccinations->count() != 0) {
            return $vaccinations->orderBy('id DESC')->one()->doseType;
        }
        return null;
    }

    public function getProfileImagePath()
    {
        $filename = null;
        $imageFile = $this->profile->profileImage;

        if ($imageFile != null) {

            $filename = Yii::$app->runtimePath . '/' . TStringHelper::basename($imageFile->key);

            if (! is_file($filename)) {
                try {
                    $provider = File::getProvider($imageFile->account_id);
                    if ($provider) {
                        self::log("Downloading file :" . $imageFile->id . ' - ' . $imageFile);

                        $content = $provider->get($imageFile->key);
                        if ($content) {
                            self::log("Saving file :" . $imageFile->id . ' - ' . $filename);
                            file_put_contents($filename, $content);
                        }
                    }
                } catch (\Exception $e) {
                    self::log($e->getMessage());
                    self::log($e->getTraceAsString());
                }
            }
        }

        if ($filename == null || ! is_file($filename)) {
            $images = $this->profile->profileImage;
            if (! empty($images) && $images instanceof File) {
                $filename = $images->getFullPath();
            } elseif (! empty($images) && is_array($images)) {
                $filename = $images[0]->getFullPath();
            }
            if ($filename == null || ! is_file($filename)) {
                $filename = Yii::$app->view->theme->basePath . '/img/default.jpeg';
            }
        }
        return $filename;
    }

    public function getTranaferList()
    {
        $data = [];
        $list = Yii::$app->getModules();

        foreach ($list as $item) {

            $className = is_object($item) ? get_class($item) : $item['class'];

            if (method_exists($className, 'transfer')) {
                $data = array_merge($data, $className::transfer($this->id, null, false));
            }
        }
        return $data;
    }

    public static function getLastAddedUser()
    {
        return User::find()->alias('u')
            ->joinWith('role as r')
            ->where([
                '>=',
                'r.rank_id',
                User::hasRankGreaterThan(10)
            ])
            ->one();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFeeds()
    {
        return $this->hasMany(Feed::class, [
            'created_by_id' => 'id'
        ])->cache(3600, new TagDependency([
            'tags' => $this->getCacheTag('feeds')
        ]));
    }
}
