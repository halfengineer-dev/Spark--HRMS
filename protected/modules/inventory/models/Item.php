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
namespace app\modules\inventory\models;

use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\Feed;
use app\models\User;
use app\modules\company\models\Company;
use Yii;

/**
 * This is the model class for table "tbl_inventory_item".
 *
 * @property integer $id
 * @property string $title
 * @property integer $min_threshold
 * @property integer $max_threshold
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $current_stock
 * @property integer $company_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property Consume[] $consumes
 * @property User $createdBy
 * @property Type $type
 * @property Order[] $orders
 */
class Item extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getTypeOptions()
    {
        return self::listData(Type::findActive()->all());
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    const STATE_LOW = 3;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Deleted",
            self::STATE_LOW => "Low"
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
            self::STATE_DELETED => "danger",
            self::STATE_LOW => "warning"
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
            self::STATE_INACTIVE => [
                self::STATE_ACTIVE,
                self::STATE_DELETED,
                self::STATE_LOW
            ],
            self::STATE_ACTIVE => [
                self::STATE_INACTIVE,
                self::STATE_DELETED,
                self::STATE_LOW
            ],
            self::STATE_DELETED => [
                self::STATE_INACTIVE
            ],
            self::STATE_LOW => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE,
                self::STATE_DELETED
            ]
        ];
    }

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
    }

    public function getCompany()
    {
        return $this->hasOne(Company::class, [
            'id' => 'company_id'
        ]);
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = User::getCurrentUser();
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
        return '{{%inventory_item}}';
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
                    'min_threshold',
                    'max_threshold',
                    'type_id',
                    'state_id',
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'min_threshold',
                    'max_threshold',
                    'type_id',
                    'state_id',
                    'current_stock',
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
                    'title'
                ],
                'string',
                'max' => 255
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
                    'type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Type::class,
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
                'targetClass' => Company::class,
                'targetAttribute' => [
                    'company_id' => 'id'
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
            'min_threshold' => Yii::t('app', 'Min Threshold'),
            'max_threshold' => Yii::t('app', 'Max Threshold'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'current_stock' => Yii::t('app', 'Current Stock'),
            'company_id' => Yii::t('app', 'Company'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getConsumes()
    {
        return $this->hasMany(Consume::class, [
            'inventory_item_id' => 'id'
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
    public function getType()
    {
        return $this->hasOne(Type::class, [
            'id' => 'type_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrders()
    {
        return $this->hasMany(Order::class, [
            'inventory_item_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['Consumes'] = [
            'consumes',
            'Consume',
            'id',
            'inventory_item_id'
        ];
        $relations['Orders'] = [
            'orders',
            'Order',
            'id',
            'inventory_item_id'
        ];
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
            'Type',
            'id'
        ];
        $relations['company_id'] = [
            'company',
            'Company',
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
        Consume::deleteRelatedAll([
            'inventory_item_id' => $this->id
        ]);
        Order::deleteRelatedAll([
            'inventory_item_id' => $this->id
        ]);
        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        // TODO : start here
        if (isset($this->current_stock)) {
            if ($this->current_stock < $this->min_threshold) {
                $this->state_id = Item::STATE_LOW;
            } elseif ($this->current_stock >= $this->min_threshold) {
                $this->state_id = Item::STATE_ACTIVE;
            }
        }
        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        if ($this->state_id == Item::STATE_LOW) {
            $sub = 'Low Inventory Report';
            $message = TEmailTemplateHelper::renderFile('@app/modules/inventory/template/items.php', [
                'model' => $this
            ]);
            $email = User::find()->where([
                'id' => $this->created_by_id
            ])->one();
            EmailQueue::add([
                'to' => $email->email,
                'subject' => $sub,
                'html' => $message,
                'model' => $this
            ], true);
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['min_threshold'] = $this->min_threshold;
        $json['max_threshold'] = $this->max_threshold;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['current_stock'] = $this->current_stock;
        $json['company_id'] = $this->company_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // consumes
            $list = $this->consumes;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['consumes'] = $relationData;
            } else {
                $json['Consumes'] = $list;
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
            // orders
            $list = $this->orders;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['orders'] = $relationData;
            } else {
                $json['Orders'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/inventory/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->min_threshold = $faker->text(10);
            $model->max_threshold = $faker->text(10);
            $model->type_id = 0;
            $model->state_id = 0;
            $model->current_stock = $faker->text(10);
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
            $model->min_threshold = isset($item['min_threshold']) ? $item['min_threshold'] : $faker->text(10);
            $model->max_threshold = isset($item['max_threshold']) ? $item['max_threshold'] : $faker->text(10);
            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
            $model->current_stock = isset($item['current_stock']) ? $item['current_stock'] : $faker->text(10);
            $model->company_id = isset($item['company_id']) ? $item['company_id'] : 1;
            $model->save();
        }
    }

    public static function getWeeklyInventory($start_date, $end_date)
    {
        if ($start_date == null || $end_date == null) {
            $start_date = date('Y-m-d', strtotime('monday this week'));
            $end_date = date('Y-m-d', strtotime('+6 days' . $start_date));
        }
        $inventory = self::find()->where([
            'between',
            'DATE(`created_on`)',
            $start_date,
            $end_date
        ]);

        return isset($inventory) ? (int) $inventory->count() : 0;
    }

    public static function getInventorySummary($date)
    {
        $inventory = self::find()->where([
            'like',
            'created_on',
            $date
        ]);
        return isset($inventory) ? (int) $inventory->count() : 0;
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;

        if (User::hasDepartment("HR")) {
            return true;
        }

        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }

        return false;
    }
}
