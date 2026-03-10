<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
namespace app\modules\finance\models;

use app\models\Feed;
use app\models\User;
use app\modules\company\models\Company;
use Yii;
use yii\helpers\VarDumper;
use app\models\File;

/**
 * This is the model class for table "tbl_finance_expense".
 *
 * @property integer $id
 * @property string $title
 * @property integer $currency_id
 * @property integer $amount
 * @property integer $cgst
 * @property integer $sgst
 * @property integer $igst
 * @property integer $tds
 * @property string $day
 * @property string $due_date
 * @property integer $check_id
 * @property string $bill_file
 * @property string $check_file
 * @property string $check_no
 * @property integer $vendor_id
 * @property integer $recurring_type_id
 * @property string $invoice_no
 * @property string $billing_date
 * @property string $customer_account
 * @property integer $type_id
 * @property integer $state_id
 * @property string $description
 * @property integer $company_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property ExpenseType $type
 * @property Company $company
 * @property Currency $currency
 */
class Expense extends \app\components\TActiveRecord
{

    public $sum;

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getCurrencyOptions()
    {
        return self::listData(Currency::findActive()->all());
    }

    const PAYMENT_CASH = 1;

    const PAYMENT_CHEQUE = 2;

    const PAYMENT_ONLINE = 3;

    const RECURRING_TYPE_ONE_TIME = 0;

    const RECURRING_TYPE_MONTHLY = 1;

    public static function getCheckOptions()
    {
        return [
            self::PAYMENT_CASH => "Cash",
            self::PAYMENT_CHEQUE => "Cheque",
            self::PAYMENT_ONLINE => "Online"
        ];
    }

    public function getCheck()
    {
        $list = self::getCheckOptions();
        return isset($list[$this->check_id]) ? $list[$this->check_id] : 'Not Defined';
    }

    public static function getTypeOptions()
    {
        return self::listData(ExpenseType::findActive()->all());
    }

    const STATE_UNPAID = 0;

    const STATE_PAID = 1;

    const STATE_CANCELLED = 2;

    const TYPE_YEARLY = 0;

    const TYPE_MONTHLY = 1;

    public static function getStateOptions()
    {
        return [
            self::STATE_UNPAID => "UnPaid",
            self::STATE_PAID => "Paid",
            self::STATE_CANCELLED => "Cancelled"
        ];
    }

    public static function getRecurringTypeOptions()
    {
        return [
            self::RECURRING_TYPE_ONE_TIME => "One Time",
            self::RECURRING_TYPE_MONTHLY => "Monthly"
        ];
    }

