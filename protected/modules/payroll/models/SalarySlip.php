<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_payroll_salary_slip".
 *
 * @property integer $id
 * @property string $title
 * @property string $month
 * @property string $total_days
 * @property string $working_days
 * @property integer $take_home
 * @property integer $gross
 * @property integer $pf
 * @property integer $esi
 * @property integer $tds
 * @property integer $extra
 * @property integer $deductions
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $company_id
 * @property integer $employee_id
 * @property integer $created_by_id
 * @property string $created_on === Related data ===
 * @property Company $company
 * @property User $createdBy
 */
namespace app\modules\payroll\models;

use app\models\User;
use app\modules\company\models\Company;
use Yii;

class SalarySlip extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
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
            self::STATE_INACTIVE => "default",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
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

    public static function getCompanyOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
        // return ArrayHelper::Map ( Company::findActive ()->all (), 'id', 'title' );
    }

    public static function getEmployeeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getEmployee()
    {
        $list = self::getEmployeeOptions();
        return isset($list[$this->employee_id]) ? $list[$this->employee_id] : 'Not Defined';
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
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
        return '{{%payroll_salary_slip}}';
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
                    'title',
                    'total_days',
                    'working_days',
                    'take_home',
                    'gross',
                    'deductions',
                    'company_id',
                    'employee_id',
                    'created_by_id',
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'month',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'total_days',
                    'working_days'
                ],
                'number'
            ],
            [
                [
                    'take_home',
                    'gross',
                    'pf',
                    'esi',
                    'tds',
                    'extra',
                    'deductions',
                    'type_id',
                    'state_id',
                    'company_id',
                    'employee_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'title'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'company_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Company::className(),
                'targetAttribute' => [
                    'company_id' => 'id'
                ]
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
                    'title'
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
            'title' => Yii::t('app', 'Title'),
            'month' => Yii::t('app', 'Month'),
            'total_days' => Yii::t('app', 'Total Days'),
            'working_days' => Yii::t('app', 'Working Days'),
            'take_home' => Yii::t('app', 'Take Home'),
            'gross' => Yii::t('app', 'Gross'),
            'pf' => Yii::t('app', 'Pf'),
            'esi' => Yii::t('app', 'Esi'),
            'tds' => Yii::t('app', 'Tds'),
            'extra' => Yii::t('app', 'Extra'),
            'deductions' => Yii::t('app', 'Deductions'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'company_id' => Yii::t('app', 'Company'),
            'employee_id' => Yii::t('app', 'Employee'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompany()
    {
        return $this->hasOne(Company::className(), [
            'id' => 'company_id'
        ]);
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
        $relations['company_id'] = [
            'company',
            'Company',
            'id'
        ];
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
        $json['title'] = $this->title;
        $json['month'] = $this->month;
        $json['total_days'] = $this->total_days;
        $json['working_days'] = $this->working_days;
        $json['take_home'] = $this->take_home;
        $json['gross'] = $this->gross;
        $json['pf'] = $this->pf;
        $json['esi'] = $this->esi;
        $json['tds'] = $this->tds;
        $json['extra'] = $this->extra;
        $json['deductions'] = $this->deductions;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['company_id'] = $this->company_id;
        $json['employee_id'] = $this->employee_id;
        $json['created_by_id'] = $this->created_by_id;
        $json['created_on'] = $this->created_on;
        if ($with_relations) {
            // company
            $list = $this->company;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['company'] = $relationData;
            } else {
                $json['company'] = $list;
            }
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
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/payroll/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            
            $model->title = $faker->text(10);
            $model->month = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->total_days = $faker->text(10);
            $model->working_days = $faker->text(10);
            $model->take_home = $faker->text(10);
            $model->gross = $faker->text(10);
            $model->pf = $faker->text(10);
            $model->esi = $faker->text(10);
            $model->tds = $faker->text(10);
            $model->extra = $faker->text(10);
            $model->deductions = $faker->text(10);
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->company_id = 1;
            $model->employee_id = 1;
            $model->save();
        }
    }

    public static function addData($data)
    {
        if (self::find()->count() != 0)
            return;
        foreach ($data as $item) {
            $model = new self();
            
            $model->title = isset($item['title']) ? $item['title'] : $faker->text(10);
            
            $model->month = isset($item['month']) ? $item['month'] : $faker->date($format = 'Y-m-d', $max = 'now');
            
            $model->total_days = isset($item['total_days']) ? $item['total_days'] : $faker->text(10);
            
            $model->working_days = isset($item['working_days']) ? $item['working_days'] : $faker->text(10);
            
            $model->take_home = isset($item['take_home']) ? $item['take_home'] : $faker->text(10);
            
            $model->gross = isset($item['gross']) ? $item['gross'] : $faker->text(10);
            
            $model->pf = isset($item['pf']) ? $item['pf'] : $faker->text(10);
            
            $model->esi = isset($item['esi']) ? $item['esi'] : $faker->text(10);
            
            $model->tds = isset($item['tds']) ? $item['tds'] : $faker->text(10);
            
            $model->extra = isset($item['extra']) ? $item['extra'] : $faker->text(10);
            
            $model->deductions = isset($item['deductions']) ? $item['deductions'] : $faker->text(10);
            
            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
            
            $model->company_id = isset($item['company_id']) ? $item['company_id'] : 1;
            
            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;
            $model->save();
        }
    }
}
