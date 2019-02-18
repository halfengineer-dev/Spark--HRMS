<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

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
 * @property string $create_time
 * @property integer $created_by_id
 * @property integer $employee_id === Related data ===
 * @property User $createdBy
 * @property Profile $employee
 */
namespace app\modules\employee\models;

use app\models\Feed;
use app\models\User;
use Yii;

class WorkHistory extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->company_name;
    }

    public static function getRelievingTypeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getRelievingType()
    {
        $list = self::getRelievingTypeOptions();
        return isset($list[$this->relieving_type_id]) ? $list[$this->relieving_type_id] : 'Not Defined';
    }

    public static function getEmployeeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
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
            if (empty($this->create_time)) {
                $this->create_time = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = Yii::$app->user->id;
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
                    'employee_id'
                ],
                'required'
            ],
            [
                [
                    'is_current_job',
                    'relieving_type_id',
                    'created_by_id',
                    'employee_id'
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
                    'create_time'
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
                    'employee_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Profile::className(),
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
                [
                    'company_name'
                ],
                'app\components\TNameValidator'
            ],
            [
                [
                    'relieving_type_id'
                ],
                'in',
                'range' => array_keys(self::getRelievingTypeOptions())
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
            'create_time' => Yii::t('app', 'Create Time'),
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
        return $this->hasOne(User::className(), [
            'id' => 'created_by_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmployee()
    {
        return $this->hasOne(Profile::className(), [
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
        return parent::beforeDelete();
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
        $json['create_time'] = $this->create_time;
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

    public function getUrl($action = 'view', $id = null)
    {
        $params = [
            '/employee/' . $this->getControllerID() . '/' . $action
        ];
        if ($id != null)
            $params['id'] = $id;
        else
            $params['id'] = $this->id;
        // add the title parameter to the URL
        if ($this->hasAttribute('title'))
            $params['title'] = $this->title;
        else
            $params['title'] = (string) $this;
        return Yii::$app->getUrlManager()->createAbsoluteUrl($params, true);
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            
            $model->company_name = $faker->name;
            $model->is_current_job = $faker->boolean;
            $model->designation = $faker->text(10);
            $model->relieving_type_id = 0;
            $model->salary = $faker->text(10);
            $model->work_description = $faker->text;
            $model->projects_done = $faker->text;
            $model->leaving_reason = $faker->text(10);
            $model->start_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->end_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->employee_id = 1;
            $model->save();
        }
    }
}
