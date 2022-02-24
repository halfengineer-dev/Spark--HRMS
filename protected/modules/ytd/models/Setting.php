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
namespace app\modules\ytd\models;

use app\models\User;
use Yii;

/**
 * This is the model class for table "tbl_ytd_setting".
 *
 * @property integer $id
 * @property string $year
 * @property string $std_deduction
 * @property string $level_one_rate
 * @property string $level_two_rate
 * @property string $level_three_rate
 * @property string $level_four_rate
 * @property string $ses_charge
 * @property string $min_rebate
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property User $createdBy
 */
class Setting extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->year;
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
            'class' => 'badge badge-' . $list[$this->state_id]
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
        return '{{%ytd_setting}}';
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
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'type_id',
                    'state_id',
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
                    'std_deduction',
                    'level_one_rate',
                    'level_two_rate',
                    'level_three_rate',
                    'level_four_rate',
                    'ses_charge',
                    'min_rebate'
                ],
                'string',
                'max' => 16
            ],
            [
                [
                    'created_by_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'created_by_id' => 'id'
                ]
            ],
            [
                [
                    'year',
                    'std_deduction',
                    'level_one_rate',
                    'level_two_rate',
                    'level_three_rate',
                    'level_four_rate',
                    'ses_charge'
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
            'year' => Yii::t('app', 'Financial Year'),
            'std_deduction' => Yii::t('app', 'Standard Deduction'),
            'level_one_rate' => Yii::t('app', 'From 1 to 2,50,000 (%)'),
            'level_two_rate' => Yii::t('app', 'From 2,50,001 to 5,00,000 (%)'),
            'level_three_rate' => Yii::t('app', 'From 5,00,001 to 10,00,000 (%)'),
            'level_four_rate' => Yii::t('app', 'More than 10,00,000 (%)'),
            'ses_charge' => Yii::t('app', 'SES Charges (%)'),
            'min_rebate' => Yii::t('app', 'Min. Rebate Amount'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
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
        return $this->hasOne(User::className(), [
            'id' => 'created_by_id'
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
        $json['year'] = $this->year;
        $json['std_deduction'] = $this->std_deduction;
        $json['level_one_rate'] = $this->level_one_rate;
        $json['level_two_rate'] = $this->level_two_rate;
        $json['level_three_rate'] = $this->level_three_rate;
        $json['level_four_rate'] = $this->level_four_rate;
        $json['ses_charge'] = $this->ses_charge;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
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
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/ytd/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->year = $faker->text(10);
            $model->std_deduction = $faker->text(10);
            $model->level_one_rate = $faker->text(10);
            $model->level_two_rate = $faker->text(10);
            $model->level_three_rate = $faker->text(10);
            $model->level_four_rate = $faker->text(10);
            $model->ses_charge = $faker->text(10);
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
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

            $model->std_deduction = isset($item['std_deduction']) ? $item['std_deduction'] : $faker->text(10);

            $model->level_one_rate = isset($item['level_one_rate']) ? $item['level_one_rate'] : $faker->text(10);

            $model->level_two_rate = isset($item['level_two_rate']) ? $item['level_two_rate'] : $faker->text(10);

            $model->level_three_rate = isset($item['level_three_rate']) ? $item['level_three_rate'] : $faker->text(10);

            $model->level_four_rate = isset($item['level_four_rate']) ? $item['level_four_rate'] : $faker->text(10);

            $model->ses_charge = isset($item['ses_charge']) ? $item['ses_charge'] : $faker->text(10);

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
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
}
