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
use app\modules\skill\models\Skill as SkillModel;
use Yii;

/**
 * This is the model class for table "tbl_employee_skill".
 *
 * @property integer $id
 * @property integer $employee_id
 * @property integer $skill_id
 * @property integer $level_id
 * @property string $created_on === Related data ===
 * @property Profile $employee
 * @property Skill $skill
 */
class Skill extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->employee_id;
    }

    public static function getEmployeeOptions()
    {
        return self::listData(Profile::findActive()->all());
    }

    public static function getSkillOptions()
    {
        return self::listData(SkillModel::findActive()->all());
    }

    public static function getUserSkillOptions($id)
    {
        $ids = Skill::find()->where([
            'employee_id' => $id
        ])
            ->select('skill_id')
            ->column();
        return self::listData(SkillModel::findActive()->andWhere([
            'not in',
            'id',
            $ids
        ])->all());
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
        return '{{%employee_skill}}';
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
                    'employee_id',
                    'skill_id',
                    'level_id',
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'employee_id',
                    'level_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on',
                    'skill_id'
                ],
                'safe'
            ],
            [
                [
                    'level_id'
                ],
                'integer',
                'max' => 10
            ]
            // [
            // [
            // 'employee_id'
            // ],
            // 'exist',
            // 'skipOnError' => true,
            // 'targetClass' => Profile::class,
            // 'targetAttribute' => [
            // 'employee_id' => 'id'
            // ]
            // ]
            /*
         * [
         * [
         * 'skill_id'
         * ],
         * 'exist',
         * 'skipOnError' => true,
         * 'targetClass' => Skill::class,
         * 'targetAttribute' => [
         * 'skill_id' => 'id'
         * ]
         * ]
         */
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
            'employee_id' => Yii::t('app', 'Employee'),
            'skill_id' => Yii::t('app', 'Skill'),
            'level_id' => Yii::t('app', 'Level'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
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
    public function getSkill()
    {
        return $this->hasOne(SkillModel::class, [
            'id' => 'skill_id'
        ])->cache();
    }

    public function getProfile()
    {
        $skills = Skill::find()->where([
            'skill_id' => $this->skill_id
        ])
            ->select('employee_id')
            ->column();
        $request = Profile::find()->where([
            'in',
            'id',
            $skills
        ]);
        return $request;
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

    public function getProgressContext()
    {
        $per = $this->level_id;
        if ($per > 7 && $per <= 10) {
            $context = 'progress-bar-success';
        } elseif ($per < 5) {
            $context = 'progress-bar-warning';
        } else {
            $context = 'progress-bar-danger';
        }
        return $context;
    }

    public function getCreatedBy()
    {
        return $this->hasOne(User::class, [
            'id' => 'created_by_id'
        ]);
    }

    public static function getHasOneRelations()
    {
        $relations = [];
        $relations['employee_id'] = [
            'employee',
            'Profile',
            'id'
        ];
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['skill_id'] = [
            'skill',
            'Skill',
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
        $json['employee_id'] = $this->employee_id;
        $json['skill_id'] = $this->skill_id;
        $json['level_id'] = $this->level_id;
        $json['created_on'] = $this->created_on;
        if ($with_relations) {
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
            // skill
            $list = $this->skill;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['skill'] = $relationData;
            } else {
                $json['skill'] = $list;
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
        $skill = array_keys(self::getSkillOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->employee_id = $employee[rand(0, count($employee) - 1)];
            $model->skill_id = $skill[rand(0, count($skill) - 1)];
            $model->level_id = 0;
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

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;

            $model->skill_id = isset($item['skill_id']) ? $item['skill_id'] : 1;

            $model->level_id = isset($item['level_id']) ? $item['level_id'] : $faker->text(10);
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::hasDepartment('HR') || User::hasRankGreaterThan('1000')) {
            return true;
        }
        return parent::isAllowed();
    }

    public function getSkillLevel($skill_id)
    {
        $data = self::find()->where([
            'skill_id' => $skill_id,
            'employee_id' => $this->employee_id
        ])->one();

        if ($data) {
            return $data->level_id;
        }

        return null;
    }
}
