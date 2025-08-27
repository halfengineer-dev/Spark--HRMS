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
namespace app\modules\employee\models;

use app\models\User;
use Yii;
use yii\helpers\VarDumper;

/**
 * This is the model class for table "tbl_employee_health_card".
 *
 * @property integer $id
 * @property string $card
 * @property string $company
 * @property string $expiring_on
 * @property string $relation
 * @property string $insured_name
 * @property string $description
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $employee_id
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Profile $employee
 */
class HealthCard extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->card;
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

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Expired"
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
        return [
            self::STATE_INACTIVE => [
                self::STATE_ACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_ACTIVE => [
                self::STATE_INACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE
            ]
        ];
    }

    public static function getEmployeeOptions()
    {
        return self::listData(Profile::findActive()->all());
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
        return '{{%employee_health_card}}';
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
                    'expiring_on',
                    'created_on',
                    'relation',
                    'insured_name',
                    'description'
                ],
                'safe'
            ],
            [
                [
                    'type_id',
                    'state_id',
                    'employee_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'type_id',
                    'state_id',
                    'employee_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'card',
                    'company'
                ],
                'string',
                'max' => 255
            ],
            [
                'expiring_on',
                'date'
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
                    'card',
                    'company'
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
            'card' => Yii::t('app', 'Card'),
            'company' => Yii::t('app', 'Company'),
            'expiring_on' => Yii::t('app', 'Expiring On'),
            'relation' => Yii::t('app', 'Relation'),
            'insured_name' => Yii::t('app', 'Insured Name'),
            'description' => Yii::t('app', 'Description'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On'),
            'employee_id' => Yii::t('app', 'Employee'),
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
    public function getEmployee()
    {
        return $this->hasOne(Profile::class, [
            'id' => 'employee_id'
        ]);
    }

    public function getPackage()
    {
        return $this->hasOne(Package::class, [
            'employee_id' => 'employee_id'
        ])->andWhere([
            'state_id' => Package::STATE_ACTIVE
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
        $relations['employee_id'] = [
            'employee',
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
        if (! User::hasAccess(1000, 'HR')) {
            return false;
        }

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['card'] = $this->card;
        $json['company'] = $this->company;
        $json['expiring_on'] = $this->expiring_on;
        $json['relation'] = $this->relation;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        $json['employee_id'] = $this->employee_id;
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
            // employee
            $list = $this->employee;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['employee'] = $relationData;
            } else {
                $json['employee'] = $list;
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
        $employee = array_keys(self::getEmployeeOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->card = $faker->creditCardNumber;
            $model->company = $faker->company;
            $model->expiring_on = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->employee_id = $employee[rand(0, count($employee) - 1)];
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

            $model->card = isset($item['card']) ? $item['card'] : $faker->text(10);

            $model->company = isset($item['company']) ? $item['company'] : $faker->text(10);

            $model->expiring_on = isset($item['expiring_on']) ? $item['expiring_on'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::hasAccess(1000, 'HR')) {
            return true;
        }
        if (\Yii::$app->user->id == $this->employee_id) {
            return true;
        }
        return false;
    }

    public static function csvToArray($fh, $d = ",")
    {
        $rows = [];
        while ($rows[] = fgetcsv($fh, 4096, $d)) {}
        array_pop($rows);
        return $rows;
    }

    public static function import($rows, $import)
    {
        $user_id = 0;
        $uhid = 0;
        $expiring_on = 0;
        $created_on = 0;
        $relation = 0;
        $name = 0;
        $grade = 0;
        $doj = 0;
        $age = 0;
        $dob = 0;
        $gender = 0;
        $address = 0;
        $sum = 0;

        $value = $rows[0];
        array_shift($rows);
        if ($value) {
            self::log('HEADER : ' . VarDumper::dumpAsString($value, 2));
            if (empty($user_id)) {
                $user_id = array_search('MEMBERID_EMPID', $value);
            }

            if (empty($uhid)) {
                $uhid = array_search('UHID', $value);
            }
            if (empty($expiring_on)) {
                $expiring_on = array_search('DOE', $value);
            }
            if (empty($created_on)) {
                $created_on = array_search('DOC', $value);
            }
            if (empty($relation)) {
                $relation = array_search('RELATIONSHIP', $value);
            }
            if (empty($name)) {
                $name = array_search('INSURED_NAME', $value);
            }
            if (empty($grade)) {
                $grade = array_search('GRADE', $value);
            }
            if (empty($doj)) {
                $doj = array_search('DOJ', $value);
            }
            if (empty($age)) {
                $age = array_search('AGE', $value);
            }
            if (empty($dob)) {
                $dob = array_search('DOB', $value);
            }
            if (empty($gender)) {
                $gender = array_search('GENDER', $value);
            }
            if (empty($address)) {
                $address = array_search('ADDRESS1', $value);
            }
            if (empty($sum)) {
                $sum = array_search('SUM_INSURED', $value);
            }
        }
        foreach ($rows as $value) {
            self::log('DATA : ' . VarDumper::dumpAsString($value, 2));
            if ($value[0] === '') {
                continue;
            }

            $existing = self::find()->where([
                'card' => $value[$uhid]
            ])->one();
            if ($existing) {
                continue;
            }
            $health_card = new self();
            $health_card->card = $value[$uhid];
            $health_card->company = 'ICICI Lombard Health Care';
            $health_card->expiring_on = date('Y-m-d', strtotime($value[$expiring_on]));
            $health_card->employee_id = $value[$user_id];
            $health_card->relation = $value[$relation];
            $health_card->type_id = 0;
            $health_card->state_id = self::STATE_ACTIVE;
            $health_card->insured_name = $value[$name];
            $health_card->description = 'Grade: ' . $value[$grade] . '<br>' . 'DOJ: ' . date('Y-m-d H:i:s', strtotime($value[$doj])) . '<br>' . 'Age: ' . $value[$age] . '<br>';
            $health_card->description .= 'DOB: ' . date('Y-m-d H:i:s', strtotime($value[$dob])) . '<br>' . 'Gender: ' . $value[$gender] . '<br>' . 'Address: ' . $value[$address] . '<br>' . 'Sum Insured: ' . $value[$sum] . '<br>';
            if (! $health_card->save()) {
                self::log('error : ' . VarDumper::dumpAsString($health_card));
                $import->addError('file', $health_card->getErrorsString());
                return false;
            }
        }

        return true;
    }
}
