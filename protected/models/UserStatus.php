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

use app\components\helpers\TEmailTemplateHelper;
use app\modules\attendance\models\LeaveRequest;
use app\modules\attendance\models\Record;
use app\modules\employee\models\Profile;
use app\modules\helpdesk\models\Permission;
use app\modules\helpdesk\models\Ticket;
use app\modules\pms\models\Project;
use app\modules\pms\models\ProjectStatus;
use app\modules\pms\models\Task;
use Yii;
use yii\data\ActiveDataProvider;
use app\modules\gitlab\models\Event;
use app\modules\gitlab\models\Commit;
use app\modules\gitlab\models\Merge;

/**
 * This is the model class for table "tbl_user_status".
 *
 * @property integer $id
 * @property string $date
 * @property string $work_done
 * @property string $work_pending
 * @property integer $work_time
 * @property string $extra_work
 * @property integer $extra_time
 * @property integer $final_time
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 */
class UserStatus extends \app\components\TActiveRecord
{

    public $totalTime;

    public $allowEmails = false;

    public function __toString()
    {
        $title = $this->id . " : UserStatus : " . $this->date;

        if ($this->date) {
            $title .= " [ " . date('l', strtotime($this->date)) . " ] by " . $this->createdBy;
        }

        return (string) $title;
    }

    public function isAllowed()
    {
        if (Yii::$app->user->identity->hasRank(10000)) {
            return true;
        }

        if (User::hasDepartment("HR")) {
            return true;
        }

        if ($this->created_by_id == Yii::$app->user->identity->id) {
            return true;
        }

        return parent::isAllowed();
    }

    public function isEditAllowed()
    {
        if (($this->state_id == self::STATE_APPROVED) && ! User::isAdmin()) {
            return false;
        }
        if (($this->state_id == self::STATE_APPROVED) || ! $this->isCreatedInDays(5)) {
            return false;
        }
        return $this->isAllowed();
    }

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

