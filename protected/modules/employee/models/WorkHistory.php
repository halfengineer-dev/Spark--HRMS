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

use app\models\Feed;
use app\models\User;
use Yii;

/**
 * This is the model class for table "tbl_employee_work_history".
 *
 * @property integer $id
 * @property string $company_name
 * @property integer $is_current_job
 * @property string $designation
 * @property integer $relieving_type_id
 * @property string $salary
 * @property string $work_description
 * @property string $projects_done
 * @property string $leaving_reason
 * @property string $start_date
 * @property string $end_date
 * @property string $created_on
 * @property integer $created_by_id
 * @property integer $employee_id === Related data ===
 * @property User $createdBy
 * @property Profile $employee
 */
class WorkHistory extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->company_name;
    }

    public static function getRelievingTypeOptions()
    {
        return [
            "Formal",
            "Informal"
        ];
    }

    public function getRelievingType()
    {
        $list = self::getRelievingTypeOptions();
        return isset($list[$this->relieving_type_id]) ? $list[$this->relieving_type_id] : 'Not Defined';
    }

    public static function getEmployeeOptions()
    {
        /*
         * return [
         * "TYPE1",
         * "TYPE2",
         * "TYPE3"
         * ];
         */
        return self::listData(Profile::findActive()->all());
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
        } else {}
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%employee_work_history}}';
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
                    'company_name',
                    'relieving_type_id',
                    'created_by_id',
                    'employee_id',
                    'state_id'
                ],
                'required'
            ],
            [
                [
                    'is_current_job',
                    'relieving_type_id',
                    'created_by_id',
                    'employee_id',
                    'state_id'
                ],
                'integer'
            ],
            [
                [
                    'work_description',
                    'projects_done'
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
                    'company_name',
                    'designation',
                    'salary',
                    'leaving_reason'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'start_date',
                    'end_date'
                ],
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
                    'company_name',
                    'designation',
                    'salary',
                    'leaving_reason',
                    'is_current_job'
                ],
                'trim'
            ],
            [

                'company_name',
                'match',
                'pattern' => "/^(?:[\d,\/().]*[a-zA-Z][a-zA-Z\d,\/()\s&-_.]*)?$/",
                'message' => 'Company name is invalid'
            ],
            [
                [
                    'relieving_type_id'
                ],
                'in',
                'range' => array_keys(self::getRelievingTypeOptions())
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
            'company_name' => Yii::t('app', 'Company Name'),
            'is_current_job' => Yii::t('app', 'Is Current Job'),
            'designation' => Yii::t('app', 'Designation'),
            'relieving_type_id' => Yii::t('app', 'Relieving Type'),
            'salary' => Yii::t('app', 'Salary'),
            'work_description' => Yii::t('app', 'Work Description'),
            'projects_done' => Yii::t('app', 'Projects Done'),
            'leaving_reason' => Yii::t('app', 'Leaving Reason'),
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'employee_id' => Yii::t('app', 'Employee'),
            'state_id' => Yii::t('app', 'State')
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

    public function getFeeds()
    {
        return $this->hasMany(Feed::class, [
            'model_id' => 'id'
        ])->andWhere([
            'model_type' => self::class
        ]);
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
        $json['company_name'] = $this->company_name;
        $json['is_current_job'] = $this->is_current_job;
        $json['designation'] = $this->designation;
        $json['relieving_type_id'] = $this->relieving_type_id;
        $json['salary'] = $this->salary;
        $json['work_description'] = $this->work_description;
        $json['projects_done'] = $this->projects_done;
        $json['leaving_reason'] = $this->leaving_reason;
        $json['start_date'] = $this->start_date;
        $json['end_date'] = $this->end_date;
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
                $json['CreatedBy'] = $list;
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
                $json['Employee'] = $list;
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
        $relieving = array_keys(self::getRelievingTypeOptions());
        $employee = array_keys(self::getEmployeeOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->company_name = $faker->name;
            $model->is_current_job = 1;
            $model->designation = $faker->text(10);
            $model->relieving_type_id = $relieving[rand(0, count($relieving) - 1)];

            $model->salary = $faker->numerify();
            $model->work_description = $faker->text;
            $model->projects_done = $faker->text;
            $model->leaving_reason = $faker->text(10);
            $model->start_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->end_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->employee_id = $employee[rand(0, count($employee) - 1)];
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->created_by_id = User::getCurrentUser();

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

            $model->company_name = isset($item['company_name']) ? $item['company_name'] : $faker->name;

            $model->is_current_job = isset($item['is_current_job']) ? $item['is_current_job'] : 1;

            $model->designation = isset($item['designation']) ? $item['designation'] : $faker->text(10);

            $model->relieving_type_id = isset($item['relieving_type_id']) ? $item['relieving_type_id'] : 1;

            $model->salary = isset($item['salary']) ? $item['salary'] : $faker->text(10);

            $model->work_description = isset($item['work_description']) ? $item['work_description'] : $faker->text;

            $model->projects_done = isset($item['projects_done']) ? $item['projects_done'] : $faker->text;

            $model->leaving_reason = isset($item['leaving_reason']) ? $item['leaving_reason'] : $faker->text(10);

            $model->start_date = isset($item['start_date']) ? $item['start_date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->end_date = isset($item['end_date']) ? $item['end_date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;
            $model->state_id = self::STATE_ACTIVE;

            $model->created_by_id = isset($item['created_by_id']) ? $item['created_by_id'] : 1;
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
        return parent::isAllowed();
    }

    /**
     * Returns the user's total experience in months
     *
     * @param integer $user_id
     * @return number
     */
    public static function getTotalExperience($user_id)
    {
        $user = User::findOne($user_id);
        $months = 0;
        if ($user) {
            $work_histories = $user->profile->getWorkHistories();
            foreach ($work_histories->each() as $history) {
                $diff = date_diff(date_create($history->start_date), date_create($history->end_date));
                // converting into months
                $months += $diff->m + ($diff->y * 12);
            }
        }
        return $months;
    }
}
