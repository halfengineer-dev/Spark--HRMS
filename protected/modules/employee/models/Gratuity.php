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
use app\modules\payroll\models\Transfer;
use app\modules\payroll\models\TransferItem;
use Yii;
use app\modules\payroll\models\SalarySheet;
use yii\base\Exception;

/**
 * This is the model class for table "tbl_employee_gratuity".
 *
 * @property integer $id
 * @property integer $amount
 * @property integer $employee_id
 * @property integer $duration
 * @property integer $state_id
 * @property integer $type_id
 * @property string $from_date
 * @property string $to_date
 * @property string $paid_on
 * @property integer $transaction_no
 * @property string $created_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property Profile $employee
 */
class Gratuity extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->amount;
    }

    public static function getEmployeeOptions()
    {
        return self::listData(Profile::findActive()->all());
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    const STATE_APPROVED = 3;

    const STATE_COMPLETED = 4;

    public $basic = 0;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Deleted",
            self::STATE_APPROVED => "Approved",
            self::STATE_COMPLETED => "Completed"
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
            self::STATE_DELETED => "danger",
            self::STATE_APPROVED => "primary",
            self::STATE_COMPLETED => "success"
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
            self::STATE_INACTIVE => [
                self::STATE_ACTIVE,
                self::STATE_APPROVED,
                self::STATE_DELETED
            ],
            self::STATE_ACTIVE => [
                self::STATE_APPROVED,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE
            ],
            self::STATE_APPROVED => [
                self::STATE_COMPLETED
            ],
            self::STATE_COMPLETED => [
                self::STATE_INACTIVE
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

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = \date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
            if ($this->duration < 5) {
                $this->addError('duration', $this->getAttributeLabel("Experience is less than 5 years"));
                return false;
            }
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%employee_gratuity}}';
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
                    'amount',
                    'employee_id',
                    'duration',
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'amount',
                    'employee_id',
                    'duration',
                    'state_id',
                    'type_id',
                    'transaction_no',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'from_date',
                    'to_date',
                    'paid_on',
                    'created_on'
                ],
                'safe'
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
            'amount' => Yii::t('app', 'Amount'),
            'employee_id' => Yii::t('app', 'Employee'),
            'duration' => Yii::t('app', 'Duration'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'from_date' => Yii::t('app', 'From Date'),
            'to_date' => Yii::t('app', 'To Date'),
            'paid_on' => Yii::t('app', 'Paid On'),
            'transaction_no' => Yii::t('app', 'Transaction No'),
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

    public function getPreviousEvents()
    {
        $query = self::find()->where([
            'not in',
            'id',
            [
                $this->id
            ]
        ])->andWhere([
            'employee_id' => $this->employee_id
        ]);
        return $query;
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
        if (! User::hasAccess(5000, 'HR') && ! User::hasAccess(5000, 'Finance')) {
            return false;
        }
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_APPROVED:
                    if (! User::hasRankGreaterThan(10000)) {
                        return false;
                    }
                    break;
                case self::STATE_COMPLETED:
                    $this->paid_on = \date('Y-m-d H:i:s');
                    break;
            }
        }
        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['amount'] = $this->amount;
        $json['employee_id'] = $this->employee_id;
        $json['duration'] = $this->duration;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['from_date'] = $this->from_date;
        $json['to_date'] = $this->to_date;
        $json['paid_on'] = $this->paid_on;
        $json['transaction_no'] = $this->transaction_no;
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
            $model->amount = $faker->text(10);
            $model->employee_id = 1;
            $model->duration = $faker->text(10);
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
            $model->from_date = \date('Y-m-d');
            $model->to_date = \date('Y-m-d');
            $model->paid_on = \date('Y-m-d');
            $model->transaction_no = $faker->text(10);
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

            $model->amount = isset($item['amount']) ? $item['amount'] : $faker->text(10);

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;

            $model->duration = isset($item['duration']) ? $item['duration'] : $faker->text(10);
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;

            $model->from_date = isset($item['from_date']) ? $item['from_date'] : \date('Y-m-d');

            $model->to_date = isset($item['to_date']) ? $item['to_date'] : \date('Y-m-d');

            $model->paid_on = isset($item['paid_on']) ? $item['paid_on'] : \date('Y-m-d');

            $model->transaction_no = isset($item['transaction_no']) ? $item['transaction_no'] : $faker->text(10);
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;
        if (User::hasAccess(1000, 'HR') || User::hasAccess(1000, 'Finance')) {
            return true;
        }
        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }
        if (\Yii::$app->user->id == $this->employee_id) {
            return true;
        }
        return false;
    }

    public function afterSave($insert, $changedAttributes)
    {
        return parent::afterSave($insert, $changedAttributes);
    }

    public function lastGratuity()
    {
        return Gratuity::find()->where([
            'employee_id' => $this->employee_id,
            'state_id' => Gratuity::STATE_COMPLETED
        ])
            ->orderBy('id DESC')
            ->one();
    }

    public function settlement()
    {
        if ($this->state_id != Gratuity::STATE_APPROVED) {
            return false;
        }
        $transfer = $this->transferGratuity();
        if ($transfer) {
            $this->state_id = self::STATE_COMPLETED;
            $comment = "Final Gratuity amount : " . $transfer->amount . " transfered to bank :" . $transfer->bank_account;

            if ($this->save()) {
                $this->updateHistory($comment);
                return true;
            }
        }
        return false;
    }

    public function transferGratuity($month = null)
    {
        if ($month == null) {
            $month = date('Y-m');
        }

        $company = $this->employee->company;
        $transfer = Transfer::find()->where([
            'month' => $month,
            'due_on' => date('Y-m-d'),
            'company_id' => $company->id
        ])->one();
        if (empty($transfer)) {
            $transfer = new Transfer();
            $transfer->title = $company . ':Gratuity Transfer :' . $month;
            $transfer->month = $month;
            $transfer->due_on = date('Y-m-d');
            $transfer->state_id = Transfer::STATE_INIT;
            $transfer->company_id = $company->id;
            $transfer->save();
        }
        $salarySheet = new SalarySheet();
        $salarySheet->loadDefaultValues();
        $salarySheet->employee_id = $this->employee_id;
        $salarySheet->gratuity = $this->amount;
        $salarySheet->in_hand = $this->amount;
        $salarySheet->state_id = 1;
        $salarySheet->type_id = SalarySheet::TYPE_GRATUITY;
        $salarySheet->ctc = 0;
        $salarySheet->paid_days = '1';
        $salarySheet->total_days = '1';

        $salarySheet->basic = 0;
        $salarySheet->month = $month;
        if (! $salarySheet->save()) {
            self::log('SalarySheet not saved');
            return null;
        }
        self::log('TransferItem : new');
        $model = new TransferItem();
        $model->loadDefaultValues();
        $model->month = $month;

        $model->state_id = TransferItem::STATE_PENDING;
        $model->employee_id = $this->employee_id;

        $model->transfer_id = $transfer->id;
        $model->amount = $this->amount;
        $model->type_id = 1;
        $bank = $this->employee->getActiveBank();
        if ($bank == null) {
            self::log('Bank detail is missing');
            return null;
        }
        $model->bank_account = $bank->account;
        $model->bank_ifsc = $bank->getIFSC();
        $model->salary_sheet_id = $salarySheet->id;
        if (! $model->save()) {
            self::log('Bank detail is missing');
            return null;
        }
        return $model;
    }

    public function getAmount()
    {
        if ($this->duration >= 5) {
            $package = $this->employee->currentPackage;
            if ($package) {
                $this->basic = $package->basic;
                $amount = floor(($package->basic * $this->duration * 15) / 26);
                return $amount;
            }
        }
        return 0;
    }

    public function getDuration()
    {
        $d1 = new \DateTime($this->from_date);
        $d2 = new \DateTime($this->to_date);
        $diff = $d1->diff($d2);
        $duration = round((($diff->y * 12) + ($diff->m)) / 12);
        return $duration;
    }
}
