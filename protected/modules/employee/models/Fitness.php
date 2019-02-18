<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_employee_fitness".
 *
 * @property integer $id
 * @property integer $blood_group
 * @property string $allergic_to
 * @property string $bp
 * @property string $sugar
 * @property string $eyesight_left
 * @property string $eyesight_right
 * @property string $disability
 * @property string $major_illness
 * @property integer $type_id
 * @property integer $state_id
 * @property string $create_time
 * @property integer $employee_id
 * @property integer $create_user_id === Related data ===
 * @property User $createUser
 * @property Profile $employee
 */
namespace app\modules\employee\models;

use app\models\Feed;
use app\models\User;
use Yii;

class Fitness extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->blood_group;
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
        return '{{%employee_fitness}}';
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
                    'blood_group',
                    'type_id',
                    'state_id',
                    'employee_id',
                    'create_user_id'
                ],
                'integer'
            ],
            [
                [
                    'create_time',
                    'employee_id',
                    'create_user_id'
                ],
                'required'
            ],
            [
                [
                    'create_time'
                ],
                'safe'
            ],
            [
                [
                    'allergic_to',
                    'bp',
                    'sugar',
                    'eyesight_left',
                    'eyesight_right',
                    'disability',
                    'major_illness'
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
                    'allergic_to',
                    'bp',
                    'sugar',
                    'eyesight_left',
                    'eyesight_right',
                    'disability',
                    'major_illness'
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
            'blood_group' => Yii::t('app', 'Blood Group'),
            'allergic_to' => Yii::t('app', 'Allergic To'),
            'bp' => Yii::t('app', 'Bp'),
            'sugar' => Yii::t('app', 'Sugar'),
            'eyesight_left' => Yii::t('app', 'Eyesight Left'),
            'eyesight_right' => Yii::t('app', 'Eyesight Right'),
            'disability' => Yii::t('app', 'Disability'),
            'major_illness' => Yii::t('app', 'Major Illness'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'create_time' => Yii::t('app', 'Create Time'),
            'employee_id' => Yii::t('app', 'Employee'),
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
        $json['blood_group'] = $this->blood_group;
        $json['allergic_to'] = $this->allergic_to;
        $json['bp'] = $this->bp;
        $json['sugar'] = $this->sugar;
        $json['eyesight_left'] = $this->eyesight_left;
        $json['eyesight_right'] = $this->eyesight_right;
        $json['disability'] = $this->disability;
        $json['major_illness'] = $this->major_illness;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['create_time'] = $this->create_time;
        $json['employee_id'] = $this->employee_id;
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
            
            $model->blood_group = $faker->text(10);
            $model->allergic_to = $faker->text(10);
            $model->bp = $faker->text(10);
            $model->sugar = $faker->text(10);
            $model->eyesight_left = $faker->text(10);
            $model->eyesight_right = $faker->text(10);
            $model->disability = $faker->text(10);
            $model->major_illness = $faker->text(10);
            $model->type_id = 0;
            $model->state_id = 0;
            $model->employee_id = 1;
            $model->create_user_id = 1;
            $model->save();
        }
    }
}
