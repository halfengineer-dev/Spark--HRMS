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
namespace app\modules\employee\models;

use Yii;
use app\models\Feed;
use app\models\User;
use yii\helpers\ArrayHelper;
use app\modules\company\models\Company;

/**
 * This is the model class for table "tbl_employee_vehicle".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $title
 * @property string $vehicle_no
 * @property string $description
 * @property integer $company_id
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $parking_slot_id
 * @property integer $created_by_id
 * @property string $created_on === Related data ===
 * @property User $createdBy
 * @property Profile $user
 */
class Vehicle extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getUserOptions()
    {
        return self::listData(User::findActive()->all());
    }

    public static function getTypeOptions()
    {
        return [
            self::TYPE_TWO_WHEELER => "Two Wheeler",
            self::TYPE_FOUR_WHEELER => "Four Wheeler"
        ];
    }

    const LOCK = 0;

    const UNLOCK = 1;

    public static function getLockOptions()
    {
        return [
            self::LOCK => "lock",
            self::UNLOCK => "unlock"
        ];
    }

    public function getLock()
    {
        $list = self::getLockOptions();
        return isset($list[$this->is_lock]) ? $list[$this->is_lock] : 'Not Defined';
    }

    const PARKING_FRONT = 0;

    const PARKING_BACK = 1;

    public static function getParkingSlotOptions()
    {
        return [
            self::PARKING_FRONT => "Front",
            self::PARKING_BACK => "Back"
        ];
    }

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
    }

    public function getCompany()
    {
        $list = self::getCompanyOptions();
        return isset($list[$this->company_id]) ? $list[$this->company_id] : 'Not Defined';
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public function getParkingSlotType()
    {
        $list = self::getParkingSlotOptions();
        return isset($list[$this->parking_slot_id]) ? $list[$this->parking_slot_id] : 'Not Defined';
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    const TYPE_TWO_WHEELER = 0;

    const TYPE_FOUR_WHEELER = 1;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Deleted"
        ];
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_INACTIVE => [
                self::STATE_ACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_ACTIVE => [
                self::STATE_INACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE
            ]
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

    public function getCompanies()
    {
        return $this->hasOne(Company::class, [
            'id' => 'company_id'
        ]);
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

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->user_id)) {
                $this->user_id = self::getCurrentUser();
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
            if (empty($this->created_on)) {
                $this->created_on = \date('Y-m-d H:i:s');
            }
        } else {}
        $this->company_id = Yii::$app->user->identity->profile->company_id;
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%employee_vehicle}}';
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
                    'user_id',
                    'title',
                    'type_id',
                    'parking_slot_id',
                    'created_by_id',
                    'state_id',
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'user_id',
                    'type_id',
                    'company_id',
                    'state_id',
                    'created_by_id',
                    'is_lock'
                ],
                'integer'
            ],
            [
                [
                    'description'
                ],
                'string'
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
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'title',
                    'vehicle_no'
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
                    'user_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => [
                    'user_id' => 'id'
                ]
            ],
            [
                [
                    'title',
                    'vehicle_no'
                ],
                'trim'
            ],
            [
                [
                    'vehicle_no'
                ],
                'unique',
                'targetClass' => Vehicle::class,
                'targetAttribute' => 'vehicle_no',
                'when' => function ($model) {
                    return $model->isNewRecord;
                }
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
            'user_id' => Yii::t('app', 'User'),
            'title' => Yii::t('app', 'Vehicle Model'),
            'is_lock' => Yii::t('app', 'Lock'),
            'vehicle_no' => Yii::t('app', 'Vehicle No'),
            'description' => Yii::t('app', 'Description'),
            'company_id' => Yii::t('app', 'Company'),
            'type_id' => Yii::t('app', 'Type'),
            'parking_slot_id' => Yii::t('app', 'Parking Slot'),
            'state_id' => Yii::t('app', 'State'),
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
        return $this->hasOne(User::class, [
            'id' => 'created_by_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(Profile::class, [
            'id' => 'user_id'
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
        $relations['company_id'] = [
            'company',
            'Company',
            'id'
        ];
        $relations['user_id'] = [
            'user',
            'Profile',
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
        $json['user_id'] = $this->user_id;
        $json['title'] = $this->title;
        $json['vehicle_no'] = $this->vehicle_no;
        $json['description'] = $this->description;
        $json['company_id'] = $this->company_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['is_lock'] = $this->is_lock;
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
            // user
            $list = $this->user;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['user'] = $relationData;
            } else {
                $json['user'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/employee/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->user_id = 1;
            $model->title = $faker->text(10);
            $model->vehicle_no = $faker->text(10);
            $model->description = $faker->text;
            $model->company_id = 1;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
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

            $model->user_id = isset($item['user_id']) ? $item['user_id'] : 1;

            $model->title = isset($item['title']) ? $item['title'] : $faker->text(10);

            $model->vehicle_no = isset($item['vehicle_no']) ? $item['vehicle_no'] : $faker->text(10);

            $model->description = isset($item['description']) ? $item['description'] : $faker->text;

            $model->company_id = isset($item['company_id']) ? $item['company_id'] : 1;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
            $model->is_lock = isset($item['is_lock']) ? $item['is_lock'] : 0;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;

        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }
        if (User::hasRankGreaterThan('100')) {
            return true;
        }

        return parent::isAllowed();
    }

    public function afterSave($insert, $changedAttributes)
    {
        return parent::afterSave($insert, $changedAttributes);
    }

    /**
     * returns attributes to be exported
     *
     * @return string[]|string[][]|NULL[][]
     */
    public static function getExportColumns()
    {
        return [
            [
                'class' => 'yii\grid\SerialColumn',
                'header' => '<a>S.No.<a/>'
            ],
            'vehicle_no',
            [
                'attribute' => 'type_id',
                'label' => 'Vehicle Type',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getType();
                }
            ],
            [
                'attribute' => 'candidate_id',
                'label' => 'Employee',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user->full_name;
                }
            ],
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->companies->title;
                }
            ],
            [
                'attribute' => 'parking_slot_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getParkingSlotType();
                }
            ]
        ];
    }

    public function softDelete()
    {
        $this->state_id = self::STATE_DELETED;

        $this->save();
    }
}
