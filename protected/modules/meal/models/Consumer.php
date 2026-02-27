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

namespace app\modules\meal\models;

use Yii;
use app\models\Feed;
use app\models\User;
use yii\helpers\ArrayHelper;
use app\modules\attendance\models\Event;
use app\modules\attendance\models\Record as AttendanceRecord;
use app\modules\attendance\models\Machine;

/**
 * This is the model class for table "tbl_meal_consumer".
 *
 * @property integer $id
 * @property integer $record_id
 * @property integer $user_id
 * @property integer $type_id
 * @property integer $state_id
 * @property string $in_time
 * @property string $out_time
 * @property integer $is_verified
 * @property string $created_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property Record $record
 * @property User $user
 */
class Consumer extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->user;
    }

    const STATE_IN = 0;

    const STATE_OUT = 1;

    const IS_VERIFIED = 1;

    public static function getStateOptions()
    {
        return [
            self::STATE_IN => "In",
            self::STATE_OUT => "Out"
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
            self::STATE_IN => "success",
            self::STATE_OUT => "primary"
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
            self::STATE_IN => "In",
            self::STATE_OUT => "Out"
        ];
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->user_id)) {
                $this->user_id = self::getCurrentUser();
            }
            if (empty($this->created_on)) {
                $this->created_on = \date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
        } else {
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%meal_consumer}}';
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
                    'record_id',
                    'user_id',
                    'type_id',
                    'state_id',
                    'is_verified',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'in_time',
                    'out_time',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'record_id'
                ],
                'unique',
                'targetAttribute' => [
                    'record_id',
                    'user_id'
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
                    'record_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Record::class,
                'targetAttribute' => [
                    'record_id' => 'id'
                ]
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
            'record_id' => Yii::t('app', 'Record'),
            'user_id' => Yii::t('app', 'User'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'in_time' => Yii::t('app', 'In Time'),
            'out_time' => Yii::t('app', 'Out Time'),
            'is_verified' => Yii::t('app', 'Is Verified'),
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

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRecord()
    {
        return $this->hasOne(Record::class, [
            'id' => 'record_id'
        ])->cache();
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
        $relations['record_id'] = [
            'record',
            'Record',
            'id'
        ];
        $relations['user_id'] = [
            'user',
            'User',
            'id'
        ];
        return $relations;
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_IN => [
                self::STATE_OUT
            ],
            self::STATE_OUT => [
                self::STATE_IN
            ]
        ];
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
        $json['record_id'] = $this->record_id;
        $json['user_id'] = $this->user_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['in_time'] = $this->in_time;
        $json['out_time'] = $this->out_time;
        $json['is_verified'] = $this->is_verified;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // createdBy
            $list = $this->createdBy;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['createdBy'] = $relationData;
            } else {
                $json['createdBy'] = $list;
            }
            // record
            $list = $this->record;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['record'] = $relationData;
            } else {
                $json['record'] = $list;
            }
            // user
            $list = $this->user;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['user'] = $relationData;
            } else {
                $json['user'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/meal/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->record_id = 1;
            $model->user_id = 1;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->in_time = \date('Y-m-d H:i:s');
            $model->out_time = \date('Y-m-d H:i:s');
            $model->is_verified = $faker->text(10);
            $model->save();
        }
    }

    public static function addData($data)
    {
        if (self::find()->count() != 0) {
            return;
        }

        $faker = \Faker\Factory::create();
        foreach ($data as $item) {
            $model = new self();
            $model->loadDefaultValues();

            $model->record_id = isset($item['record_id']) ? $item['record_id'] : 1;

            $model->user_id = isset($item['user_id']) ? $item['user_id'] : 1;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->in_time = isset($item['in_time']) ? $item['in_time'] : \date('Y-m-d H:i:s');

            $model->out_time = isset($item['out_time']) ? $item['out_time'] : \date('Y-m-d H:i:s');

            $model->is_verified = isset($item['is_verified']) ? $item['is_verified'] : $faker->text(10);
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;
        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }

        return User::isUser();
    }

    public function afterSave($insert, $changedAttributes)
    {
        return parent::afterSave($insert, $changedAttributes);
    }

    public static function handleEvent($event)
    {
        // check if Meal record is active
        // check if duplicate event.
        $record = Record::find()->where([
            'day' => $event->date
        ])->one();
        if (empty($record)) {
            return null;
        }
        $model = Consumer::find()->where([
            'user_id' => $event->user_id,
            'record_id' => $record->id,
            'state_id' => Consumer::STATE_IN
        ])->one();
        if ($model == null && $event->isCafeteria()) {
            $model = new Consumer();
            $model->record_id = $record->id;
            $model->user_id = $event->user_id;
            $model->state_id = self::STATE_IN;
            $model->in_time = \date('Y-m-d H:i:s');
            $model->type_id = $event->user->role_id;
            if (!$model->save()) {
                return $model->getErrors();               
            } else {
                return 'Enjoy Your Meal';
            }
        }

        // Outs the consumer only if consumer is already IN
        if ($model && $model->state_id == Consumer::STATE_IN) {

            $model->state_id = Consumer::STATE_OUT;
            $model->out_time = \date('Y-m-d H:i:s');
            $model->save();
            return 'Thank you';
        }
        return null;
    }

    public static function getTodayCount()
    {
        $record = Record::getCurrent();
        if (! $record) {
            return 0;
        }

        return $record->getConsumers();
    }

    public static function getInStateCount($state_id = Consumer::STATE_OUT)
    {
        $record = Record::getCurrent();
        if (! $record) {
            return 0;
        }

        $consumers = $record->getConsumers()->andWhere([
            'state_id' => $state_id
        ]);
        return $consumers->count();
    }

    public static function today()
    {
        $data = [];

        $data['total'] = (int) AttendanceRecord::getPresentInOffice()->count();
        $data['completed'] = (int) self::getInStateCount();
        $data['in'] = (int) self::getInStateCount(Consumer::STATE_IN);
        // handled -ve value
        $data['availability'] = (90 - $data['in'] > 0) ? 90 - $data['in'] : 0;
        $data['pending'] = $data['total'] - ($data['completed'] + $data['in']);
        return $data;
    }
}
