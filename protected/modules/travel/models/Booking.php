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
 * This is the model class for table "tbl_travel_booking".
 *
 * @property integer $id
 * @property string $title
 * @property string $start_time
 * @property string $end_time
 * @property string $provider_name
 * @property string $pnr
 * @property string $seat_no
 * @property integer $file
 * @property string $charges
 * @property string $extra_charges
 * @property integer $currency_id
 * @property integer $request_id
 * @property integer $route_id
 * @property integer $mode
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property string $updated_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property FinanceCurrency $currency
 * @property Request $request
 * @property Route $route
 */
class Booking extends \app\components\TActiveRecord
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

    const STATE_PENDING = 0;

    const STATE_APPROVED = 1;

    const STATE_REJECTED = 2;

    const STATE_CANCELLED = 3;

    const STATE_DELETED = 4;

    public static function getStateOptions()
    {
        return [

            self::STATE_PENDING => "Pending",
            self::STATE_APPROVED => "Approved",
            self::STATE_REJECTED => "Rejected",
            self::STATE_CANCELLED => "Cancelled",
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
            self::STATE_PENDING => "secondary",
            self::STATE_APPROVED => "success",
            self::STATE_REJECTED => "danger",
            self::STATE_CANCELLED => "primary",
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

            self::STATE_PENDING => [
                self::STATE_APPROVED,
                self::STATE_REJECTED,
                self::STATE_CANCELLED,
                self::STATE_DELETED
            ],
            self::STATE_APPROVED => [
                self::STATE_PENDING,
                self::STATE_REJECTED,
                self::STATE_CANCELLED,
                self::STATE_DELETED
            ],
            self::STATE_REJECTED => [
                self::STATE_PENDING,
                self::STATE_APPROVED,
                self::STATE_CANCELLED,
                self::STATE_DELETED
            ],
            self::STATE_CANCELLED => [
                self::STATE_PENDING,
                self::STATE_APPROVED,
                self::STATE_REJECTED,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_PENDING,
                self::STATE_APPROVED,
                self::STATE_REJECTED,
                self::STATE_CANCELLED
            ]
        ];
    }

    const MODE_FLIGHT = 0;

    const MODE_BUS = 1;

    const MODE_TRAIN = 2;

    const MODE_CAR = 3;

    const MODE_OTHER = 4;

    public static function getModeOptions()
    {
        return [

            self::MODE_FLIGHT => "Flight",
            self::MODE_BUS => "Bus",
            self::MODE_TRAIN => "Train",
            self::MODE_CAR => "Car",
            self::MODE_OTHER => "Other"
        ];
    }

    public function getMode()
    {
        $list = self::getModeOptions();
        return isset($list[$this->mode]) ? $list[$this->mode] : 'Not Defined';
    }

    public function getAmount()
    {
        return (int) ($this->charges ?? 0) + (int) ($this->extra_charges ?? 0);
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

            self::TYPE_COMPANYPAID => "Paid By Company",
            self::TYPE_EMPLOYEEPAID => "Paid By Employee",
            self::TYPE_PENDING => "Pending"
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
                $this->created_on = \date('Y-m-d H:i:s');
            }
            if (empty($this->updated_on)) {
                $this->updated_on = \date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
        } else {
            $this->updated_on = date('Y-m-d H:i:s');
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%travel_booking}}';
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
                    'start_time',
                    'end_time',
                    'provider_name',
                    'pnr',
                    'seat_no',
                    'file',
                    'route_id'
                ],
                'default',
                'value' => null
            ],
            [
                [
                    'start_time',
                    'end_time'
                ],
                'validateRequest'
            ],
            [
                'end_time',
                'compare',
                'compareAttribute' => 'start_time',
                'operator' => '>=',
                'enableClientValidation' => true,
                'message' => 'End Time must be after or equal to start date.'
            ],
            [
                [
                    'extra_charges'
                ],
                'default',
                'value' => 0.00
            ],
            [
                [
                    'title',
                    'currency_id',
                    'request_id',
                    'mode',
                    'state_id',
                    'type_id',
                    'created_on',
                    'updated_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'file',
                    'currency_id',
                    'request_id',
                    'route_id',
                    'mode',
                    'state_id',
                    'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'charges',
                    'extra_charges'
                ],
                'number'
            ],
            [
                [
                    'created_on',
                    'updated_on'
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
                    'provider_name'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'pnr'
                ],
                'string',
                'max' => 128
            ],
            [
                [
                    'seat_no'
                ],
                'string',
                'max' => 50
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
                    'title',
                    'provider_name',
                    'pnr',
                    'seat_no'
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
     * Custom validator that triggers the logic stored in the Request model
     */
    public function validateRequest($attribute, $params)
    {
        if (! $this->hasErrors() && $this->request) {
            $this->request->validateDate($this, $attribute);
        }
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
            'provider_name' => Yii::t('app', 'Provider Name'),
            'pnr' => Yii::t('app', 'Pnr'),
            'seat_no' => Yii::t('app', 'Seat No'),
            'file' => Yii::t('app', 'Ticket or Receipt'),
            'charges' => Yii::t('app', 'Charges'),
            'extra_charges' => Yii::t('app', 'Extra Charges'),
            'currency_id' => Yii::t('app', 'Currency'),
            'request_id' => Yii::t('app', 'Request'),
            'route_id' => Yii::t('app', 'Route'),
            'mode' => Yii::t('app', 'Mode'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'created_on' => Yii::t('app', 'Created On'),
            'updated_on' => Yii::t('app', 'Updated On'),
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
        ]);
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
        $json['provider_name'] = $this->provider_name;
        $json['pnr'] = $this->pnr;
        $json['seat_no'] = $this->seat_no;
        $json['file'] = $this->file;
        $json['charges'] = $this->charges;
        $json['extra_charges'] = $this->extra_charges;
        $json['currency_id'] = $this->currency_id;
        $json['request_id'] = $this->request_id;
        $json['route_id'] = $this->route_id;
        $json['mode'] = $this->mode;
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
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->title = $faker->text(10);
            $model->provider_name = $faker->name;
            $model->pnr = $faker->text(10);
            $model->seat_no = $faker->text(10);
            $model->file = $faker->text(10);
            $model->charges = $faker->text(10);
            $model->extra_charges = $faker->text(10);
            $model->currency_id = 1;
            $model->request_id = 1;
            $model->route_id = 1;
            $model->mode = $faker->text(10);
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

            $model->provider_name = isset($item['provider_name']) ? $item['provider_name'] : $faker->name;

            $model->pnr = isset($item['pnr']) ? $item['pnr'] : $faker->text(10);

            $model->seat_no = isset($item['seat_no']) ? $item['seat_no'] : $faker->text(10);

            $model->file = isset($item['file']) ? $item['file'] : $faker->text(10);

            $model->charges = isset($item['charges']) ? $item['charges'] : $faker->text(10);

            $model->extra_charges = isset($item['extra_charges']) ? $item['extra_charges'] : $faker->text(10);

            $model->currency_id = isset($item['currency_id']) ? $item['currency_id'] : 1;

            $model->request_id = isset($item['request_id']) ? $item['request_id'] : 1;

            $model->route_id = isset($item['route_id']) ? $item['route_id'] : 1;

            $model->mode = isset($item['mode']) ? $item['mode'] : $faker->text(10);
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

                case self::STATE_PENDING:
                    // TODO
                    break;

                case self::STATE_APPROVED:
                    // TODO
                    break;

                case self::STATE_REJECTED:
                    // TODO
                    break;

                case self::STATE_CANCELLED:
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
