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
namespace app\modules\company\models;

use Yii;
use app\components\helpers\World;
use app\models\User;
use app\modules\finance\models\BankSummary as FinanceBankSummary;
use app\modules\finance\models\Transaction as FinanceTransaction;
use yii\helpers\ArrayHelper;
use app\modules\finance\models\Currency;
use app\modules\pms\models\Payment;

/**
 * This is the model class for table "tbl_company_bank".
 *
 * @property integer $id
 * @property string $title
 * @property string $debit_account_no
 * @property string $swift_code
 * @property string $ifsc_code
 * @property string $bank_key
 * @property string $bank_name
 * @property string $iban
 * @property string $address
 * @property string $country
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $company_id
 * @property integer $created_by_id === Related data ===
 * @property Company $company
 * @property User $createdBy
 * @property FinanceBankSummary[] $financeBankSummaries
 */
class Bank extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title . '[' . $this->company . ']';
    }

    const TYPE_WIRE = 0;

    const TYPE_ACH = 1;

    const TYPE_OTHERS = 2;

    public static function getTypeOptions()
    {
        return self::getCurrencyOptions();
    }

    public static function getCurrencyOptions()
    {
        return self::listData(Currency::findActive()->distinct()->all());
    }

    public function getType()
    {
        return $this->currency;
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCurrency()
    {
        return $this->hasOne(Currency::className(), [
            'id' => 'type_id'
        ])->cache();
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
            self::STATE_INACTIVE => "secondary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
        ];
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

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
    }

    public function getCountry()
    {
        if (! is_numeric($this->country)) {
            return $this->country;
        }
        $countries = array_values(World::countries());
        return $countries[$this->country];
    }

    public static function getCountryOptions()
    {
        $countries = World::countries();
        return array_combine($countries, $countries);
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
        return '{{%company_bank}}';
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
                    'debit_account_no',
                    'swift_code',
                    'ifsc_code',
                    'bank_name',
                    'address',
                    'country',
                    'created_on',
                    'company_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'type_id',
                    'state_id',
                    'company_id',
                    'created_by_id'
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
                    'title',
                    'debit_account_no',
                    'swift_code',
                    'ifsc_code',
                    'bank_name',
                    'address'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'country'
                ],
                'string',
                'max' => 64
            ],
            [
                [
                    'bank_key',
                    'iban'
                ],
                'string',
                'max' => 32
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
                    'title',
                    'debit_account_no',
                    'swift_code',
                    'ifsc_code',
                    'bank_name',
                    'address',
                    'bank_key',
                    'iban'
                ],
                'trim'
            ],
            [
                [
                    'bank_name'
                ],
                'app\components\validators\TNameValidator'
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
            'debit_account_no' => Yii::t('app', 'Account No'),
            'swift_code' => Yii::t('app', 'SWIFT Code'),
            'ifsc_code' => Yii::t('app', 'IFSC Code'),
            'bank_key' => Yii::t('app', 'Bank Key'),
            'bank_name' => Yii::t('app', 'Bank Name'),
            'iban' => Yii::t('app', 'IBAN'),
            'address' => Yii::t('app', 'Address'),
            'country' => Yii::t('app', 'Country'),
            'type_id' => Yii::t('app', 'Currency'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On'),
            'company_id' => Yii::t('app', 'Company'),
            'created_by_id' => Yii::t('app', 'Created By')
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

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBalance()
    {
        $summary = $this->hasMany(FinanceBankSummary::className(), [
            'bank_account_id' => 'id'
        ])
            ->orderBy('created_on DESC')
            ->one();
        if ($summary != null) {
            return $summary->amount;
        }
        return 0;
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFinanceBankSummaries()
    {
        return $this->hasMany(FinanceBankSummary::className(), [
            'bank_account_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFinanceTransactions()
    {
        return $this->hasMany(FinanceTransaction::className(), [
            'bank_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
        $relations['FinanceTransactions'] = [
            'financeTransactions',
            'FinanceTransaction',
            'id',
            'bank_account_id'
        ];
        $relations['FinanceBankSummaries'] = [
            'financeBankSummaries',
            'FinanceBankSummary',
            'id',
            'bank_account_id'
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
        FinanceBankSummary::deleteRelatedAll([
            'bank_account_id' => $this->id
        ]);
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
        $json['debit_account_no'] = $this->debit_account_no;
        $json['swift_code'] = $this->swift_code;
        $json['ifsc_code'] = $this->ifsc_code;
        $json['bank_key'] = $this->bank_key;
        $json['bank_name'] = $this->bank_name;
        $json['address'] = $this->address;
        $json['country'] = $this->country;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        $json['company_id'] = $this->company_id;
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
            // financeBankSummaries
            $list = $this->financeBankSummaries;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['financeBankSummaries'] = $relationData;
            } else {
                $json['financeBankSummaries'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/company/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->debit_account_no = $faker->text(10);
            $model->swift_code = $faker->text(10);
            $model->ifsc_code = $faker->text(10);
            $model->bank_key = $faker->text(10);
            $model->bank_name = $faker->name;
            $model->address = $faker->text(10);
            $model->country = $faker->country;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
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

            $model->debit_account_no = isset($item['debit_account_no']) ? $item['debit_account_no'] : $faker->text(10);

            $model->swift_code = isset($item['swift_code']) ? $item['swift_code'] : $faker->text(10);

            $model->ifsc_code = isset($item['ifsc_code']) ? $item['ifsc_code'] : $faker->text(10);

            $model->bank_key = isset($item['bank_key']) ? $item['bank_key'] : $faker->text(10);

            $model->bank_name = isset($item['bank_name']) ? $item['bank_name'] : $faker->name;

            $model->address = isset($item['address']) ? $item['address'] : $faker->text(10);

            $model->country = isset($item['country']) ? $item['country'] : $faker->country;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->company_id = isset($item['company_id']) ? $item['company_id'] : 1;
            $model->save();
        }
    }

    public function getURN()
    {
        return 'URN' . substr($this->bank_key, 0, 5);
    }

    public function getPaymentMethodData($bank, $value)
    {
        if ($value == Payment::TYPE_WIRETRANSFER) {
            $html = '<table style="color:#000;"><tr><th style="text-align:left">Bank Name :</th><td>' . $bank->bank_name . '</td></tr><tr><th style="text-align:left">Account No. :</th><td>' . $bank->debit_account_no . '</td></tr><tr><th style="text-align:left">SWIFT Code :</th><td>' . $bank->swift_code . '</td></tr>';

            if ($bank->iban) {
                $html .= '<tr><th style="text-align:left">IBAN Code :</th><td>' . $bank->iban . '</td></tr>';
            }

            if ($bank->ifsc_code) {
                $html .= '<tr><th style="text-align:left">IFSC Code/Routing Code :</th><td>' . $bank->ifsc_code . '</td></tr>';
            }
            $html .= '<tr><th style="text-align:left">Currency :</th><td>' . $bank->currency . '</td></tr>';
            
            $html .= '<tr><th style="text-align:left">Address :</th><td>' . $bank->address . '</td></tr><tr><th style="text-align:left">Country :</th><td>' . $bank->country . '</td></tr></table><br>';
        } else if ($value == Payment::TYPE_PAYPAL_PAYONEER) {
            $html = '<table style="color:#000;"><tr><th style="text-align:left">Bank Name :</th><td>' . $bank->bank_name . '</td></tr><tr><th style="text-align:left">Account No. :</th><td>' . $bank->debit_account_no . '</td></tr><tr><th style="text-align:left">SWIFT Code :</th><td>' . $bank->swift_code . '</td></tr>';

            if ($bank->iban) {
                $html .= '<tr><th style="text-align:left">IBAN Code :</th><td>' . $bank->iban . '</td></tr>';
            }
            $html .= '<tr><th style="text-align:left">Currency :</th><td>' . $bank->currency . '</td></tr>';
            
            $html .= '<tr><th style="text-align:left">Address :</th><td>' . $bank->address . '</td></tr><tr><th style="text-align:left">Country :</th><td>' . $bank->country . '</td></tr></table>';
        }

        return $html;
    }

    public function isAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }
        if (User::hasDepartment('HR') && User::hasRankGreaterThan(5000)) {
            return true;
        }

        if (User::hasDepartment('Finance') && User::hasRankGreaterThan(5000)) {
            return true;
        }

        return false;
    }
}
