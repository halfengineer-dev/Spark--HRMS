<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_rbac_rule".
 *
 * @property integer $id
 * @property string $name
 * @property integer $group_id
 * @property integer $role_id
 * @property integer $user_id
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property integer $created_by_id
 */
namespace app\modules\rbac\models;

use Yii;
use yii\helpers\ArrayHelper;

class Rule extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->name . ':' . $this->getGroup() . '-' . $this->getRole() . '-' . $this->getUser();
    }

    public static function getGroupOptions()
    {
        $groupModel = Yii::$app->authManager->groupModel;
        $group = ArrayHelper::Map($groupModel::findActive()->all(), 'id', 'title');
        return ArrayHelper::merge([
            '*'
        ], $group);
    }

    public function getGroup()
    {
        if ($this->group_id == 0) {
            return '*';
        }
        $groupModel = Yii::$app->authManager->groupModel;
        return $groupModel::findOne($this->group_id);
    }

    public static function getRoleOptions()
    {
        $roleModel = Yii::$app->authManager->roleModel;
        $roles = ArrayHelper::Map($roleModel::findActive()->all(), 'id', 'title');
        return ArrayHelper::merge([
            '*'
        ], $roles);
    }

    public function getRole()
    {
        if ($this->role_id == 0) {
            return '*';
        }
        $roleModel = Yii::$app->authManager->roleModel;
        return $roleModel::findOne($this->role_id);
    }

    public static function getUserOptions()
    {
        $userModel = Yii::$app->authManager->userModel;
        $users = ArrayHelper::Map($userModel::findActive()->all(), 'id', 'full_name');
        return ArrayHelper::merge([
            '*'
        ], $users);
    }

    public function getUser()
    {
        if ($this->user_id == 0) {
            return '*';
        }
        $userModel = Yii::$app->authManager->userModel;
        return $userModel::findOne($this->user_id);
    }
    public static function getUserModel($user_id)
    {
        $userModel = Yii::$app->authManager->userModel;
        return $userModel::findOne($user_id);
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

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->user_id)) {
                $this->user_id = self::getCurrentUser();
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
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
        return '{{%rbac_rule}}';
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
                    'name',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'group_id',
                    'role_id',
                    'user_id',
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
                    'name'
                ],
                'string',
                'max' => 64
            ],
            [
                [
                    'name'
                ],
                'trim'
            ],
/*             [
                [
                    'name'
                ],
                'app\components\TNameValidator'
            ], */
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
            'name' => Yii::t('app', 'Name'),
            'group_id' => Yii::t('app', 'Group'),
            'role_id' => Yii::t('app', 'Role'),
            'user_id' => Yii::t('app', 'User'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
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
        $json['name'] = $this->name;
        $json['group_id'] = $this->group_id;
        $json['role_id'] = $this->role_id;
        $json['user_id'] = $this->user_id;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {}
        return $json;
    }

    public function getControllerID()
    {
        return '/rbac/' . parent::getControllerID();
    }
    public function execute($user,  $params)
    {
        return true;
    }
    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            
            $model->name = $faker->text(10);
            $model->group_id = 1;
            $model->role_id = 1;
            $model->user_id = 1;
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
            $model->save();
        }
    }

    public static function addData($data)
    {
        if (self::find()->count() != 0)
            return;
        foreach ($data as $item) {
            $model = new self();
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : $faker->text(10);
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : 1;
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : 1;
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : 1;
            $model->state_id = self::STATE_ACTIVE;
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : 0;
            $model->save();
        }
    }
}
