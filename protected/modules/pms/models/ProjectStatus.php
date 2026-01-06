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

use app\components\helpers\TArrayHelper;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\Feed;
use app\models\User;
use app\modules\finance\models\Currency;
use app\modules\gitlab\models\Commit;
use app\modules\gitlab\models\Event;
use app\modules\gitlab\models\Merge;
use app\modules\helpdesk\models\Timer;
use app\modules\pms\models\Timer as PmsTimer;
use app\modules\qa\models\Timer as QaTimer;
use Yii;
use yii\data\ActiveDataProvider;

/**
 * This is the model class for table "tbl_pms_project_status".
 *
 * @property integer $id
 * @property string $date
 * @property string $release_info
 * @property string $work_done
 * @property string $work_pending
 * @property integer $work_time
 * @property integer $rate
 * @property integer $state_id
 * @property integer $type_id
 * @property integer $project_id
 * @property string $created_on
 * @property string $updated_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Project $project
 */
class ProjectStatus extends \app\components\TActiveRecord
{

    public $totalAmount;

    public $totalTime;

    public $avg_rate;

    public $user_work_time;

    public $allowEmails = false;

    public function __toString()
    {
        $title = $this->id . ' : Project Status: ' . $this->date;

        if ($this->date) {
            $title .= " [ " . date('l', strtotime($this->date)) . " ] by " . $this->createdBy;
        }

        return (string) $title;
    }

