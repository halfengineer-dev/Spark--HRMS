<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_payroll_transfer_item".
 *
 * @property integer $id
 * @property string $title
 * @property integer $amount
 * @property string $month
 * @property string $account_name
 * @property integer $account_number
 * @property string $ifsc_code
 * @property string $bank_name
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $employee_id
 * @property integer $transfer_id
 * @property integer $created_by_id
 * @property string $created_on === Related data ===
 * @property User $createdBy
 * @property Transfer $transfer
 */
namespace app\modules\payroll\models;

use app\models\User;
use Yii;

class TransferItem extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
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

    public static function getEmployeeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getEmployee()
    {
        $list = self::getEmployeeOptions();
        return isset($list[$this->employee_id]) ? $list[$this->employee_id] : 'Not Defined';
    }

    public static function getTransferOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
        // return ArrayHelper::Map ( Transfer::findActive ()->all (), 'id', 'title' );
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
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
        return '{{%payroll_transfer_item}}';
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
                    'amount',
                    'month',
                    'account_name',
                    'account_number',
                    'ifsc_code',
                    'bank_name',
                    'employee_id',
                    'transfer_id',
                    'created_by_id',
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'amount',
                    'account_number',
                    'type_id',
                    'state_id',
                    'employee_id',
                    'transfer_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'month',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'title',
                    'account_name',
                    'ifsc_code',
                    'bank_name'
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
                    'transfer_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Transfer::className(),
                'targetAttribute' => [
                    'transfer_id' => 'id'
                ]
            ],
            [
                [
                    'title',
                    'account_name',
                    'ifsc_code',
                    'bank_name'
                ],
                'trim'
            ],
            [
                [
                    'account_name'
                ],
                'app\components\TNameValidator'
            ],
            [
                [
                    'bank_name'
                ],
                'app\components\TNameValidator'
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
            'month' => Yii::t('app', 'Month'),
            'account_name' => Yii::t('app', 'Account Name'),
            'account_number' => Yii::t('app', 'Account Number'),
            'ifsc_code' => Yii::t('app', 'Ifsc Code'),
            'bank_name' => Yii::t('app', 'Bank Name'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'employee_id' => Yii::t('app', 'Employee'),
            'transfer_id' => Yii::t('app', 'Transfer'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On')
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
    public function getTransfer()
    {
        return $this->hasOne(Transfer::className(), [
            'id' => 'transfer_id'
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
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['transfer_id'] = [
            'transfer',
            'Transfer',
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
        return parent::beforeDelete();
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
        $json['month'] = $this->month;
        $json['account_name'] = $this->account_name;
        $json['account_number'] = $this->account_number;
        $json['ifsc_code'] = $this->ifsc_code;
        $json['bank_name'] = $this->bank_name;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['employee_id'] = $this->employee_id;
        $json['transfer_id'] = $this->transfer_id;
        $json['created_by_id'] = $this->created_by_id;
        $json['created_on'] = $this->created_on;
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
            // transfer
            $list = $this->transfer;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['transfer'] = $relationData;
            } else {
                $json['transfer'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/payroll/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            
            $model->title = $faker->text(10);
            $model->amount = $faker->text(10);
            $model->month = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->account_name = $faker->name;
            $model->account_number = $faker->text(10);
            $model->ifsc_code = $faker->text(10);
            $model->bank_name = $faker->name;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->employee_id = 1;
            $model->transfer_id = 1;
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
            
            $model->amount = isset($item['amount']) ? $item['amount'] : $faker->text(10);
            
            $model->month = isset($item['month']) ? $item['month'] : $faker->date($format = 'Y-m-d', $max = 'now');
            
            $model->account_name = isset($item['account_name']) ? $item['account_name'] : $faker->name;
            
            $model->account_number = isset($item['account_number']) ? $item['account_number'] : $faker->text(10);
            
            $model->ifsc_code = isset($item['ifsc_code']) ? $item['ifsc_code'] : $faker->text(10);
            
            $model->bank_name = isset($item['bank_name']) ? $item['bank_name'] : $faker->name;
            
            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
            
            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;
            
            $model->transfer_id = isset($item['transfer_id']) ? $item['transfer_id'] : 1;
         //   $model->save();
            $model->save();
        }
    }
}
