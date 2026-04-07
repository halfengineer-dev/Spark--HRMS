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
namespace app\modules\finance\models;

use app\models\User;
use Yii;
use app\modules\calling\models\Log;

/**
 * This is the model class for table "tbl_finance_vendor".
 *
 * @property integer $id
 * @property string $title
 * @property string $full_name
 * @property string $contact_no
 * @property string $email
 * @property string $description
 * @property string $gst_number
 * @property string $bank_account
 * @property string $bank_ifsc
 * @property string $bank_name
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property VendorType $type
 */
class Vendor extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->id . ':' . $this->title;
    }

    public static function getTypeOptions()
    {
        return self::listData(VendorType::findActive()->all());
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
        return '{{%finance_vendor}}';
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
                    'full_name',
                    'contact_no',
                    'type_id',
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
                    'type_id',
                    'state_id',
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
                    'title',
                    'full_name',
                    'gst_number',
                    'email'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'contact_no'
                ],
                'string',
                'max' => 20
            ],
            [
                [
                    'bank_account',
                    'bank_name'
                ],
                'string',
                'max' => 32
            ],
            [
                [
                    'bank_ifsc'
                ],
                'string',
                'max' => 16
            ],
            [
                [
                    'gst_number'
                ],
                'app\components\validators\TGStinValidator'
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
                    'type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => VendorType::class,
                'targetAttribute' => [
                    'type_id' => 'id'
                ]
            ],
            [
                [
                    'title',
                    'full_name',
                    'email',
                    'contact_no',
                    'bank_account',
                    'bank_name',
                    'bank_ifsc',
                    'gst_number'
                ],
                'trim'
            ],
            [
                [
                    'full_name'
                ],
                'app\components\validators\TNameValidator'
            ],
            [
                [
                    'full_name'
                ],
                'filter',
                'filter' => 'ucwords'
            ],
            [
                [
                    'email'
                ],
                'email'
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
            'full_name' => Yii::t('app', 'Full Name'),
            'contact_no' => Yii::t('app', 'Contact No'),
            'email' => Yii::t('app', 'Email'),
            'gst_number' => Yii::t('app', 'GST Number'),
            'description' => Yii::t('app', 'Description'),
            'bank_account' => Yii::t('app', 'Bank Account'),
            'bank_ifsc' => Yii::t('app', 'Bank IFSC'),
            'bank_name' => Yii::t('app', 'Bank Name'),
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
        return $this->hasOne(User::class, [
            'id' => 'created_by_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(VendorType::class, [
            'id' => 'type_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactions()
    {
        return $this->hasMany(Transaction::class, [
            'account' => 'bank_account'
        ]);
    }

    public function getExpenses()
    {
        return $this->hasMany(Expense::class, [
            'vendor_id' => 'id'
        ]);
    }

    public function getCallHistory()
    {
        return Log::find()->where([
            'to_mobile' => $this->contact_no
        ])->cache(10);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
        $relations['Transactions'] = [
            'transactions',
            'Transaction',
            'model_id'
        ];
        $relations['feeds'] = [
            'feeds',
            'Feed',
            'model_id'
        ];
        $relations['id'] = [
            'expense',
            'Expense',
            'vendor_id'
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
        $relations['type_id'] = [
            'type',
            'VendorType',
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
        $json['full_name'] = $this->full_name;
        $json['contact_no'] = $this->contact_no;
        $json['email'] = $this->email;
        $json['gst_number'] = $this->gst_number;
        $json['description'] = $this->description;
        $json['bank_account'] = $this->bank_account;
        $json['bank_ifsc'] = $this->bank_ifsc;
        $json['bank_name'] = $this->bank_name;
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
                $json['createdBy'] = $list;
            }
            // type
            $list = $this->type;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['type'] = $relationData;
            } else {
                $json['type'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/finance/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->title = $faker->text(10);
            $model->full_name = $faker->name;
            $model->contact_no = $faker->text(10);
            $model->email = $faker->email;
            $model->description = $faker->text;
            $model->bank_account = $faker->text(10);
            $model->bank_ifsc = $faker->text(10);
            $model->bank_name = $faker->name;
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

            $model->title = isset($item['title']) ? $item['title'] : $faker->text(10);

            $model->full_name = isset($item['full_name']) ? $item['full_name'] : $faker->name;

            $model->contact_no = isset($item['contact_no']) ? $item['contact_no'] : $faker->text(10);

            $model->email = isset($item['email']) ? $item['email'] : $faker->email;

            $model->description = isset($item['description']) ? $item['description'] : $faker->text;

            $model->bank_account = isset($item['bank_account']) ? $item['bank_account'] : $faker->text(10);

            $model->bank_ifsc = isset($item['bank_ifsc']) ? $item['bank_ifsc'] : $faker->text(10);

            $model->bank_name = isset($item['bank_name']) ? $item['bank_name'] : $faker->name;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;

        if (User::hasDepartment("HR") || User::hasRankGreaterThan(9000)) {
            return true;
        }

        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }

        return false;
    }

    public static function getEmails($states, $types)
    {
        $query = self::find()->cache();

        if (! empty($states)) {
            $query->where([
                'in',
                'state_id',
                $states
            ]);
        }
        if (! empty($types)) {
            $query->andWhere([
                'in',
                'type_id',
                $types
            ]);
        }
    }
}
