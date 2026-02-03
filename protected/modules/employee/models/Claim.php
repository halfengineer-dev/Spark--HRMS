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

use app\models\User;
use Yii;

/**
 * This is the model class for table "tbl_employee_claim".
 *
 * @property integer $id
 * @property string $title
 * @property string $description
 * @property integer $benefit_id
 * @property string $date
 * @property string $for_date
 * @property integer $user_id
 * @property integer $amount
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property Benefit $benefit
 * @property User $createdBy
 */
class Claim extends \app\components\TActiveRecord
{

    const STATE_DRAFT = 0;

    const STATE_SUBMITTED = 1;

    const STATE_APPROVED = 2;

    const STATE_CANCELLED = 3;

    const STATE_REJECTED = 4;

    const STATE_PAID = 5;

    public function __toString()
    {
        return (string) $this->title . ' [ Amount :' . $this->amount . ' ]';
    }

    public static function getBenefitOptions()
    {
        return self::listData(Benefit::findActive()->all(), 'id', 'title');
    }

    public static function getUserOptions()
    {
        return self::listData(User::findActive()->all(), 'id', 'full_name');
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, [
            'id' => 'user_id'
        ])->cache();
    }

    public static function getStateOptions()
    {
        return [
            self::STATE_DRAFT => "Draft",
            self::STATE_SUBMITTED => "Submitted",
            self::STATE_APPROVED => "Approved",
            self::STATE_CANCELLED => "Cancelled",
            self::STATE_REJECTED => "Rejected",
            self::STATE_PAID => "Paid"
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public function isEditAllowed()
    {
        if (in_array($this->state_id, [
            self::STATE_APPROVED,
            self::STATE_PAID,
            self::STATE_CANCELLED
        ]) && ! User::isAdmin()) {
            return false;
        }

        return $this->isAllowed();
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;

        if (User::hasDepartment("HR") || User::hasDepartment("Finance")) {
            return true;
        }

        if (User::hasRankGreaterThan('10000')) {
            return true;
        }

        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }

        if ($this->hasAttribute('user_id') && $this->user_id == Yii::$app->user->id) {
            return true;
        }

        return false;
    }

    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_DRAFT => "secondary",
            self::STATE_SUBMITTED => "info",
            self::STATE_APPROVED => "success",
            self::STATE_CANCELLED => "danger",
            self::STATE_REJECTED => "info",
            self::STATE_PAID => "success"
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
            self::STATE_DRAFT => [
                self::STATE_SUBMITTED
            ],
            self::STATE_SUBMITTED => [
                self::STATE_APPROVED,
                self::STATE_REJECTED,
                self::STATE_CANCELLED
            ],
            self::STATE_APPROVED => [
                self::STATE_REJECTED,
                self::STATE_CANCELLED,
                self::STATE_PAID
            ],
            self::STATE_REJECTED => [
                self::STATE_APPROVED,
                self::STATE_CANCELLED
            ],
            self::STATE_CANCELLED => [
                self::STATE_APPROVED,
                self::STATE_REJECTED
            ],
            self::STATE_PAID => [
                self::STATE_REJECTED,
                self::STATE_CANCELLED
            ]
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
        return '{{%employee_claim}}';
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
                    'date',
                    'amount',
                    'created_on',
                    'benefit_id',
                    'user_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'description'
                ],
                'string'
            ],
            [
                [
                    'benefit_id',
                    'user_id',
                    'amount',
                    'state_id',
                    'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on',
                    'date',
                    'for_date'
                ],
                'safe'
            ],

            [
                [
                    'date',
                    'for_date'
                ],
                'date'
            ],

            [
                [
                    'date',
                    'for_date'
                ],
                function ($attribute, $params, $validator) {
                    if ($this->isNewRecord) {

                        if ($this->$attribute > date('Y-m-d') || $this->$attribute < date('Y-m-d', strtotime('-89 days'))) {
                            $this->addError($attribute, 'please add cuurent date or less than 3 months date');
                        }
                    }
                }
            ],

            [
                [
                    'title'
                ],
                'string',
                'max' => 256
            ],
            [
                [
                    'benefit_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Benefit::class,
                'targetAttribute' => [
                    'benefit_id' => 'id'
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
                    'title'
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
            'title' => Yii::t('app', 'Title'),
            'description' => Yii::t('app', 'Description'),
            'benefit_id' => Yii::t('app', 'Benefit'),
            'date' => Yii::t('app', 'Date'),
            'for_date' => Yii::t('app', 'For Date'),
            'user_id' => Yii::t('app', 'User'),
            'amount' => Yii::t('app', 'Amount'),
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
    public function getBenefit()
    {
        return $this->hasOne(Benefit::class, [
            'id' => 'benefit_id'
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

    public function getUserDetail()
    {
        return $this->hasOne(User::class, [
            'id' => 'user_id'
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
    }

    public static function getHasOneRelations()
    {
        $relations = [];
        $relations['benefit_id'] = [
            'benefit',
            'Benefit',
            'id'
        ];
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['user_id'] = [
            'userDetail',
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
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_APPROVED:
                    if (! User::isAdmin()) {
                        return false;
                    }
                    break;
                case self::STATE_DRAFT:
                case self::STATE_REJECTED:
                case self::STATE_CANCELLED:
                    break;
            }
        }

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['description'] = $this->description;
        $json['benefit_id'] = $this->benefit_id;
        $json['date'] = $this->date;
        $json['for_date'] = $this->for_date;
        $json['user_id'] = $this->user_id;
        $json['amount'] = $this->amount;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // benefit
            $list = $this->benefit;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['benefit'] = $relationData;
            } else {
                $json['benefit'] = $list;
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
                $json['createdBy'] = $list;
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

            $model->title = $faker->text(10);
            $model->description = $faker->text;
            $model->benefit_id = 1;
            $model->date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->for_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->user_id = 1;
            $model->amount = $faker->text(10);
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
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

            $model->description = isset($item['description']) ? $item['description'] : $faker->text;

            $model->benefit_id = isset($item['benefit_id']) ? $item['benefit_id'] : 1;

            $model->date = isset($item['date']) ? $item['date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->for_date = isset($item['for_date']) ? $item['for_date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->user_id = isset($item['user_id']) ? $item['user_id'] : 1;

            $model->amount = isset($item['amount']) ? $item['amount'] : $faker->text(10);
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->save();
        }
    }

    public function getSimilar()
    {
        $query = self::find()->where([
            'benefit_id' => $this->benefit_id
        ])->andWhere([
            'not in',
            'id',
            [
                $this->id
            ]
        ]);
        return $query;
    }
}
