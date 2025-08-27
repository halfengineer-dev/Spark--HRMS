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
use app\models\User;
use yii\helpers\Html;
use app\modules\attendance\models\Record;

/**
 * This is the model class for table "tbl_employee_bond".
 *
 * @property integer $id
 * @property string $amount
 * @property string $valid_till
 * @property string $cheque_no
 * @property string $terms
 * @property string $document_file
 * @property integer $employee_id
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property Profile $employee
 */
class Bond extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->employee;
    }

    public static function getEmployeeOptions()
    {
        return self::listData(Profile::findActive()->all());
    }

    public static function getTypeOptions()
    {
        return self::listData(Template::findActive()->all());
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    const STATE_EXPIRED = 3;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Deleted",
            self::STATE_EXPIRED => "Expired"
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
            self::STATE_INACTIVE => "secondary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger",
            self::STATE_EXPIRED => "warning"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_INACTIVE => "secondary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger",
            self::STATE_EXPIRED => "warning"
        ];
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_INACTIVE => [
                self::STATE_ACTIVE,
                self::STATE_DELETED,
                self::STATE_EXPIRED
            ],
            self::STATE_ACTIVE => [
                self::STATE_INACTIVE,
                self::STATE_DELETED,
                self::STATE_EXPIRED
            ],
            self::STATE_DELETED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE,
                self::STATE_EXPIRED
            ],
            self::STATE_EXPIRED => [
                self::STATE_INACTIVE,
                self::STATE_DELETED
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
        return '{{%employee_bond}}';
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
                    'amount',
                    'valid_till',
                    'employee_id',
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'valid_till',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'terms',
                    'document_file'
                ],
                'string'
            ],
            [
                [
                    'employee_id',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'amount',
                    'cheque_no'
                ],
                'string',
                'max' => 128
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
                'targetClass' => Profile::class,
                'targetAttribute' => [
                    'employee_id' => 'id'
                ]
            ],
            [
                [
                    'amount',
                    'cheque_no'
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
            'amount' => Yii::t('app', 'Amount'),
            'valid_till' => Yii::t('app', 'Valid Till'),
            'cheque_no' => Yii::t('app', 'Cheque No'),
            'terms' => Yii::t('app', 'Terms'),
            'document_file' => Yii::t('app', 'Document'),
            'employee_id' => Yii::t('app', 'Employee'),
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
    public function getEmployee()
    {
        return $this->hasOne(Profile::class, [
            'id' => 'employee_id'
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
        $relations['employee_id'] = [
            'employee',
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
        if (! User::hasAccess(1000, 'HR')) {
            return false;
        }

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['amount'] = $this->amount;
        $json['valid_till'] = $this->valid_till;
        $json['cheque_no'] = $this->cheque_no;
        $json['terms'] = $this->terms;
        $json['document_file'] = $this->document_file;
        $json['employee_id'] = $this->employee_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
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
            $model->amount = $faker->text(10);
            $model->valid_till = \date('Y-m-d H:i:s');
            $model->cheque_no = $faker->text(10);
            $model->terms = $faker->text;
            $model->document_file = $faker->text;
            $model->employee_id = 1;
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

            $model->amount = isset($item['amount']) ? $item['amount'] : $faker->text(10);

            $model->valid_till = isset($item['valid_till']) ? $item['valid_till'] : \date('Y-m-d H:i:s');

            $model->cheque_no = isset($item['cheque_no']) ? $item['cheque_no'] : $faker->text(10);

            $model->terms = isset($item['terms']) ? $item['terms'] : $faker->text;

            $model->document_file = isset($item['document_file']) ? $item['document_file'] : $faker->text;

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;
        if (User::hasAccess(1000, 'HR')) {
            return true;
        }
        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }
        if (\Yii::$app->user->id == $this->employee_id) {
            return true;
        }

        return false;
    }

    public function afterSave($insert, $changedAttributes)
    {
        return parent::afterSave($insert, $changedAttributes);
    }

    /**
     * Updates the terms based on document type selected
     *
     * @return string
     */
    public function updateTerms()
    {
        $template = Template::find()->where([
            'id' => $this->type_id
        ])->one();
        $this->terms = preg_replace_callback('/{(\w+)}/', function ($matches) {
            $name = $matches[1];
            if ($this->hasProperty($name)) {
                return $this->{$name};
            }
            return $name;
        }, $template->content);
        return $this->terms;
    }

    public function getJoiningDate()
    {
        $profile = $this->employee;

        if ($profile != null) {
            return date('j<\s\up>S</\s\up>  F Y', strtotime($profile->joining_date));
        } else {
            return "{JoiningDate}";
        }
    }

    public function getDate()
    {
        return date('j<\s\up>S</\s\up>  F Y');
    }

    public function getdesignation()
    {
        $user = User::findOne([
            'id' => $this->employee_id
        ]);
        if ($user != null) {
            $salary = $user->lastSalary();
            if ($salary != null && $user->profile->designation != null) {
                return Html::encode($user->profile->designation);
            }
        }
        return $user->profile->designation;
    }

    public function getIncrementDate()
    {
        $user = User::findOne([
            'id' => $this->employee_id,
            'state_id' => User::STATE_ACTIVE
        ]);
        if ($user != null) {
            $salary = $user->lastSalary();
            if ($salary != null) {
                return date('j<\s\up>S</\s\up>  F Y', strtotime($salary->effective_from_date));
            }
        }

        return "{IncrementDate}";
    }

    public function getNextIncrementDate()
    {
        $user = User::findOne([
            'id' => $this->employee_id,
            'state_id' => User::STATE_ACTIVE
        ]);
        if ($user != null) {
            $salary = $user->lastSalary();
            if ($salary != null) {
                return date('j<\s\up>S</\s\up>  F Y', strtotime($salary->next_review_date));
            }
        }

        return "{NextIncrementDate}";
    }

    public function getHis()
    {
        if (isset($this->employee)) {
            return $this->employee->gender_type_id == 0 ? 'His' : 'Her';
        }
        return "{his}";
    }

    public function getSmallHis()
    {
        if (isset($this->employee)) {
            return $this->employee->gender_type_id == 0 ? 'his' : 'her';
        }
        return "{his}";
    }

    public function getHim()
    {
        if (isset($this->employee)) {
            return $this->employee->gender_type_id == 0 ? 'him' : 'her';
        }
        return "{his}";
    }

    public function getEmployeeRelation()
    {
        if (isset($this->employee)) {
            return ($this->employee->gender_type_id == 0) ? 'S/O' : 'D/O';
        }
        return "{relation}";
    }

    public function getAnnualAbsent()
    {
        $absent = Record::find()->where([
            'user_id' => $this->employee_id
        ])->andWhere([
            'in',
            'state_id',
            [
                Record::STATE_ABSENT,
                Record::STATE_LEAVE
            ]
        ]);

        return $absent->count();
    }

    public function getStipend()
    {
        if (isset($this->employee)) {
            return ($this->employee->currentPackage) ? $this->employee->currentPackage : 'Not-set';
        }
        return "{stipen}";
    }

    public function getDob()
    {
        if (isset($this->employee)) {
            return date('j<\s\up>S</\s\up>  F Y', strtotime($this->employee->date_of_birth));
        }
        return "{dob}";
    }

    public function getAge()
    {
        if (isset($this->employee)) {
            $dob = $this->employee->date_of_birth;
            $birthday = new \DateTime($dob);
            $interval = $birthday->diff(new \DateTime());
            return $interval->y;
        }
        return "{age}";
    }

    public function getHimSelf()
    {
        if (isset($this->employee)) {
            return $this->employee->gender_type_id == 0 ? 'himself' : 'herself';
        }
        return "{himself}";
    }

    public function getAnnual()
    {
        $fmt = new \NumberFormatter('en_IN', \NumberFormatter::DECIMAL);

        $user = User::findOne([
            'id' => $this->employee_id
        ]);
        if ($user != null) {
            $salary = $user->lastSalary();
            if ($salary != null) {
                return "Rs. " . $fmt->format($salary->ctc * 12);
            }
        }

        return "{annual}";
    }

    public function getPreviousPackage()
    {
        $fmt = new \NumberFormatter('en_IN', \NumberFormatter::DECIMAL);
        $activePackage = $this->employee->currentPackage;
        if (! empty($activePackage)) {
            $salary = Package::find()->where([
                'employee_id' => $this->employee_id
            ])
                ->andWhere([
                'next_review_date' => $activePackage->effective_from_date
            ])
                ->one();
        }
        if (! empty($salary)) {
            return "Rs. " . $fmt->format($salary->ctc * 12);
        }
        return "{previous}";
    }

    public function getaddress()
    {
        $profile = $this->employee;
        if ($profile != null) {
            if (! empty($profile->addresses)) {

                foreach ($profile->addresses as $address) {
                    return Html::encode($address->address2);
                }
            }
        } else {
            return "{Address}";
        }
    }

    public function getCurrentAddress()
    {
        $profile = $this->employee;
        if ($profile != null) {
            if (! empty($profile->addresses)) {

                foreach ($profile->addresses as $address) {
                    return Html::encode($address->address1);
                }
            }
        } else {
            return "{currentAddress}";
        }
    }

    public function getRelievingDate()
    {
        $user_exit = Relieve::find()->where([
            'employee_id' => $this->employee_id
        ])
            ->andWhere([
            'in',
            'state_id',
            [
                Relieve::STATE_ACCEPTED,
                Relieve::STATE_UNDERCLEARANCE
            ]
        ])
            ->one();

        if ($user_exit != null) {
            return date('j<\s\up>S</\s\up>  F Y', strtotime($user_exit->last_working_date));
        } else {
            return date('j<\s\up>S</\s\up>  F Y');
        }
    }

    public function getFatherName()
    {
        $profilefamily = Family::findOne([
            'employee_id' => $this->employee_id,
            'relation' => Family::RELATION_FATHER
        ]);
        if ($profilefamily != null) {
            return Html::encode($profilefamily->full_name);
        } else {
            return "{FatherName}";
        }
    }

    public function getPackage()
    {
        $model = Package::find()->where([
            'employee_id' => $this->employee_id,
            'type_id' => Package::TYPE_OFFERED
        ])
            ->orderBy('id DESC')
            ->one();

        if ($model != null) {
            return ($model->ctc * 12);
        }
        return "{Package}";
    }

    public function getSalary()
    {
        $user = User::findOne([
            'id' => $this->employee_id
        ]);
        if ($user != null) {
            $salary = $user->lastSalary();
            if ($salary != null) {
                return $salary->ctc;
            }
        }
        return "{Salary}";
    }

    public function getNoticePeriod()
    {
        $user = $this->employee;
        if (! empty($user) && $user->notice_period_days != null) {
            return $user->notice_period_days;
        }
        return "{NoticePeriod}";
    }

    public function getfull_name()
    {
        $user = $this->employee;
        return Html::encode($user->full_name);
    }
}
