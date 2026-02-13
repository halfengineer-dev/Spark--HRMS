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
namespace app\modules\travel\models;

use app\models\User;
use app\modules\finance\models\Currency as FinanceCurrency;
use Yii;

/**
 * This is the model class for table "tbl_travel_expense".
 *
 * @property integer $id
 * @property string $title
 * @property string $amount
 * @property string $reason
 * @property integer $file
 * @property integer $mode
 * @property integer $currency_id
 * @property integer $request_id
 * @property integer $route_id
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property FinanceCurrency $currency
 * @property Request $request
 * @property Route $route
 */
class Expense extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getCurrencyOptions()
    {
        return self::listData(FinanceCurrency::findActive()->all());
    }

    public static function getRequestOptions()
    {
        return self::listData(Request::findActive()->all());
    }

    public static function getRouteOptions()
    {
        return self::listData(Route::findActive()->all());
    }

    const STATE_REQUESTED = 0;

    const STATE_APPROVED = 1;

    const STATE_CANCELLED = 2;

    const STATE_REJECTED = 3;

    const STATE_DELETED = 4;

    public static function getStateOptions()
    {
        return [

            self::STATE_REQUESTED => "Requested",
            self::STATE_APPROVED => "Approved",
            self::STATE_CANCELLED => "Cancelled",
            self::STATE_REJECTED => "Rejected",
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
            self::STATE_REQUESTED => "secondary",
            self::STATE_APPROVED => "secondary",
            self::STATE_CANCELLED => "danger",
            self::STATE_REJECTED => "danger",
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

            self::STATE_REQUESTED => [
                self::STATE_APPROVED,
                self::STATE_CANCELLED,
                self::STATE_REJECTED,
                self::STATE_DELETED
            ],
            self::STATE_APPROVED => [
                self::STATE_REQUESTED,
                self::STATE_CANCELLED,
                self::STATE_REJECTED,
                self::STATE_DELETED
            ],
            self::STATE_CANCELLED => [
                self::STATE_REQUESTED,
                self::STATE_APPROVED,
                self::STATE_REJECTED,
                self::STATE_DELETED
            ],
            self::STATE_REJECTED => [
                self::STATE_REQUESTED,
                self::STATE_APPROVED,
                self::STATE_CANCELLED,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_REQUESTED,
                self::STATE_APPROVED,
                self::STATE_CANCELLED,
                self::STATE_REJECTED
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

    const TYPE_COMPANYPAID = 0;

    const TYPE_EMPLOYEEPAID = 1;

    const TYPE_PENDING = 2;

    public static function getTypeOptions()
    {
        return [
            self::TYPE_COMPANYPAID => "Paid by company",
            self::TYPE_EMPLOYEEPAID => "Paid by employee",
            self::TYPE_PENDING => "Pending"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const MODE_BEFORE = 0;

    const MODE_AFTER = 1;

    public static function getModeOptions()
    {
        return [

            self::MODE_BEFORE => "Before Travel",
            self::MODE_AFTER => "After Travel"
        ];
    }

    public function getMode()
    {
        $list = self::getModeOptions();
        return isset($list[$this->mode]) ? $list[$this->mode] : 'Not Defined';
    }
    public static function yearlyByCurrency($year = null)
    {
        if ($year === null) {
            $year = date('Y');
        }
        $data = self::totalExpensesByCurrency($year);
        $chartData = [];
        foreach ($data as $item) {
            $chartData[] = [
                'name' => $item['currency'],
                'y' => (float) $item['total']
            ];
        }
        return $chartData;
    }

    public static function totalExpensesByCurrency($year = null)
    {
        $query1 = (new \yii\db\Query())->select([
            'currency_id',
            'SUM(amount) as total'
        ])
            ->from('{{%travel_expense}}')
            ->where([
                'state_id' => self::STATE_APPROVED
            ]);

        $query2 = (new \yii\db\Query())->select([
            'currency_id',
            'SUM(charges + extra_charges) as total'
        ])
            ->from('{{%travel_booking}}')
            ->where([
                'state_id' => Booking::STATE_APPROVED
            ]);

        $query3 = (new \yii\db\Query())->select([
            'currency_id',
            'SUM(charges + extra_charges) as total'
        ])
            ->from('{{%travel_accomodation}}')
            ->where([
                'state_id' => Accomodation::STATE_APPROVED
            ]);

        $query4 = (new \yii\db\Query())->select([
            'currency_id',
            'SUM(charges + extra_charges) as total'
        ])
            ->from('{{%travel_event}}')
            ->where([
                'state_id' => Event::STATE_APPROVED
            ]);

        if ($year) {
            $start = "$year-01-01 00:00:00";
            $end = "$year-12-31 23:59:59";
            $query1->andWhere([
                'between',
                'created_on',
                $start,
                $end
            ]);
            $query2->andWhere([
                'between',
                'created_on',
                $start,
                $end
            ]);
            $query3->andWhere([
                'between',
                'created_on',
                $start,
                $end
            ]);
            $query4->andWhere([
                'between',
                'created_on',
                $start,
                $end
            ]);
        }

        $query1->groupBy('currency_id');
        $query2->groupBy('currency_id');
        $query3->groupBy('currency_id');
        $query4->groupBy('currency_id');

        $results = [];
        $allResults = array_merge($query1->all(), $query2->all(), $query3->all(), $query4->all());

        foreach ($allResults as $row) {
            if (!isset($results[$row['currency_id']])) {
                $results[$row['currency_id']] = 0;
            }
            $results[$row['currency_id']] += $row['total'];
        }

        $final = [];
        foreach ($results as $currency_id => $total) {
            $currency = FinanceCurrency::findOne($currency_id);
            $final[] = [
                'id' => $currency_id,
                'currency' => $currency ? $currency->name : "Unknown",
                'symbol' => $currency ? $currency->symbol : "",
                'total' => $total
            ];
        }
        return $final;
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
        } else {
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%travel_expense}}';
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
                    'reason',
                    'file',
                    'mode',
                    'route_id'
                ],
                'default',
                'value' => null
            ],
            [
                [
                    'title',
                    'amount',
                    'currency_id',
                    'request_id',
                    'state_id',
                    'type_id',
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'amount'
                ],
                'number'
            ],
            [
                [
                    'reason'
                ],
                'string'
            ],
            [
                [
                    'file',
                    'mode',
                    'currency_id',
                    'request_id',
                    'route_id',
                    'state_id',
                    'type_id',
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
                    'title'
                ],
                'string',
                'max' => 256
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
                'targetClass' => FinanceCurrency::class,
                'targetAttribute' => [
                    'currency_id' => 'id'
                ]
            ],
            [
                [
                    'request_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Request::class,
                'targetAttribute' => [
                    'request_id' => 'id'
                ]
            ],
            [
                [
                    'route_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Route::class,
                'targetAttribute' => [
                    'route_id' => 'id'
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
                    'file'
                ],
                'file',
                'skipOnEmpty' => true,
                'extensions' => 'png, jpg,jpeg'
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
            'title' => Yii::t('app', 'Title'),
            'amount' => Yii::t('app', 'Amount'),
            'reason' => Yii::t('app', 'Reason'),
            'file' => Yii::t('app', 'File'),
            'mode' => Yii::t('app', 'Mode'),
            'currency_id' => Yii::t('app', 'Currency'),
            'request_id' => Yii::t('app', 'Request'),
            'route_id' => Yii::t('app', 'Route'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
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

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCurrency()
    {
        return $this->hasOne(FinanceCurrency::class, [
            'id' => 'currency_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRequest()
    {
        return $this->hasOne(Request::class, [
            'id' => 'request_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRoute()
    {
        return $this->hasOne(Route::class, [
            'id' => 'route_id'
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
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['currency_id'] = [
            'currency',
            'FinanceCurrency',
            'id'
        ];
        $relations['request_id'] = [
            'request',
            'Request',
            'id'
        ];
        $relations['route_id'] = [
            'route',
            'Route',
            'id'
        ];
        return $relations;
    }

    public function beforeDelete()
    {
        if (!parent::beforeDelete()) {
            return false;
        }
        // TODO : start here

        return true;
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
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
        $json['reason'] = $this->reason;
        $json['file'] = $this->file;
        $json['mode'] = $this->mode;
        $json['currency_id'] = $this->currency_id;
        $json['request_id'] = $this->request_id;
        $json['route_id'] = $this->route_id;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        if ($with_relations) {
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
            // request
            $list = $this->request;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['request'] = $relationData;
            } else {
                $json['request'] = $list;
            }
            // route
            $list = $this->route;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['route'] = $relationData;
            } else {
                $json['route'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/travel/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->title = $faker->text(10);
            $model->amount = $faker->text(10);
            $model->reason = $faker->text;
            $model->file = $faker->text(10);
            $model->mode = $faker->text(10);
            $model->currency_id = 1;
            $model->request_id = 1;
            $model->route_id = 1;
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->type_id = 0;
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

            $model->reason = isset($item['reason']) ? $item['reason'] : $faker->text;

            $model->file = isset($item['file']) ? $item['file'] : $faker->text(10);

            $model->mode = isset($item['mode']) ? $item['mode'] : $faker->text(10);

            $model->currency_id = isset($item['currency_id']) ? $item['currency_id'] : 1;

            $model->request_id = isset($item['request_id']) ? $item['request_id'] : 1;

            $model->route_id = isset($item['route_id']) ? $item['route_id'] : 1;
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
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

                case self::STATE_REQUESTED:
                    // TODO
                    break;

                case self::STATE_APPROVED:
                    // TODO
                    break;

                case self::STATE_CANCELLED:
                    // TODO
                    break;

                case self::STATE_REJECTED:
                    // TODO
                    break;

                case self::STATE_DELETED:
                    // TODO
                    break;
            }
        }

        return parent::afterSave($insert, $changedAttributes);
    }
}
