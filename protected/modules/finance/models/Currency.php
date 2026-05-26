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

use app\models\User;
use Yii;

/**
 * This is the model class for table "tbl_finance_currency".
 *
 * @property integer $id
 * @property string $name
 * @property string $symbol
 * @property double $ex_rate
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on === Related data ===
 * @property BankSummary[] $bankSummaries
 * @property CurrencyLog[] $currencyLogs
 * @property Expense[] $expenses
 * @property Income[] $incomes
 * @property Projection[] $projections
 */
class Currency extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->name;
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

    public static function getActionOptions()
    {
        return [
            self::STATE_INACTIVE => "Deactivate",
            self::STATE_ACTIVE => "Activate",
            self::STATE_DELETED => "Delete"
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
        return '{{%finance_currency}}';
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
                    'name',
                    'symbol'
                ],
                'required'
            ],
            [
                [
                    'ex_rate'
                ],
                'number'
            ],
            [
                [
                    'state_id',
                    'type_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'name',
                    'symbol'
                ],
                'string',
                'max' => 512
            ],
            [
                [
                    'name',
                    'symbol'
                ],
                'trim'
            ],
            [
                [
                    'name'
                ],
                'unique'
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
            'name' => Yii::t('app', 'Name'),
            'symbol' => Yii::t('app', 'Symbol'),
            'ex_rate' => Yii::t('app', 'Ex Rate'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'created_on' => Yii::t('app', 'Created On')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBankSummaries()
    {
        return $this->hasMany(BankSummary::class, [
            'currency_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCurrencyLogs()
    {
        return $this->hasMany(CurrencyLog::class, [
            'currency_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getExpenses()
    {
        return $this->hasMany(Expense::class, [
            'currency_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIncomes()
    {
        return $this->hasMany(Income::class, [
            'currency_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjections()
    {
        return $this->hasMany(Projection::class, [
            'currency_id' => 'id'
        ]);
    }

    public function getCurrencyLog()
    {
        return $this->getCurrentRate();
    }

    public function getCurrentRate()
    {
        $log = CurrencyLog::find()->cache()
            ->where([
            'currency_id' => $this->id
        ])
            ->orderBy('created_on DESC')
            ->one();

        if ($log == null) {
            $log = $this->checkRateNow();
            if ($log == null) {
                return 1;
            }
        }
        return $log->ex_rate;
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['BankSummaries'] = [
            'bankSummaries',
            'BankSummary',
            'id',
            'currency_id'
        ];
        $relations['CurrencyLogs'] = [
            'currencyLogs',
            'CurrencyLog',
            'id',
            'currency_id'
        ];
        $relations['Expenses'] = [
            'expenses',
            'Expense',
            'id',
            'currency_id'
        ];
        $relations['Incomes'] = [
            'incomes',
            'Income',
            'id',
            'currency_id'
        ];
        $relations['Projections'] = [
            'projections',
            'Projection',
            'id',
            'currency_id'
        ];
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
        return $relations;
    }

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
            return false;
        }
        // TODO : start here
        BankSummary::deleteRelatedAll([
            'currency_id' => $this->id
        ]);
        CurrencyLog::deleteRelatedAll([
            'currency_id' => $this->id
        ]);
        Expense::deleteRelatedAll([
            'currency_id' => $this->id
        ]);
        Income::deleteRelatedAll([
            'currency_id' => $this->id
        ]);
        Projection::deleteRelatedAll([
            'currency_id' => $this->id
        ]);
        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
            // echo $this->profile_image;exit;
        }
        // TODO : start here

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['name'] = $this->name;
        $json['symbol'] = $this->symbol;
        $json['ex_rate'] = $this->ex_rate;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['created_on'] = $this->created_on;
        if ($with_relations) {
            // bankSummaries
            $list = $this->bankSummaries;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['bankSummaries'] = $relationData;
            } else {
                $json['bankSummaries'] = $list;
            }
            // currencyLogs
            $list = $this->currencyLogs;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['currencyLogs'] = $relationData;
            } else {
                $json['currencyLogs'] = $list;
            }
            // expenses
            $list = $this->expenses;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['expenses'] = $relationData;
            } else {
                $json['expenses'] = $list;
            }
            // incomes
            $list = $this->incomes;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['incomes'] = $relationData;
            } else {
                $json['incomes'] = $list;
            }
            // projections
            $list = $this->projections;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['projections'] = $relationData;
            } else {
                $json['projections'] = $list;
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

            $model->name = $faker->text(10);
            $model->symbol = $faker->text(10);
            $model->ex_rate = $faker->text(10);
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
            $model->save();
        }
    }

    public static function addData($data)
    {
        foreach ($data as $item) {
            $model = new self();

            $model->name = trim($item['name']);

            $model->symbol = self::getCurrencySymbol($model->name);

            $model->ex_rate = 1;
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = 0;
            $model->save();
        }
    }

    public static function getByType($type)
    {
        if (is_numeric($type)) {
            $modelold = self::find()->cache()
                ->where([
                'id' => $type,
                'state_id' => self::STATE_ACTIVE
            ])
                ->one();
            return $modelold;
        }

        return self::getByName($type);
    }

    public static function getByName($name = 'USD')
    {
        $model = self::find()->cache()
            ->where([
            'name' => $name,
            'state_id' => self::STATE_ACTIVE
        ])
            ->one();

        return $model;
    }

    public static function sync()
    {
        $all = Currency::getActiveCurrencies();
        self::log(" Sync All : " . implode(', ', $all));
        foreach ($all as $c) {
            $c->checkRateNow();
        }
    }

    public function checkRateNow()
    {
        $name = $this->name;
        $url = 'https://api.currencybeacon.com/v1/latest?api_key=Go3kyETRKa7GmjaqKmhlV8DWhIcU0DdI&base=USD&symbols=' . $name;

        $response = @file_get_contents($url);

        if ($response == null) {
            self::log("Failed: " . $url);
            return null;
        }
        self::log($name . " :=> checkRateNow : " . $response);
        $data = json_decode($response, true);

        if (isset($data['rates'][$name])) {

            $new_model = new CurrencyLog();
            $new_model->currency_id = $this->id;
            self::log($name . " :=> CurrencyLog added : " . $data['rates'][$name]);
            $new_model->ex_rate = $data['rates'][$name];
            $new_model->state_id = self::STATE_ACTIVE;

            $new_model->save();
            return $new_model;
        }
        return null;
    }

    public static function getCurrencySymbol($currencyCode, $locale = 'en_US')
    {
        $formatter = new \NumberFormatter($locale . '@currency=' . $currencyCode, \NumberFormatter::CURRENCY);
        return $formatter->getSymbol(\NumberFormatter::CURRENCY_SYMBOL);
    }

    public static function getActiveCurrencies()
    {
        $all = self::find()->where([
            'state_id' => self::STATE_ACTIVE
        ])->all();

        if ($all == null) {
            $list = [
                'USD',
                'AUD',
                'SGD',
                'EUR',
                'INR',
                'GBP',
                'AED',
                'CAD',
                'SAR',
            ];
            foreach ($list as $name) {
                $new_model = new Currency();
                $new_model->name = trim($name);

                $new_model->symbol = self::getCurrencySymbol($name);
                $new_model->ex_rate = 1;
                $new_model->state_id = self::STATE_ACTIVE;

                if ($new_model->save()) {
                    $all[] = $new_model;
                }
            }
        }
        return $all;
    }

    public static function getExchangedWithCurrencyTypes($amount, $typeSrc = 'USD', $type = 'USD')
    {
        $currency_model = Currency::getByType($typeSrc);
        return $currency_model->getExchanged($amount, $type, true);
    }

    public function getExchangedWithCurrency($amount, $type = 'USD')
    {
        return $this->getExchanged($amount, $type, true);
    }

    public function getExchanged($amount, $type = 'USD', $showName = false)
    {
        $xchanged = $amount;
        $currency_model = Currency::getByType($type);

        if ($currency_model->id != $this->id) {
            $ex_rate = $this->getCurrencyLog();
            if ($currency_model->name != 'USD') {
                $new_rate = $currency_model->getCurrencyLog();
                $ex_rate = $ex_rate / $new_rate;
            }
            $xchanged = $amount / $ex_rate;
        }
        // self::log($amount . ' ' . $this->name . ' Exchangeds to :' . $xchanged . ' ' . $currency_model->name);

        if ($showName) {
            return round($xchanged) . ' [' . $currency_model->name . ']';
        }
        return round($xchanged);
    }

    public function isAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }
        if (User::hasAccess(5000, 'Finance')) {
            return true;
        }

        return false;
    }
}
