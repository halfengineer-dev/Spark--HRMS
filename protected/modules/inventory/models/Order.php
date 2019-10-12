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

use app\models\Feed;
use app\models\User;
use Yii;
use yii\helpers\ArrayHelper;
use app\modules\finance\models\Vendor;
/**
 * This is the model class for table "tbl_inventory_order".
 *
 * @property integer $id
 * @property string $detail
 * @property integer $inventory_item_id
 * @property integer $vendor_id
 * @property integer $quantity
 * @property string $expected_date
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Item $inventoryItem
 */
class Order extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->detail;
    }

    public static function getInventoryItemOptions()
    {
        return self::listData(Item::findActive()->all());
    }

    public static function getVendorOptions()
    {
       return self::listData(Vendor::findActive()->all());
    }

    public function getVendor()
    {
        $list = self::getVendorOptions();
        return isset($list[$this->vendor_id]) ? $list[$this->vendor_id] : 'Not Defined';
    }

    public static function getTypeOptions()
    {
        return [
            "Telephonic",
            "Online",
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

    public function getStateBadge()
    {
        $list = [
            self::STATE_INACTIVE => "default",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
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

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->expected_date)) {
                $this->expected_date = date('Y-m-d');
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = Yii::$app->user->id;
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
        return '{{%inventory_order}}';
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
                    'detail',
                    'inventory_item_id',
                    'vendor_id',
                    'quantity',
                    'type_id',
                    'state_id',
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'inventory_item_id',
                    'vendor_id',
                    'quantity',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'expected_date',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'detail'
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
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'created_by_id' => 'id'
                ]
            ],
            [
                [
                    'inventory_item_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Item::className(),
                'targetAttribute' => [
                    'inventory_item_id' => 'id'
                ]
            ],
            [
                [
                    'detail'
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
            'detail' => Yii::t('app', 'Detail'),
            'inventory_item_id' => Yii::t('app', 'Inventory Item'),
            'vendor_id' => Yii::t('app', 'Vendor'),
            'quantity' => Yii::t('app', 'Quantity'),
            'expected_date' => Yii::t('app', 'Expected Date'),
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
    public function getInventoryItem()
    {
        return $this->hasOne(Item::className(), [
            'id' => 'inventory_item_id'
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
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['inventory_item_id'] = [
            'inventoryItem',
            'Item',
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
        $json['detail'] = $this->detail;
        $json['inventory_item_id'] = $this->inventory_item_id;
        $json['vendor_id'] = $this->vendor_id;
        $json['quantity'] = $this->quantity;
        $json['expected_date'] = $this->expected_date;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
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
                $json['CreatedBy'] = $list;
            }
            // inventoryItem
            $list = $this->inventoryItem;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['inventoryItem'] = $relationData;
            } else {
                $json['InventoryItem'] = $list;
            }
        }
        return $json;
    }

    public function getUrl($action = 'view', $id = null)
    {
        $params = [
            '/inventory/' . $this->getControllerID() . '/' . $action
        ];
        if ($id != null)
            $params['id'] = $id;
        else
            $params['id'] = $this->id;
        // add the title parameter to the URL
        if ($this->hasAttribute('title'))
            $params['title'] = $this->title;
        else
            $params['title'] = (string) $this;
        return Yii::$app->getUrlManager()->createAbsoluteUrl($params, true);
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            
            $model->detail = $faker->text(10);
            $model->inventory_item_id = 1;
            $model->vendor_id = 1;
            $model->quantity = $faker->text(10);
            $model->expected_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->type_id = 0;
            $model->state_id = 0;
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
                $model->detail = isset($item['detail']) ? $item['detail'] : $faker->text(10);
                $model->inventory_item_id = isset($item['inventory_item_id']) ? $item['inventory_item_id'] : 1;
                $model->vendor_id = isset($item['vendor_id']) ? $item['vendor_id'] :  1;
                $model->quantity = isset($item['quantity']) ? $item['quantity'] : $faker->text(10);
                $model->expected_date = isset($item['expected_date']) ? $item['expected_date'] :  $faker->date($format = 'Y-m-d', $max = 'now');
                $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
                $model->state_id = self::STATE_ACTIVE;
               
                $model->save();
            }
    }
}