    public function isAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }
        if ($this->created_by_id == Yii::$app->user->id) {
            return true;
        }
        if (User::hasRankGreaterThan(9000)) {
            return true;
        }
        if ($this->project->manager_id == Yii::$app->user->identity->id) {
            return true;
        }
        if (User::hasDepartment('HR')) {
            return true;
        }
        if (Yii::$app->user->identity->department->isAllowedSubDepartments($this->createdBy->type_id)) {
            return true;
        }
        if (Yii::$app->user->identity->isManagedUser($this->created_by_id)) {
            return true;
        }

        if ($this->isWorkflowAllowed()) {
            return true;
        }
        return false;
    }

    public function isEditAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }
        if (($this->state_id == self::STATE_APPROVED) || ! $this->isCreatedInDays(5)) {
            return false;
        }

        return $this->isAllowed();
    }

    const TYPE_PLAN = 1;

    const TYPE_DEV = 2;

    const TYPE_MAINTENANCE = 3;

    const STATE_DRAFT = 0;

    const STATE_SUBMITTED = 1;

    const STATE_APPROVED = 2;

    const STATE_REJECTED = 3;

    public static function getStateOptions()
    {
        return [
            self::STATE_DRAFT => "Draft",
            self::STATE_SUBMITTED => "Submitted",
            self::STATE_APPROVED => "Approved",
            self::STATE_REJECTED => "Rejected"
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
            self::STATE_DRAFT => "secondary",
            self::STATE_SUBMITTED => "success",
            self::STATE_APPROVED => "primary",
            self::STATE_REJECTED => "danger"
        ];
    }

    public function getStateBadge($onlyClass = false)
    {
        $list = self::getStateBadgeClassList();
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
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

    public static function getStateWorkflow()
    {
        return [
            self::STATE_DRAFT => [
                self::STATE_SUBMITTED
            ],
            self::STATE_SUBMITTED => [
                self::STATE_APPROVED,
                self::STATE_REJECTED
            ],
            self::STATE_APPROVED => [
                self::STATE_REJECTED
            ],
            self::STATE_REJECTED => [
                self::STATE_APPROVED
            ]
        ];
    }

    public static function getTypeOptions()
    {
        return [
            self::TYPE_PLAN => "Planning",
            self::TYPE_DEV => "Development",
            self::TYPE_MAINTENANCE => "Maintenance"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->updated_on)) {
                $this->updated_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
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
        return '{{%pms_project_status}}';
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
                    'date',
                    'project_id',
                    'work_done',
                    'work_time',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'confirm',
                    'release_info',
                    'date',
                    'created_on',
                    'totalTime',
                    'avg_rate',
                    'updated_on'
                ],
                'safe'
            ],
            [
                [
                    'release_info',
                    'work_done',
                    'work_pending'
                ],
                'string',
                'max' => 10000
            ],
            [
                [
                    // 'work_time',
                    'state_id',
                    'type_id',
                    'rate'
                    // 'project_id',
                    // 'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'work_time'
                ],
                'validateTimeField'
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
                    'project_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Project::class,
                'targetAttribute' => [
                    'project_id' => 'id'
                ]
            ],
            [
                [
                    'rate'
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
            'date' => Yii::t('app', 'Date'),
            'release_info' => Yii::t('app', 'Release Info'),
            'work_done' => Yii::t('app', 'Work Done'),
            'work_pending' => Yii::t('app', 'Work Pending'),
            'work_time' => Yii::t('app', 'Work Time'),
            'rate' => Yii::t('app', 'Rate'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'project_id' => Yii::t('app', 'Project'),
            'created_on' => Yii::t('app', 'Created On'),
            'updated_on' => Yii::t('app', 'Updated On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, [
            'id' => 'created_by_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::class, [
            'id' => 'project_id'
        ])->cache();
    }

    public function getPreviousAll()
    {
        $query = self::find()->where([
            'created_by_id' => $this->created_by_id
        ])->andWhere([
            'not in',
            'id',
            [
                $this->id
            ]
        ]);
        return $query;
    }

    public function getGitCommits()
    {
        return Commit::find()->alias('c')
            ->joinWith('task as t')
            ->where([
            't.project_id' => $this->project_id,
            'c.created_by_id' => $this->created_by_id,
            'DATE(c.created_on)' => $this->date
        ]);
    }

    public function getGitEvents()
    {
        return $this->hasMany(Event::class, [
            'project_id' => 'project_id'
        ])->onCondition([
            'DATE(created_on)' => $this->date,
            'created_by_id' => $this->created_by_id
        ]);
    }

    public function getGitMerges()
    {
        return $this->hasMany(Merge::class, [
            'git_project_id' => 'project_id'
        ])->onCondition([
            'DATE(created_on)' => $this->date,
            'created_by_id' => $this->created_by_id
        ]);
    }

    public function getActiveGitMergesCount()
    {
        return $this->getGitMerges()
            ->andWhere([
            'not in',
            'state_id',
            [
                Merge::STATE_DELETED
            ]
        ])
            ->count();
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

    public static function getHasManyRelations()
    {
        $relations = [];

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
        $relations['project_id'] = [
            'project',
            'Project',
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
        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        $this->updateCost();

        if (\Yii::$app instanceof \yii\console\Application) {
            return true;
        }
        if (! $this->project->isAllowed()) {
            return false;
        }
        if (! $this->project->isNotClosed()) {
            return false;
        }
        if (! User::isAdmin() && strtotime('+7 days', strtotime($this->created_on)) < time()) {
            // status is older than seven days.
            return false;
        }

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;

        if ($old_state != $this->state_id) {

            switch ($this->state_id) {
                case self::STATE_APPROVED:
                    if (! User::isAdmin() && $this->createdBy->isSelf()) {
                        return false;
                    }
                    if ($this->project->git_enabled && $this->getUnapprovedGitMergesCount() > 0) {
                        $this->addError('title', 'Unmerged requests found on git');
                        return false;
                    }
                    $queryPending = $this->getPendingApproval();
                    // If team project status are pending then return false
                    if ($queryPending->count() > 0) {
                        $this->addError('title', 'Team Project Status pending.!!');
                        return false;
                    }
                    if (! User::hasRankGreaterThan(9000)) {
                        return false;
                    }

                    break;
                case self::STATE_DRAFT:
                    return false;
                case self::STATE_REJECTED:
                    if (! User::isAdmin() && $this->created_by_id == Yii::$app->user->id) {
                        return false;
                    }

                case self::STATE_SUBMITTED:
                    break;
            }
        }
        return true;
    }

    /**
     * Returns whether to allow to approve project status or not
     *
     * @return boolean
     */
    public function getPendingApproval()
    {
        $query = $this->createdBy->getTeamPendingProjectStatus()
            ->andWhere([
            'date' => $this->date
        ])
            ->andWhere([
            'not in',
            'created_by_id',
            [
                $this->created_by_id
            ]
        ]);
        return $query;
    }

    public function getDateWithRoaster()
    {
        $roaster = $this->createdBy->profile->getCurrentRoaster();
        return $this->date . ' ' . date("H:i:s", strtotime($roaster->start_time));
    }

    public function getDateWithRoasterEnd()
    {
        return date("Y-m-d H:i:s", strtotime('+12 hours', strtotime($this->getDateWithRoaster())));
    }

    public function todayProjectWorkTime()
    {
        $query = PmsTimer::find()->alias('m')
            ->joinWith('task as t')
            ->where([
            'm.created_by_id' => $this->created_by_id,
            't.project_id' => $this->project_id
        ]);
        $query->andWhere([
            'between',
            'm.stopped_on',
            $this->getDateWithRoaster(),
            $this->getDateWithRoasterEnd()
        ]);

        self::log('Query Timer = ' . $query->createCommand()->rawSql);

        $tasks = [];

        foreach ($query->each() as $timer) {

            if ($timer->state_id != PmsTimer::STATE_STOP) {
                $timer->stopTimer();
            }
            $tasks[$timer->task->id] = $timer->task;
        }

        $work_time = $query->sum('m.work_time');
        self::log('work_time = ' . $work_time);

        $query = Task::find()->alias('t');
        $query->andWhere([
            'in',
            't.state_id',
            [
                Task::STATE_CLOSED,
                Task::STATE_INPROGRESS,
                Task::STATE_UNDERREVIEW,
                Task::STATE_FIXED
            ]
        ]);
        $query->andWhere([
            'between',
            't.end_date',
            $this->getDateWithRoaster(),
            $this->getDateWithRoasterEnd()
        ]);
        $query->andWhere([
            'project_id' => $this->project_id,
            'assign_to_id' => $this->created_by_id
        ]);
        self::log('Query Task = ' . $query->createCommand()->rawSql);

        foreach ($query->each() as $task) {
            if (! isset($tasks[$task->id])) {
                $tasks[$task->id] = $task;
                // $work_time += $task->actual_time;
            }
        }

        foreach ($tasks as $task) {
            $this->work_done .= $task->linkify() . '[' . $task->getState() . ']' . "<br/>";
        }

        return $work_time;
    }

    public function todayRequestWorkTime()
    {
        $query = QaTimer::find()->alias('m')
            ->joinWith('request as r')
            ->where([
            'm.created_by_id' => $this->created_by_id,
            'r.project_id' => $this->project_id
        ]);

        $query->andWhere([
            'like',
            'DATE(`m`.`created_on`)',
            $this->date
        ]);

        $requests = [];
        $work_time = $query->sum('m.work_time');

        foreach ($query->each() as $timer) {

            if ($timer->state_id != QaTimer::STATE_STOP) {
                $timer->stopTimer();
            }
            $requests[$timer->request->id] = $timer->request;
        }

        foreach ($requests as $request) {
            $this->work_done .= $request->linkify() . '[' . $request->getState() . ']' . "<br/>";
        }

        return $work_time;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['date'] = $this->date;
        $json['release_info'] = $this->release_info;
        $json['work_done'] = $this->work_done;
        $json['work_pending'] = $this->work_pending;
        $json['work_time'] = $this->work_time;
        $json['rate'] = $this->rate;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['project_id'] = $this->project_id;
        $json['created_on'] = $this->created_on;
        $json['updated_on'] = $this->updated_on;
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

    public function getControllerID()
    {
        return '/pms/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->date = \Helper::faker()->date($format = 'Y-m-d', $max = 'now');
            $model->release_info = \Helper::faker()->text;
            $model->work_done = \Helper::faker()->text;
            $model->work_pending = \Helper::faker()->text;
            $model->work_time = \Helper::faker()->text(10);
            $model->rate = \Helper::faker()->text(10);
            $model->state_id = 0;
            $model->type_id = 0;
            $model->project_id = 1;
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

            $model->date = isset($item['date']) ? $item['date'] : \Helper::faker()->date($format = 'Y-m-d', $max = 'now');

            $model->release_info = isset($item['release_info']) ? $item['release_info'] : \Helper::faker()->text;

            $model->work_done = isset($item['work_done']) ? $item['work_done'] : \Helper::faker()->text;

            $model->work_pending = isset($item['work_pending']) ? $item['work_pending'] : \Helper::faker()->text;

            $model->work_time = isset($item['work_time']) ? $item['work_time'] : \Helper::faker()->text(10);

            $model->rate = isset($item['rate']) ? $item['rate'] : \Helper::faker()->text(10);
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;

            $model->project_id = isset($item['project_id']) ? $item['project_id'] : 1;
            $model->save();
        }
    }

    public function getWorkTime()
    {
        return Yii::$app->formatter->asHours($this->work_time); // gmdate("H:i:s", $this->work_time);
    }

    public function validateProject($attribute, $params)
    {
        $valid = true;
        $statusCount = ProjectStatus::find()->where([
            'created_by_id' => Yii::$app->user->id,
            'state_id' => ProjectStatus::STATE_SUBMITTED
        ])->count();
        if ($statusCount == 3) {
            $this->addError('project_id', "You have " . $statusCount . " project status unapproved. You must get this status approved from project manager !");
            $valid = false;
        }
        return $valid;
    }

    public function validateTimeField($attribute, $params)
    {
        $valid = true;
        $timecheck = '08:30';
        $time1 = strtotime($timecheck) - strtotime("TODAY");

        $time2 = $this->work_time;

        if (strtotime($time2) == strtotime("00:00:00")) {
            $this->addError('work_time', 'Work Time Should Not Be 00:00');
            // Yii::$app->session->setFlash('worktime_error', 'Manual editing of work time needs approval from manager.');
            $valid = false;
        }

        // $worktime = strtotime($time2)-strtotime("TODAY");

        // $timer_worktime = strtotime($this->getTimerTime())-strtotime("TODAY");

        // if ($timer_worktime != $worktime) {

        // if ($worktime < $time1) {
        // $this->addError($attribute, 'Working hours should not be greater then 8:30');
        // $valid = false;
        // } else {

        // if ($this->confirm != self::STATUS_CONFIRM) {

        // $this->confirm = self::STATUS_CONFIRM;
        // $this->addError($attribute, 'Working hours not same as timer time. Click Confirm to proceed.');
        // Yii::$app->session->setFlash('worktime_error', 'Manual editing of work time needs approval from manager.');
        // return false;
        // }

        // $this->state_id = self::STATE_SUBMITTED;
        // }
        // }
        return $valid;
    }

    public function getTimerTime()
    {
        $work_time = 0;
        $time = 0;

        $query = Task::find()->where([
            'project_id' => $this->project_id
        ]);
        $query->andWhere([
            'assign_to_id' => Yii::$app->user->id
        ]);
        $query->orderBy([
            'state_id' => SORT_DESC
        ]);
        $tasks = $query;

        if ($tasks != null) {

            foreach ($tasks->each() as $task) {

                $timers = Timer::find()->where([
                    'created_by_id' => Yii::$app->user->id
                ]);
                $timers->andWhere([
                    'task_id' => $task->id
                ]);
                $timers->andWhere([
                    'like',
                    'DATE(`created_on`)',
                    date('Y-m-d')
                ]);

                if ($timers != null) {

                    foreach ($timers->each() as $timer) {

                        $time = ($work_time + $timer->work_time);
                        $work_time = $time;
                    }
                }
            }

            $work_time = Yii::$app->formatter->asHours($work_time);
        }
        return $work_time;
    }

    public static function getDailyTimeQuery($dates, $company_id = null, $client = null, $manager_id = null, $created_by_id = null)
    {
        $dateStart = TArrayHelper::first($dates);
        $dateEnd = TArrayHelper::last($dates);

        $query = self::find()->alias('s')->cache();
        $query->where([
            'between',
            's.date',
            $dateStart,
            $dateEnd
        ]);

        if (! empty($created_by_id)) {
            $created_by_id = is_array($created_by_id) ? $created_by_id : [
                $created_by_id
            ];
            $query->andWhere([
                'in',
                's.created_by_id',
                $created_by_id
            ]);
        }

        $query->joinWith('project as p');

        if (! empty($manager_id)) {
            $manager_id = is_array($manager_id) ? $manager_id : [
                $manager_id
            ];
            $query->andWhere([
                'in',
                'p.manager_id',
                $manager_id
            ]);
        }
        if ($company_id != null) {
            $query->andFilterWhere([
                'p.company_id' => $company_id
            ]);
        }

        if (! empty($client)) {
            if ($client == 1) {
                $query->andWhere([
                    'in',
                    'p.client_id',
                    [
                        '1'
                    ]
                ]);
            } else {
                $query->andWhere([
                    'not in',
                    'p.client_id',
                    [
                        '1'
                    ]
                ]);
            }
        }
        return $query;
    }

    public static function getDailyTime($date, $company_id = null, $client = null)
    {
        $q = self::getDailyTimeQuery($date, $company_id, $client);
        return floor($q->sum('work_time') / 3600);
    }

    public static function getWeeklyTime($start_date, $end_date, $company_id = null, $client = null)
    {
        if ($start_date == null || $end_date == null) {
            $start_date = date('Y-m-d', strtotime('monday this week'));
            $end_date = date('Y-m-d', strtotime('+6 days' . $start_date));
        }

        $query = self::find()->cache();

        $query->joinWith('project as p');

        $query->where([
            '>=',
            'DATE(`date`)',
            $start_date
        ])->andWhere([
            '<=',
            'DATE(`date`)',
            $end_date
        ]);

        if ($company_id !== null) {
            $query->andWhere([
                'p.company_id' => $company_id
            ]);
        }
        if ($client !== null) {
            if ($client == 1) {
                $query->andWhere([
                    'in',
                    'p.client_id',
                    [
                        '1'
                    ]
                ]);
            } else {
                $query->andWhere([
                    'not in',
                    'p.client_id',
                    [
                        '1'
                    ]
                ]);
            }
        }
        return floor($query->sum('work_time') / 3600);
    }

    public static function getMonthlyWorkTime($month, $company_id = null, $client = null)
    {
        if ($month == null) {
            $month = date('Y-m');
        }
        $query = self::find()->cache();

        $query->joinWith('project as p');

        $query->where([
            'like',
            'date',
            $month
        ]);

        if ($company_id !== null) {
            $query->andWhere([
                'p.company_id' => $company_id
            ]);
        }
        if ($client !== null) {
            if ($client == 1) {
                $query->andWhere([
                    'in',
                    'p.client_id',
                    [
                        '1'
                    ]
                ]);
            } else {
                $query->andWhere([
                    'not in',
                    'p.client_id',
                    [
                        '1'
                    ]
                ]);
            }
        }
        return $query->sum('work_time') / 3600;
    }

    public static function getYearlyWorkTime($year, $company_id = null, $client = null)
    {
        if ($year == null) {
            $year = date('Y');
        }

        $query = self::find()->cache();

        $query->joinWith('project as p');

        $query->where([
            'like',
            'date',
            $year
        ]);

        if ($company_id !== null) {
            $query->andWhere([
                'p.company_id' => $company_id
            ]);
        }
        if ($client !== null) {
            if ($client == 1) {
                $query->andWhere([
                    'in',
                    'p.client_id',
                    [
                        '1'
                    ]
                ]);
            } else {
                $query->andWhere([
                    'not in',
                    'p.client_id',
                    [
                        '1'
                    ]
                ]);
            }
        }
        return $query->sum('work_time') / 3600;
    }

    public static function getMy()
    {
        $dataProvider = null;
        $query = self::find();

        $query->andWhere([
            '!=',
            'state_id',
            self::STATE_APPROVED
        ])
            ->andWhere([
            '>=',
            'date',
            date('Y-m-d', strtotime('-7 days'))
        ])
            ->orderBy('date DESC');

        if (! User::isAdmin()) {
            $query->andWhere([
                'created_by_id' => User::getCurrentUser()
            ]);
        }

        $mylist = $query;

        if (isset($mylist)) {
            $dataProvider = new ActiveDataProvider([
                'query' => $query
            ]);
        }
        return $dataProvider;
    }

    public function getProjectCommits()
    {
        $query = PmsTimer::find()->alias('m')
            ->joinWith('task as t')
            ->where([
            'm.created_by_id' => \Yii::$app->user->id,
            't.project_id' => $this->project_id
        ]);

        $query->andWhere([
            'like',
            'DATE(`m`.`created_on`)',
            date('Y-m-d')
        ]);

        $tasks = [];

        foreach ($query->each() as $timer) {

            if ($timer->state_id != PmsTimer::STATE_STOP) {
                $timer->stopTimer();
            }
            $tasks[$timer->task->id] = $timer->task;
        }
        if (empty($tasks)) {
            return false;
        }
        foreach ($tasks as $task) {
            if ($task->todaysCommits) {
                return false;
            }
        }

        return true;
    }

    public function onComment($comment)
    {
        if ($this->allowEmails) {
            $message = TEmailTemplateHelper::renderFile('@app/modules/comment/template/newComment.php', [
                'user' => $this->createdBy,
                'model' => $this
            ]);
            $subject = "A New Comment has been added on your Project Status";
            EmailQueue::add([
                'to' => $this->createdBy->email,
                'subject' => $subject,
                'html' => $message
            ], true);
        }
    }

    public function updateCost()
    {
        $rate = $this->createdBy->getHourlyRate();

        $this->rate = ceil($rate * $this->work_time / 3600);
    }

    public function getExchangedAmount()
    {
        $currency = Currency::getByName('INR');
        return $currency->getExchanged($this->rate);
    }

    public function reviewAndFixWorkDone()
    {
        $work_time = $this->todayProjectWorkTime();
        $work_time += $this->todayRequestWorkTime();

        if ($work_time != $this->work_time) {
            self::log($this->work_time . '  => project status work time mismatch found : ' . $work_time);
            $this->work_time = $work_time;
            $this->save();
        }
    }
}