    public function getRecurringTypeTitle()
    {
        $list = self::getRecurringTypeOptions();
        return isset($list[$this->recurring_type_id]) ? $list[$this->recurring_type_id] : 'Not Defined';
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_PAID => [
                self::STATE_UNPAID,
                self::STATE_CANCELLED
            ],
            self::STATE_UNPAID => [
                self::STATE_PAID,
                self::STATE_CANCELLED
            ],
            self::STATE_CANCELLED => [
                self::STATE_UNPAID,
                self::STATE_PAID
            ]
        ];
    }

    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_UNPAID => "secondary",
            self::STATE_PAID => "success",
            self::STATE_CANCELLED => "danger"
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
            self::STATE_UNPAID => "UnPaid",
            self::STATE_PAID => "Paid",
            self::STATE_CANCELLED => "Cancel"
        ];
    }

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
    }

    public static function getVendorOptions()
    {
        return self::listData(Vendor::findActive()->all());
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->due_date)) {
                $this->due_date = date('Y-m-d');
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
        return '{{%finance_expense}}';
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
                    'currency_id',
                    'amount',
                    'cgst',
                    'sgst',
                    'igst',
                    'tds',
                    'day',
                    'due_date',
                    'recurring_type_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'cgst',
                    'sgst',
                    'igst',
                    'tds'
                ],
                'default',
                'value' => 0
            ],
            [
                [
                    'currency_id',
                    'amount',
                    'cgst',
                    'sgst',
                    'igst',
                    'tds',
                    'check_id',
                    'type_id',
                    'state_id',
                    'company_id',
                    'created_by_id',
                    'vendor_id',
                    'recurring_type_id'
                ],
                'integer'
            ],
            [
                [
                    'day',
                    'due_date',
                    'created_on',
                    'billing_date',
                    'sum'
                ],
                'safe'
            ],
            [
                [
                    'description'
                ],
                'string'
            ],
            [
                [
                    'title',
                    'check_no'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'invoice_no',
                    'customer_account'
                ],
                'string',
                'max' => 64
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
                    'type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => ExpenseType::class,
                'targetAttribute' => [
                    'type_id' => 'id'
                ]
            ],
            [
                [
                    'company_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Company::class,
                'targetAttribute' => [
                    'company_id' => 'id'
                ]
            ],
            [
                [
                    'currency_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Currency::class,
                'targetAttribute' => [
                    'currency_id' => 'id'
                ]
            ],
            [
                [
                    'title',
                    'check_no',
                    'bill_file',
                    'check_file'
                ],
                'trim'
            ],
            [
                [
                    'bill_file'
                ],
                'file',
                'skipOnEmpty' => true,
                'extensions' => 'png, jpg,jpeg'
            ],
            [
                [
                    'check_file'
                ],
                'file',
                'skipOnEmpty' => true,
                'extensions' => 'png, jpg,jpeg'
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
            'currency_id' => Yii::t('app', 'Currency'),
            'cgst' => Yii::t('app', 'CGST'),
            'sgst' => Yii::t('app', 'SGST'),
            'igst' => Yii::t('app', 'IGST'),
            'tds' => Yii::t('app', 'TDS'),
            'amount' => Yii::t('app', 'Amount'),
            'day' => Yii::t('app', 'Date of Payment'),
            'due_date' => Yii::t('app', 'Due Date'),
            'check_id' => Yii::t('app', 'Payment Type'),
            'bill_file' => Yii::t('app', 'Bill File'),
            'check_file' => Yii::t('app', 'Cheque File'),
            'check_no' => Yii::t('app', 'Cheque No'),
            'vendor_id' => Yii::t('app', 'Vendor'),
            'recurring_type_id' => Yii::t('app', 'Recurring Type'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'description' => Yii::t('app', 'Description'),
            'company_id' => Yii::t('app', 'Company'),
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

    public function getVendor()
    {
        return $this->hasOne(Vendor::class, [
            'id' => 'vendor_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(ExpenseType::class, [
            'id' => 'type_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompany()
    {
        return $this->hasOne(Company::class, [
            'id' => 'company_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCurrency()
    {
        return $this->hasOne(Currency::class, [
            'id' => 'currency_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBillFile()
    {
        return $this->hasOne(File::class, [
            'id' => 'bill_file'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCheckFile()
    {
        return $this->hasOne(File::class, [
            'id' => 'check_file'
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
        $relations['vendor_id'] = [
            'vendor',
            'Vendor',
            'id'
        ];
        $relations['type_id'] = [
            'type',
            'ExpenseType',
            'id'
        ];
        $relations['company_id'] = [
            'company',
            'Company',
            'id'
        ];
        $relations['currency_id'] = [
            'currency',
            'Currency',
            'id'
        ];
        $relations['bill_file'] = [
            'billFile',
            'File',
            'id'
        ];
        $relations['check_file'] = [
            'checkFile',
            'File',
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
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;

        if ($old_state == self::STATE_PAID && (! User::isAdmin() && ! $insert)) {
            $this->addError('state_id', 'Cannot be updated in state: ' . $this->state);
            return false;
        }

        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_PAID:
                    if (empty($this->day)) {
                        $this->day = date("Y-m-d");
                    }
                    break;
            }
        }

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['currency_id'] = $this->currency_id;
        $json['cgst'] = $this->cgst;
        $json['sgst'] = $this->sgst;
        $json['igst'] = $this->igst;
        $json['tds'] = $this->tds;
        $json['amount'] = $this->amount;
        $json['day'] = $this->day;
        $json['due_date'] = $this->due_date;
        $json['check_id'] = $this->check_id;
        if (isset($this->bill_file))
            $json['bill_file'] = \Yii::$app->createAbsoluteUrl('expense/download', array(
                'file' => $this->bill_file
            ));
        if (isset($this->check_file))
            $json['check_file'] = \Yii::$app->createAbsoluteUrl('expense/download', array(
                'file' => $this->check_file
            ));
        $json['check_no'] = $this->check_no;
        $json['vendor_id'] = $this->vendor_id;
        $json['recurring_type_id'] = $this->recurring_type_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['description'] = $this->description;
        $json['company_id'] = $this->company_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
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
            // type
            $list = $this->type;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['type'] = $relationData;
            } else {
                $json['Type'] = $list;
            }
            // company
            $list = $this->company;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['company'] = $relationData;
            } else {
                $json['Company'] = $list;
            }
            // currency
            $list = $this->currency;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['currency'] = $relationData;
            } else {
                $json['Currency'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/finance/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->currency_id = 1;
            $model->cgst = $faker->text(10);
            $model->sgst = $faker->text(10);
            $model->igst = $faker->text(10);
            $model->tds = $faker->text(10);
            $model->amount = $faker->text(10);
            $model->day = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->due_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->check_id = 1;
            $model->bill_file = $faker->text(10);
            $model->check_file = $faker->text(10);
            $model->check_no = $faker->text(10);
            $model->type_id = 0;
            $model->state_id = 0;
            $model->description = $faker->text;
            $model->company_id = 1;
            $model->save();
        }
    }

    public static function addPaidSalary($title, $amount, $company_id, $day)
    {
        $model = self::find()->where([
            'title' => $title,
            'day' => $day
        ])->one();

        if ($model) {
            self::log($day . ':day already there:' . $model->id);
            return false;
        }
        $model = new self();
        $model->loadDefaultValues();
        $model->title = $title;
        $model->currency_id = 5; // INR
        $model->amount = $amount;
        $model->due_date = $day;
        $model->day = $day;

        $model->type_id = 8;
        $model->check_id = self::PAYMENT_ONLINE;
        $model->state_id = self::STATE_PAID;
        $model->description = $title;
        $model->company_id = $company_id;

        if (! $model->save()) {
            self::log('Error : ' . $model->getErrorsString());
            return false;
        }
        return true;
    }

    public static function addData($data)
    {
        $faker = \Faker\Factory::create();
        if (self::find()->count() != 0)
            return;
        foreach ($data as $item) {
            $model = new self();

            $model->title = isset($item['title']) ? $item['title'] : $faker->text(10);
            $model->currency_id = isset($item['currency_id']) ? $item['currency_id'] : 1;
            $model->cgst = isset($item['cgst']) ? $item['cgst'] : $faker->text(10);
            $model->sgst = isset($item['sgst']) ? $item['sgst'] : $faker->text(10);
            $model->igst = isset($item['igst']) ? $item['igst'] : $faker->text(10);
            $model->tds = isset($item['tds']) ? $item['tds'] : $faker->text(10);
            $model->amount = isset($item['amount']) ? $item['amount'] : $faker->text(10);
            $model->day = isset($item['day']) ? $item['day'] : $faker->date($format = 'Y-m-d', $max = 'now');
            $model->due_date = isset($item['due_date']) ? $item['due_date'] : $faker->date($format = 'Y-m-d', $max = 'now');
            $model->check_id = isset($item['check_id']) ? $item['check_id'] : 1;
            $model->bill_file = isset($item['bill_file']) ? $item['bill_file'] : $faker->text(10);
            $model->check_file = isset($item['check_file']) ? $item['check_file'] : $faker->text(10);
            $model->check_no = isset($item['check_no']) ? $item['check_no'] : $faker->text(10);
            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
            $model->description = isset($item['description']) ? $item['description'] : $faker->text;
            $model->company_id = isset($item['company_id']) ? $item['company_id'] : 1;

            $model->save();
        }
    }

    /**
     * Get Ammount reaned in each month
     *
     * @param integer $state
     * @param integer $created_by_id
     * @param string $dateAttribute
     * @return number[]
     */
    public static function monthly($state = null, $created_by_id = null, $dateAttribute = 'due_date', $date = null)
    {
        $date = new \DateTime(date('Y-m'));

        $date->modify('-1 year');

        $count = [];
        $query = self::find()->cache();
        for ($i = 1; $i <= 12; $i ++) {
            $date->modify('+1 months');
            $year = $date->format('Y');
            $month = $date->format('m');

            $query->where([
                "MONTH($dateAttribute)" => $month,
                "YEAR($dateAttribute)" => $year
            ]);

            if ($created_by_id !== null) {
                $query->andWhere([
                    'created_by_id' => $created_by_id
                ]);
            }

            if ($state !== null) {
                $state = is_array($state) ? $state : [
                    $state
                ];
                $query->andWhere([
                    'in',
                    'state_id',
                    $state
                ]);
            }
            $count[$month] = self::getTotalAmount($query);
        }
        return $count;
    }

    public static function getTotalExpense($id = null, $searchAttribute = null, $company_id = null)
    {
        $query = self::find()->cache();

        if ($id != null) {

            $query->andWhere([
                'type_id' => $id
            ]);
        }
        if ($company_id != null) {
            $query->andWhere([
                'company_id' => $company_id
            ]);
        }
        if ($searchAttribute != null) {

            $query->andWhere([
                'like',
                'day',
                $searchAttribute
            ]);
        }
        return self::getTotalAmount($query);
    }

    public function getExpenseAmount($duration, $state = null, $company_id = null)
    {
        $month = date($duration == self::TYPE_YEARLY ? 'Y' : 'Y-m', strtotime($this->day));

        $query = self::find()->cache();

        $query->andWhere([
            'like',
            'day',
            $month
        ]);

        $query->andWhere([
            'type_id' => $this->type_id
        ]);

        if ($state !== null) {
            $query->andWhere([
                'state_id' => $state
            ]);
        }
        $query->andWhere([
            'not in',
            'state_id',
            self::STATE_CANCELLED
        ]);

        if ($company_id != null) {
            $query->andWhere([
                'company_id' => $company_id
            ]);
        }

        return self::getTotalAmount($query);
    }

    public function getAmountCurrency()
    {
        return Yii::$app->formatter->asCurrency($this->amount, $this->currency->name);
        // return $this->amount . ' [' . $this->currency->name . ']';
    }

    public function getTotalTaxAmount()
    {
        return ((float) $this->cgst + (float) $this->sgst + (float) $this->igst + (float) $this->amount) - ((float) $this->tds);
    }

    public static function getWeeklyNew($start_date, $end_date, $state = null)
    {
        if ($start_date == null || $end_date == null) {
            $start_date = date('Y-m-d', strtotime('monday this week'));
            $end_date = date('Y-m-d', strtotime('+6 days' . $start_date));
        }
        $query = self::find()->cache();
        $query->andWhere([
            'between',
            'DATE(`day`)',
            $start_date,
            $end_date
        ]);
        if ($state !== null) {
            $query->andWhere([
                'state_id' => $state
            ]);
        }
        $query->andWhere([
            '!=',
            'state_id',
            self::STATE_CANCELLED
        ]);

        return self::getTotalAmount($query);
    }

    public static function getTotalAmount($query)
    {
        $total = 0;
        foreach ($query->each() as $model) {
            if ($model->currency != null) {
                $total += $model->currency->getExchanged($model->amount);
            }
        }
        return $total;
    }

    public static function getExpensesSummary($date, $state = null, $company_id = null)
    {
        $query = self::find()->cache();
        if ($state !== null) {
            $query->andWhere([
                'state_id' => $state
            ]);
        }

        $query->andWhere([
            'like',
            'day',
            $date
        ])->andWhere([
            '!=',
            'state_id',
            self::STATE_CANCELLED
        ]);

        if ($company_id != null) {
            $query->andWhere([
                'company_id' => $company_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'company_id',
                \Yii::$app->user->company
            ]);
        }

        return self::getTotalAmount($query);
    }

    public function isAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }
        if (User::hasDepartment('HR') || User::hasDepartment('PC')) {
            return true;
        }
        return false;
    }

    /**
     * Get Transactions
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactions()
    {
        return $this->hasMany(Transaction::class, [
            'model_id' => 'id'
        ])->andWhere([
            'model_type' => get_called_class()
        ]);
    }

    /**
     * Get last paid transaction
     *
     * @return Transaction|null
     */
    public function getPaidTransaction()
    {
        return $this->getTransactions()
            ->cache()
            ->andWhere([
            'in',
            'state_id',
            [
                Transaction::STATE_COMPLETED
            ]
        ])
            ->orderBy('id DESC')
            ->one();
    }

    public function getPaidTransactionDate()
    {
        $last = $this->getPaidTransaction();
        return $last ? $last->completed_on : null;
    }

    public function getPaidTransactionUTR()
    {
        $last = $this->getPaidTransaction();
        return $last ? $last->transaction : null;
    }

    public function createTranscation($vendor, $remarks, $clean = false)
    {
        if ($this->state_id != self::STATE_UNPAID) {
            return false;
        }

        $query = $this->getTransactions()->andWhere([
            'in',
            'state_id',
            [
                Transaction::STATE_NEW
            ]
        ]);

        if ($query->count() > 0) {
            self::log($this . ' : alreday there: ' . $query->count());

            if ($clean) {
                self::deleteRelatedAll($query);
            } else {
                return true;
            }
        }

        $model = new Transaction();
        $model->loadDefaultValues();
        $model->title = $vendor->name;
        $model->account = $vendor->bank_account;
        $model->ifsc = $vendor->bank_ifsc;
        // $model->mobile = $this->contact_no;
        $model->model_id = $this->id;
        $model->model_type = Expense::class;
        $model->amount = (string) $this->getTotalTaxAmount();
        $model->currency_id = $this->currency_id;
        $model->remarks = $remarks;
        $model->bank_id = $this->company->banks[0]->id;
        $model->type_id = 1;
        $model->state_id = Transaction::STATE_NEW;
        if (! $model->save()) {
            VarDumper::dump($model);
            exit();
        }
        return true;
    }

    public function cancelTranscation()
    {
        $query = $this->getTransactions()->where([
            'state_id' => Transaction::STATE_NEW
        ]);
        foreach ($query->each() as $transcation) {
            self::log('cancelTranscation : ' . $transcation);
            $transcation->state_id == Transaction::STATE_CANCELLED;
            $transcation->save();
        }
    }

    public function handleTranscation($transcation)
    {
        self::log('handleTranscation:' . $transcation->getState());

        if ($transcation->state_id == Transaction::STATE_COMPLETED) {

            $this->description .= 'Transcation:' . $transcation->transaction;
            $this->day = $transcation->completed_on;
            $this->state_id = self::STATE_PAID;
            // $this->type_id = self::PAYMENT_ONLINE;
            $this->save();
        }
        if ($transcation->state_id == Transaction::STATE_FAILED) {
            // TODO We may have to try again !!!
        }
    }

    public static function getExportColumn()
    {
        return [
            'id',
            'title',
            [
                'attribute' => 'amount',
                'value' => function ($data) {
                    return $data->amountCurrency;
                }
            ],

            'due_date:date',
            [
                'attribute' => 'check_id',
                'value' => function ($data) {
                    return $data->check;
                }
            ],
            [
                'attribute' => 'type_id',
                'value' => function ($data) {
                    return $data->getCheck();
                }
            ],
            [
                'attribute' => 'state_id',
                'value' => function ($data) {
                    return $data->getState();
                }
            ],
            'invoice_no',
            'paidTransactionDate:datetime',
            'paidTransactionUTR',
            [
                'attribute' => 'company_id',
                'value' => function ($data) {
                    return $data->company;
                }
            ],
            'created_on:datetime',
            [
                'attribute' => 'created_by_id',
                'value' => function ($data) {
                    return $data->createdBy;
                }
            ]
        ];
    }

    public function getBillFileLink()
    {
        if (! empty($this->bill_file)) {
            return $this->billFile->linkify();
        }
        $query = $this->getFiles();
        if ($query->count() > 0) {
            $file = $query->orderBy('id DESC')->one();
            if ($file) {
                return $file->linkify();
            }
        }
        return null;
    }
}
