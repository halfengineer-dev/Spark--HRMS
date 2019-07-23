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

/**
 * This is the model class for table "tbl_payroll_item".
 *
 * @property integer $id
 * @property string $title
 * @property string $month
 * @property integer $amount
 * @property integer $head_id
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $employee_id
 * @property integer $created_by_id
 * @property string $created_on === Related data ===
 * @property User $createdBy
 * @property Head $head
 */
namespace app\modules\payroll\models;

use app\models\User;
use Yii;
use yii\helpers\ArrayHelper;
use app\modules\employee\models\Profile;

class Item extends \app\components\TActiveRecord
{

    const TYPE_EARNING = 0;

    const TYPE_DEDUCTION = 1;

    const STATE_OLD = 0;

    const STATE_CURRENT = 1;

    const IS_MONTHLY = 1;

    const IS_YEARLY = 2;

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getTypeOptions()
    {
        return [
            self::TYPE_EARNING => "Earning",
            self::TYPE_DEDUCTION => "Deduction"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getStateOptions()
    {
        return [
            self::STATE_OLD => "Old",
            self::STATE_CURRENT => "Current"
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
            self::STATE_OLD => "default",
            self::STATE_CURRENT => "success"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_OLD => "Old",
            self::STATE_CURRENT => "Current"
        ];
    }

    public static function getHeadOptions()
    {
        return ArrayHelper::map(Head::findActive()->all(), 'id', 'title');
    }

    public function getHeadData()
    {
        $list = self::getHeadOptions();
        return isset($list[$this->head_id]) ? $list[$this->head_id] : 'Not Defined';
    }

    public static function getEmployeeOptions()
    {
        return ArrayHelper::Map(Profile::findActive()->all(), 'id', 'full_name');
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
        return '{{%payroll_item}}';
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
                    'month',
                    // 'amount',
                    'head_id',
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
                    'amount',
                    'head_id',
                    'type_id',
                    'state_id',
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
                    'head_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Head::className(),
                'targetAttribute' => [
                    'head_id' => 'id'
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
            'amount' => Yii::t('app', 'Amount'),
            'head_id' => Yii::t('app', 'Head'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'employee_id' => Yii::t('app', 'Employee'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On')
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
    public function getHead()
    {
        return $this->hasOne(Head::className(), [
            'id' => 'head_id'
        ]);
    }

    public function getEmployeeData()
    {
        return $this->hasOne(Profile::className(), [
            'id' => 'employee_id'
        ]);
    }

    public function getSalaryDetails()
    {
        $amount = self::findActive([
            'state_id' => self::STATE_CURRENT
        ])->andWhere([
            'employee_id' => $this->id,
            'month' => $this->month,
            'type_id' => self::TYPE_EARNING
        ])->sum('amount');
        return $amount;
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
        $relations['head_id'] = [
            'head',
            'Head',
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
        $json['title'] = $this->title;
        $json['month'] = $this->month;
        $json['amount'] = $this->amount;
        $json['head_id'] = $this->head_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['employee_id'] = $this->employee_id;
        $json['created_by_id'] = $this->created_by_id;
        $json['created_on'] = $this->created_on;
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
            // head
            $list = $this->head;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['head'] = $relationData;
            } else {
                $json['head'] = $list;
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
            $model->amount = $faker->text(10);
            $model->head_id = 1;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->employee_id = 1;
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

            $model->title = isset($item['title']) ? $item['title'] : $faker->text(10);

            $model->month = isset($item['month']) ? $item['month'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->amount = isset($item['amount']) ? $item['amount'] : $faker->text(10);

            $model->head_id = isset($item['head_id']) ? $item['head_id'] : 1;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;
            if (! $model->save()) {
                self::log($model->getErrorsString());
            }
        }
    }

    public function getTotalSalary($employee_id, $month)
    {
        $amount = self::findActive([
            'state_id' => self::STATE_CURRENT
        ])->andWhere([
            'employee_id' => $employee_id,
            'month' => $month,
            'type_id' => self::TYPE_EARNING
        ])->sum('amount');

        if (empty($amount))
            $amount = 0;
        return $amount;
    }

    public static function addBasic($user, $type)
    {
        $key = 'basic_percent';
        $basic_percentage = Setting::getValueData($key);

        if ($type == Item::IS_MONTHLY) {
            $basic = $user->take_home * ($basic_percentage->value / 100);
        } elseif ($type == Item::IS_YEARLY) {
            $basic = ($user->take_home / 12) * ($basic_percentage->value / 100);
        }
        $basic_amount = round($basic);
        $head_id = Head::findByTitle('Basic')->id;

        $model = self::findActive()->andWhere([
            'employee_id' => $user->employee_id,
            'head_id' => $head_id
        ])->one();

        if (empty($model)) {
            $model = new Item();
            $model->title = Head::findByTitle('Basic')->title;
            $model->month = date('Y-m-d');
        }

        $model->amount = $basic_amount;
        $model->state_id = Item::STATE_CURRENT;
        $model->head_id = $head_id;
        $model->type_id = Item::TYPE_EARNING;
        $model->employee_id = $user->employee_id;
        if (! $model->save()) {
            $model->getErrorsString();
        }
        $model->addEmployeePf($basic_amount, $user);
    }

    public function addEmployeePf($basic_amount, $user)
    {
        $key = 'employee_pf_contribution';
        $employeePf = Setting::getValueData($key);

        if (! empty($user->pf)) {
            $pf_amount = $basic_amount * ($employeePf->value / 100);
        } else {
            return 0;
        }
        $amountPf = round($pf_amount);
        $head_id = Head::findByTitle('Basic')->id;

        $model = $model = self::findActive()->andWhere([
            'employee_id' => $user->employee_id,
            'head_id' => $head_id
        ])->one();

        if (empty($model)) {
            $model = new Item();
            $model->title = Head::findByTitle('Basic')->title;
            $model->month = date('Y-m-d');
        }
        $model->amount = $amountPf;
        $model->state_id = Item::STATE_CURRENT;
        $model->head_id = $head_id;
        $model->type_id = Item::TYPE_EARNING;
        $model->employee_id = $user->employee_id;
        if (! $model->save()) {
            $model->getErrorsString();
        }

        $model->addEmployerPf($basic_amount, $user);
    }

    public function addEmployerPf($basic_amount, $user)
    {
        $head = 'employer_pf_contribution';
        $employerpf = Setting::getValueData($head);

        if (! empty($user->pf)) {
            $pf_amount = $basic_amount * ($employerpf->value / 100);
        } else {
            return 0;
        }
        $amountpf = round($pf_amount);
        $head_id = Head::findByTitle('Basic')->id;

        $model = $model = self::findActive()->andWhere([
            'employee_id' => $user->employee_id,
            'head_id' => $head_id
        ])->one();

        if (empty($model)) {
            $model = new Item();
            $model->title = Head::findByTitle('Basic')->title;
            $model->month = date('Y-m-d');
        }
        $model->amount = $amountpf;
        $model->state_id = Item::STATE_CURRENT;
        $model->head_id = $head_id;
        $model->type_id = Item::TYPE_EARNING;
        $model->employee_id = $user->employee_id;
        if (! $model->save()) {
            $model->getErrorsString();
        }

        //$gross = $model->getSumUser($user->id);
        $gross = $user->gross;
        $model->addEmployeeEsi($gross, $user);
    }

    public function getSumUser($user_id)
    {
        $amount = 0;
        $model = self::findAll([
            'type_id' => self::TYPE_EARNING,
            'employee_id' => $user_id
        ])->sum('amount');
        
        if(!empty($model)){
            $amount = $model;
        }
        return $amount;
    }
    
    public function addEmployeeEsi($gross, $user)
    {
        $head = 'employee_esi_contribution';
        $deduct = 'esi_deduct';
        $employee_esi = Setting::getValueData($head);
        $esi_deduct = Setting::getValueData($deduct);
        if(!empty($user->esi)){
            if($gross <= $esi_deduct->value){
                $esi_amount = $gross * ($employee_esi / 100);
            }else{
                $esi_amount = 0;
            }
        }else{
            return 0;
        }
        $amount_esi = round($esi_amount);
        $head = Head::findByTitle('employee_esi_contribution');
        
        $model = self::findActive()->andWhere([
            'employee_id' => $user->employee_id,
            'head_id' => $head->id
        ])->one();
        
        if (empty($model)) {
            $model = new Item();
            $model->title = $head->title;
            $model->month = date('Y-m-d');
        }
        $model->amount = $amount_esi;
        $model->state_id = Item::STATE_CURRENT;
        $model->head_id = $head->id;
        $model->type_id = Item::TYPE_DEDUCTION;
        $model->employee_id = $user->employee_id;
        if (! $model->save()) {
            $model->getErrorsString();
        }
        
        $model->addEmployerEsi($gross, $user);
    }
    
    public function addEmployerEsi($gross, $user)
    {
        $head = 'employer_esi_contribution';
        $deduct = 'esi_deduct';
        $employer_esi = Setting::getValueData($head);
        $esi_deduct = Setting::getValueData($deduct);
        
        if (!empty($user->esi)) {
            if ($gross <= $esi_deduct->value) {
                $esi_amount = $gross * ($employer_esi->value / 100);
            } else {
                $esi_amount = 0;
            }
        } else {
            return 0;
        }
        $amountesi = round($esi_amount);
        $head = Head::findByTitle('employer_esi_contribution');
        
        $model = $model = self::findActive()->andWhere([
            'employee_id' => $user->employee_id,
            'head_id' => $head->id
        ])->one();
        
        if (empty($model)) {
            $model = new Item();
            $model->title = $head->title;
            $model->month = date('Y-m-d');
        }
        $model->amount = $amountesi;
        $model->state_id = Item::STATE_CURRENT;
        $model->head_id = $head->id;
        $model->type_id = Item::TYPE_DEDUCTION;
        $model->employee_id = $user->employee_id;
        if (! $model->save()) {
            $model->getErrorsString();
        }
    }
    
}
