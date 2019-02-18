<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_employee_relieve".
 *
 * @property integer $id
 * @property string $title
 * @property integer $employee_id
 * @property string $submit_date
 * @property string $reason
 * @property string $last_working_date
 * @property string $settlement_date
 * @property string $settlement_amount
 * @property string $settlement_mode
 * @property string $reference_no
 * @property string $clearance_list
 * @property integer $type_id
 * @property integer $state_id
 * @property string $conclusion
 * @property string $create_time
 * @property integer $create_user_id === Related data ===
 * @property User $createUser
 * @property Profile $employee
 */
namespace app\modules\employee\models;

use app\models\Feed;
use app\models\User;
use Yii;

class Relieve extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getEmployeeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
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

    public static function getCreateUserOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->submit_date)) {
                $this->submit_date = date('Y-m-d');
            }
            if (empty($this->last_working_date)) {
                $this->last_working_date = date('Y-m-d');
            }
            if (empty($this->settlement_date)) {
                $this->settlement_date = date('Y-m-d');
            }
            if (empty($this->create_time)) {
                $this->create_time = date('Y-m-d H:i:s');
            }
            if (empty($this->create_user_id)) {
                $this->create_user_id = Yii::$app->user->id;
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
        return '{{%employee_relieve}}';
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
                    'employee_id',
                    'submit_date',
                    'reason',
                    'last_working_date',
                    'settlement_date',
                    'settlement_amount',
                    'settlement_mode',
                    'reference_no',
                    'type_id',
                    'state_id',
                    'conclusion',
                    'create_time',
                    'create_user_id'
                ],
                'required'
            ],
            [
                [
                    'employee_id',
                    'type_id',
                    'state_id',
                    'create_user_id'
                ],
                'integer'
            ],
            [
                [
                    'submit_date',
                    'last_working_date',
                    'settlement_date',
                    'create_time'
                ],
                'safe'
            ],
            [
                [
                    'reason',
                    'conclusion'
                ],
                'string'
            ],
            [
                [
                    'title',
                    'settlement_amount',
                    'settlement_mode',
                    'reference_no'
                ],
                'string',
                'max' => 128
            ],
            [
                [
                    'clearance_list'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'create_user_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'create_user_id' => 'id'
                ]
            ],
            [
                [
                    'employee_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Profile::className(),
                'targetAttribute' => [
                    'employee_id' => 'id'
                ]
            ],
            [
                [
                    'title',
                    'settlement_amount',
                    'settlement_mode',
                    'reference_no',
                    'clearance_list'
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
            'employee_id' => Yii::t('app', 'Employee'),
            'submit_date' => Yii::t('app', 'Submit Date'),
            'reason' => Yii::t('app', 'Reason'),
            'last_working_date' => Yii::t('app', 'Last Working Date'),
            'settlement_date' => Yii::t('app', 'Settlement Date'),
            'settlement_amount' => Yii::t('app', 'Settlement Amount'),
            'settlement_mode' => Yii::t('app', 'Settlement Mode'),
            'reference_no' => Yii::t('app', 'Reference No'),
            'clearance_list' => Yii::t('app', 'Clearance List'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'conclusion' => Yii::t('app', 'Conclusion'),
            'create_time' => Yii::t('app', 'Create Time'),
            'create_user_id' => Yii::t('app', 'Create User')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreateUser()
    {
        return $this->hasOne(User::className(), [
            'id' => 'create_user_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmployee()
    {
        return $this->hasOne(Profile::className(), [
            'id' => 'employee_id'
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
        $relations['create_user_id'] = [
            'createUser',
            'User',
            'id'
        ];
        $relations['employee_id'] = [
            'employee',
            'Profile',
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
        $json['employee_id'] = $this->employee_id;
        $json['submit_date'] = $this->submit_date;
        $json['reason'] = $this->reason;
        $json['last_working_date'] = $this->last_working_date;
        $json['settlement_date'] = $this->settlement_date;
        $json['settlement_amount'] = $this->settlement_amount;
        $json['settlement_mode'] = $this->settlement_mode;
        $json['reference_no'] = $this->reference_no;
        $json['clearance_list'] = $this->clearance_list;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['conclusion'] = $this->conclusion;
        $json['create_time'] = $this->create_time;
        $json['create_user_id'] = $this->create_user_id;
        if ($with_relations) {
            // createUser
            $list = $this->createUser;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['createUser'] = $relationData;
            } else {
                $json['CreateUser'] = $list;
            }
            // employee
            $list = $this->employee;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['employee'] = $relationData;
            } else {
                $json['Employee'] = $list;
            }
        }
        return $json;
    }

    public function getUrl($action = 'view', $id = null)
    {
        $params = [
            '/employee/' . $this->getControllerID() . '/' . $action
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
            
            $model->title = $faker->text(10);
            $model->employee_id = 1;
            $model->submit_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->reason = $faker->text;
            $model->last_working_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->settlement_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->settlement_amount = $faker->text(10);
            $model->settlement_mode = $faker->text(10);
            $model->reference_no = $faker->text(10);
            $model->clearance_list = $faker->text(10);
            $model->type_id = 0;
            $model->state_id = 0;
            $model->conclusion = $faker->text;
            $model->create_user_id = 1;
            $model->save();
        }
    }
}
