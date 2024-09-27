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
namespace app\modules\employee\models;

use app\models\User;
use Yii;

/**
 * This is the model class for table "tbl_employee_roaster".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $start_time
 * @property string $lunch_start_time
 * @property string $lunch_end_time
 * @property string $end_time
 * @property integer $working_in_night_shift
 * @property integer $time_tracking_required
 * @property string $working_hours
 * @property string $effective_from_date
 * @property string $effective_till_date
 * @property integer $leaves_allowed
 * @property integer $no_saturday_working
 * @property integer $is_payable
 * @property integer $is_on_site
 * @property integer $is_status_required
 * @property integer $is_attendance_required
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $manager_id
 * @property integer $created_by_id //=== Related data ===//
 * @property User $createdBy
 * @property User $manager
 * @property User $user
 */
class Roaster extends \app\components\TActiveRecord
{

    const PAYABLE = 1;

    const NOT_PAYABLE = 0;

    public function __toString()
    {
        if (! empty($this->start_time) && ! empty($this->end_time)) {
            return (string) $this->user . ':' . date("h:i A", strtotime($this->start_time)) . ' - ' . date("h:i A", strtotime($this->end_time));
        }
        return (string) $this->user;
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

    public function getWorkType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->is_on_site]) ? $list[$this->is_on_site] : 'Not Defined';
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "Invalid",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Deleted"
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
            self::STATE_INACTIVE => "secondary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_INACTIVE => "Deactivate",
            self::STATE_ACTIVE => "Activate",
            self::STATE_DELETED => "Delete"
        ];
    }

    public static function getUserOptions()
    {
        return self::listData(Profile::findActive()->all());
    }

    public static function getManagerOptions()
    {
        return self::listData(User::getUsersByRank(1000)->all());
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;
        if ($insert || $old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_INACTIVE:
                    break;
                case self::STATE_ACTIVE:
                    Roaster::updateAll([
                        'state_id' => Roaster::STATE_DELETED
                    ], [
                        'AND',
                        [
                            'user_id' => $this->user_id
                        ],
                        [
                            '!=',
                            'id',
                            $this->id
                        ]
                    ]);
                    break;
            }
        }
        return parent::afterSave($insert, $changedAttributes);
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
            if (empty($this->manager_id)) {
                $this->manager_id = self::getCurrentUser();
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
        return '{{%employee_roaster}}';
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
                    'user_id',
                    'start_time',
                    'lunch_start_time',
                    'lunch_end_time',
                    'end_time',
                    'working_hours',
                    'created_on',
                    'manager_id',
                    'created_by_id',
                    'is_payable'
                ],
                'required'
            ],
            [
                [
                    'user_id',
                    'working_in_night_shift',
                    'time_tracking_required',
                    'leaves_allowed',
                    'no_saturday_working',
                    'is_on_site',
                    'type_id',
                    'state_id',
                    'manager_id',
                    'created_by_id',
                    'is_status_required',
                    'is_attendance_required'
                ],
                'integer'
            ],

            [
                [
                    'start_time',
                    'lunch_start_time',
                    'lunch_end_time',
                    'effective_from_date',
                    'effective_till_date',
                    'end_time',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'working_hours'
                ],
                'string',
                'max' => 128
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
                    'manager_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => [
                    'manager_id' => 'id'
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
                    'working_in_night_shift',
                    'leaves_allowed',
                    'is_on_site',
                    'working_hours'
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
            'user_id' => Yii::t('app', 'User'),
            'start_time' => Yii::t('app', 'Start Time'),
            'lunch_start_time' => Yii::t('app', 'Lunch Start Time'),
            'lunch_end_time' => Yii::t('app', 'Lunch End Time'),
            'end_time' => Yii::t('app', 'End Time'),
            'working_in_night_shift' => Yii::t('app', 'Working In Night Shift'),
            'time_tracking_required' => Yii::t('app', 'Time Tracking Required'),
            'working_hours' => Yii::t('app', 'Working Hours'),
            'effective_from_date' => Yii::t('app', 'Effective From Date'),
            'effective_till_date' => Yii::t('app', 'Effective Till Date'),
            'leaves_allowed' => Yii::t('app', 'Leaves Allowed'),
            'no_saturday_working' => Yii::t('app', 'No Saturday Working'),
            'is_on_site' => Yii::t('app', 'Is On Site'),
            'is_status_required' => Yii::t('app', 'Is Status Required'),
            'is_attendance_required' => Yii::t('app', 'Is Attendance Required'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On'),
            'is_payable' => Yii::t('app', 'Is Saturday Payable'),
            'manager_id' => Yii::t('app', 'Manager'),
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
    public function getManager()
    {
        return $this->hasOne(User::class, [
            'id' => 'manager_id'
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

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;

        if (User::hasDepartment("HR")) {
            return true;
        }
        if (\Yii::$app->user->id == $this->user_id) {
            return true;
        }
        return false;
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
        $relations['manager_id'] = [
            'manager',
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

        if (! User::hasAccess(1000, 'HR')) {
            return false;
        }

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['user_id'] = $this->user_id;
        $json['start_time'] = $this->start_time;
        $json['lunch_start_time'] = $this->lunch_start_time;
        $json['lunch_end_time'] = $this->lunch_end_time;
        $json['end_time'] = $this->end_time;
        $json['working_in_night_shift'] = $this->working_in_night_shift;
        $json['time_tracking_required'] = $this->time_tracking_required;
        $json['working_hours'] = $this->working_hours;
        $json['effective_from_date'] = $this->effective_from_date;
        $json['effective_till_date'] = $this->effective_till_date;
        $json['leaves_allowed'] = $this->leaves_allowed;
        $json['no_saturday_working'] = $this->no_saturday_working;
        $json['is_on_site'] = $this->is_on_site;
        $json['is_status_required'] = $this->is_status_required;
        $json['is_attendance_required'] = $this->is_attendance_required;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        $json['manager_id'] = $this->manager_id;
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
            // manager
            $list = $this->manager;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['manager'] = $relationData;
            } else {
                $json['manager'] = $list;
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
        return '/employee/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->user_id = 1;
            $model->start_time = $faker->time($format = 'H:i:s', $max = 'now');
            $model->lunch_start_time = $faker->time($format = 'H:i:s', $max = 'now');
            $model->lunch_end_time = $faker->time($format = 'H:i:s', $max = 'now');
            $model->end_time = $faker->time($format = 'H:i:s', $max = 'now');
            $model->working_in_night_shift = $faker->boolean;
            $model->time_tracking_required = $faker->text(10);
            $model->working_hours = $faker->text(10);
            $model->leaves_allowed = $faker->text(10);
            $model->no_saturday_working = $faker->text(10);
            $model->is_on_site = $faker->text(10);
            $model->is_status_required = $faker->text(10);
            $model->is_attendance_required = $faker->text(10);
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->manager_id = 1;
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

            $model->user_id = isset($item['user_id']) ? $item['user_id'] : 1;

            $model->start_time = isset($item['start_time']) ? $item['start_time'] : $faker->time($format = 'H:i:s', $max = 'now');

            $model->lunch_start_time = isset($item['lunch_start_time']) ? $item['lunch_start_time'] : $faker->time($format = 'H:i:s', $max = 'now');

            $model->lunch_end_time = isset($item['lunch_end_time']) ? $item['lunch_end_time'] : $faker->time($format = 'H:i:s', $max = 'now');

            $model->end_time = isset($item['end_time']) ? $item['end_time'] : $faker->time($format = 'H:i:s', $max = 'now');

            $model->working_in_night_shift = isset($item['working_in_night_shift']) ? $item['working_in_night_shift'] : $faker->boolean;

            $model->time_tracking_required = isset($item['time_tracking_required']) ? $item['time_tracking_required'] : $faker->text(10);

            $model->working_hours = isset($item['working_hours']) ? $item['working_hours'] : $faker->text(10);

            $model->leaves_allowed = isset($item['leaves_allowed']) ? $item['leaves_allowed'] : $faker->text(10);

            $model->no_saturday_working = isset($item['no_saturday_working']) ? $item['no_saturday_working'] : $faker->text(10);

            $model->is_on_site = isset($item['is_on_site']) ? $item['is_on_site'] : $faker->boolean;

            $model->is_status_required = isset($item['is_status_required']) ? $item['is_status_required'] : $faker->boolean;

            $model->is_attendance_required = isset($item['is_attendance_required']) ? $item['is_attendance_required'] : $faker->boolean;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->manager_id = isset($item['manager_id']) ? $item['manager_id'] : 1;
            $model->save();
        }
    }

    public function loadDefaultValues($skipIfSet = true)
    {
        parent::loadDefaultValues();
        $this->start_time = '09:00';
        $this->lunch_start_time = '13:30';
        $this->lunch_end_time = '14:15';
        $this->end_time = '18:30';
        $this->working_in_night_shift = 0;
        $this->time_tracking_required = 1;
        $this->working_hours = '09:30';
        $this->leaves_allowed = 1;
        $this->no_saturday_working = 0;
        $this->is_on_site = 0;
        $this->is_status_required = 1;
        $this->is_attendance_required = 1;
        $this->type_id = 0;
        $this->state_id = self::STATE_ACTIVE;
        return $this;
    }

    public static function add($user)
    {
        if (! $user->isActive()) {
            // dont create new if user is inactive
            return null;
        }
        $old = self::find()->where([
            'user_id' => $user->id
        ])
            ->orderBy('id DESC')
            ->one();

        $model = new self();
        $model->loadDefaultValues();

        if ($old) {
            $model->start_time = $old->start_time;
            $model->lunch_start_time = $old->lunch_start_time;
            $model->lunch_end_time = $old->lunch_end_time;
            $model->end_time = $old->end_time;
            $model->working_in_night_shift = $old->working_in_night_shift;
            $model->time_tracking_required = $old->time_tracking_required;
            $model->working_hours = $old->working_hours;
            $model->leaves_allowed = $old->leaves_allowed;
            $model->no_saturday_working = $old->no_saturday_working;
            $model->is_on_site = $old->is_on_site;
        }
        $model->user_id = $user->id;
        $model->effective_from_date = date('Y-m-d');
        $model->state_id = Roaster::STATE_ACTIVE;
        $model->manager_id = $user->department->manager_id;
        $model->save();
        return $model;
    }

    /**
     * Returns Previous Attendance Records
     *
     * @return
     */
    public function getPrevious()
    {
        $query = self::find()->where([
            'user_id' => $this->user_id
        ])->andWhere([
            'not in',
            'id',
            [
                $this->id
            ]
        ]);
        return $query;
    }
}
