<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 ████████╗ ██████╗ ██╗  ██╗███████╗██╗
 ╚══██╔══╝██╔═══██╗╚██╗██╔╝██╔════╝██║
 .  ██║   ██║   ██║ ╚███╔╝ ███████╗██║
 .  ██║   ██║   ██║ ██╔██╗ ╚════██║██║
 .  ██║   ╚██████╔╝██╔╝ ██╗███████║███████╗
 .  ╚═╝    ╚═════╝ ╚═╝  ╚═╝╚══════╝╚══════╝

 */
namespace app\modules\finance\models;

use app\components\helpers\TEmailTemplateHelper;
use app\models\Department;
use app\models\User;
use app\modules\company\models\Company;
use app\modules\smtp\models\EmailQueue;
use Yii;

/**
 * This is the model class for table "tbl_finance_forex".
 *
 * @property integer $id
 * @property string $title
 * @property integer $amount
 * @property string $conversion_rate
 * @property string $deal_id
 * @property integer $converted_amount
 * @property string $taxes
 * @property integer $currency_id
 * @property integer $company_id
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property Company $company
 * @property User $createdBy
 * @property Currency $currency
 */
class Forex extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getCurrencyOptions()
    {
        return self::listData(Currency::findActive()->all());
    }

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
    }

    const TYPE_ICICI = 0;

    const TYPE_OTHER = 1;

    public static function getTypeOptions()
    {
        return [

            self::TYPE_ICICI => "ICICI",
            self::TYPE_OTHER => "OTHER"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_COMPLETE = 2;

    const STATE_DELETED = 3;

    public static function getStateOptions()
    {
        return [

            self::STATE_INACTIVE => "Inactive",
            self::STATE_ACTIVE => "Active",
            self::STATE_COMPLETE => "Complete",
            self::STATE_DELETED => "Deleted"
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public function getStateBadgeClassList()
    {
        return [
            self::STATE_INACTIVE => "secondary",
            self::STATE_ACTIVE => "primary",
            self::STATE_COMPLETE => "success",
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

    public static function getStateWorkflow()
    {
        return [

            self::STATE_INACTIVE => [
                self::STATE_ACTIVE,
                self::STATE_DELETED,
                self::STATE_COMPLETE
            ],
            self::STATE_ACTIVE => [
                self::STATE_INACTIVE,
                self::STATE_DELETED,
                self::STATE_COMPLETE
            ],
            self::STATE_COMPLETE => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE
            ],
            self::STATE_DELETED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE
            ]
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
        return '{{%finance_forex}}';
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
                    'conversion_rate',
                    'deal_id',
                    'taxes',
                    'company_id',
                    'created_on'
                ],
                'default',
                'value' => null
            ],
            [
                [
                    'state_id'
                ],
                'default',
                'value' => 0
            ],
            [
                [
                    'title',
                    'amount',
                    'converted_amount',
                    'currency_id',
                    'type_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'amount',
                    'converted_amount',
                    'currency_id',
                    'company_id',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'conversion_rate'
                ],
                'number'
            ],
            [
                [
                    'created_on'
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
                    'deal_id',
                    'taxes'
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
                    'title',
                    'deal_id',
                    'taxes'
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
            'amount' => Yii::t('app', 'Amount'),
            'conversion_rate' => Yii::t('app', 'Conversion Rate'),
            'deal_id' => Yii::t('app', 'Deal'),
            'converted_amount' => Yii::t('app', 'Converted Amount'),
            'taxes' => Yii::t('app', 'Taxes'),
            'currency_id' => Yii::t('app', 'Currency'),
            'company_id' => Yii::t('app', 'Company'),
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
            'id' => 'currency_id'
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
        $json['amount'] = $this->amount;
        $json['conversion_rate'] = $this->conversion_rate;
        $json['deal_id'] = $this->deal_id;
        $json['converted_amount'] = $this->converted_amount;
        $json['taxes'] = $this->taxes;
        $json['currency_id'] = $this->currency_id;
        $json['company_id'] = $this->company_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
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
            // currency
            $list = $this->currency;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['currency'] = $relationData;
            } else {
                $json['currency'] = $list;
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
            $model->loadDefaultValues();
            $model->title = $faker->text(10);
            $model->amount = $faker->text(10);
            $model->conversion_rate = $faker->text(10);
            $model->deal_id = 1;
            $model->converted_amount = $faker->text(10);
            $model->taxes = $faker->text(10);
            $model->currency_id = 1;
            $model->company_id = 1;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states) - 1)];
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

            $model->amount = isset($item['amount']) ? $item['amount'] : $faker->text(10);

            $model->conversion_rate = isset($item['conversion_rate']) ? $item['conversion_rate'] : $faker->text(10);

            $model->deal_id = isset($item['deal_id']) ? $item['deal_id'] : 1;

            $model->converted_amount = isset($item['converted_amount']) ? $item['converted_amount'] : $faker->text(10);

            $model->taxes = isset($item['taxes']) ? $item['taxes'] : $faker->text(10);

            $model->currency_id = isset($item['currency_id']) ? $item['currency_id'] : 1;

            $model->company_id = isset($item['company_id']) ? $item['company_id'] : 1;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if ($this->isEditAllowed()) {
            return true;
        }
        // if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
        // return true;
        // }

        return false;
    }

    public function isEditAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }
        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }

        return false;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

        if ($insert || $old_state != $this->state_id) {
            switch ($this->state_id) {

                case self::STATE_INACTIVE:
                    // TODO
                    break;

                case self::STATE_ACTIVE:
                    // TODO
                    break;

                case self::STATE_DELETED:
                    // TODO
                    break;
            }
        }

        return parent::afterSave($insert, $changedAttributes);
    }

    /**
     * Sends the hourly summary to ALL users in the Finance department
     *
     * @param Forex[] $models
     */
    public static function sendReminderEmail($models)
    {
        $html = TEmailTemplateHelper::renderFile('@app/modules/finance/template/forex.php', [
            'models' => $models
        ]);

        $sub = 'Hourly Finance Alert: Active Forex Deals Status';

        // Find the Finance department ID first
        $department = Department::findByTitle('Finance');

        if ($department) {
            $financeUsers = User::find()->where([
                'type_id' => $department->id
            ])->all();
            foreach ($financeUsers as $user) {
                EmailQueue::add([
                    'to' => $user->email,
                    'subject' => $sub,
                    'html' => $html
                ]);
            }
            return true;
        }

        return false;
    }
}