    public function getStateBadge()
    {
        $list = [
            self::STATE_DRAFT => "secondary",
            self::STATE_SUBMITTED => "success",
            self::STATE_APPROVED => "primary",
            self::STATE_REJECTED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge badge-' . $list[$this->state_id]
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

    const TYPE_WFO = 0;

    const TYPE_WFH = 1;

    const TYPE_WFS = 2;

    public static function getTypeOptions()
    {
        return [
            "WorkFromOffice",
            "WorkFromHome",
            "WorkFromClientSite"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public function getUser()
    {
        return $this->hasOne(User::className(), [
            'id' => 'created_by_id'
        ]);
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }

            if (! empty($this->createdBy->profile)) {
                $roaster = $this->createdBy->profile->getCurrentRoaster();
                if ($roaster && $roaster->is_on_site) {
                    // DO Nothing
                    $this->type_id = $roaster->is_on_site ? UserStatus::TYPE_WFH : UserStatus::TYPE_WFO;
                }
            }
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%user_status}}';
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
                    'work_done',
                    'created_by_id',
                    'work_time',
                    'work_pending'
                ],
                'required'
            ],
            [
                [
                    'date',
                    'created_on',
                    'totalTime'
                ],
                'safe'
            ],
            [
                [

                    'work_done',

                    'extra_work'
                ],
                'string',
                'max' => 10000
            ],
            [
                [
                    'work_pending'
                ],
                'string',
                'max' => 1000
            ],
            /*[
                [
                    'work_pending'
                ],
                'unique',
                'skipOnError' => true,
                'targetAttribute' => [
                    'work_pending',
                    'created_by_id'
                ]
            ],*/
            [
                [

                    'state_id',
                    'type_id'
                    // 'created_by_id'
                ],
                'integer'
            ],
          /*   [
                [
                    'final_time'
                ],
                'validateExtraWork'
            ], 
            [
                'work_pending',
                'app\components\validators\TKeywordValidator'
            ],*/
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
            'work_done' => Yii::t('app', 'Work Done'),
            'work_pending' => Yii::t('app', 'What I Learn Today'),
            'work_time' => Yii::t('app', 'Work Time'),
            'extra_work' => Yii::t('app', 'Extra Work'),
            'extra_time' => Yii::t('app', 'Extra Time'),
            'final_time' => Yii::t('app', 'Final Time'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'created_on' => Yii::t('app', 'Created On'),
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
        ])->cache();
    }

    public function getProjectStatus()
    {
        return $this->hasMany(ProjectStatus::className(), [
            'created_by_id' => 'created_by_id'
        ]);
    }

    public function getCurrentProjectStatus()
    {
        return $this->getProjectStatus()->andWhere([
            'date' => $this->date
        ]);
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
        return $this->hasMany(Commit::className(), [
            'created_by_id' => 'created_by_id'
        ])->onCondition([
            'DATE(created_on)' => $this->date
        ]);
    }

    public function getGitEvents()
    {
        return $this->hasMany(Event::className(), [
            'created_by_id' => 'created_by_id'
        ])->onCondition([
            'DATE(created_on)' => $this->date
        ]);
    }

    public function getGitMerges()
    {
        return $this->hasMany(Merge::className(), [
            'created_by_id' => 'created_by_id'
        ])->onCondition([
            'DATE(created_on)' => $this->date
        ]);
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
        return $relations;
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

        // TODO : start here
        if (\Yii::$app instanceof yii\console\Application) {
            return true;
        }

        if (! User::isAdmin() && strtotime('+7 days', strtotime($this->created_on)) < time()) {
            // status is older than seven days.
            return false;
        }

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;

        if ($old_state != $this->state_id) {

            switch ($this->state_id) {
                case self::STATE_APPROVED:
                    if ($this->created_by_id == Yii::$app->user->id)
                        return false;
                    if (! $this->areAllProjectStatusApproved()) {
                        $this->addError('date', 'Project status not improved');
                        return false;
                    }
                    if (! (Yii::$app->user->identity->hasRank(10000) || User::hasDepartment("HR"))) {
                        return false;
                    }
                    break;
                case self::STATE_DRAFT:
                    return false;
                case self::STATE_REJECTED:
                    if (! (Yii::$app->user->identity->hasRank(10000) || User::hasDepartment("HR"))) {
                        return false;
                    }
                    break;
                case self::STATE_SUBMITTED:
                    break;
            }
        }
        if (! defined('MIGRATION_IN_PROGRESS')) {
            /*
             * if ($this->isNewRecord) {
             * // check work time is more than 8 hours
             * if ($this->work_time >= (8 * 3600)) {
             * $this->state_id = UserStatus::STATE_APPROVED;
             * } else {
             * $this->state_id = UserStatus::STATE_REJECTED;
             * }
             * }
             */
        }

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['date'] = $this->date;
        $json['work_done'] = $this->work_done;
        $json['work_pending'] = $this->work_pending;
        $json['work_time'] = $this->work_time;
        $json['extra_work'] = $this->extra_work;
        $json['extra_time'] = $this->extra_time;
        $json['final_time'] = $this->final_time;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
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
                $json['createdBy'] = $list;
            }
        }
        return $json;
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->work_done = $faker->text;
            $model->work_pending = $faker->text;
            $model->work_time = $faker->text(10);
            $model->extra_work = $faker->text;
            $model->extra_time = $faker->text(10);
            $model->final_time = $faker->text(10);
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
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

            $model->date = isset($item['date']) ? $item['date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->work_done = isset($item['work_done']) ? $item['work_done'] : $faker->text;

            $model->work_pending = isset($item['work_pending']) ? $item['work_pending'] : $faker->text;

            $model->work_time = isset($item['work_time']) ? $item['work_time'] : $faker->text(10);

            $model->extra_work = isset($item['extra_work']) ? $item['extra_work'] : $faker->text;

            $model->extra_time = isset($item['extra_time']) ? $item['extra_time'] : $faker->text(10);

            $model->final_time = isset($item['final_time']) ? $item['final_time'] : $faker->text(10);
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->save();
        }
    }

    public function getWorkTime()
    {
        return Yii::$app->formatter->asHours($this->work_time);
    }

    public function getExtraTime()
    {
        return Yii::$app->formatter->asHours($this->extra_time);
    }

    public function getFinalTime()
    {
        return Yii::$app->formatter->asHours($this->final_time);
    }

    public function validateExtraWork($attribute)
    {
        $valid = true;
        $max_time = 30600;
        $work_time = $this->work_time;
        if ($work_time != null) {
            if (strstr($this->work_time, ':')) {
                $work_time = strtotime($this->work_time);
            }
            $query = LeaveRequest::find()->where([
                'created_by_id' => \Yii::$app->user->id,
                'state_id' => LeaveRequest::STATE_APPROVED,
                'start_date' => date('Y-m-d')
            ])->andWhere([
                '!=',
                'is_halfday',
                '0'
            ]);

            $on_leave = $query->one();
            if (! empty($on_leave))
                $max_time = 19800;
            if ($work_time >= $max_time) {
                if ($this->extra_work != null) {
                    $this->addError('extra_work', 'You have already completed your working hours. So, you cannot add extra work.');
                    $valid = false;
                }
            } else {

                if ($this->final_time == 0) {
                    $this->addError('final_time', 'Working hours ( Work Time + Extra Time ) should not be 0:00');
                    $valid = false;
                }

                if ($this->final_time > $max_time) {
                    $this->addError('final_time', $this->getAttributeLabel('Working hours ( Work Time + Extra Time ) should not be greater than ' . Yii::$app->formatter->asHours($max_time)));
                    $valid = false;
                } else {

                    if (($this->extra_time != null && $this->extra_time != 0) && ($this->extra_work == null || empty($this->extra_work))) {
                        $this->addError('extra_work', 'Please mention extra work done for extra time');
                        $valid = false;
                    }
                    if (($this->extra_time == null || $this->extra_time == 0) && ($this->extra_work != null || empty($this->extra_work))) {
                        $this->addError('extra_time', 'Extra time cannot be 0:00 for extra work done');
                        $valid = false;
                    }
                }
            }
        }

        return $valid;
    }

    public function getTasks()
    {
        $tasks = [];
        $html = '';
        $ids = [];
        $projects = Project::find()->where([
            'in',
            'state_id',
            [
                Project::STATE_DEV,
                Project::STATE_MAINTANCE
            ]
        ]);
        if (! empty($projects)) {
            foreach ($projects->each() as $project) {
                $ids[] = $project->id;
            }
        }
        $task = Task::find()->where([
            'assign_to_id' => $this->created_by_id
        ])
            ->andWhere([
            'in',
            'project_id',
            $ids
        ])
            ->andWhere([
            'in',
            'state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS
            ]
        ])
            ->orderBy('priority_id DESC');
        $data = $task->all();
        if ($data) {
            $html .= '<h4> Tasks </h4>';
            $html .= '<ul>';
            foreach ($data as $task) {
                $end_date = strtotime($task->end_date);
                $badge = $task->getTimerStatus();
                if ($task->hasAttribute('project_id')) {
                    if ($end_date <= time()) {
                        $html .= '<li>' . "<span class='badge badge-danger'> Delayed </span> &nbsp;" . $task->linkify() . ' [' . $task->type . '] ' . ' - ' . $task->project->title . ' ' . $badge . '</li>';
                    } else {
                        $html .= '<li>' . $task->linkify() . ' [' . $task->type . '] ' . ' - ' . $task->project->title . ' ' . $badge . '</li>';
                    }
                } else {
                    if ($end_date <= time()) {
                        $html .= '<li>' . $task->linkify() . ' ' . $badge . "&nbsp;<span class='badge badge-danger'> Delayed </span>" . '</li>';
                    } else {
                        $html .= '<li>' . $task->linkify() . ' ' . $badge . '</li>';
                    }
                }
            }
            $html .= '</ul>';
        }
        return $html;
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
                'created_by_id' => \Yii::$app->user->id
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

    public static function getDailyWorkTime($date)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }
        $results = self::find()->select('SUM(final_time) as totalTime')->where([
            'date' => $date
        ]);

        if (! empty($results))
            foreach ($results->each() as $data) {
                if (isset($data->totalTime)) {
                    return round($data->totalTime / 3600);
                }
            }
        return 0;
    }

    public static function getWeeklyWorkTime($start_date, $end_date)
    {
        if ($start_date == null || $end_date == null) {
            $start_date = date('Y-m-d', strtotime('monday this week'));
            $end_date = date('Y-m-d', strtotime('+6 days' . $start_date));
        }
        $results = self::find()->select('SUM(final_time) as totalTime')
            ->where([
            '>=',
            'DATE(`date`)',
            $start_date
        ])
            ->andWhere([
            '<=',
            'DATE(`date`)',
            $end_date
        ]);

        if (! empty($results))
            foreach ($results->each() as $data) {
                if (isset($data->totalTime)) {
                    return round($data->totalTime / 3600);
                }
            }
        return 0;
    }

    public static function getMonthlyWorkTime($month)
    {
        if ($month == null) {
            $month = date('Y-m');
        }
        $results = self::find()->select('SUM(final_time) as totalTime')->where([
            'like',
            'date',
            $month
        ]);
        if (! empty($results))
            foreach ($results->each() as $data) {
                if (isset($data->totalTime)) {
                    return round($data->totalTime / 3600);
                }
            }
        return 0;
    }

    public function onComment()
    {
        if ($this->allowEmails) {
            $message = TEmailTemplateHelper::renderFile('@app/modules/comment/template/newComment.php', [
                'user' => $this->createdBy,
                'model' => $this
            ]);
            $subject = "A New Comment has been added on your user status";
            EmailQueue::add([
                'to' => $this->createdBy->email,
                'subject' => $subject,
                'html' => $message
            ], true);
        }
    }

    public static function getYearlyWorkTime($year)
    {
        if ($year == null) {
            $year = date('Y');
        }
        $results = self::find()->select('SUM(final_time) as totalTime')->where([
            'like',
            'date',
            $year
        ]);

        if (! empty($results))
            foreach ($results->each() as $data) {
                if (isset($data->totalTime)) {
                    return round($data->totalTime / 3600);
                }
            }
        return 0;
    }

    public static function getNotSent($date)
    {
        $ids = [];
        $user_ids = [];
        $profiles = Profile::find()->alias('p')
            ->select('p.id')
            ->andWhere([
            '<=',
            'p.joining_date',
            $date
        ])
            ->andWhere([
            '>=',
            'p.exit_date',
            $date
        ])
            ->orWhere([
            'p.exit_date' => null
        ])
            ->andWhere([
            'p.state_id' => Profile::STATE_ACTIVE
        ]);
        if ($profiles != null) {
            foreach ($profiles->each() as $profile) {
                $user_ids[] = $profile->id;
            }
        }
        $models = self::find()->alias('s')
            ->joinWith('createdBy as cb')
            ->where([
            's.date' => $date
        ])
            ->andWhere([
            'in',
            's.created_by_id',
            $user_ids
        ]);

        foreach ($models->each() as $model) {
            $ids[] = $model->created_by_id;
        }
        $ids = array_diff($user_ids, $ids);
        $user = User::find()->alias('u')
            ->joinWith('role as r')
            ->andWhere([
            'in',
            'u.id',
            $ids
        ])
            ->andWhere([
            '!=',
            'r.rank_id',
            '100000'
        ])
            ->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);

        $dataProvider = new ActiveDataProvider([
            'query' => $user,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        return $dataProvider;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

        if (! $insert && $old_state != $this->state_id) {
            // $this->sendStateMail();
        }

        return parent::afterSave($insert, $changedAttributes);
    }

    public function sendStateMail()
    {
        $message = TEmailTemplateHelper::renderFile('@app/mail/user-state.php', [
            'model' => $this
        ]);
        $state = $this->getState();
        $subject = "[User Status] Your Daily Status : $state";
        EmailQueue::add([
            'to' => $this->createdBy->email,
            'subject' => $subject,
            'html' => $message
        ], true);
    }

    public function todayTaskTime()
    {
        $projectsQuery = ProjectStatus::find()->where([
            'created_by_id' => $this->created_by_id,
            'date' => $this->date
        ]);
        if ($projectsQuery->count() == 0) {
            $this->addError('work_time', 'Please submit your project status first.');
            return 0;
        }
        $total = 0;
        foreach ($projectsQuery->each() as $project) {
            if (! empty($project->work_done))
                $this->work_done .= "<br/><h3>" . $project->project . ' ' . "[" . $project->workTime . "]" . "</h3>" . $project->work_done;
            if (! empty($project->work_pending))
                $this->work_pending .= "<br/><h3>" . $project->project . "</h3>" . $project->work_pending;

            $total += $project->work_time;
        }
        return $total;
    }

    public function todayTicketTime()
    {
        $query = Ticket::getMy($this->created_by_id);

        $query->andWhere([
            'like',
            'DATE(`end_date`)',
            $this->date
        ]);
        $query->andWhere([
            'in',
            'state_id',
            [
                Ticket::STATE_UNDERREVIEW,
                Ticket::STATE_FIXED
            ]
        ]);

        $work_time = $query->sum('actual_time');

        foreach ($query->each() as $ticket) {
            $this->work_done .= $ticket->linkify() . '[' . $ticket->getState() . ']' . "<br/>";
        }

        return $work_time == null ? 0 : $work_time;
    }

    public function todayPermissionTime()
    {
        $query = Permission::getMy($this->created_by_id);

        $query->andWhere([
            'like',
            'DATE(`end_date`)',
            $this->date
        ]);
        $query->andWhere([
            'in',
            'state_id',
            [
                Permission::STATE_UNDERREVIEW,
                Permission::STATE_FIXED
            ]
        ]);

        $work_time = $query->sum('actual_time');

        foreach ($query->each() as $permission) {
            $this->work_done .= $permission->linkify() . '[' . $permission->getState() . ']' . "<br/>";
        }

        return $work_time == null ? 0 : $work_time;
    }

    public function areAllProjectStatusApproved()
    {
        $query = ProjectStatus::find()->where([
            'created_by_id' => $this->created_by_id,
            'date' => $this->date
        ]);

        foreach ($query->each() as $project) {
            if ($project->state_id != ProjectStatus::STATE_APPROVED) {
                return false;
            }
        }
        return true;
    }

    public function getAttendanceRecord()
    {
        return Record::find()->where([
            'day' => $this->date,
            'user_id' => $this->created_by_id
        ])
            ->cache()
            ->one();
    }

    public function getTotalTime($unformatted = false)
    {
        $record = $this->getAttendanceRecord();

        if ($record) {
            if ($unformatted) {
                return $record->total_time;
            }
            return \Yii::$app->formatter->asHours($record->total_time);
        }

        return null;
    }

    public function reviewAndFixWorkDone()
    {
        $projectStatusQuery = $this->getCurrentProjectStatus();

        foreach ($projectStatusQuery->each() as $projectStatus) {
            $projectStatus->reviewAndFixWorkDone();
        }
        $time = 0;
        $time += $this->todayTaskTime();
        $time += $this->todayTicketTime();
        $time += $this->todayPermissionTime();

        if ($time != $this->work_time) {
            self::log($this->work_time . ' ==> work time mismatch found : ' . $time);
            $this->work_time = $time;

            if ($this->work_time < (8.5 * 3600)) {
                self::log($this->work_time . ' < 8:30 hours=' . (8.5 * 3600));
                $this->state_id = UserStatus::STATE_SUBMITTED;
            }
            $this->save();
            Record::statusAttendance($this);
        }
    }
}

