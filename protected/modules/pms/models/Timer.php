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
        return (string) $this->work_time;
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
            self::STATE_START => "Start",
            self::STATE_STOP => "Stop"
            // self::STATE_DELETED => "Deleted"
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
            self::STATE_START => "default",
            self::STATE_STOP => "success"
            // self::STATE_DELETED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_START => "start",
            self::STATE_STOP => "stop"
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
                'targetClass' => User::className(),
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
                'targetClass' => Task::className(),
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
        return $this->hasOne(User::className(), [
            'id' => 'created_by_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTask()
    {
        return $this->hasOne(Task::className(), [
            'id' => 'task_id'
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
        $timer_models = self::find()->where([
            'state_id' => self::STATE_START,
            'task_id' => $model->id
        ]);

        if ($timer_models != null) {
            foreach ($timer_models->each() as $timer_model) {
                // Yii::log ( CVarDumper::DumpAsString ( $timer_model ), CLogger::LEVEL_WARNING, "Timer start - Stop Timer" );
                $timer_model->stopTimer();
            }
        }

        $user_timers = self::find()->andWhere([
            'state_id' => self::STATE_START,
            'created_by_id' => Yii::$app->user->id
        ]);
        if (! empty($user_timers)) {
            foreach ($user_timers->each() as $user_timer) {
                // Yii::log ( CVarDumper::DumpAsString ( $user_timer ), CLogger::LEVEL_WARNING, "Timer start - Stop Timer" );
                $user_timer->stopTimer();
            }
        }

        $timer = new Timer();
        $timer->created_on = date('Y-m-d H:i:s');
        $timer->task_id = $model->id;
        $timer->state_id = self::STATE_START;
        $timer->work_time = "0";
        $timer->stopped_on = date('Y-m-d H:i:s');
        $timer->save();

        $task_model = Task::find()->andWhere([
            'id' => $model->id
        ])->one();

        if ($task_model->state_id != Task::STATE_INPROGRESS) {
            $task_model->state_id = Task::STATE_INPROGRESS;
            $task_model->save();
        }

        return true;
    }

    public static function stop($model)
    {
        $timers = self::find()->where([
            'state_id' => self::STATE_START,
            'task_id' => $model->id
        ]);

        if ($timers != null) {
            foreach ($timers->each() as $timer) {
                $timer->stopTimer();
            }
        }
        return true;
    }

    public function stopTimer()
    {
        if ($this->state_id != self::STATE_STOP) {
            $this->stopped_on = date('Y-m-d H:i:s');

            $this->state_id = self::STATE_STOP;
            $start = new \DateTime($this->created_on);
            $stop = new \DateTime($this->stopped_on);

            $hours = (($start->diff($stop)->h) * 3600);
            $minutes = (($start->diff($stop)->i) * 60);
            $seconds = $start->diff($stop)->s;

            $this->work_time = $hours + $minutes + $seconds;
            if ($this->work_time == '0') {
                $this->delete();
            } else {
                $this->save();
            }

            $model = Task::find()->where([
                'id' => $this->task_id
            ])->one();

            $time = self::getTotalWorkTime($model);
            if ($model) {

                $model->updateAttributes([
                    'actual_time' => $time
                ]);
            }
        }
    }

    public static function getTotalWorkTime($model)
    {
        $work_time = 0;
        $time = 0;
        $query = self::find()->where([
            'task_id' => $model->id
        ]);

        if ($query != null) {
            foreach ($query->each() as $timer) {
                $time = $work_time + $timer->work_time;
                $work_time = $time;
            }
        }
        return $work_time;
    }

    public function getWorkTime()
    {
        return gmdate("H:i:s", $this->work_time);
    }

    public function teamTimers()
    {
        $query = self::find()->alias('t');

        $query->andFilterWhere([
            't.work_time' => $this->work_time,
            't.task_id' => $this->task_id,
            't.state_id' => self::STATE_START,
            't.stopped_on' => $this->stopped_on
        ]);

        $users = User::findActive();
        $ids = [];
        foreach ($users->each() as $user) {
            $ids[] = $user->id;
        }
        $query->andWhere([
            'in',
            't.created_by_id',
            $ids
        ]);
        $query->joinWith('createdBy as u');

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

    public function teamNoTimers()
    {
        $users = User::findActive();

        $not_running_timers = [];

        foreach ($users->each() as $user) {
            if ($user->todayTimer == null) {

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
            'created_by_id' => Yii::$app->user->id,
            'state_id' => self::STATE_START
        ])->one();

        return $timer;
    }
    protected function processFeed($insert, $changedAttributes)
    {
        //Skipp for now
    }
}
