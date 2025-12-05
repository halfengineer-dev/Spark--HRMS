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
 * This is the model class for table "tbl_employee_bonus".
 *
 * @property integer $id
 * @property string $year
 * @property string $ob_amount
 * @property string $pb_amount
 * @property string $total_bonus_amount
 * @property string $paid_bonus_amount
 * @property string $install_amount
 * @property integer $state_id
 * @property integer $type_id
 * @property integer $employee_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property Profile $employee
 */
class Bonus extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->year;
    }

    const STATE_DRAFT = 0;

    const STATE_PENDING = 1;

    const STATE_PAID = 2;

    const STATE_CANCELLED = 3;

    public static function getStateOptions()
    {
        return [
            self::STATE_DRAFT => "Draft",
            self::STATE_PENDING => "Pending",
            self::STATE_PAID => "Paid",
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
            self::STATE_DRAFT => "secondary",
            self::STATE_PENDING => "primary",
            self::STATE_PAID => "success",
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
        return [
            self::STATE_DRAFT => [
                self::STATE_PENDING,
                self::STATE_PAID,
                self::STATE_CANCELLED
            ],
            self::STATE_PENDING => [
                self::STATE_PAID,
                self::STATE_CANCELLED
            ],
            self::STATE_PAID => [
                self::STATE_CANCELLED
            ],
            self::STATE_CANCELLED => [
                self::STATE_PENDING,
                self::STATE_PAID,
                self::STATE_CANCELLED
            ]
        ];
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

    public static function getEmployeeOptions()
    {
        return self::listData(Profile::findActive()->all());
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
        } else {}
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%employee_bonus}}';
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
                    'year',
                    'ob_amount',
                    'pb_amount',
                    'total_bonus_amount',
                    'employee_id',
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'state_id',
                    'type_id',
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
                    'year'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'ob_amount',
                    'pb_amount',
                    'total_bonus_amount',
                    'paid_bonus_amount',
                    'install_amount'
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
                    'year',
                    'ob_amount',
                    'pb_amount',
                    'total_bonus_amount',
                    'paid_bonus_amount',
                    'install_amount'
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
            'year' => Yii::t('app', 'Financial Year'),
            'ob_amount' => Yii::t('app', 'Ob Amount'),
            'pb_amount' => Yii::t('app', 'Pb Amount'),
            'total_bonus_amount' => Yii::t('app', 'Total Bonus Amount'),
            'paid_bonus_amount' => Yii::t('app', 'Paid Bonus Amount'),
            'install_amount' => Yii::t('app', 'Installment Amount'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'employee_id' => Yii::t('app', 'Employee'),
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
    public function getEmployee()
    {
        return $this->hasOne(Profile::class, [
            'id' => 'employee_id'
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
        $json['year'] = $this->year;
        $json['ob_amount'] = $this->ob_amount;
        $json['pb_amount'] = $this->pb_amount;
        $json['total_bonus_amount'] = $this->total_bonus_amount;
        $json['paid_bonus_amount'] = $this->paid_bonus_amount;
        $json['install_amount'] = $this->install_amount;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['employee_id'] = $this->employee_id;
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
            $model->loadDefaultValues();
            $model->year = $faker->text(10);
            $model->ob_amount = $faker->text(10);
            $model->pb_amount = $faker->text(10);
            $model->total_bonus_amount = $faker->text(10);
            $model->paid_bonus_amount = $faker->text(10);
            $model->install_amount = $faker->text(10);
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
            $model->employee_id = 1;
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

            $model->year = isset($item['year']) ? $item['year'] : $faker->text(10);

            $model->ob_amount = isset($item['ob_amount']) ? $item['ob_amount'] : $faker->text(10);

            $model->pb_amount = isset($item['pb_amount']) ? $item['pb_amount'] : $faker->text(10);

            $model->total_bonus_amount = isset($item['total_bonus_amount']) ? $item['total_bonus_amount'] : $faker->text(10);

            $model->paid_bonus_amount = isset($item['paid_bonus_amount']) ? $item['paid_bonus_amount'] : $faker->text(10);

            $model->install_amount = isset($item['install_amount']) ? $item['install_amount'] : $faker->text(10);
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;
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
        if (\Yii::$app->user->id == $this->employee_id) {
            return true;
        }

        return User::isUser();
    }

    public function afterSave($insert, $changedAttributes)
    {
        return parent::afterSave($insert, $changedAttributes);
    }
}
