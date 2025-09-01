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
use app\modules\company\models\Bank as CompanyBank;
use Yii;

/**
 * This is the model class for table "tbl_finance_bank_summary".
 *
 * @property integer $id
 * @property string $title
 * @property integer $currency_id
 * @property integer $amount
 * @property string $day
 * @property integer $type_id
 * @property integer $state_id
 * @property string $content
 * @property integer $bank_account_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property CompanyBank $bankAccount
 * @property User $createdBy
 * @property Currency $currency
 */
class BankSummary extends \app\components\TActiveRecord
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
        return [
            "Weekly",
            "Monthly",
            "Daily"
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

    public static function getBankAccountOptions()
    {
        return self::listData(CompanyBank::findActive()->all());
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
            if (empty($this->title)) {
                $this->title = $this->bankAccount . ':' . $this->amount;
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
        return '{{%finance_bank_summary}}';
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
                    'bank_account_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'day',
                    'created_on',
                    'content'
                ],
                'safe'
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
                    'bank_account_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => CompanyBank::class,
                'targetAttribute' => [
                    'bank_account_id' => 'id'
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
            'content' => Yii::t('app', 'Transcation Details'),
            'bank_account_id' => Yii::t('app', 'Bank Account'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBankAccount()
    {
        return $this->hasOne(CompanyBank::class, [
            'id' => 'bank_account_id'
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
        $relations['bank_account_id'] = [
            'bankAccount',
            'CompanyBank',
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
        $json['currency_id'] = $this->currency_id;
        $json['amount'] = $this->amount;
        $json['day'] = $this->day;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['bank_account_id'] = $this->bank_account_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // bankAccount
            $list = $this->bankAccount;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['bankAccount'] = $relationData;
            } else {
                $json['bankAccount'] = $list;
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
            // currency
            $list = $this->currency;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['currency'] = $relationData;
            } else {
                $json['currency'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/finance/bank-summary'; // . parent::getControllerID();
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
            $model->state_id = $states[rand(0, count($states))];
            $model->bank_account_id = 1;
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

            $model->bank_account_id = isset($item['bank_account_id']) ? $item['bank_account_id'] : 1;
            if (! $model->save()) {
                self::log($model->getErrorsString());
            }
        }
    }

    public static function addSummary($bank, $data, $statement = null)
    {
        self::log('addSummary ');

        if ($data == null || empty($data['CURRENCY'])) {
            return;
        }
        $model = new self();
        $model->loadDefaultValues();

        $c = Currency::getByName($data['CURRENCY']);

        $model->currency_id = $c->id;
        $model->amount = intval($data['EFFECTIVEBAL']);
        $model->day = date('Y-m-d');
        $model->type_id = 0;
        $model->state_id = self::STATE_ACTIVE;
        $model->content = json_encode($statement);
        $model->bank_account_id = $bank->id;
        if ($model->save()) {
            self::log('saved ' . $model->id);
        }
    }
}
