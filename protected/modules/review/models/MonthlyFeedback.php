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

namespace app\modules\review\models;

use app\models\Department;
use app\models\User;
use Yii;

/**
 * This is the model class for table "tbl_review_monthly_feedback".
 *
 * @property integer $id
 * @property integer $skill
 * @property integer $hardwork
 * @property integer $performance
 * @property integer $overall_rating
 * @property string $comment
 * @property integer $user_id
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property integer $department_id
 * @property integer $created_by_id === Related data ===
 * @property Department $department
 * @property User $user
 */
class MonthlyFeedback extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->skill;
    }

    public static function getUserOptions()
    {
        return User::getActiveUsers();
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

    public static function getDepartmentOptions()
    {
        return self::listData(Department::findActive()->all());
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
        return '{{%review_monthly_feedback}}';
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
                    'skill',
                    'hardwork',
                    'performance',
                    'overall_rating',
                    'user_id',
                    'state_id',
                    'type_id',
                    'department_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'overall_rating',
                    'user_id',
                    'department_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'comment'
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
                    'department_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Department::class,
                'targetAttribute' => [
                    'department_id' => 'id'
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
            'skill' => Yii::t('app', 'Skill'),
            'hardwork' => Yii::t('app', 'Hardwork'),
            'performance' => Yii::t('app', 'Performance'),
            'overall_rating' => Yii::t('app', 'Overall Rating'),
            'comment' => Yii::t('app', 'Comment'),
            'user_id' => Yii::t('app', 'User'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'created_on' => Yii::t('app', 'Created On'),
            'department_id' => Yii::t('app', 'Department'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDepartment()
    {
        return $this->hasOne(Department::class, [
            'id' => 'department_id'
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
        ]);
    }

    public function getCreatedBy()
    {
        return $this->hasOne(User::class, [
            'id' => 'created_by_id'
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
        $relations['department_id'] = [
            'department',
            'Department',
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
        // TODO : start here

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['skill'] = $this->skill;
        $json['hardwork'] = $this->hardwork;
        $json['performance'] = $this->performance;
        $json['overall_rating'] = $this->overall_rating;
        $json['comment'] = $this->comment;
        $json['user_id'] = $this->user_id;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['created_on'] = $this->created_on;
        $json['department_id'] = $this->department_id;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // department
            $list = $this->department;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['department'] = $relationData;
            } else {
                $json['department'] = $list;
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
        return '/review/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i++) {
            $model = new self();

            $model->skill = $faker->text(10);
            $model->hardwork = $faker->text(10);
            $model->performance = $faker->text(10);
            $model->overall_rating = $faker->text(10);
            $model->comment = $faker->text;
            $model->user_id = 1;
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
            $model->department_id = 1;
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

            $model->skill = isset($item['skill']) ? $item['skill'] : $faker->text(10);

            $model->hardwork = isset($item['hardwork']) ? $item['hardwork'] : $faker->text(10);

            $model->performance = isset($item['performance']) ? $item['performance'] : $faker->text(10);

            $model->overall_rating = isset($item['overall_rating']) ? $item['overall_rating'] : $faker->text(10);

            $model->comment = isset($item['comment']) ? $item['comment'] : $faker->text;

            $model->user_id = isset($item['user_id']) ? $item['user_id'] : 1;
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;

            $model->department_id = isset($item['department_id']) ? $item['department_id'] : 1;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::hasDepartment('HR') && User::hasRankGreaterThan('1000')) {
            return true;
        }
        if ($this->hasAttribute('manager_id')) {
            return ($this->manager_id == Yii::$app->user->id);
        }

        return parent::isAllowed();
    }
}
