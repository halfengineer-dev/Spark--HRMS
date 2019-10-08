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

/**
 * This is the model class for table "tbl_pms_project_status".
 *
 * @property integer $id
 * @property string $date
 * @property string $release_info
 * @property string $work_done
 * @property string $work_pending
 * @property integer $work_time
 * @property string $rate
 * @property integer $state_id
 * @property integer $type_id
 * @property integer $project_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Project $project
 */
namespace app\modules\pms\models;

use app\models\Feed;
use app\models\User;
use app\modules\gitlab\models\Commit;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use app\models\File;

class ProjectStatus extends \app\components\TActiveRecord
{

    public $totalTime;

    public $avg_rate;

    public function __toString()
    {
        return "Project Status:" . $this->createdBy;
    }

    public function isAllowed()
    {
        if (Yii::$app->user->identity->hasRank(10000))
            return true;

        if (User::hasDepartment("HR") && \Yii::$app->user->identity->hasRank('100'))
            return true;

        if ($this->project->manager_id == Yii::$app->user->identity->id)
            return true;

        return parent::isAllowed();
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
            self::STATE_DRAFT => "default",
            self::STATE_SUBMITTED => "primary",
            self::STATE_APPROVED => "success",
            self::STATE_REJECTED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_DRAFT => "Draft",
            self::STATE_SUBMITTED => "Submit",
            self::STATE_APPROVED => "Approve",
            self::STATE_REJECTED => "Reject"
        ];
    }

    public static function getTypeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getProjectOptions()
    {
        return ArrayHelper::Map(Project::findActive()->all(), 'id', 'title');
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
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
                    'avg_rate'
                ],
                'safe'
            ],
            [
                [
                    'release_info',
                    'work_done',
                    'work_pending'
                ],
                'string'
            ],
            [
                [
                    // 'work_time',
                    'state_id',
                    'type_id'
                    // 'project_id',
                    // 'created_by_id'
                ],
                'integer'
            ],
           /*  [
                [
                    'project_id'
                ],
                'validateProject'
            ], */
            [
                [
                    'work_time'
                ],
                'validateTimeField'
            ],
            [
                [
                    'rate'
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

/*    public function getFiles()
    {
        return $this->hasMany(File::className(), [
            'model_id' => 'id'
        ])->andWhere([
            'model_type' => self::className()
        ]);
    }*/
    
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

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;

        if ($old_state != $this->state_id) {

            switch ($this->state_id) {
                case self::STATE_APPROVED:
                    if ($this->created_by_id == Yii::$app->user->id)
                        return false;
                    if (Yii::$app->user->identity->hasRank("9000")) {
                        return true;
                    }
                   
                    if (User::hasDepartment("HR")) {
                        return true;
                    }
                    break;
                case self::STATE_DRAFT:
                    return false;
                case self::STATE_REJECTED:
                    if ($this->created_by_id == Yii::$app->user->id)
                        return false;
                        if (Yii::$app->user->identity->hasRank("9000")) {
                            return true;
                        }                    
                        if (User::hasDepartment("HR") && !($this->created_by_id == Yii::$app->user->id)) {
                            return true;
                        }
                case self::STATE_SUBMITTED:
                    break;
            }
        }
        return true;
    }

    public function todayProjectWorkTime()
    {
        $work_time = 0;
        $time = 0;
        $date = date('Y-m-d');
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

                $commits = Commit::find()->where([
                    'task_id' => $task->id,
                    'DATE(created_on)' => $date
                ])->all();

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

                if ($timers->count() > 0) {
                    $this->work_done .= $task->getRelatedDataLink('title') . ' [' . $task->created_on . ' ] [' . $task->getPriority($task->priority_id) . ' ] [' . $task->getState($task->state_id) . ']' . "<br/>";
                    if (! empty($commits)) {
                        foreach ($commits as $commit) {
                            $this->work_done .= "<br/>" . "Commits :-" . "<br/>" . $commit->url . "<br/><br/>";
                        }
                    } else {
                        $this->work_done .= "<br/>" . "No commit found." . "<br/>";
                    }
                    foreach ($timers->each() as $timer) {

                        if ($timer->state_id != Timer::STATE_STOP) {
                            $timer->stopTimer();
                        }
                        $time = ($work_time + $timer->work_time);
                        $work_time = $time;
                    }
                }
            }
            $work_time = gmdate("H:i:s", $work_time);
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

    public function getMinutes($times)
    {
        return (strtotime($times) - strtotime('TODAY'));
    }

    public function getWorkTime()
    {
        return gmdate("H:i:s", $this->work_time);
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

            $work_time = gmdate("H:i", $work_time);
        }
        return $work_time;
    }

    public static function getDailyTime($date)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }
        $results = self::find()->select('SUM(work_time) as totalTime')->where([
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

    public static function getWeeklyTime($start_date, $end_date)
    {
        if ($start_date == null || $end_date == null) {
            $start_date = date('Y-m-d', strtotime('monday this week'));
            $end_date = date('Y-m-d', strtotime('+6 days' . $start_date));
        }

        $results = self::find()->select('SUM(work_time) as totalTime')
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
        $results = self::find()->select('SUM(work_time) as totalTime')->where([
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

    public static function getYearlyWorkTime($year)
    {
        if ($year == null) {
            $year = date('Y');
        }
        $results = self::find()->select('SUM(work_time) as totalTime')->where([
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
}
