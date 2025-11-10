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
namespace app\modules\pms\models;

use app\components\helpers\TArrayHelper;
use app\models\EmailQueue;
use app\models\User;
use app\modules\company\models\Company;
use app\modules\finance\models\Currency;
use Yii;
use app\modules\target\models\Goal;
use app\modules\target\models\Record;
use app\modules\target\models\User as TargetUser;
use app\components\TPdfWriter;
use app\components\helpers\TFileHelper;

/**
 * This is the model class for table "tbl_pms_invoice".
 *
 * @property integer $id
 * @property integer $amount
 * @property integer $currency_type_id
 * @property integer $gst
 * @property string $invoiced_on
 * @property string $paid_on
 * @property string $transaction
 * @property integer $transaction_type_id
 * @property integer $type_id
 * @property integer $state_id
 * @property string $description
 * @property integer $project_id
 * @property integer $milestone_id
 * @property integer $client_id
 * @property integer $company_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property Client $client
 * @property Company $company
 * @property User $createdBy
 * @property Project $project
 */
class Invoice extends \app\components\TActiveRecord
{

    public $sum;

    const STATE_DRAFT = 0;

    const STATE_SUBMITTED = 1;

    const STATE_PAID = 2;

    const STATE_CANCELLED = 3;

    const TYPE_ADVANCE = 0;

    const TYPE_MILESTONE = 1;

    const TYPE_RECOVERY = 2;

    const TYPE_SEO = 3;

    public function __toString()
    {
        return (string) 'Invoice-' . $this->id . ':' . $this->project;
    }

    public function getCode()
    {
        return date('Y') . '-' . $this->project->id . '-' . $this->id;
    }

