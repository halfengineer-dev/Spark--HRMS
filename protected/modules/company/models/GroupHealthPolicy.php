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
namespace app\modules\company\models;

use app\models\User;
use borales\extensions\phoneInput\PhoneInputValidator;
use Yii;

/**
 * This is the model class for table "tbl_company_group_health_policy".
 *
 * @property integer $id
 * @property string $policy_number
 * @property string $company_name
 * @property string $start_date
 * @property string $end_date
 * @property string $description
 * @property string $product_name
 * @property integer $total_lives
 * @property string $sum_insured
 * @property string $basic_premium
 * @property string $stamp_duty
 * @property string $total_premium
 * @property string $agency_broker_code
 * @property string $agency_broker_name
 * @property string $agent_mobile
 * @property string $agent_email
 * @property integer $company_id
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $created_by_id
 * @property string $created_on
 * @property string $updated_on
 * @property Company $company
 * @property User $createdBy
 */
class GroupHealthPolicy extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->policy_number;
    }

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
    }

    const TYPE_TYPE1 = 0;

    const TYPE_TYPE2 = 1;

    const TYPE_TYPE3 = 2;

    public static function getTypeOptions()
    {
        return [

            self::TYPE_TYPE1 => "TYPE1",
            self::TYPE_TYPE2 => "TYPE2",
            self::TYPE_TYPE3 => "TYPE3"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const STATE_NEW = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    public static function getStateOptions()
    {
        return [

            self::STATE_NEW => "New",
            self::STATE_ACTIVE => "Active",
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
            self::STATE_NEW => "secondary",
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

    public static function getStateWorkflow()
    {
        return [

            self::STATE_NEW => [
                self::STATE_ACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_ACTIVE => [
                self::STATE_NEW,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_NEW,
                self::STATE_ACTIVE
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

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->start_date)) {
                $this->start_date = date('Y-m-d');
            }
            if (empty($this->end_date)) {
                $this->end_date = date('Y-m-d');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
            if (empty($this->created_on)) {
                $this->created_on = \date('Y-m-d H:i:s');
            }
            if (empty($this->updated_on)) {
                $this->updated_on = \date('Y-m-d H:i:s');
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
        return '{{%company_group_health_policy}}';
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
                    'description',
                    'product_name',
                    'total_lives',
                    'sum_insured',
                    'basic_premium',
                    'stamp_duty',
                    'total_premium',
                    'agency_broker_code',
                    'agency_broker_name',
                    'agent_mobile',
                    'agent_email'
                ],
                'default',
                'value' => null
            ],
            [
                [
                    'state_id'
                ],
                'default',
                'value' => 0
            ],
            [
                [
                    'policy_number',
                    'start_date',
                    'end_date',
                    'company_id',
                    'created_by_id',
                    'company_name'
                ],
                'required'
            ],
            [
                [
                    'start_date',
                    'end_date',
                    'created_on',
                    'updated_on'
                ],
                'safe'
            ],
            [
                [
                    'description'
                ],
                'string'
            ],
            [
                [
                    'total_lives',
                    'company_id',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'sum_insured',
                    'basic_premium',
                    'stamp_duty',
                    'total_premium'
                ],
                'number'
            ],
            [
                [
                    'policy_number',
                    'product_name',
                    'agency_broker_code',
                    'agency_broker_name',
                    'agent_email'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'agent_mobile'
                ],
                'string',
                'max' => 32
            ],
            [

                'agent_email',
                'email'
            ],
            [
                [
                    'agent_mobile'
                ],
                PhoneInputValidator::class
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
                    'policy_number',
                    'product_name',
                    'agency_broker_code',
                    'agency_broker_name',
                    'agent_email',
                    'agent_mobile'
                ],
                'trim'
            ],
            [
                'end_date',
                'compare',
                'compareAttribute' => 'start_date',
                'operator' => '>=',
                'message' => "End date can not be less than from Start date.",
                'type' => 'date'
            ],
            [
                [
                    'agent_email'
                ],
                'filter',
                'filter' => function ($data) {
                    return strtolower($data);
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
            'policy_number' => Yii::t('app', 'Policy Number'),
            'company_name' => Yii::t('app', 'Policy Company Name'),
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
            'description' => Yii::t('app', 'Description'),
            'product_name' => Yii::t('app', 'Product Name'),
            'total_lives' => Yii::t('app', 'Total Lives'),
            'sum_insured' => Yii::t('app', 'Sum Insured'),
            'basic_premium' => Yii::t('app', 'Basic Premium'),
            'stamp_duty' => Yii::t('app', 'Stamp Duty'),
            'total_premium' => Yii::t('app', 'Total Premium'),
            'agency_broker_code' => Yii::t('app', 'Agency Broker Code'),
            'agency_broker_name' => Yii::t('app', 'Agency Broker Name'),
            'agent_mobile' => Yii::t('app', 'Agent Mobile'),
            'agent_email' => Yii::t('app', 'Agent Email'),
            'company_id' => Yii::t('app', 'Company'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On'),
            'updated_on' => Yii::t('app', 'Updated On')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompany()
    {
        return $this->hasOne(Company::class, [
            'id' => 'company_id'
        ])->cache();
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
        $relations['company_id'] = [
            'company',
            'Company',
            'id'
        ];
        $relations['created_by_id'] = [
            'createdBy',
            'User',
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
        $json['policy_number'] = $this->policy_number;
        $json['company_name'] = $this->company_name;
        $json['start_date'] = $this->start_date;
        $json['end_date'] = $this->end_date;
        $json['description'] = $this->description;
        $json['product_name'] = $this->product_name;
        $json['total_lives'] = $this->total_lives;
        $json['sum_insured'] = $this->sum_insured;
        $json['basic_premium'] = $this->basic_premium;
        $json['stamp_duty'] = $this->stamp_duty;
        $json['total_premium'] = $this->total_premium;
        $json['agency_broker_code'] = $this->agency_broker_code;
        $json['agency_broker_name'] = $this->agency_broker_name;
        $json['agent_mobile'] = $this->agent_mobile;
        $json['agent_email'] = $this->agent_email;
        $json['company_id'] = $this->company_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        if ($with_relations) {
            // company
            $list = $this->company;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['company'] = $relationData;
            } else {
                $json['company'] = $list;
            }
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
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/company/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->policy_number = $faker->text(10);
            $model->company_name = $faker->text(10);
            $model->start_date = \date('Y-m-d');
            $model->end_date = \date('Y-m-d');
            $model->description = $faker->text;
            $model->product_name = $faker->name;
            $model->total_lives = $faker->text(10);
            $model->sum_insured = $faker->text(10);
            $model->basic_premium = $faker->text(10);
            $model->stamp_duty = $faker->text(10);
            $model->total_premium = $faker->text(10);
            $model->agency_broker_code = $faker->text(10);
            $model->agency_broker_name = $faker->name;
            $model->agent_mobile = $faker->text(10);
            $model->agent_email = $faker->text(10);
            $model->company_id = 1;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states) - 1)];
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

            $model->policy_number = isset($item['policy_number']) ? $item['policy_number'] : $faker->text(10);
            $model->company_name = isset($item['company_name']) ? $item['company_name'] : $faker->text(10);

            $model->start_date = isset($item['start_date']) ? $item['start_date'] : \date('Y-m-d');

            $model->end_date = isset($item['end_date']) ? $item['end_date'] : \date('Y-m-d');

            $model->description = isset($item['description']) ? $item['description'] : $faker->text;

            $model->product_name = isset($item['product_name']) ? $item['product_name'] : $faker->name;

            $model->total_lives = isset($item['total_lives']) ? $item['total_lives'] : $faker->text(10);

            $model->sum_insured = isset($item['sum_insured']) ? $item['sum_insured'] : $faker->text(10);

            $model->basic_premium = isset($item['basic_premium']) ? $item['basic_premium'] : $faker->text(10);

            $model->stamp_duty = isset($item['stamp_duty']) ? $item['stamp_duty'] : $faker->text(10);

            $model->total_premium = isset($item['total_premium']) ? $item['total_premium'] : $faker->text(10);

            $model->agency_broker_code = isset($item['agency_broker_code']) ? $item['agency_broker_code'] : $faker->text(10);

            $model->agency_broker_name = isset($item['agency_broker_name']) ? $item['agency_broker_name'] : $faker->name;

            $model->agent_mobile = isset($item['agent_mobile']) ? $item['agent_mobile'] : $faker->text(10);

            $model->agent_email = isset($item['agent_email']) ? $item['agent_email'] : $faker->text(10);

            $model->company_id = isset($item['company_id']) ? $item['company_id'] : 1;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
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

                case self::STATE_NEW:
                    // TODO
                    break;

                case self::STATE_ACTIVE:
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
