<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_payroll_item".
 *
 * @property integer $id
 * @property string $title
 * @property string $month
 * @property integer $amount
 * @property integer $head_id
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $employee_id
 * @property integer $created_by_id
 * @property string $created_on === Related data ===
 * @property User $createdBy
 * @property Head $head
 */
namespace app\modules\payroll\models;

use app\models\User;
use Yii;
use yii\helpers\ArrayHelper;
use app\modules\employee\models\Profile as EmployeeProfile;
use app\modules\employee\models\Profile;

class Item extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getHeadOptions()
    {
        return ArrayHelper::Map(Head::findActive()->all(), 'id', 'title');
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

    const STATE_NIL = 0;

    const STATE_PENDING = 1;

    const STATE_PAID = 2;

    public static function getStateOptions()
    {
        return [
            self::STATE_NIL => "Nil",
            self::STATE_PENDING => "Pending",
            self::STATE_PAID => "Paid"
        ];
    }
    
    public static function getEmp()
    {
        return ArrayHelper::Map(Profile::findActive()->all(), 'id', 'full_name');
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public function getStateBadge()
    {
        $list = [
            self::STATE_NIL => "default",
            self::STATE_PENDING => "success",
            self::STATE_PAID => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_NIL => "Nil",
            self::STATE_PENDING => "Pending",
            self::STATE_PAID => "Paid"
        ];
    }

    public static function getEmployeeOptions()
    {
        return ArrayHelper::Map(EmployeeProfile::findActive()->all(), 'id', 'full_name');
    }

    public function getEmployee()
    {
        return $this->hasOne(EmployeeProfile::className(), [
            'id' => 'employee_id'
        ]);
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
        return '{{%payroll_item}}';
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
                    'month',
                    'amount',
                    'head_id',
                    'employee_id',
                    'created_by_id',
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'month',
                    'employee_id',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'amount',
                    'head_id',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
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
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'created_by_id' => 'id'
                ]
            ],
            [
                [
                    'head_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Head::className(),
                'targetAttribute' => [
                    'head_id' => 'id'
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
            'month' => Yii::t('app', 'Month'),
            'amount' => Yii::t('app', 'Amount'),
            'head_id' => Yii::t('app', 'Head'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'employee_id' => Yii::t('app', 'Employee'),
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
    public function getHead()
    {
        return $this->hasOne(Head::className(), [
            'id' => 'head_id'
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
        $relations['head_id'] = [
            'head',
            'Head',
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
        $json['month'] = $this->month;
        $json['amount'] = $this->amount;
        $json['head_id'] = $this->head_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['employee_id'] = $this->employee_id;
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
            // head
            $list = $this->head;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['head'] = $relationData;
            } else {
                $json['head'] = $list;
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
            $model->month = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->amount = $faker->text(10);
            $model->head_id = 1;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->employee_id = 1;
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
            
            $model->title = isset($item['title'])?$item['title']:$faker->text(10);
            
            $model->month = isset($item['month'])?$item['month']:$faker->date($format = 'Y-m-d', $max = 'now');
            
            $model->amount = isset($item['amount'])?$item['amount']:$faker->text(10);
            
            $model->head_id = isset($item['head_id'])?$item['head_id']:1;
            
            $model->type_id = isset($item['type_id'])?$item['type_id']:0;
            $model->state_id = self::STATE_ACTIVE;
            
            $model->employee_id = isset($item['employee_id'])?$item['employee_id']:1;
            $model->save();
        }
    }
}
