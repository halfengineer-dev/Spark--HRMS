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
namespace app\modules\helpdesk\models;

use app\models\User;
use app\modules\pms\models\Task;
use Yii;

/**
 * This is the model class for table "tbl_helpdesk_timer".
 *
 * @property integer $id
 * @property integer $work_time
 * @property integer $helpdesk_id
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property string $stopped_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Ticket $ticket
 */
class Timer extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->work_time;
    }

    public static function getTicketOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
        // return ArrayHelper::Map ( Ticket::findActive ()->all (), 'id', 'title' );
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

    const STATE_START = 0;

    const STATE_STOP = 1;

    public static function getStateOptions()
    {
        return [
            self::STATE_START => "Start",
            self::STATE_STOP => "Stop"
            // self::STATE_DELETED => "Deleted",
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
            self::STATE_START => "secondary",
            self::STATE_STOP => "success"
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
                $this->created_by_id = self::getCurrentUser();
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
        return '{{%helpdesk_timer}}';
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
                    'work_time',
                    'helpdesk_id',
                    'created_on',
                    'stopped_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'work_time',
                    'helpdesk_id',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on',
                    'stopped_on'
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
                    'helpdesk_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Ticket::class,
                'targetAttribute' => [
                    'helpdesk_id' => 'id'
                ]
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
            'work_time' => Yii::t('app', 'Work Time'),
            'helpdesk_id' => Yii::t('app', 'Ticket'),
            'type_id' => Yii::t('app', 'Type'),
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
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTicket()
    {
        return $this->hasOne(Ticket::class, [
            'id' => 'helpdesk_id'
        ]);
    }

    public function getTasks()
    {
        return $this->hasMany(Task::class, [
            'project_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['feeds'] = [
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
        $relations['helpdesk_id'] = [
            'ticket',
            'Ticket',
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

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['work_time'] = $this->work_time;
        $json['helpdesk_id'] = $this->helpdesk_id;
        $json['type_id'] = $this->type_id;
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
                $json['createdBy'] = $list;
            }
            // ticket
            $list = $this->ticket;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['ticket'] = $relationData;
            } else {
                $json['ticket'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/helpdesk/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->work_time = $faker->text(10);
            $model->helpdesk_id = 1;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->stopped_on = $faker->dateTime($max = 'now', $timezone = null);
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

            $model->work_time = isset($item['work_time']) ? $item['work_time'] : $faker->text(10);

            $model->helpdesk_id = isset($item['helpdesk_id']) ? $item['helpdesk_id'] : 1;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->stopped_on = isset($item['stopped_on']) ? $item['stopped_on'] : $faker->dateTime($max = 'now', $timezone = null);
            if (! $model->save()) {
                self::log($model->getErrorsString());
            }
        }
    }

    public static function start($model)
    {
        $timer_models = self::find()->where([
            'state_id' => self::STATE_START,
            'helpdesk_id' => $model->id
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
        $timer->helpdesk_id = $model->id;
        $timer->state_id = self::STATE_START;
        $timer->work_time = "0";
        $timer->stopped_on = date('Y-m-d H:i:s');
        $timer->save();

        $ticket_model = Ticket::findOne($model->id);

        if ($ticket_model->state_id != Ticket::STATE_INPROGRESS) {
            $ticket_model->state_id = Ticket::STATE_INPROGRESS;
            $ticket_model->save();
        }

        return true;
    }

    public static function stop($model)
    {
        $timers = self::find()->where([
            'state_id' => self::STATE_START,
            'helpdesk_id' => $model->id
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

            $model = Ticket::find()->where([
                'id' => $this->helpdesk_id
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
            'helpdesk_id' => $model->id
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
        return Yii::$app->formatter->asHours($this->work_time);
    }
}


