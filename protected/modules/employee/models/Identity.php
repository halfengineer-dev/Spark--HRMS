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
use app\modules\calling\models\Log;
use borales\extensions\phoneInput\PhoneInputValidator;

/**
 * This is the model class for table "tbl_employee_identity".
 *
 * @property integer $id
 * @property string $adhaar_number
 * @property string $contact_no
 * @property string $passport_no
 * @property string $pan_number
 * @property string $epf_number
 * @property string $esi_number
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $employee_id
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Profile $employee
 */
class Identity extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->adhaar_number;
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
        return '{{%employee_identity}}';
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
                    'adhaar_number',
                    'contact_no',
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
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'adhaar_number',
                    'passport_no'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'adhaar_number'
                ],
                'string',
                'length' => 12
            ],
            [
                [
                    'contact_no'
                ],
                'string',
                'min' => 7,
                'max' => 20
            ],
            [
                [
                    'contact_no'
                ],
                PhoneInputValidator::class
            ],
            [
                [
                    'pan_number',
                    'epf_number',
                    'esi_number'
                ],
                'string',
                'max' => 256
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
                    'adhaar_number',
                    'passport_no',
                    'contact_no',
                    'pan_number',
                    'epf_number',
                    'esi_number'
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
            'adhaar_number' => Yii::t('app', 'Adhaar Number'),
            'contact_no' => Yii::t('app', 'Contact No'),
            'passport_no' => Yii::t('app', 'Passport No'),
            'pan_number' => Yii::t('app', 'Pan Number'),
            'epf_number' => Yii::t('app', 'Epf Number'),
            'esi_number' => Yii::t('app', 'Esi Number'),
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

    public function getCallHistory()
    {
        return Log::find()->where([
            'to_mobile' => $this->contact_no
        ])->cache(10);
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
        // TODO : start here

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['adhaar_number'] = $this->adhaar_number;
        $json['contact_no'] = $this->contact_no;
        $json['passport_no'] = $this->passport_no;
        $json['pan_number'] = $this->pan_number;
        $json['epf_number'] = $this->epf_number;
        $json['esi_number'] = $this->esi_number;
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

            $model->adhaar_number = $faker->numerify();
            $model->contact_no = $faker->phoneNumber;
            $model->passport_no = $faker->numerify();
            $model->pan_number = $faker->numerify();
            $model->epf_number = $faker->numerify();
            $model->esi_number = $faker->numerify();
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

            $model->adhaar_number = isset($item['adhaar_number']) ? $item['adhaar_number'] : $faker->text(10);

            $model->contact_no = isset($item['contact_no']) ? $item['contact_no'] : $faker->text(10);

            $model->passport_no = isset($item['passport_no']) ? $item['passport_no'] : $faker->text(10);

            $model->pan_number = isset($item['pan_number']) ? $item['pan_number'] : $faker->text(10);

            $model->epf_number = isset($item['epf_number']) ? $item['epf_number'] : $faker->text(10);

            $model->esi_number = isset($item['esi_number']) ? $item['esi_number'] : $faker->text(10);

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
        return false;
    }
}
