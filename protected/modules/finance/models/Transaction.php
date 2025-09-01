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
namespace app\modules\finance\models;

use Yii;
use app\models\User;
use app\modules\company\models\Bank;

/**
 * This is the model class for table "tbl_finance_transaction".
 *
 * @property integer $id
 * @property string $title
 * @property string $account
 * @property string $ifsc
 * @property string $mobile
 * @property integer $model_id
 * @property string $model_type
 * @property string $amount
 * @property integer $currency_id
 * @property string $remarks
 * @property string $response
 * @property string $transaction
 * @property integer $bank_id
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property string $due_on
 * @property string $completed_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 */
class Transaction extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title . ' ==> ' . $this->amount;
    }

    public static function getCurrencyOptions()
    {
        return self::listData(Currency::findActive()->all());
    }

    public static function getBankOptions()
    {
        return self::listData(Bank::findActive()->all());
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

    public static function getTypeOptions()
    {
        return [
            "Salary",
            "Bill",
            "Others"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const STATE_NEW = 0;

    const STATE_APPROVED = 1;

    const STATE_COMPLETED = 2;

    const STATE_CANCELLED = 3;

    const STATE_FAILED = 4;

    const STATE_PENDING = 5;

    public static function getStateOptions()
    {
        return [
            self::STATE_NEW => "New",
            self::STATE_APPROVED => "Approved",
            self::STATE_COMPLETED => "Completed",
            self::STATE_CANCELLED => "Cancelled",
            self::STATE_FAILED => "Failed",
            self::STATE_PENDING => "Pending On Bank"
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
            self::STATE_NEW => "primary",
            self::STATE_APPROVED => "warning",
            self::STATE_COMPLETED => "success",
            self::STATE_CANCELLED => "secondary",
            self::STATE_FAILED => "danger",

            self::STATE_PENDING => "warning"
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
            self::STATE_NEW => "New",
            self::STATE_APPROVED => "Approve",
            self::STATE_COMPLETED => "Complete",
            self::STATE_CANCELLED => "Cancel",
            self::STATE_FAILED => "Fail",
            self::STATE_PENDING => "Pending On Bank"
        ];
    }

//     public static function getStateWorkflow()
// {
//     return [
//         self::STATE_NEW => [
//             self::STATE_APPROVED,
//             self::STATE_CANCELLED,
//             self::STATE_FAILED
//         ],
//         self::STATE_APPROVED => [
//             self::STATE_COMPLETED,
//             self::STATE_CANCELLED
//         ],
//         self::STATE_COMPLETED => [],
//         self::STATE_CANCELLED => [],
//         self::STATE_FAILED => [
//             self::STATE_PENDING
//         ],
//         self::STATE_PENDING => [
//             self::STATE_APPROVED,
//             self::STATE_FAILED
//         ]
//     ];
// }


    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->due_on)) {
                $this->due_on = date('Y-m-d');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
        } else {
            if ($this->state_id == self::STATE_COMPLETED) {
                $this->completed_on = date('Y-m-d H:i:s');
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
        return '{{%finance_transaction}}';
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
                    'model_id',
                    'model_type',
                    'amount',
                    'account',
                    'currency_id',
                    'bank_id',
                    'created_on',
                    'due_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'model_id',
                    'currency_id',
                    'type_id',
                    'state_id',
                    'created_by_id',
                    'bank_id'
                ],
                'integer'
            ],
            [
                [
                    'response'
                ],
                'string'
            ],
            [
                [
                    'account'
                ],
                'match',
                'pattern' => '/[0-9]+/'
            ],
            [
                [
                    'ifsc'
                ],
                'match',
                'pattern' => '/[A-Z0-9]+/'
            ],
            [
                [
                    'remarks'
                ],
                'match',
                'pattern' => '/[A-Za-z0-9\s]+/'
            ],
            [
                [
                    'created_on',
                    'completed_on'
                ],
                'safe'
            ],
            [
                'ifsc',
                'filter',
                'filter' => 'strtoupper'
            ],
            [
                [
                    'title',
                    'model_type',
                    'amount',
                    'remarks',
                    'transaction'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'account',
                    'ifsc',
                    'mobile'
                ],
                'string',
                'max' => 32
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
                    'title',
                    'model_type',
                    'amount',
                    'transaction',
                    'account',
                    'ifsc',
                    'mobile'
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
            'title' => Yii::t('app', 'Payee'),
            'account' => Yii::t('app', 'Account'),
            'ifsc' => Yii::t('app', 'Ifsc'),
            'mobile' => Yii::t('app', 'Mobile'),
            'model_id' => Yii::t('app', 'Model'),
            'model_type' => Yii::t('app', 'Model Type'),
            'amount' => Yii::t('app', 'Amount'),
            'currency_id' => Yii::t('app', 'Currency'),
            'response' => Yii::t('app', 'Response'),
            'transaction' => Yii::t('app', 'Transaction'),
            'bank_id' => Yii::t('app', 'Bank'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On'),
            'due_on' => Yii::t('app', 'Due On'),
            'completed_on' => Yii::t('app', 'Completed On'),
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
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBank()
    {
        return $this->hasOne(Bank::class, [
            'id' => 'bank_id'
        ])->cache();
    }

    public function getBankUniqueID()
    {
        return "TOXSL" . sprintf('%d%06d', $this->bank_id, $this->id);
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
        $relations['currency_id'] = [
            'currency',
            'Currency',
            'id'
        ];
        $relations['bank_id'] = [
            'bank',
            'Bank',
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

        if (\Yii::$app instanceof \yii\console\Application) {
            return true;
        }

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;

        if ($this->state_id == self::STATE_APPROVED && ! User::isAdmin()) {
            $this->addError('amount', 'You are not allowed to  approve :' . $this->state);
            return false;
        }

        if ($old_state != self::STATE_NEW && ! User::isAdmin()) {
            $this->addError('amount', 'Cannot be updated in state:' . $this->state);
            return false;
        }
        return true;
    }

    public function getModel()
    {
        $modelType = $this->model_type;
        if (class_exists($modelType)) {
            return $modelType::findOne($this->model_id);
        }
    }

    public function getAmountWithCurreny()
    {
        return Yii::$app->formatter->asCurrency($this->amount, $this->currency->name);
    }

    /**
     *
     * {@inheritdoc}
     * @see \app\base\TBaseActiveRecord::afterStateChange()
     */
    public function afterStateChange($old_state_id, $state_id)
    {
        $model = $this->getModel();
        if ($model && method_exists($model, 'handleTranscation')) {
            $model->handleTranscation($this);
        }
        parent::afterStateChange($old_state_id, $state_id);
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['account'] = $this->account;
        $json['ifsc'] = $this->ifsc;
        $json['mobile'] = $this->mobile;
        $json['model_id'] = $this->model_id;
        $json['model_type'] = $this->model_type;
        $json['amount'] = $this->amount;
        $json['currency_id'] = $this->currency_id;
        $json['response'] = $this->response;
        $json['transaction'] = $this->transaction;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        $json['completed_on'] = $this->completed_on;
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
                $json['createdBy'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/finance/' . parent::getControllerID();
    }

    public function isAllowed()
    {
        if (User::hasDepartment("Finance")) {
            return true;
        }
        return false;
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->title = $faker->text(10);
            $model->account = $faker->text(10);
            $model->ifsc = $faker->text(10);
            $model->mobile = $faker->text(10);
            $model->model_id = 1;
            $model->model_type = $faker->text(10);
            $model->amount = $faker->text(10);
            $model->currency_id = 1;
            $model->bank_id = 1;
            $model->response = $faker->text;
            $model->transaction = $faker->text(10);
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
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

            $model->title = isset($item['title']) ? $item['title'] : $faker->text(10);

            $model->account = isset($item['account']) ? $item['account'] : $faker->text(10);

            $model->ifsc = isset($item['ifsc']) ? $item['ifsc'] : $faker->text(10);

            $model->mobile = isset($item['mobile']) ? $item['mobile'] : $faker->text(10);

            $model->model_id = isset($item['model_id']) ? $item['model_id'] : 1;

            $model->model_type = isset($item['model_type']) ? $item['model_type'] : $faker->text(10);

            $model->amount = isset($item['amount']) ? $item['amount'] : $faker->text(10);

            $model->currency_id = isset($item['currency_id']) ? $item['currency_id'] : 1;

            $model->response = isset($item['response']) ? $item['response'] : $faker->text;

            $model->transaction = isset($item['transaction']) ? $item['transaction'] : $faker->text(10);
            $model->bank_id = isset($item['bank_id']) ? $item['bank_id'] : 1;
            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_NEW;

            $model->save();
        }
    }
}