    public function getMilestoneOptions()
    {
        return self::listData($this->project->milestones);
    }

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
    }

    public static function getProjectOptions()
    {
        return self::listData(Project::findActive()->all());
    }

    public static function getCurrencyOptions()
    {
        return self::listData(Currency::findActive()->distinct()->all());
    }

    public static function getStateOptions()
    {
        return [
            self::STATE_DRAFT => "Draft",
            self::STATE_SUBMITTED => "Pending",
            self::STATE_PAID => "Paid",
            self::STATE_CANCELLED => "Cancelled"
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
            self::STATE_DRAFT => "primary",
            self::STATE_SUBMITTED => "warning",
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
            self::STATE_DRAFT => "New",
            self::STATE_SUBMITTED => "Submit",
            self::STATE_PAID => "Paid",
            self::STATE_CANCELLED => "Cancel"
        ];
    }

    public static function getTransactionTypeOptions()
    {
        return [
            "Cash/Cheque",
            "upwork",
            "PayPal/Stripe/Payoneer",
            "WireTransfer/ACH/NEFT/BankTransfer",
            "Others"
        ];
    }

    public function getTransactionType()
    {
        $list = self::getTransactionTypeOptions();
        return isset($list[$this->transaction_type_id]) ? $list[$this->transaction_type_id] : 'Not Defined';
    }

    public static function getTypeOptions()
    {
        return [
            self::TYPE_ADVANCE => "Advance",
            self::TYPE_MILESTONE => "Milestone",
            self::TYPE_RECOVERY => "Recovery",
            self::TYPE_SEO => "SEO/Bonus"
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
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = User::getCurrentUser();
            }
        }
        if (empty($this->client_id)) {
            $this->client_id = $this->project->client_id;
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%pms_invoice}}';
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
                    'project_id',
                    'client_id',
                    'amount',
                    'invoiced_on',
                    'created_by_id',
                    'currency_type_id',
                    'type_id'
                ],
                'required'
            ],
            [
                [
                    'transaction'
                ],
                'required',
                'on' => 'transaction'
            ],
            [
                [

                    'currency_type_id',
                    'type_id',
                    // 'service_tax',
                    'transaction_type_id',
                    'state_id',
                    'created_by_id',
                    'client_id',
                    'company_id'
                ],
                'integer'
            ],
            [
                [
                    'amount'
                ],
                'integer',
                'min' => 10
            ],
            [
                [
                    'invoiced_on',
                    'paid_on',
                    'created_on',
                    'gst',
                    'milestone_id',
                    'transaction',
                    'sum'
                ],
                'safe'
            ],
            [
                [
                    'invoiced_on'
                ],
                'date'
            ],

            [
                [
                    'invoiced_on'
                ],
                function ($attribute, $params, $validator) {
                    if ($this->isNewRecord && $this->$attribute < date('Y-m-d')) {
                        $this->addError($attribute, 'Invoiced on date should not be less than from current date');
                    }
                }
            ],

            [
                [
                    'description'
                ],
                'string'
            ],
            [
                [
                    'transaction'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'transaction'
                ],
                'unique'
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
                    'project_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Project::class,
                'targetAttribute' => [
                    'project_id' => 'id'
                ]
            ],
            [
                [
                    'transaction_type_id'
                ],
                'in',
                'range' => array_keys(self::getTransactionTypeOptions())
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
            ],
            [
                [
                    'transaction'
                ],
                'trim'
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
            'project_id' => Yii::t('app', 'Project'),
            'amount' => Yii::t('app', 'Amount'),
            'currency_type_id' => Yii::t('app', 'Currency Type'),
            // 'service_tax' => Yii::t('app', 'Service Tax'),
            'invoiced_on' => Yii::t('app', 'Invoiced On'),
            'paid_on' => Yii::t('app', 'Paid On'),
            'transaction' => Yii::t('app', 'Transaction Number'),
            'transaction_type_id' => Yii::t('app', 'Transaction Type'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'description' => Yii::t('app', 'Description'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'milestone_id' => Yii::t('app', 'Milestone'),
            'client_id' => Yii::t('app', 'Client'),
            'company_id' => Yii::t('app', 'Company'),
            'gst' => Yii::t('app', 'GST')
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
    public function getCurrency()
    {
        return $this->hasOne(Currency::class, [
            'id' => 'currency_type_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClient()
    {
        return $this->hasOne(Client::class, [
            'id' => 'client_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompany()
    {
        return $this->hasOne(Company::class, [
            'id' => 'company_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::class, [
            'id' => 'project_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMilestone()
    {
        return $this->hasOne(Milestone::class, [
            'id' => 'milestone_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWithdrawals()
    {
        return $this->hasMany(Withdrawal::class, [
            'invoice_id' => 'id'
        ]);
    }

    public function getRecivedWithdrawals()
    {
        return $this->getWithdrawals()->andWhere([
            'state_id' => Withdrawal::STATE_RECIEVED
        ]);
    }

    public function getPendingWithdrawals()
    {
        return $this->getWithdrawals()->andWhere([
            'state_id' => Withdrawal::STATE_PENDING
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
        $relations['id'] = [
            'withdrawals',
            'Withdrawal',
            'invoice_id'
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
        $relations['currency_type_id'] = [
            'currency',
            'Currency',
            'id'
        ];
        $relations['project_id'] = [
            'project',
            'Project',
            'id'
        ];
        $relations['client_id'] = [
            'client',
            'Client',
            'id'
        ];
        $relations['milestone_id'] = [
            'milestone',
            'Milestone',
            'id'
        ];
        $relations['company_id'] = [
            'company',
            'Company',
            'id'
        ];
        return $relations;
    }

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
            return false;
        }
        Withdrawal::deleteRelatedAll([
            'invoice_id' => $this->id
        ]);
        // TODO : start here
        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        if (\Yii::$app instanceof \yii\console\Application) {
            return true;
        }
        if (! $this->isAllowed()) {
            return false;
        }
        if (! $this->project->isNotClosed()) {
            return false;
        }
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;

        if ($old_state == self::STATE_PAID && ! User::isAdmin()) {
            $this->addError('amount', 'Cannot be upodated in paid state.');
            return false;
        }
        $pending = $this->project->getMilestonesTotal() - $this->project->getInvoicesTotal() + 10;
        $exchangedAmount = $this->currency->getExchanged($this->amount);
        if ($insert && $pending < $exchangedAmount) {
            $this->addError('amount', $exchangedAmount . ' ==> Milestones is negative. No new invoice allowed. ' . $pending);
            return false;
        }
        if ($pending < 0) {
            $this->addError('amount', 'Milestones is negative.' . $pending);
            return false;
        }
        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_PAID:
                    if (! User::hasRankGreaterThan(9000)) {
                        return false;
                    }

                    if (empty($this->transaction)) {
                        $withdrawal = $this->getRecivedWithdrawals()->one();
                        if (! $withdrawal) {

                            Yii::$app->response->redirect($this->getUrl('transaction'))
                                ->send();
                            return false;
                        }
                        $this->transaction = $withdrawal->transaction;
                    }
                    $this->paid_on = date('Y-m-d H:i:s');
                    return true;
                    break;
                case self::STATE_SUBMITTED:
                case self::STATE_CANCELLED:
                    $this->paid_on = null;
                    break;
            }
        }

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['project_id'] = $this->project_id;
        $json['amount'] = $this->amount;
        $json['currency_type_id'] = $this->currency_type_id;
        // $json['service_tax'] = $this->service_tax;
        $json['invoiced_on'] = $this->invoiced_on;
        $json['paid_on'] = $this->paid_on;
        $json['transaction'] = $this->transaction;
        $json['transaction_type_id'] = $this->transaction_type_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['description'] = $this->description;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // client
            $list = $this->client;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['client'] = $relationData;
            } else {
                $json['client'] = $list;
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
                $json['CreatedBy'] = $list;
            }
            // project
            $list = $this->project;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['project'] = $relationData;
            } else {
                $json['Project'] = $list;
            }
        }
        return $json;
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        $types = array_keys(self::getTransactionTypeOptions());
        $type = array_keys(self::getTypeOptions());
        $currency = array_keys(self::getCurrencyOptions());
        $project = array_keys(self::getProjectOptions());
        $milestone = array_keys(self::getMilestoneOptions());
        $client = array_keys(self::getClientOptions());
        $company = array_keys(self::getCompanyOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->project_id = 1;
            $model->amount = $faker->randomDigit;
            $model->currency_type_id = $currency[rand(0, count($currency) - 1)];
            // $model->service_tax = \Helper::faker()->text(10);
            $model->invoiced_on = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->paid_on = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->transaction = $faker->text(10);
            $model->project_id = $project[rand(0, count($project) - 1)];
            $model->milestone_id = $milestone[rand(0, count($milestone) - 1)];

            $model->company_id = $types[rand(0, count($company) - 1)];

            $model->client_id = $types[rand(0, count($client) - 1)];
            $model->transaction_type_id = $types[rand(0, count($types) - 1)];
            $model->type_id = $type[rand(0, count($type) - 1)];
            $model->state_id = $states[rand(0, count($states) - 1)];

            $model->description = $faker->text;
            $model->created_by_id = User::getCurrentUser();

            $model->save();
        }
    }

    public function getControllerID()
    {
        return '/pms/' . parent::getControllerID();
    }

    public static function getPendingInvoices()
    {
        $query = self::find()->where([
            'in',
            'state_id',
            [
                self::STATE_PAID,
                self::STATE_CANCELLED
            ]
        ])->count();

        return $query;
    }

    public static function getExpectedTotal($dates, $company_id = null, $manager_id = null, $states = [])
    {
        $query = self::find()->alias('i')
            ->cache()
            ->joinWith("project as p");

        if (! empty($states)) {
            $query->where([
                'in',
                'i.state_id',
                $states
            ]);
        }

        $dateStart = TArrayHelper::first($dates);
        $dateEnd = TArrayHelper::last($dates);

        $query->andWhere([
            'between',
            'DATE(i.created_on)',
            $dateStart,
            $dateEnd
        ]);
        $query->andFilterWhere([
            'i.company_id' => $company_id
        ]);

        if ($manager_id) {
            $query->andWhere([
                'p.manager_id' => $manager_id
            ]);
        }
        // self::logQuery($query);
        // exit();
        return self::getTotalAmount($query);
    }

    public static function getDailyExpected($date, $company_id = null)
    {
        $query = self::find()->alias('i')->cache();
        $query->andWhere([
            'DATE(`i`.`invoiced_on`)' => $date
        ]);
        $query->andWhere([
            'i.state_id' => self::STATE_SUBMITTED
        ]);
        if ($company_id != null) {
            $query->joinWith('project as p');
            $query->andWhere([
                'p.company_id' => $company_id
            ]);
        } else {
            $query->joinWith('project as p');
            $query->andFilterWhere([
                'like',
                'p.company_id',
                Yii::$app->user->company
            ]);
        }

        return self::getTotalAmount($query);
    }

    public static function getDailyAmount($date, $company_id = null, $user_id = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }
        $query = self::find()->alias('i');
        $query->andWhere([
            'DATE(`i`.`paid_on`)' => $date
        ]);
        $query->andWhere([
            'i.state_id' => self::STATE_PAID
        ]);

        $query->joinWith('project as p');

        if ($company_id != null) {
            $query->andWhere([
                'p.company_id' => $company_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'p.company_id',
                Yii::$app->user->company
            ]);
        }

        if ($user_id != null) {
            $query->andWhere([
                'p.manager_id' => $user_id
            ]);
        }

        return self::getTotalAmount($query);
    }

    public static function totalPaidonDays($dates, $company_id = null, $user_id = null)
    {
        $query = self::find()->alias('i')->cache();

        $dateStart = TArrayHelper::first($dates);
        $dateEnd = TArrayHelper::last($dates);

        $query->andWhere([
            'i.state_id' => self::STATE_PAID
        ]);

        $query->andWhere([
            'between',
            'DATE(i.paid_on)',
            $dateStart,
            $dateEnd
        ]);

        $query->joinWith('project as p');
        if ($company_id != null) {
            $query->andWhere([
                'p.company_id' => $company_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'p.company_id',
                Yii::$app->user->company
            ]);
        }

        if ($user_id != null) {
            $query->andWhere([
                'p.manager_id' => $user_id
            ]);
        }
        return self::getTotalAmount($query);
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
            'DATE(`created_on`)',
            $start_date,
            $end_date
        ]);
        if ($state !== null) {

            $query->andWhere([
                'state_id' => $state
            ]);
        }
        return self::getTotalAmount($query);
    }

    public static function getInvoiceSummary($date, $state = null, $company_id = null)
    {
        $query = self::find()->alias('i')->cache();
        if ($state !== null) {
            $query->where([
                'like',
                'i.paid_on',
                $date
            ])->andWhere([
                'i.state_id' => $state
            ]);
        } else {
            $query->where([
                'like',
                'i.created_on',
                $date
            ]);
        }
        if ($company_id != null) {
            $query->joinWith('project as p');
            $query->andWhere([
                'p.company_id' => $company_id
            ]);
        } else {

            $query->joinWith('project as p');
            $query->andFilterWhere([
                'like',
                'p.company_id',
                \Yii::$app->user->company
            ]);
        }

        return self::getTotalAmount($query);
    }

    public static function getTotalAmount($query)
    {
        $total = 0;
        foreach ($query->each() as $result) {

            $total += $result->currency->getExchanged($result->amount);
        }
        return $total;
    }

    public function getExchangedAmount()
    {
        return $this->currency->getExchanged($this->amount);
    }

    public function getAmountCurrency()
    {
        return Yii::$app->formatter->asCurrency($this->amount, $this->currency->name, [
            \NumberFormatter::MAX_SIGNIFICANT_DIGITS => 100
        ]);
        // return $this->currency->name . ' ' . $this->amount;
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;

        if (User::hasRankGreaterThan(9000)) {
            return true;
        }
        if ($this->project->manager_id == User::getCurrentUser()) {
            return true;
        }
        if (User::hasAccess(5000, 'Finance')) {
            return true;
        }
        return false;
    }

    public function getTaxAmount($currency = true)
    {
        $amount = $this->amount * $this->gst / 100;
        if ($currency) {
            $amount = Yii::$app->formatter->asCurrency($amount, $this->currency->name, [
                \NumberFormatter::MAX_SIGNIFICANT_DIGITS => 100
            ]);
        }
        return $amount;
    }

    public function getAmountWithTax($currency = true)
    {
        $amount = $this->amount + $this->getTaxAmount(false);
        if ($currency) {
            $amount = Yii::$app->formatter->asCurrency($amount, $this->currency->name, [
                \NumberFormatter::MAX_SIGNIFICANT_DIGITS => 100
            ]);
        }
        return $amount;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

        $content = $insert ? '' : $this->getChangedContent($changedAttributes);
        if ($insert || $old_state != $this->state_id) {

            switch ($this->state_id) {
                case self::STATE_CANCELLED:
                    $this->closeWithdrawals();
                    break;

                default:
                    break;
            }
        }
        EmailQueue::sendEmailToAdmins([
            'subject' => $insert ? 'Created:' . $this : 'Modified:' . $this,
            'html' => $content . '<br/>' . $this->linkify(null, true)
        ]);
        return parent::afterSave($insert, $changedAttributes);
    }

    /**
     * close Withdrawals
     */
    protected function closeWithdrawals()
    {
        $withdrawalQuery = $this->getWithdrawals()->andWhere([
            'in',
            'state_id',
            [
                Withdrawal::STATE_PENDING
            ]
        ]);
        foreach ($withdrawalQuery->each() as $withdrawal) {

            $withdrawal->state_id = Withdrawal::STATE_CANCELLED;
            $withdrawal->save();
        }
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $scenarios['transaction'] = [
            'transaction',
            'paid_on',
            'gst'
        ];

        return $scenarios;
    }

    public function isPaid()
    {
        return ($this->state_id == $this::STATE_PAID);
    }

    public function isPending()
    {
        return ($this->state_id == $this::STATE_SUBMITTED);
    }

    protected function processFeed($insert, $changedAttributes)
    {
        if ($insert)
            $msg = 'Create new ' . $this->label();
        else {
            $msg = 'Modified ' . $this->label();
            $msg .= ' ' . $this->getChangedContent($changedAttributes);
        }

        if ($this->hasAttribute('id')) {
            $this->updateFeeds($msg);
        }
    }

    /**
     * Add target records of users based on invoices paid in a week
     */
    public static function addTargetRecords($date = null, $overwrite = false)
    {
        if ($date == null) {
            $date = date('Y-m-d', strtotime('-1 day'));
        }
        $dateMonth = date('Y-m', strtotime($date));

        self::log('Finding paid invoices from : ' . $date);

        $query = self::find()->alias('t')
            ->andState(self::STATE_PAID)
            ->andWhere([
            'DATE(t.paid_on)' => $date
        ]);

        self::log('Invoices found: ' . $query->count());

        foreach ($query->each() as $invoice) {
            self::log('Invoices found: ' . $invoice);
            $user_id = $invoice->project->manager_id;
            $target_user = TargetUser::findActive()->andWhere([
                'user_id' => $user_id
            ])->one();
            if ($target_user) {
                self::log('Target User  : ' . $invoice->project->manager);
                $goalQuery = Goal::find()->where([
                    'user_id' => $target_user->id,
                    'state_id' => Goal::STATE_DEFINED
                ]);
                $goalQuery->andWhere([
                    'like',
                    'end_date',
                    $dateMonth
                ]);
                $goal = $goalQuery->one();
                if ($goal) {

                    self::log('Goal found : ' . $goal);
                    // checks if already target record created for this date
                    $record = Record::find()->where([
                        'user_id' => $target_user->id,
                        'record_date' => $date
                        // 'goal_id' => $goal->id
                    ])->one();

                    if ($record) {
                        $re = $invoice->getExchangedAmount();

                        if ($overwrite) {
                            $record->result = $re;
                        } else {
                            $record->result += $re;
                        }
                    } else {
                        self::log('Creating new Record');
                        $record = new Record();
                        $record->record_date = $date;
                        $record->goal_id = $goal->id;
                        $record->user_id = $target_user->id;
                        $record->type_id = $goal->type_id;
                        $record->result = $invoice->getExchangedAmount();
                        $record->state_id = Record::STATE_ACTIVE;
                    }
                    if (! $record->save()) {
                        $record->getErrorsString();
                        continue;
                    }
                    self::log('Record created: ' . $record);
                } else {
                    self::log('No Goal found ' . $dateMonth);
                }
            } else {
                self::log('No Target User found:' . $invoice->project->manager);
            }
        }
    }

    public function getPdfFile()
    {
        $html = \Yii::$app->controller->renderPartial('template', [
            'model' => $this,
            'pdf' => true
        ]);
        $mpdf = new TPdfWriter();

        $mpdf->WriteHTML($html);
        $path = TFileHelper::getTempDirectory() . '/' . $this->id . '.pdf';
        $mpdf->Output($path, 'F');
        return $path;
    }
}

