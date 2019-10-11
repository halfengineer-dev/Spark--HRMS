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
namespace app\modules\finance\models;

use app\models\Feed;
use app\models\User;
use app\modules\company\models\Company;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "tbl_finance_expense".
 *
 * @property integer $id
 * @property string $title
 * @property integer $currency_id
 * @property integer $amount
 * @property string $day
 * @property string $due_date
 * @property integer $check_id
 * @property string $bill_file
 * @property string $check_file
 * @property string $check_no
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
        return ArrayHelper::Map(Currency::findActive()->all(), 'id', 'name');
    }

    const PAYMENT_CASH = 1;

    const PAYMENT_CHEQUE = 2;

    const PAYMENT_ONLINE = 3;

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
        return ArrayHelper::Map(ExpenseType::findActive()->all(), 'id', 'title');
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

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public function getStateBadge()
    {
        $list = [
            self::STATE_UNPAID => "default",
            self::STATE_PAID => "success",
            self::STATE_CANCELLED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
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
        return ArrayHelper::Map(Company::findActive()->all(), 'id', 'title');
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
                    'day',
                    'due_date',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'currency_id',
                    'amount',
                    'check_id',
                    'type_id',
                    'state_id',
                    'company_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'day',
                    'due_date',
                    'created_on',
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
                    'bill_file',
                    'check_file'
                ],
                'string',
                'max' => 1024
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
                    'type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => ExpenseType::className(),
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
                'targetClass' => Company::className(),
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
                'targetClass' => Currency::className(),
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
            'amount' => Yii::t('app', 'Amount'),
            'day' => Yii::t('app', 'Day'),
            'due_date' => Yii::t('app', 'Due Date'),
            'check_id' => Yii::t('app', 'Payment Type'),
            'bill_file' => Yii::t('app', 'Bill File'),
            'check_file' => Yii::t('app', 'Check File'),
            'check_no' => Yii::t('app', 'Check No'),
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
        return $this->hasOne(User::className(), [
            'id' => 'created_by_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(ExpenseType::className(), [
            'id' => 'type_id'
        ]);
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
    public function getCurrency()
    {
        return $this->hasOne(Currency::className(), [
            'id' => 'currency_id'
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
        // TODO : start here

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['currency_id'] = $this->currency_id;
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

    public function getUrl($action = 'view', $id = null)
    {
        $params = [
            '/finance/' . $this->getControllerID() . '/' . $action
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

            $model->title = $faker->text(10);
            $model->currency_id = 1;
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

    public static function addData($data)
    {
        $faker = \Faker\Factory::create();
        if (self::find()->count() != 0)
            return;
        foreach ($data as $item) {
            $model = new self();

            $model->title = isset($item['title']) ? $item['title'] : $faker->text(10);
            $model->currency_id = isset($item['currency_id']) ? $item['currency_id'] : 1;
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
    public static function monthly($state = null, $created_by_id = null, $dateAttribute = 'created_on')
    {
        $date = new \DateTime(date('Y-m'));

        $date->modify('-1 year');

        $count = [];
        $query = self::find();
        for ($i = 1; $i <= 12; $i ++) {
            $date->modify('+1 months');
            $month = $date->format('Y-m');

            $query->where([
                'like',
                'created_on',
                $month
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
            $count[$month] = self::getTotal($query);
        }
        return $count;
    }

    public static function getTotalExpense($id = null, $searchAttribute = null, $company_id = null)
    {
        $count = [];
        $query = self::find();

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
        $count = self::getTotal($query);

        return $count;
    }

    public static function getTotalAmount($provider, $fieldName)
    {
        $total = 0;
        foreach ($provider as $item) {
            $total += $item[$fieldName];
        }

        return $total;
    }

    public function getExpenseAmount($duration, $state = - 1, $company_id = null)
    {
        $year = date('Y', strtotime($this->day));
        $month = date('Y-m', strtotime($this->day));
        $total = 0;
        $query = self::find();

        if ($duration == self::TYPE_YEARLY)
            $query->andWhere([
                'like',
                'day',
                $year
            ]);
        else if ($duration == self::TYPE_MONTHLY)

            $query->andWhere([
                'like',
                'day',
                $month
            ]);

        $query->andWhere([
            'type_id' => $this->type_id
        ]);

        if ($state >= 0) {
            $query->andWhere([
                'state_id' => $state
            ]);
        } else {
            $query->andWhere([
                'not in',
                'state_id',
                self::STATE_CANCELLED
            ]);
        }
        if ($company_id != null) {
            $query->andWhere([
                'company_id' => $company_id
            ]);
        }
        $total = self::getTotal($query);

        return round($total);
    }

    public $subtotal;

    /**
     * total ammount
     *
     * @param
     *            query
     *            
     */
    protected static function getTotal($query)
    {
        $query->select('SUM(amount) as subtotal');
        $query->groupBy('currency_id');
        $total = 0;

        foreach ($query->each() as $group) {
            $total += $group->subtotal;
        }
        return $total;
    }

    public function searchAmountYear($year)
    {
        $request = \Yii::$app->request->get();
        $query = self::find();
        $query->andFilterWhere([
            'currency_id' => $this->currency_id,
            'check_id' => $this->check_id,
            'type_id' => $this->type_id,
            'state_id' => $this->state_id,
            'company_id' => $this->company_id,
            'created_by_id' => $this->created_by_id
        ]);

        $query->andFilterWhere([
            'like',
            'id',
            $this->id
        ])
            ->andFilterWhere([
            'like',
            'title',
            $this->title
        ])
            ->andFilterWhere([
            'like',
            'due_date',
            $this->due_date
        ])
            ->andFilterWhere([
            'like',
            'bill_file',
            $this->bill_file
        ])
            ->andFilterWhere([
            'like',
            'check_file',
            $this->check_file
        ])
            ->andFilterWhere([
            'like',
            'check_no',
            $this->check_no
        ])
            ->andFilterWhere([
            'like',
            'description',
            $this->description
        ])
            ->andFilterWhere([
            'like',
            'created_on',
            $this->created_on
        ]);
        if (! empty($request)) {
            if (isset($request['duration']) && $request['duration'] == 'monthly') {
                $date = new \DateTime($year);
                $query->andWhere([
                    'DATE_FORMAT(`day`,"%Y-%m")' => $date->format('Y-m')
                ]);
            } else {
                $query->andFilterWhere([
                    'YEAR(`day`)' => $year
                ]);
            }

            if (isset($request['company_id']) && $request['company_id'] != null) {
                $query->andWhere([
                    'company_id' => $request['company_id']
                ]);
            }
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        return $dataProvider;
    }

    public static function getWeeklyNew($start_date, $end_date, $state = null)
    {
        $total = 0;
        if ($start_date == null || $end_date == null) {
            $start_date = date('Y-m-d', strtotime('monday this week'));
            $end_date = date('Y-m-d', strtotime('+6 days' . $start_date));
        }
        $models = self::find()->select([
            'SUM(amount) as sum'
        ])
            ->andWhere([
            '>=',
            'DATE(`day`)',
            $start_date
        ])
            ->andWhere([
            '<=',
            'DATE(`day`)',
            $end_date
        ]);
        if ($state != null) {
            $models->andWhere([
                'state_id' => $state
            ]);
        } else {
            $models->andWhere([
                '!=',
                'state_id',
                self::STATE_CANCELLED
            ]);
        }
        if ($models != null) {
            foreach ($models->each() as $model) {
                $total += $model->sum;
            }
        }
        return round($total);
    }

    public static function getExpensesSummary($date, $state = null, $company_id = null)
    {
        $total = 0;
        $models = self::find()->select([
            'SUM(amount) as sum'
        ]);
        if ($state != null) {
            $models->andWhere([
                'state_id' => $state
            ]);
        } else {
            $models->andWhere([
                'like',
                'day',
                $date
            ])->andWhere([
                '!=',
                'state_id',
                self::STATE_CANCELLED
            ]);
        }

        if ($company_id != null) {
            $models->andWhere([
                'company_id' => $company_id
            ]);
        }

        $models->distinct('currency_id');
        if ($models != null) {
            foreach ($models->each() as $model) {
                $total += $model->getExchangedAmount('sum');
            }
        }
        return round($total);
    }

    public function getExchangedAmount($attribute = null, $auto = true)
    {
        $currency = 'USD';
        $amount = 0;
        if ($attribute == null) {
            if ($this->hasAttribute('amount'))
                $attribute = 'amount';
            if ($this->hasAttribute('ammount'))
                $attribute = 'ammount';
        }

        $currency_model = null;
        if ($this->hasAttribute('currency_type') && isset($this->currency_type))
            $currency_model = Currency::getByType($this->currency_type);

        if ($this->hasAttribute('currency') && isset($this->currency))
            $currency_model = Currency::getByType($this->currency);

        if ($this->hasAttribute('currency_id') && isset($this->currency_id))
            $currency_model = Currency::getByType($this->currency_id);

        if ($currency_model == null) {
            $currency_model = Currency::getByName($currency);
        }
        $currency = $currency_model->name;

        $amount = isset($this->$attribute) ? $this->$attribute : 0;

        if ($auto && $currency !== 'USD') {
            $amount = $amount / $currency_model->ex_rate;
            $currency = 'USD';
        }

        return round($amount);
    }
}
