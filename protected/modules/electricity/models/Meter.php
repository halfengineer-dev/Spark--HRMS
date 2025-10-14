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

/**
 * This is the model class for table "tbl_electricity_meter".
 *
 * @property integer $id
 * @property string $title
 * @property string $meter_number
 * @property string $description
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property string $updated_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property Reading[] $readings
 */
class Meter extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->meter_number;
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

    const TYPE_ANALOG = 0;

    const TYPE_DIGITAL = 1;

    const TYPE_SMART = 2;

    public static function getTypeOptions()
    {
        return [

            self::TYPE_ANALOG => "Analog",
            self::TYPE_DIGITAL => "Digital",
            self::TYPE_SMART => "Smart"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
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
     * Get previous reading before given date
     */
    public function getPreviousReading($date)
    {
        return $this->getReadings()
            ->andWhere([
            '<',
            'date',
            $date
        ])
            ->orderBy([
            'date' => SORT_DESC,
            'time' => SORT_DESC
        ])
            ->one();
    }

    /**
     * Get readings within a date range
     */
    public function getReadingsBetween($startDate, $endDate)
    {
        return $this->getReadings()
            ->andWhere([
            'between',
            'date',
            $startDate,
            $endDate
        ])
            ->orderBy([
            'date' => SORT_ASC,
            'time' => SORT_ASC
        ])
            ->all();
    }

    /**
     * Get readings for a specific date
     */
    public function getReadingsForDate($date)
    {
        return $this->getReadings()
            ->andWhere([
            'date' => $date
        ])
            ->orderBy([
            'time' => SORT_ASC
        ])
            ->all();
    }

    public function calculateConsumption($startDate, $endDate, $type = 'daily')
    {
        $previous = $this->getPreviousReading($startDate);
        $previousValue = $previous->value ?? '-';
        $readings = $this->getReadingsBetween($startDate, $endDate);
        if (empty($readings)) {
            return [];
        }
        $totalConsumption = 0;
        $data = [];

        foreach ($readings as $r) {
            $prev = $previous->value ?? $r->value;
            $consumption = ($prev == 0) ? $r->value : $r->value - $prev;
            $totalConsumption += $consumption;

            if ($type === 'daily') {
                $data[] = [
                    'meter_number' => $this->meter_number,
                    'date' => $r->date,
                    'time' => date('h:i A', strtotime($r->time)),
                    'previous_reading' => $prev,
                    'current_reading' => $r->value,
                    'consumption' => $consumption
                ];
            }
        }

        if ($type !== 'daily') {
            $data = [
                'meter_number' => $this->meter_number,
                'period_start' => $startDate,
                'period_end' => $endDate,
                'previous_reading' => $previousValue,
                'current_reading' => $r->value,
                'consumption' => $totalConsumption
            ];
        }

        return $data;
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%electricity_meter}}';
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
                    'description'
                ],
                'default',
                'value' => null
            ],
            [
                [
                    'title',
                    'meter_number',
                    'state_id',
                    'type_id',
                    'created_on',
                    'updated_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'state_id',
                    'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on',
                    'updated_on'
                ],
                'safe'
            ],
            [
                [
                    'title',
                    'description'
                ],
                'string',
                'max' => 128
            ],
            [
                [
                    'meter_number'
                ],
                'string',
                'max' => 30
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
                    'title',
                    'description',
                    'meter_number'
                ],
                'trim'
            ],
            [
                [
                    'meter_number'
                ],
                'unique'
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
            'title' => Yii::t('app', 'Title'),
            'meter_number' => Yii::t('app', 'Meter Number'),
            'description' => Yii::t('app', 'Description'),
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
    public function getDailyConsumption($date = null)
    {
        $date = $date ?: date('Y-m-d');
        return (float) $this->getReadings()
            ->andWhere([
            'date' => $date
        ])
            ->sum('value');
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMonthlyConsumption($month = null, $year = null)
    {
        $month = $month ?: date('m');
        $year = $year ?: date('Y');

        return (float) $this->getReadings()
            ->andWhere([
            'MONTH(date)' => $month,
            'YEAR(date)' => $year
        ])
            ->sum('value');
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
    public function getReadings()
    {
        return $this->hasMany(Reading::class, [
            'meter_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveReadings()
    {
        return $this->hasMany(Reading::class, [
            'meter_id' => 'id'
        ])->andWhere([
            'state_id' => Reading::STATE_ACTIVE
        ]);
    }

    public function getCharges()
    {
        return $this->hasMany(Charges::class, [
            'type_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['Readings'] = [
            'readings',
            'Reading',
            'id',
            'meter_id'
        ];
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
        return $relations;
    }

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
            return false;
        }
        // TODO : start here
        Reading::deleteRelatedAll([
            'meter_id' => $this->id
        ]);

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
        $json['title'] = $this->title;
        $json['meter_number'] = $this->meter_number;
        $json['description'] = $this->description;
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
            // readings
            $list = $this->readings;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['readings'] = $relationData;
            } else {
                $json['readings'] = $list;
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
            $model->title = $faker->text(10);
            $model->meter_number = $faker->text(10);
            $model->description = $faker->text(10);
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

            $model->title = isset($item['title']) ? $item['title'] : $faker->text(10);

            $model->meter_number = isset($item['meter_number']) ? $item['meter_number'] : $faker->text(10);

            $model->description = isset($item['description']) ? $item['description'] : $faker->text(10);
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

        return parent::afterSave($insert, $changedAttributes);
    }
}
