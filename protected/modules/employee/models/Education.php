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
 * This is the model class for table "tbl_employee_education".
 *
 * @property integer $id
 * @property string $course
 * @property string $institute
 * @property string $university
 * @property string $marks
 * @property integer $stream
 * @property string $remark
 * @property string $start_date
 * @property string $end_date
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property integer $employee_id === Related data ===
 * @property User $createdBy
 * @property Profile $employee
 */
class Education extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->getCourse();
    }

    public static function getTypeOptions()
    {
        return [
            "Regular",
            "Correspondance"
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


    public static function getEmployeeOptions()
    {
        return self::listData(Profile::findActive()->all());
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->start_date)) {
                $this->start_date = date('Y-m-d');
            }
            if (empty($this->end_date)) {
                $this->end_date = date('Y-m-d');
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
        return '{{%employee_education}}';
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
                    'course',
                    'institute',
                    'university',
                    'type_id',
                    'state_id',
                    'created_by_id',
                    'employee_id'
                ],
                'required'
            ],
            [
                [
                    'stream',
                    'type_id',
                    'state_id',
                    'created_by_id',
                    'employee_id'
                ],
                'integer'
            ],
            [
                [
                    'remark'
                ],
                'string'
            ],
            [
                [
                    'start_date',
                    'end_date',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'course',
                    'institute',
                    'university'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'marks'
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
                    'course',
                    'institute',
                    'university',
                    'marks'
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
            'course' => Yii::t('app', 'Course'),
            'institute' => Yii::t('app', 'Institute'),
            'university' => Yii::t('app', 'University'),
            'marks' => Yii::t('app', 'Marks'),
            'stream' => Yii::t('app', 'Stream'),
            'remark' => Yii::t('app', 'Remark'),
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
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

    public function getCourseOptions()
    {
        return [
            "BBA",
            "BCA",
            "B.Sc",
            "B.Tech",
            "Diploma",
            "MBA",
            "MCA",
            "M.Sc",
            "M.Tech",
            "Others"
        ];
    }

    public function getCourse()
    {
        $list = self::getCourseOptions();
        return isset($list[$this->course]) ? $list[$this->course] : 'Not Defined';
    }

    public function getStreamOptions()
    {
        return [
            "CSE",
            "ECE",
            "IT",
            "Others"
        ];
    }

    public function getStream()
    {
        $list = self::getStreamOptions();
        return isset($list[$this->stream]) ? $list[$this->stream] : 'Not Defined';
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
        $json['course'] = $this->course;
        $json['institute'] = $this->institute;
        $json['university'] = $this->university;
        $json['marks'] = $this->marks;
        $json['stream'] = $this->stream;
        $json['remark'] = $this->remark;
        $json['start_date'] = $this->start_date;
        $json['end_date'] = $this->end_date;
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
        $types = array_keys(self::getTypeOptions());
        $employee = array_keys(self::getEmployeeOptions());
        for ($i = 0; $i < $count; $i++) {
            $model = new self();

            $model->course = $faker->text(10);;
            $model->institute = $faker->text(10);
            $model->university = $faker->text(10);
            $model->marks = $faker->numerify();
            $model->stream = 1;
            $model->remark = $faker->text;
            $model->start_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->end_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->type_id = $types[rand(0, count($types) - 1)];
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

            $model->course = isset($item['course']) ? $item['course'] : $faker->text(10);

            $model->institute = isset($item['institute']) ? $item['institute'] : $faker->text(10);

            $model->university = isset($item['university']) ? $item['university'] : $faker->text(10);

            $model->marks = isset($item['marks']) ? $item['marks'] : $faker->text(10);

            $model->stream = isset($item['stream']) ? $item['stream'] : $faker->text(10);

            $model->remark = isset($item['remark']) ? $item['remark'] : $faker->text;

            $model->start_date = isset($item['start_date']) ? $item['start_date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->end_date = isset($item['end_date']) ? $item['end_date'] : $faker->date($format = 'Y-m-d', $max = 'now');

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
