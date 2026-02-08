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
namespace app\modules\pms\models;

use app\models\User;
use app\modules\company\models\Company;
use app\modules\finance\models\Currency;
use Yii;
use app\models\EmailQueue;
use yii\helpers\Json;
use yii\helpers\VarDumper;

/**
 * This is the model class for table "tbl_pms_withdrawal".
 *
 * @property integer $id
 * @property integer $amount
 * @property integer $currency_type_id
 * @property string $transaction
 * @property integer $company_id
 * @property integer $invoice_id
 * @property string $detail
 * @property string $converted_on
 * @property string $payment_link
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property Company $company
 * @property User $createdBy
 *
 */
class Withdrawal extends \app\components\TActiveRecord
{

    const TYPE_ADVANCE = 0;

    const TYPE_MILESTONE = 1;

    const TYPE_RECOVERY = 2;

    const TYPE_SEO = 3;

    public function __toString()
    {
        return (string) $this->getAmountCurrency();
    }

    public function getAmountCurrency()
    {
        if ($this->currency) {
            return Yii::$app->formatter->asCurrency($this->amount, $this->currency->name, [
                \NumberFormatter::MAX_SIGNIFICANT_DIGITS => 100
            ]);
        }
        return $this->amount;
    }

    public static function getCurrencyTypeOptions()
    {
        return self::listData(Currency::findActive()->distinct()->all());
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

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
    }

