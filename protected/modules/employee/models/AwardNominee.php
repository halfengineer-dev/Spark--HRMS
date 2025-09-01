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
use app\modules\attendance\models\Record;
use app\modules\review\models\Feedback;
use app\modules\review\models\Goal;
use Yii;

/**
 * This is the model class for table "tbl_employee_award_nominee".
 *
 * @property integer $id
 * @property integer $event_id
 * @property integer $award_type_id
 * @property integer $employee_id
 * @property integer $recommended_by_id
 * @property integer $attendance
 * @property integer $review_rating
 * @property integer $overall_rating
 * @property integer $type_id
 * @property integer $state_id
 * @property string $remark
 * @property string $created_on
 * @property integer $created_by_id
 * @property AwardType $awardType
 * @property User $createdBy
 * @property Profile $employee
 * @property AwardEvent $event
 * @property Profile $recommendedBy
 */
class AwardNominee extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->employee;
    }

    public static function getEventOptions()
    {
        return self::listData(AwardEvent::findActive()->all());
    }

    public static function getAwardTypeOptions()
    {
        return self::listData(AwardType::findActive()->all());
    }

    public static function getEmployeeOptions()
    {
        return self::listData(Profile::findActive()->all());
    }

    public static function getEmployeesOptions()
    {
        return self::listData(Profile::findActive()->andWhere([
            'not in',
            'id',
            \Yii::$app->user->id
        ])->all());
    }

    public static function getRecommendedByOptions()
    {
        return self::listData(Profile::findActive()->all());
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

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    const STATE_NOMINATED = 3;

    const STATE_CANCELLED = 4;

    const STATE_REJECTED = 5;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Deleted",
            self::STATE_NOMINATED => "Nominated",
            self::STATE_REJECTED => "Rejected",
            self::STATE_CANCELLED => "Cancelled"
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
            self::STATE_INACTIVE => "secondary",
            self::STATE_ACTIVE => "primary",
            self::STATE_DELETED => "danger",
            self::STATE_NOMINATED => "success",
            self::STATE_REJECTED => "warning",
            self::STATE_CANCELLED => "danger"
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
        if (User::hasDepartment('HR') && User::hasRankGreaterThan(5000)) {
            return [
                self::STATE_INACTIVE => [
                    self::STATE_ACTIVE,
                    self::STATE_NOMINATED,
                    self::STATE_REJECTED,
                    self::STATE_CANCELLED
                ],
                self::STATE_ACTIVE => [
                    self::STATE_NOMINATED,
                    self::STATE_REJECTED,
                    self::STATE_CANCELLED,
                    self::STATE_DELETED
                ],
                self::STATE_DELETED => [
                    self::STATE_ACTIVE,
                    self::STATE_NOMINATED,
                    self::STATE_REJECTED,
                    self::STATE_CANCELLED
                ],
                self::STATE_NOMINATED => [
                    self::STATE_ACTIVE,
                    self::STATE_REJECTED,
                    self::STATE_CANCELLED,
                    self::STATE_DELETED
                ],
                self::STATE_CANCELLED => [
                    self::STATE_ACTIVE,
                    self::STATE_NOMINATED,
                    self::STATE_REJECTED,
                    self::STATE_DELETED
                ],
                self::STATE_REJECTED => [
                    self::STATE_ACTIVE,
                    self::STATE_NOMINATED,
                    self::STATE_CANCELLED,
                    self::STATE_DELETED
                ]
            ];
        }
        return [
            self::STATE_INACTIVE => [
                self::STATE_ACTIVE,
                self::STATE_NOMINATED,
                self::STATE_CANCELLED
            ],
            self::STATE_ACTIVE => [
                self::STATE_CANCELLED
            ],
            self::STATE_DELETED => [
                self::STATE_ACTIVE,
                self::STATE_CANCELLED
            ],
            self::STATE_NOMINATED => [
                self::STATE_CANCELLED
            ],
            self::STATE_CANCELLED => [
                self::STATE_ACTIVE
            ]
        ];
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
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
        return '{{%employee_award_nominee}}';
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
                    'event_id',
                    'employee_id',
                    'award_type_id',
                    'recommended_by_id',
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'event_id',
                    'award_type_id',
                    'employee_id',
                    'recommended_by_id',
                    'attendance',
                    'review_rating',
                    'overall_rating',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                'employee_id',
                'unique',
                'targetAttribute' => [
                    'employee_id',
                    'award_type_id',
                    'event_id'
                ],
                'message' => 'This employee already been taken for selected award type and event'
            ],
            [
                [
                    'remark'
                ],
                'string'
            ],
            [
                [
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'award_type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => AwardType::class,
                'targetAttribute' => [
                    'award_type_id' => 'id'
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
                    'employee_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Profile::class,
                'targetAttribute' => [
                    'employee_id' => 'id'
                ]
            ],
            [
                [
                    'event_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => AwardEvent::class,
                'targetAttribute' => [
                    'event_id' => 'id'
                ]
            ],
            [
                [
                    'recommended_by_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Profile::class,
                'targetAttribute' => [
                    'recommended_by_id' => 'id'
                ]
            ],
            [
                [
                    'award_type_id'
                ],
                'in',
                'range' => array_keys(self::getAwardTypeOptions())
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
            'event_id' => Yii::t('app', 'Event'),
            'award_type_id' => Yii::t('app', 'Award Type'),
            'employee_id' => Yii::t('app', 'Employee'),
            'recommended_by_id' => Yii::t('app', 'Recommended By'),
            'attendance' => Yii::t('app', 'Attendance %'),
            'review_rating' => Yii::t('app', 'Review Rating (10)'),
            'overall_rating' => Yii::t('app', 'Overall Rating (10)'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'remark' => Yii::t('app', 'Remark'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    public function getAwardTypeEventOptions()
    {
        $event = $this->event;
        if ($event) {
            $award_type = AwardType::findActive()->andWhere([
                'type_id' => $this->event->type_id
            ])
                ->select('id')
                ->column();
            return self::listData(AwardType::findActive()->andWhere([
                'id' => $award_type
            ])->each());
        }
        return AwardNominee::getAwardTypeOptions();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAwardType()
    {
        return $this->hasOne(AwardType::class, [
            'id' => 'award_type_id'
        ]);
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
    public function getEmployee()
    {
        return $this->hasOne(Profile::class, [
            'id' => 'employee_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEvent()
    {
        return $this->hasOne(AwardEvent::class, [
            'id' => 'event_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRecommendedBy()
    {
        return $this->hasOne(Profile::class, [
            'id' => 'recommended_by_id'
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
        $relations['award_type_id'] = [
            'awardType',
            'AwardType',
            'id'
        ];
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['employee_id'] = [
            'employee',
            'Profile',
            'id'
        ];
        $relations['event_id'] = [
            'event',
            'AwardEvent',
            'id'
        ];
        $relations['recommended_by_id'] = [
            'recommendedBy',
            'Profile',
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
        if ($this->event->state_id == AwardEvent::STATE_CLOSED && ! User::hasAccess(5000, 'HR')) {
            return false;
        }
        if ($this->state_id == self::STATE_ACTIVE) {
            $this->attendance = $this->calculateAttendance();
            $this->review_rating = $this->calculateRating();
            // TODO overall_rating pending
            $this->overall_rating = ($this->getAttendance() + $this->review_rating) / 2;
        }

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;

        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_ACTIVE:
                    if (! User::hasAccess(5000, 'HR')) {
                        return false;
                    }
                    break;
                case self::STATE_CANCELLED:
                    if ($old_state != self::STATE_ACTIVE && ! User::hasAccess(5000, 'HR')) {
                        return false;
                    }
                    break;
            }
        }

        return true;
    }

    public function getAttendance()
    {
        if ($this->attendance == 100) {
            return 10;
        } else if ($this->attendance < 100 && $this->attendance >= 98) {
            return 9;
        } else if ($this->attendance < 98 && $this->attendance >= 96) {
            return 8;
        } else if ($this->attendance < 96 && $this->attendance >= 94) {
            return 7;
        } else if ($this->attendance < 94 && $this->attendance >= 92) {
            return 6;
        } else if ($this->attendance < 92 && $this->attendance >= 90) {
            return 5;
        }
        return 4;
    }

    public function calculateAttendance()
    {
        $event_type = $this->event->type_id;
        $start_date = date('Y-m-d', strtotime($this->created_on));
        if ($event_type == AwardEvent::TYPE_QUARTERLY) {
            $end_date = date('Y-m-d', strtotime('-3 months'));
        } else {
            $end_date = date('Y-m-d', strtotime('-1 year'));
        }
        $user_attendance = self::getTotalWorkingDays($this->employee_id, $end_date, $start_date);
        $total_working_days = date_diff(date_create($start_date), date_create($end_date))->days;
        return round($user_attendance / $total_working_days * 100);
    }

    public static function getTotalWorkingDays($id, $start_date, $end_date)
    {
        $query = Record::find()->where([
            'user_id' => $id
        ])
            ->andFilterWhere([
                'between',
                'day',
                $start_date,
                $end_date
            ])
            ->andWhere([
                'in',
                'state_id',
                [
                    Record::STATE_PRESENT,
                    Record::STATE_WEEKLY_OFF,
                    Record::STATE_OFFICIAL_OFF
                ]
            ]);
        return $query->count();
    }

    public function calculateRating()
    {
        $rating = 0;
        $event_type = $this->event->type_id;
        $start_date = date('Y-m-d', strtotime($this->created_on));
        if ($event_type == AwardEvent::TYPE_QUARTERLY) {
            $end_date = date('Y-m-d', strtotime('-3 months'));
        } else {
            $end_date = date('Y-m-d', strtotime('-1 year'));
        }
        $goal = Goal::find()->where([
            'user_id' => $this->employee_id
        ])
            ->orderBy('created_on DESC')
            ->one();

        if ($goal) {
            $rating = Feedback::find()->where([
                'goal_id' => $goal->id
            ])
                ->andWhere([
                    'between',
                    'month_year',
                    $end_date,
                    $start_date
                ])
                ->average('rating');
        }
        if ($rating) {
            return round($rating);
        }
        return 0;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['event_id'] = $this->event_id;
        $json['award_type_id'] = $this->award_type_id;
        $json['employee_id'] = $this->employee_id;
        $json['recommended_by_id'] = $this->recommended_by_id;
        $json['attendance'] = $this->attendance;
        $json['review_rating'] = $this->review_rating;
        $json['overall_rating'] = $this->overall_rating;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['remark'] = $this->remark;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // awardType
            $list = $this->awardType;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['awardType'] = $relationData;
            } else {
                $json['awardType'] = $list;
            }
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
            // employee
            $list = $this->employee;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['employee'] = $relationData;
            } else {
                $json['employee'] = $list;
            }
            // event
            $list = $this->event;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['event'] = $relationData;
            } else {
                $json['event'] = $list;
            }
            // recommendedBy
            $list = $this->recommendedBy;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['recommendedBy'] = $relationData;
            } else {
                $json['recommendedBy'] = $list;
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
        for ($i = 0; $i < $count; $i++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->event_id = 1;
            $model->award_type_id = 0;
            $model->employee_id = 1;
            $model->recommended_by_id = 1;
            $model->attendance = $faker->text(10);
            $model->review_rating = $faker->text(10);
            $model->overall_rating = $faker->text(10);
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->remark = $faker->text;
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

            $model->event_id = isset($item['event_id']) ? $item['event_id'] : 1;

            $model->award_type_id = isset($item['award_type_id']) ? $item['award_type_id'] : 0;

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;

            $model->recommended_by_id = isset($item['recommended_by_id']) ? $item['recommended_by_id'] : 1;

            $model->attendance = isset($item['attendance']) ? $item['attendance'] : $faker->text(10);

            $model->review_rating = isset($item['review_rating']) ? $item['review_rating'] : $faker->text(10);

            $model->overall_rating = isset($item['overall_rating']) ? $item['overall_rating'] : $faker->text(10);

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->remark = isset($item['remark']) ? $item['remark'] : $faker->text;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;
        if (User::hasAccess(5000, 'HR')) {
            return true;
        }
        if ($this->hasAttribute('created_by_id') && $this->created_by_id != Yii::$app->user->id) {
            return false;
        }
        if ($this->event->state_id == AwardEvent::STATE_ACTIVE) {
            return true;
        }
        return false;
    }

    public function afterSave($insert, $changedAttributes)
    {
        return parent::afterSave($insert, $changedAttributes);
    }
}
