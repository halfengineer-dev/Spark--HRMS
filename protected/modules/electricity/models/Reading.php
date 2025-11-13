<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 ████████╗ ██████╗ ██╗  ██╗███████╗██╗
 ╚══██╔══╝██╔═══██╗╚██╗██╔╝██╔════╝██║
 .  ██║   ██║   ██║ ╚███╔╝ ███████╗██║
 .  ██║   ██║   ██║ ██╔██╗ ╚════██║██║
 .  ██║   ╚██████╔╝██╔╝ ██╗███████║███████╗
 .  ╚═╝    ╚═════╝ ╚═╝  ╚═╝╚══════╝╚══════╝

 */
namespace app\modules\electricity\models;

use Yii;
use app\models\Feed;
use app\models\User;
use yii\helpers\ArrayHelper;
use app\models\EmailQueue;
use app\components\helpers\TEmailTemplateHelper;
use app\models\Department;
use yii\db\Query;
use yii\data\Sort;

/**
 * This is the model class for table "tbl_electricity_reading".
 *
 * @property integer $id
 * @property string $value
 * @property string $date
 * @property string $time
 * @property integer $meter_id
 * @property string $remark
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property string $updated_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property Meter $meter
 */
class Reading extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->value . ' -  [' . $this->date . ' ' . $this->time . ']';
    }

    public static function getMeterOptions()
    {
        return self::listData(Meter::findActive()->all());
    }

    const STATE_NEW = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    public static function getStateOptions()
    {
        return [

            self::STATE_NEW => "New",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Deleted"
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public function getStateBadgeClassList()
    {
        return [
            self::STATE_NEW => "secondary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
        ];
    }

    public function getStateBadge($onlyClass = false)
    {
        $list = self::getStateBadgeClassList();
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    /**
     * Get readings based on type or date range.
     *
     * @param string $type
     *            'today' or 'total'
     * @param string|null $startDate
     *            optional start date for custom range
     * @return array
     */
    public function getReadings($startDate = null)
    {
        $query = self::findActive()->orderBy([
            'date' => SORT_DSC
        ]);
        $query->andWhere([
            'meter_id' => $this->meter_id
        ]);
        $query->andFilterWhere([
            'DATE(date)' => $startDate
        ]);
        $query->andFilterWhere([
            'time' => $this->time
        ]);

        return $query;
    }

    /**
     * Calculate total units from an array of readings.
     *
     * @param array $readings
     * @return float
     */
    public function getLastReading($since = '-1 day')
    {
        $startDate = date('Y-m-d', strtotime($since, strtotime($this->date)));

        $query = self::findActive()->cache()->orderBy([
            'date' => SORT_DESC
        ]);
        $query->andWhere([
            'meter_id' => $this->meter_id
        ]);
        $query->andFilterWhere([
            'time' => $this->time
        ]);
        $query->andWhere([
            '<=',
            'DATE(date)',
            $startDate
        ]);

        return $query->one();
    }

    /**
     * Calculate total units from an array of readings.
     *
     * @param array $readings
     * @return float
     */
    public function getUnitsConsumed($since = '-1 day')
    {
        $lastreading = $this->getLastReading($since);
        self::log('Last Reading: ' . $lastreading);
        self::log('Current Reading: ' . $this);
        if ($lastreading) {
            return $this->value - $lastreading->value;
        }
        return 0;
    }

    /**
     * Calculate total units from an array of readings.
     *
     * @param array $readings
     * @return float
     */
    public static function calculateUnits($readings)
    {
        $totalUnits = 0;
        $prevValue = null;

        foreach ($readings as $r) {
            if ($prevValue !== null) {
                $units = $r->value - $prevValue;
                if ($units > 0) {
                    $totalUnits += $units;
                }
            }
            $prevValue = $r->value;
        }

        return $totalUnits;
    }

    /**
     * Calculate total charges for readings.
     *
     * @param float $totalUnits
     * @param float|null $unitRate
     *            optional, if not provided uses Charges model
     * @return float
     */
    public static function calculateCharges($totalUnits, $unitRate = null)
    {
        if ($unitRate === null) {
            $charge = Charges::findActive()->one();
            $unitRate = $charge ? $charge->unit_rate : 0;
        }

        return $totalUnits * $unitRate;
    }

    public static function getStateWorkflow()
    {
        return [

            self::STATE_NEW => [
                self::STATE_ACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_ACTIVE => [
                self::STATE_NEW,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_NEW,
                self::STATE_ACTIVE
            ]
        ];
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

    const TYPE_TYPE1 = 0;

    const TYPE_TYPE2 = 1;

    const TYPE_TYPE3 = 2;

    public static function getTypeOptions()
    {
        return [

            self::TYPE_TYPE1 => "TYPE1",
            self::TYPE_TYPE2 => "TYPE2",
            self::TYPE_TYPE3 => "TYPE3"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getTodayReading()
    {
        $today = date('Y-m-d');

        $total = Reading::find()->where([
            'date' => $today
        ])->sum('value');
        return $total;
    }

    public static function getUnitRate()
    {
        $charge = Charges::find()->where([
            '<=',
            'valid_from',
            date('Y-m-d')
        ])
            ->orderBy([
            'valid_from' => SORT_DESC
        ])
            ->one();

        return $charge ? $charge->unit_rate : 0;
    }

    public static function sendDailyLimitExceededEmail($model)
    {
        $setting = new SettingsForm();
        $dailyLimit = $setting->daily_limit;
        $html = TEmailTemplateHelper::renderFile('@app/modules/electricity/template/reading.php', [
            'model' => $model,
            'limit' => $dailyLimit
        ]);
        $to = Department::findByTitle('HR')->email;
        $sub = 'Daily Consumption Limit Exceeded';
        EmailQueue::add([
            'to' => $to,
            'subject' => $sub,
            'html' => $html
        ], true);
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = \date('Y-m-d H:i:s');
            }
            if (empty($this->updated_on)) {
                $this->updated_on = \date('Y-m-d H:i:s');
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
        return '{{%electricity_reading}}';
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
                    'remark',
                    'type_id'
                ],
                'default',
                'value' => null
            ],
            [
                [
                    'value',
                    'date',
                    'time',
                    'meter_id',
                    'state_id',
                    'created_on',
                    'updated_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'value'
                ],
                'number'
            ],
            [
                [
                    'date',
                    'time',
                    'created_on',
                    'updated_on'
                ],
                'safe'
            ],
            [
                [
                    'meter_id',
                    'state_id',
                    'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'remark'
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
                    'meter_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Meter::class,
                'targetAttribute' => [
                    'meter_id' => 'id'
                ]
            ],
            [
                [
                    'remark'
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
                'value',
                'checkGreater',
                'skipOnError' => true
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

    public function checkGreater($attribute, $params)
    {
        $lastReading = self::find()->where([
            'meter_id' => $this->meter_id
        ])
            ->orderBy([
            'date' => SORT_DESC,
            'time' => SORT_DESC
        ])
            ->one();

        if ($lastReading && $this->$attribute <= $lastReading->value) {
            $this->addError($attribute, 'The reading must be greater than the last reading (' . $lastReading->value . ').');
        }
    }

    /**
     *
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'value' => Yii::t('app', 'Value'),
            'date' => Yii::t('app', 'Date'),
            'time' => Yii::t('app', 'Time'),
            'meter_id' => Yii::t('app', 'Meter'),
            'remark' => Yii::t('app', 'Remark'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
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
    public function getMeter()
    {
        return $this->hasOne(Meter::class, [
            'id' => 'meter_id'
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
        $relations['meter_id'] = [
            'meter',
            'Meter',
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
        $json['value'] = $this->value;
        $json['date'] = $this->date;
        $json['time'] = $this->time;
        $json['meter_id'] = $this->meter_id;
        $json['remark'] = $this->remark;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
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
            // meter
            $list = $this->meter;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['meter'] = $relationData;
            } else {
                $json['meter'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/electricity/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->value = $faker->text(10);
            $model->date = \date('Y-m-d');
            $model->time = \date('H:i:s');
            $model->meter_id = 1;
            $model->remark = $faker->text(10);
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->type_id = 0;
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

            $model->value = isset($item['value']) ? $item['value'] : $faker->text(10);

            $model->date = isset($item['date']) ? $item['date'] : \date('Y-m-d');

            $model->time = isset($item['time']) ? $item['time'] : \date('H:i:s');

            $model->meter_id = isset($item['meter_id']) ? $item['meter_id'] : 1;

            $model->remark = isset($item['remark']) ? $item['remark'] : $faker->text(10);
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if ($this->isEditAllowed()) {
            return true;
        }
        // if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
        // return true;
        // }

        return false;
    }

    public function isEditAllowed()
    {
        if (User::hasDepartment('HR') || User::hasDepartment('Finance')) {
            return true;
        }
        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }

        return false;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

        if ($insert || $old_state != $this->state_id) {
            switch ($this->state_id) {

                case self::STATE_NEW:
                    // TODO
                    break;

                case self::STATE_ACTIVE:
                    // TODO
                    break;

                case self::STATE_DELETED:
                    // TODO
                    break;
            }
        }
        $setting = new SettingsForm();
        $dailyLimit = $setting->daily_limit;
        if ($this->value > $dailyLimit) {
            static::sendDailyLimitExceededEmail($this);
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    /**
     * Get number of records created in each month
     *
     * @param integer $state
     * @param integer $created_by_id
     * @param string $dateAttribute
     * @return number[]
     */
    public static function monthly($state = null, $created_by_id = null, $dateAttribute = 'date')
    {
        $date = new \DateTime(date('Y-m'));

        $date->modify('-1 year');

        $count = [];
        $query = self::find()->cache();
        for ($i = 1; $i <= 12; $i ++) {
            $date->modify('+1 months');
            $year = $date->format('Y');
            $month = $date->format('m');

            $query->where([
                "MONTH($dateAttribute)" => $month,
                "YEAR($dateAttribute)" => $year
            ]);

            $query->andFilterWhere([
                'created_by_id' => $created_by_id
            ]);

            $first = $query->orderBy([
                'date' => SORT_ASC
            ])->one();
            $last = $query->orderBy([
                'date' => SORT_DESC
            ])->one();

            if ($first && $last) {

                $count["$year-$month"] = $last->value - $first->value;
            } else {
                $count["$year-$month"] = 0;
            }
        }
        return $count;
    }

    public static function daily($state = null, $created_by_id = null, $dateAttribute = 'date')
    {
        $date = new \DateTime();
        $date->modify('-30 days');

        $count = [];
        $query = self::find()->cache(60);
        $last = null;
        for ($i = 1; $i <= 30; $i ++) {
            $date->modify('+1 days');
            $day = $date->format('Y-m-d');

            $query->where([
                "DATE($dateAttribute)" => $day
            ]);
            if ($created_by_id !== null) {
                $query->andWhere([
                    'created_by_id' => $created_by_id
                ]);
            }

            $reading = $query->orderBy([
                'date' => SORT_ASC
            ])->one();

            $last = $query->orderBy([
                'date' => SORT_DESC
            ])->one();

            if ($last) {

                $count[$day] = $last->value - $reading ? $reading->value : 0;
            } else {
                $count[$day] = 0;
            }
            $last = $reading;
        }
        return $count;
    }
}