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

use app\models\Feed;
use app\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\data\ArrayDataProvider;

/**
 * This is the model class for table "tbl_pms_timer".
 *
 * @property integer $id
 * @property integer $work_time
 * @property integer $task_id
 * @property integer $state_id
 * @property string $created_on
 * @property string $stopped_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Task $task
 */
class Timer extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->id . ':' . $this->task;
    }

    public static function getTaskOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    const STATE_START = 0;

    const STATE_STOP = 1;

    public static function getStateOptions()
    {
        return [
            self::STATE_START => "Running",
            self::STATE_STOP => "Stopped"
            // self::STATE_DELETED => "Deleted"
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
            self::STATE_START => "success",
            self::STATE_STOP => "danger"
        ];
    }

    public function getStateBadge($onlyClass = false)
    {
        $list = self::getStateBadgeClassList();
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_START => "Start",
            self::STATE_STOP => "Stop"
            // self::STATE_DELETED => "Delete"
        ];
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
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
        return '{{%pms_timer}}';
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

                    'task_id',
                    'state_id',
                    'created_on',

                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'work_time',
                    'task_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'stopped_on',
                    'work_time',
                    'created_on',
                    'stopped_on',
                    'totalTimerTime'
                ],
                'safe'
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
                    'task_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Task::class,
                'targetAttribute' => [
                    'task_id' => 'id'
                ]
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
            'work_time' => Yii::t('app', 'Work Time'),
            'task_id' => Yii::t('app', 'Task'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On'),
            'stopped_on' => Yii::t('app', 'Stopped On'),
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
    public function getTask()
    {
        return $this->hasOne(Task::class, [
            'id' => 'task_id'
        ])->cache();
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
        $relations['task_id'] = [
            'task',
            'Task',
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
        // TODO : start here

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['work_time'] = $this->work_time;
        $json['task_id'] = $this->task_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        $json['stopped_on'] = $this->stopped_on;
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
            // task
            $list = $this->task;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['task'] = $relationData;
            } else {
                $json['Task'] = $list;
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

            $model->work_time = \Helper::faker()->text(10);
            $model->task_id = 1;
            $model->state_id = 0;
            $model->stopped_on = \Helper::faker()->dateTime($max = 'now', $timezone = null);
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

            $model->work_time = isset($item['work_time']) ? $item['work_time'] : \Helper::faker()->text(10);

            $model->task_id = isset($item['task_id']) ? $item['task_id'] : 1;
            $model->state_id = self::STATE_ACTIVE;

            $model->stopped_on = isset($item['stopped_on']) ? $item['stopped_on'] : \Helper::faker()->dateTime($max = 'now', $timezone = null);
            $model->save();
        }
    }

    public static function start($model)
    {
        $alreadyRunning = null;
        $timersQuery = self::find()->where([
            'state_id' => self::STATE_START,
            'task_id' => $model->id,
            'created_by_id' => User::getCurrentUser()
        ]);
        $alreadyRunning = $timersQuery->one();
        if ($alreadyRunning) {
            foreach ($timersQuery->each() as $timer_model) {

                Yii::debug($timer_model->id . "Timer start - Stop Timer");
                if ($alreadyRunning->id != $timer_model->id) {
                    $timer_model->stopTimer();
                }
            }
            return $alreadyRunning;
        }

        $userTimersQuery = self::find()->andWhere([
            'state_id' => self::STATE_START,
            'created_by_id' => User::getCurrentUser()
        ]);

        foreach ($userTimersQuery->each() as $user_timer) {
            $user_timer->stopTimer();
        }

        $timer = new Timer();
        $timer->created_on = date('Y-m-d H:i:s');
        $timer->task_id = $model->id;
        $timer->state_id = self::STATE_START;
        $timer->work_time = "0";
        $timer->stopped_on = date('Y-m-d H:i:s');
        $timer->save();

        if ($model->state_id != Task::STATE_INPROGRESS) {
            $model->state_id = Task::STATE_INPROGRESS;
            $model->save();
        }

        return true;
    }

    public static function stop($model)
    {
        $timersQuery = self::find()->where([
            'state_id' => self::STATE_START,
            'task_id' => $model->id
        ]);
        $count = $timersQuery->count();
        foreach ($timersQuery->each() as $timer) {
            $count --;
            Yii::debug($timer->id . "Timer start - Stop Timer");

            $timer->stopTimer();
            if ($count > 0) {
                $timer->delete();
            }
        }

        return true;
    }

    public function calculateWorkTime()
    {
        $this->stopped_on = date('Y-m-d H:i:s');

        $start = new \DateTime($this->created_on);
        $stop = new \DateTime($this->stopped_on);

        $hours = (($start->diff($stop)->h) * 3600);
        $minutes = (($start->diff($stop)->i) * 60);
        $seconds = $start->diff($stop)->s;

        $this->work_time = $hours + $minutes + $seconds;
        return $this->work_time;
    }

    public function stopTimer()
    {
        if ($this->state_id != self::STATE_STOP) {
            $this->state_id = self::STATE_STOP;
            $this->calculateWorkTime();
            if ($this->work_time == 0) {
                $this->delete();
            } else {
                $this->save();
            }

            $model = $this->task;

            if ($model) {

                $model->updateActualTime(true);
            }
        }
    }

    public function getWorkTime()
    {
        return Yii::$app->formatter->asHours($this->work_time);
    }

    public static function teamTimers()
    {
        $query = self::find()->alias('t');

        $query->joinWith('createdBy as u');

        $query->andFilterWhere([
            't.state_id' => self::STATE_START
        ]);
        $query->andFilterWhere([
            'u.state_id' => User::STATE_ACTIVE
        ]);

        $query->andWhere([
            'DATE(t.created_on)' => date('Y-m-d')
        ]);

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

    public static function teamNoTimers()
    {
        $usersQuery = User::find()->alias('u')->joinWith('role as r');

        $usersQuery->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ])->andWhere([
            'not in',
            'r.rank_id',
            [
                1,
                100000
            ]
        ]);
        $usersQuery->orderBy([
            'u.type_id' => SORT_DESC,
            'u.last_visit_time' => SORT_DESC
        ]);
        // $usersQuery->andWhere([
        // 'DATE(`last_visit_time`)',
        // date('Y-m-d')
        // ]);

        $not_running_timers = [];

        foreach ($usersQuery->each() as $user) {
            if ($user->getTodayTimersCount() == 0) {

                $not_running_timers[] = $user;
            }
        }

        $dataProvider = new ArrayDataProvider([
            'allModels' => $not_running_timers
        ]);
        return $dataProvider;
    }

    public static function getCurrentTimer()
    {
        $timer = self::find()->where([
            'created_by_id' => User::getCurrentUser(),
            'state_id' => self::STATE_START
        ])->one();

        return $timer;
    }

    protected function processFeed($insert, $changedAttributes)
    {
        // Skipp for now
    }

    public function isActive()
    {
        return ($this->state_id == self::STATE_START);
    }
}
