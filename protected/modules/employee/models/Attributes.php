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

/**
 * This is the model class for table "tbl_employee_attributes".
 *
 * @property integer $id
 * @property string $activities
 * @property string $hobbies
 * @property string $intrests
 * @property string $positive_strenghts
 * @property string $negative_strengths
 * @property string $achivements
 * @property string $goal_in_life
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property integer $employee_id === Related data ===
 * @property User $createdBy
 * @property Profile $employee
 */
class Attributes extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->activities;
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
        return '{{%employee_attributes}}';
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
                    'positive_strenghts',
                    'negative_strengths',
                    'achivements',
                    'type_id',
                    'state_id',
                    'created_by_id',
                    'employee_id'
                ],
                'required'
            ],
            [
                [
                    'type_id',
                    'state_id',
                    'created_by_id',
                    'employee_id'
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
                    'activities',
                    'hobbies',
                    'intrests',
                    'positive_strenghts',
                    'negative_strengths',
                    'achivements'
                ],
                'string',
                'max' => 1024
            ],
            [
                [
                    'goal_in_life'
                ],
                'string',
                'max' => 255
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
                    'activities',
                    'hobbies',
                    'intrests',
                    'positive_strenghts',
                    'negative_strengths',
                    'achivements',
                    'goal_in_life'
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
            'activities' => Yii::t('app', 'Activities'),
            'hobbies' => Yii::t('app', 'Hobbies'),
            'intrests' => Yii::t('app', 'Interests'),
            'positive_strenghts' => Yii::t('app', 'Positive Strenghts'),
            'negative_strengths' => Yii::t('app', 'Negative Strengths'),
            'achivements' => Yii::t('app', 'Achivements'),
            'goal_in_life' => Yii::t('app', 'Goal In Life'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'employee_id' => Yii::t('app', 'Employee')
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
        $json['activities'] = $this->activities;
        $json['hobbies'] = $this->hobbies;
        $json['intrests'] = $this->intrests;
        $json['positive_strenghts'] = $this->positive_strenghts;
        $json['negative_strengths'] = $this->negative_strengths;
        $json['achivements'] = $this->achivements;
        $json['goal_in_life'] = $this->goal_in_life;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        $json['employee_id'] = $this->employee_id;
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

            $model->activities = $faker->text(10);
            $model->hobbies = $faker->text(10);
            $model->intrests = $faker->text(10);
            $model->positive_strenghts = $faker->text(10);
            $model->negative_strengths = $faker->text(10);
            $model->achivements = $faker->text(10);
            $model->goal_in_life = $faker->text(10);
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

            $model->activities = isset($item['activities']) ? $item['activities'] : $faker->text(10);

            $model->hobbies = isset($item['hobbies']) ? $item['hobbies'] : $faker->text(10);

            $model->intrests = isset($item['intrests']) ? $item['intrests'] : $faker->text(10);

            $model->positive_strenghts = isset($item['positive_strenghts']) ? $item['positive_strenghts'] : $faker->text(10);

            $model->negative_strengths = isset($item['negative_strengths']) ? $item['negative_strengths'] : $faker->text(10);

            $model->achivements = isset($item['achivements']) ? $item['achivements'] : $faker->text(10);

            $model->goal_in_life = isset($item['goal_in_life']) ? $item['goal_in_life'] : $faker->text(10);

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
}