    public static function getInvoiceOptions()
    {
        return self::listData(Invoice::find()->all());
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

    const STATE_PENDING = 0;

    const STATE_RECIEVED = 1;

    const STATE_CANCELLED = 2;

    public static function getStateOptions()
    {
        return [
            self::STATE_PENDING => "Pending",
            self::STATE_RECIEVED => "Recieved",
            self::STATE_CANCELLED => "Cancelled"
        ];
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
            self::STATE_PENDING => [
                self::STATE_RECIEVED,
                self::STATE_CANCELLED
            ],
            self::STATE_RECIEVED => [
                self::STATE_PENDING,
                self::STATE_CANCELLED
            ],
            self::STATE_CANCELLED => [
                self::STATE_PENDING,
                self::STATE_RECIEVED
            ]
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
            self::STATE_PENDING => "secondary",
            self::STATE_RECIEVED => "success",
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

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = \date('Y-m-d H:i:s');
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
        return '{{%pms_withdrawal}}';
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
                    'company_id',
                    'currency_type_id',
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'currency_type_id',
                    'company_id',
                    'type_id',
                    'state_id',
                    'created_by_id',
                    'invoice_id'
                ],
                'integer'
            ],
            [
                [
                    'amount'
                ],
                'number',
                'min' => 0
            ],
            [
                [
                    'detail'
                ],
                'string'
            ],
            [
                [
                    'converted_on',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'transaction',
                    'payment_link'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'payment_link'
                ],
                'trim'
            ],
            [
                'payment_link',
                'url'
            ],
            [
                [
                    'transaction',
                    'invoice_id',
                    'payment_link'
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
                    'transaction'
                ],
                'trim'
            ],
            [
                [
                    'currency_type_id'
                ],
                'in',
                'range' => array_keys(self::getCurrencyTypeOptions())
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
            'amount' => Yii::t('app', 'Amount'),
            'currency_type_id' => Yii::t('app', 'Currency Type'),
            'transaction' => Yii::t('app', 'Transaction Number'),
            'company_id' => Yii::t('app', 'Company'),
            'invoice_id' => Yii::t('app', 'Invoice'),
            'detail' => Yii::t('app', 'Detail'),
            'converted_on' => Yii::t('app', 'Converted On'),
            'payment_link' => Yii::t('app', 'Payment link'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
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
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInvoice()
    {
        return $this->hasOne(Invoice::class, [
            'id' => 'invoice_id'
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
        $relations['invoice_id'] = [
            'invoice',
            'Invoice',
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
        if (\Yii::$app instanceof \yii\console\Application) {

            return true;
        }
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;

        if ($old_state == self::STATE_RECIEVED && ! User::isAdmin()) {
            $this->addError('amount', 'Cannot be updated in received state.');
            return false;
        }

        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_RECIEVED:
                    if (! User::isAdmin() && ! (User::hasDepartment("Finance") && User::hasRankGreaterThan(5000))) {
                        return false;
                    }
                    /*
                     * if (empty($this->transaction)) {
                     * Yii::$app->response->redirect($this->getUrl('transaction'))
                     * ->send();
                     * return false;
                     * }
                     */
                    $this->converted_on = date('Y-m-d H:i:s');
                    return true;
                    break;
                case self::STATE_PENDING:
                case self::STATE_CANCELLED:
                    $this->converted_on = null;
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
        $json['currency_type_id'] = $this->currency_type_id;
        $json['transaction'] = $this->transaction;
        $json['company_id'] = $this->company_id;
        $json['detail'] = $this->detail;
        $json['converted_on'] = $this->converted_on;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // company
            $list = $this->company;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['company'] = $relationData;
            } else {
                $json['company'] = $list;
            }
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
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/pms/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->amount = $faker->text(10);
            $model->currency_type_id = 0;
            $model->transaction = $faker->text(10);
            $model->company_id = 1;
            $model->detail = $faker->text;
            $model->converted_on = \date('Y-m-d H:i:s');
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

            $model->amount = isset($item['amount']) ? $item['amount'] : $faker->text(10);

            $model->currency_type_id = isset($item['currency_type_id']) ? $item['currency_type_id'] : 0;

            $model->transaction = isset($item['transaction']) ? $item['transaction'] : $faker->text(10);

            $model->company_id = isset($item['company_id']) ? $item['company_id'] : 1;

            $model->detail = isset($item['detail']) ? $item['detail'] : $faker->text;

            $model->converted_on = isset($item['converted_on']) ? $item['converted_on'] : \date('Y-m-d H:i:s');

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }

        if (User::hasRankGreaterThan(9000)) {
            return true;
        }

        if (User::hasDepartment("Finance") && User::hasRankGreaterThan(5000)) {
            return true;
        }
        return false;
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        $sub = $this->getState();
        EmailQueue::add([
            'model' => $this,
            'to' => 'hr-finance@toxsltech.com',
            'subject' => $sub . ' :' . $this->getSubject(),
            'html' => $sub . ' Withdrawal: ' . $this->linkify(null, true) . $this->getBodyContent()
        ]);

        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

        if ($old_state != $this->state_id) {

            switch ($this->state_id) {
                case self::STATE_RECIEVED:
                    $this->invoiceUpdate();
                case self::STATE_CANCELLED:

                    break;
            }
        }
    }

    public function invoiceUpdate()
    {
        self::log('invoice update');
        if ($this->state_id != self::STATE_RECIEVED) {
            return false;
        }
        $invoice = $this->invoice;
        if ($invoice && $invoice->amount == $this->amount) {
            self::log(' updateing ' . $invoice);
            $invoice->state_id = Invoice::STATE_PAID;
            $invoice->transaction = $this->transaction ? $this->transaction : 'w' . $this->id;
            $invoice->paid_on = date('Y-m-d H:i:s');
            if ($invoice->save()) {
                self::log('invoice updated');
                $invoice->updateHistory('marked by withdrawal');
            }
        } else {
            self::log('invoice NOT updated  :');
        }
    }

    public function getSubject()
    {
        $subject = 'Withdrawal-' . $this->id . ' :State Changed to :' . $this->getState();
        return $subject;
    }

    public function getBodyContent($old_state = 0)
    {
        return ' State Changed from :  ' . $this->getStateOptions()[$old_state] . ' to : ' . $this->getStateOptions()[$this->state_id];
    }

    public function getExchangedAmount()
    {
        return $this->currency->getExchanged($this->amount);
    }

    public function checkAndUpdate()
    {
        if ($this->state_id == self::STATE_RECIEVED) {
            $this->invoiceUpdate();
            self::log('checkAndUpdate :$this->state_id == self::STATE_RECIEVED');
            return true;
        }
        if (empty($this->payment_link)) {
            self::log('checkAndUpdate :payment_link invalid');
            return false;
        }
        // parse url and add extra param json =1
        
        $url = trim($this->payment_link);
        $url .= (strpos($url, '?') === false ? '?' : '&') . 'json=1';

        self::log('checkAndUpdate :' . $url);
        $content = @file_get_contents($url, false, stream_context_create([
            'http' => [
                'timeout' => 10
            ]
        ]));

        self::log('checkAndUpdate :content :' . $content);

        if (empty($content)) {
            if (function_exists('http_get_last_response_headers')) {
                $http_response_header = http_get_last_response_headers();
            }
            self::log('checkAndUpdate :header :' . VarDumper::dumpAsString($http_response_header));
            return false;
        }

        $data = json_decode($content, true);

        if ($data && $data['state_id'] == 1) {
            $this->state_id = self::STATE_RECIEVED;
            $this->transaction = $data['remote_tx'];
            $this->converted_on = date('Y-m-d H:i:s');
        } elseif (preg_match('/Paid/', $content)) {
            $this->state_id = self::STATE_RECIEVED;
            $this->converted_on = date('Y-m-d H:i:s');
        }
        self::log('checkAndUpdate :data :' . VarDumper::dumpAsString($data));
        if ($this->state_id == self::STATE_RECIEVED && $this->save()) {
            // paid and so mark it

            self::log('paid online and so marked it');
            $this->updateHistory('paid online and so marked it');
            return true;
        }

        return false;
    }
}
