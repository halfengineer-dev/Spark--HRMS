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
use app\modules\employee\models\Profile as EmployeeProfile;
use Yii;

/**
 * This is the model class for table "tbl_travel_participant".
 *
 * @property integer $id
 * @property string $name
 * @property string $purpose
 * @property integer $request_id
 * @property integer $route_id
 * @property integer $employee_id
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property EmployeeProfile $employee
 * @property Request $request
 * @property Route $route
 */
class Participant extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->name;
    }

    public static function getRequestOptions()
    {
        return self::listData(Request::findActive()->all());
    }

    public static function getRouteOptions()
    {
        return self::listData(Route::findActive()->all());
    }

    public static function getEmployeeOptions()
    {
        return self::listData(EmployeeProfile::findActive()->all());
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
            self::STATE_APPROVED => "success",
            self::STATE_CANCELLED => "primary",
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

    const TYPE_PRIMARYTRAVELLER = 0;

    const TYPE_COTRAVELLER = 1;

    const TYPE_REPORTINGMANAGER = 2;

    const TYPE_GUEST = 3;

    const TYPE_STAFF = 4;

    public static function getTypeOptions()
    {
        return [

            self::TYPE_PRIMARYTRAVELLER => "Primary Traveller",
            self::TYPE_COTRAVELLER => "Co Traveller",
            self::TYPE_REPORTINGMANAGER => "Reporting Manager",
            self::TYPE_GUEST => "Guest",
            self::TYPE_STAFF => "Staff"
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
        return '{{%travel_participant}}';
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
                    'purpose',
                    'route_id',
                    'employee_id'
                ],
                'default',
                'value' => null
            ],
            [
                [
                    'name',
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
                    'purpose'
                ],
                'string'
            ],
            [
                [
                    'request_id',
                    'route_id',
                    'employee_id',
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
                    'employee_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => EmployeeProfile::class,
                'targetAttribute' => [
                    'employee_id' => 'id'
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
                    'name'
                ],
                'trim'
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
            'name' => Yii::t('app', 'Name'),
            'purpose' => Yii::t('app', 'Purpose'),
            'request_id' => Yii::t('app', 'Request'),
            'route_id' => Yii::t('app', 'Route'),
            'employee_id' => Yii::t('app', 'Employee'),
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
    public function getEmployee()
    {
        return $this->hasOne(EmployeeProfile::class, [
            'id' => 'employee_id'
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
        $relations['employee_id'] = [
            'employee',
            'EmployeeProfile',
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
        $json['name'] = $this->name;
        $json['purpose'] = $this->purpose;
        $json['request_id'] = $this->request_id;
        $json['route_id'] = $this->route_id;
        $json['employee_id'] = $this->employee_id;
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
            // employee
            $list = $this->employee;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['employee'] = $relationData;
            } else {
                $json['employee'] = $list;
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
            $model->name = $faker->text(10);
            $model->purpose = $faker->text;
            $model->request_id = 1;
            $model->route_id = 1;
            $model->employee_id = 1;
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

            $model->name = isset($item['name']) ? $item['name'] : $faker->text(10);

            $model->purpose = isset($item['purpose']) ? $item['purpose'] : $faker->text;

            $model->request_id = isset($item['request_id']) ? $item['request_id'] : 1;

            $model->route_id = isset($item['route_id']) ? $item['route_id'] : 1;

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;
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
