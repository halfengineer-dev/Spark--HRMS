<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */

namespace app\modules\attendance\models;

use app\models\Feed;
use app\models\User;
use Yii;

/**
 * This is the model class for table "tbl_attendance_event".
 *
 * @property integer $id
 * @property integer $type_id
 * @property string $date
 * @property string $time
 * @property integer $machine_event_id
 * @property integer $state_id
 * @property integer $user_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property User $user
 */
class Event extends \app\components\TActiveRecord
{

    const STATE_NOT_ALLOWED = 0;

    const STATE_ALLOWED = 1;

    const TYPE_IN = 0;

    const TYPE_OUT = 1;

    const TYPE_EXTRA = 2;

    public function __toString()
    {
        if ($this->date && $this->time) {
            return (string) $this->user . ':' . $this->getType() . ':' . date('Y-m-d', strtotime($this->date)) . ' ' . date('H:i a', strtotime($this->time));
        }
        return (string) $this->user;
    }

    public static function getTypeOptions()
    {
        return [
            self::TYPE_IN => "In",
            self::TYPE_OUT => "Out",
            self::TYPE_EXTRA => "Lunch"
        ];
    }

    public function getTypeBadge()
    {
        $list = [
            self::TYPE_IN => "success",
            self::TYPE_OUT => "danger",
            self::TYPE_EXTRA => "warning"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getType(), [
            'class' => 'badge bg-' . $list[$this->type_id]
        ]) : 'Not Defined';
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getMachineEventOptions()
    {
        return self::listData(Machine::findActive()->all());
    }

    public function getMachineEvent()
    {
        return $this->hasOne(Machine::class, [
            'id' => 'machine_event_id'
        ])->cache();
    }

    public static function getStateOptions()
    {
        return [
            self::STATE_ALLOWED => "Allowed",
            self::STATE_NOT_ALLOWED => "Not Allowed"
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
            self::STATE_ALLOWED => "success",
            self::STATE_NOT_ALLOWED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_ALLOWED => "Allowed",
            self::STATE_NOT_ALLOWED => "Not Allowed"
        ];
    }

    public static function getUserOptions()
    {
        return User::getActiveUsers();
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->user_id)) {
                $this->user_id = self::getCurrentUser();
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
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
        return '{{%attendance_event}}';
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
                    'type_id',
                    'date',
                    'time',
                    'machine_event_id',
                    'user_id',
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'type_id',
                    'machine_event_id',
                    'state_id',
                    'user_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'date',
                    'time',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'user_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => [
                    'user_id' => 'id'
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
            'type_id' => Yii::t('app', 'Type'),
            'date' => Yii::t('app', 'Date'),
            'time' => Yii::t('app', 'Time'),
            'machine_event_id' => Yii::t('app', 'Machine Event'),
            'state_id' => Yii::t('app', 'State'),
            'user_id' => Yii::t('app', 'User'),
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
        return $this->hasOne(User::class, [
            'id' => 'created_by_id'
        ])->cache();
    }

    public function getFeeds()
    {
        return $this->hasMany(Feed::class, [
            'model_id' => 'id'
        ])->andWhere([
            'model_type' => self::class
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, [
            'id' => 'user_id'
        ])->cache();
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
        $relations['user_id'] = [
            'user',
            'User',
            'id'
        ];
        return $relations;
    }

    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }
        // TODO : start here
        return true;
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        // TODO : start here

        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;
        if ($insert || $old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_ALLOWED:
                    Record::markFromFeeds($this->date, $this->user);
                    break;
            }
        }
        if ($insert) {
            Yii::$app->cache->set('Last_event' . $this->machine_event_id, $this->id);
            if ($this->machineEvent) {

                $this->machineEvent->notifyGate($this->id);
            }
        }

        return parent::afterSave($insert, $changedAttributes);
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['type_id'] = $this->type_id;
        $json['date'] = $this->date;
        $json['time'] = $this->time;
        $json['machine_event_id'] = $this->machine_event_id;
        $json['state_id'] = $this->state_id;
        $json['user_id'] = $this->user_id;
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
            // user
            $list = $this->user;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['user'] = $relationData;
            } else {
                $json['user'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/attendance/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i++) {
            $model = new self();

            $model->type_id = 0;
            $model->date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->time = $faker->time($format = 'H:i:s', $max = 'now');
            $model->machine_event_id = 1;
            $model->state_id = $states[rand(0, count($states))];
            $model->user_id = 1;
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

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;

            $model->date = isset($item['date']) ? $item['date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->time = isset($item['time']) ? $item['time'] : $faker->time($format = 'H:i:s', $max = 'now');

            $model->machine_event_id = isset($item['machine_event_id']) ? $item['machine_event_id'] : 1;
            $model->state_id = self::STATE_ALLOWED;

            $model->user_id = isset($item['user_id']) ? $item['user_id'] : 1;
            if (!$model->save()) {
                self::log($model->getErrorsString());
            }
        }
    }

    protected function processFeed($insert, $changedAttributes)
    {
        // Skipp for now
    }

    public function lastEvent($m = 1)
    {
        return Event::findActive()->andWhere([
            'user_id' => $this->user_id,
            'type_id' => $this->type_id,
            'machine_event_id' => $this->machine_event_id
        ])->andWhere([
            '>=',
            'created_on',
            date("Y-m-d H:i:s", strtotime("-" . $m . ' minutes'))
        ]);
    }

    public function getPreviousEvents()
    {
        $query = $this->getPreviousEventsAll()->andWhere([
            'not in',
            'id',
            [
                $this->id
            ]
        ]);
        return $query;
    }

    public function getPreviousEventsAll()
    {
        $query = self::find()->where([
            'user_id' => $this->user_id,
            'date' => $this->date
        ]);
        return $query;
    }

    public function getEventDifference($total = false)
    {
        $event = $this->getEventTypeOff();

        if (!empty($event)) {

            if ($event->type_id == Event::TYPE_OUT) {
                $diff = strtotime($this->time) - strtotime($event->time);
                if ($total) {
                    return $diff;
                }
                return \Yii::$app->formatter->asHours($diff);
            }
        }
    }

    public function getEventDiff()
    {
        $event = $this->getEventTypeOff();

        if (!empty($event)) {
            $diff = strtotime($this->time) - strtotime($event->time);
            \Yii::info(' This Time:' . $diff);
            return \Yii::$app->formatter->asHours($diff);
        }
    }

    public function getEventTypeOff()
    {
        $typeOff = $this->type_id == self::TYPE_OUT ? self::TYPE_IN : self::TYPE_OUT;
        $event = $this->getPreviousEvents()
            ->andWhere([
                '<',
                'id',
                $this->id
            ])
            ->andWhere([
                'type_id' => $typeOff
            ])
            ->orderBy('id DESC')
            ->one();

        return $event;
    }

    public function isAllowed()
    {
        if (User::isAdmin() || User::hasDepartment('HR') || User::hasRankGreaterThan(5000)) {
            return true;
        }
        return false;
    }

    public function isCafeteria()
    {
        return $this->machineEvent->isCafeteria();
    }
}
