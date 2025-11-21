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
use app\modules\pms\models\Invoice;

/**
 * This is the model class for table "tbl_finance_income".
 *
 * @property integer $id
 * @property string $title
 * @property integer $currency_id
 * @property integer $amount
 * @property string $day
 * @property integer $type_id
 * @property integer $state_id
 * @property string $description
 * @property integer $company_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property Company $company
 * @property User $createdBy
 * @property Currency $currency
 * @property IncomeType $type
 */
class Income extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getCurrencyOptions()
    {
        return self::listData(Currency::findActive()->all());
    }

    public static function getTypeOptions()
    {
        return self::listData(IncomeType::findActive()->all());
    }

    const STATE_UNPAID = 0;

    const STATE_PAID = 1;

    const STATE_CANCELLED = 2;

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
            self::STATE_UNPAID => [
                self::STATE_PAID,
                self::STATE_CANCELLED
            ],
            self::STATE_PAID => [
                self::STATE_UNPAID,
                self::STATE_CANCELLED
            ],
            self::STATE_CANCELLED => [
                self::STATE_UNPAID,
                self::STATE_PAID
            ]
        ];
    }

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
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
        return '{{%finance_income}}';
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
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'currency_id',
                    'amount',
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
                    'created_on'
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
                    'title'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'title'
                ],
                'unique'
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
                    'type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => IncomeType::class,
                'targetAttribute' => [
                    'type_id' => 'id'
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
            'currency_id' => Yii::t('app', 'Currency'),
            'amount' => Yii::t('app', 'Amount'),
            'day' => Yii::t('app', 'Day'),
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
    public function getCurrency()
    {
        return $this->hasOne(Currency::class, [
            'id' => 'currency_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(IncomeType::class, [
            'id' => 'type_id'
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
        $relations['currency_id'] = [
            'currency',
            'Currency',
            'id'
        ];
        $relations['type_id'] = [
            'type',
            'IncomeType',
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
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['description'] = $this->description;
        $json['company_id'] = $this->company_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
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
                $json['Company'] = $list;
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
            $model->amount = $faker->text(10);
            $model->day = $faker->date($format = 'Y-m-d', $max = 'now');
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
    public static function monthly($state = null, $created_by_id = null, $dateAttribute = 'created_on', $date = null)
    {
        $date = new \DateTime(date('Y-m'));

        $date->modify('-1 year');

        $count = [];
        $query = self::find();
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
            $count[$month] = self::getTotal($query);
        }
        return $count;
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

    public static function totalOnDate($date, $company_id = 1)
    {
        self::log('Invoice Summary for :' . $date . ' and company:' . $company_id);

        $query = Invoice::find()->alias('t')
            ->andState(Invoice::STATE_PAID)
            ->andWhere([
            'DATE(t.paid_on)' => $date,
            'company_id' => $company_id
        ]);

        $amount = Invoice::getTotalAmount($query);
        self::log('amount :' . $amount . ' and company:' . $company_id);
        if ($amount) {

            $model = Income::find()->where([
                'day' => $date,
                'company_id' => $company_id
            ])->one();
            if ($model == null) {
                $model = new Income();
                $model->loadDefaultValues();
            }

            $model->company_id = $company_id;

            $model->title = $model->company . ':' . $date;
            $model->currency_id = 1;
            $model->amount = $amount;
            $model->day = $date;
            $model->type_id = 1;
            $model->state_id = 0;
            $model->description = '';
            foreach ($query->each() as $invoice) {
                $model->description .= $invoice . "<br>\n";
            }
            if ($model->save()) {
                self::log('saved :' . $model->id);
            }
        }
    }

    public function isAllowed()
    {
        if (User::hasDepartment('Finance')) {
            return true;
        }

        return parent::isAllowed();
    }
}