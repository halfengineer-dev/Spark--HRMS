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
use app\modules\attendance\models\Record;
use Yii;
use yii\helpers\Html;
use app\modules\company\models\Company;

/**
 * This is the model class for table "tbl_employee_document".
 *
 * @property integer $id
 * @property string $title
 * @property string $content
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property integer $employee_id === Related data ===
 * @property integer $company_id
 * @property User $createdBy
 * @property Profile $employee
 */
class Document extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getTypeOptions()
    {
        return self::listData(Template::findActive()->orderBy('title ASC')->all());
    }

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->orderBy('title ASC')->all());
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

    public static function getEmployeeOptions()
    {
        return self::listData(Profile::find()->all());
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
        return '{{%employee_document}}';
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
                    'content',
                    'type_id',
                    'state_id',
                    'created_by_id',
                    'employee_id',
                    'company_id'
                ],
                'required'
            ],
            [
                [
                    'content'
                ],
                'string'
            ],
            [
                [
                    'type_id',
                    'state_id',
                    'created_by_id',
                    'employee_id',
                    'company_id'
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
                'targetClass' => User::class,
                'targetAttribute' => [
                    'created_by_id' => 'id'
                ]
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
            'content' => Yii::t('app', 'Content'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'employee_id' => Yii::t('app', 'Employee'),
            'company_id' => Yii::t('app', 'Company')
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

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTemplate()
    {
        return $this->hasOne(Template::class, [
            'id' => 'type_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(Template::class, [
            'id' => 'type_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompany()
    {
        return $this->hasOne(Company::class, [
            'id' => 'company_id'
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
        $relations['type_id'] = [
            'template',
            'Template',
            'id'
        ];
        $relations['company_id'] = [
            'company',
            'Company',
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
        $json['title'] = $this->title;
        $json['content'] = $this->content;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        $json['employee_id'] = $this->employee_id;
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
            // employee
            $list = $this->employee;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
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

    public static function getKeys()
    {
        return [
            'full_name' => 'User Full Name',
            'JoiningDate' => 'User Joining Date',
            'Date' => 'Today\'s date',
            'employeeRelation' => 'D/o Or S/o',
            'dob' => 'Date of Birth',
            'currentAddress' => 'Current Address',
            'annualAbsent' => 'Annual Absent',
            'stipend' => 'Stipend',
            'age' => 'Age',
            'designation' => 'User Designation',
            'IncrementDate' => 'User Increment Date',
            'NextIncrementDate' => 'User Next Increment Date',
            'previousPackage' => 'User Previous CTC Per Annum',
            'annual' => 'User CTC Per Annum',
            'Address' => 'User Address',
            'Package' => 'User Annual Salary Package',
            'RelievingDate' => 'User Leaving/ Relieving Date',
            'Salary' => 'User Salary',
            'FatherName' => 'User Father Name',
            'NoticePeriod' => 'User Notice Period',
            'his' => 'His/Her',
            'him' => 'him/her',
            'department' => 'User Department',
            'smallHis' => 'his/her',
            'himself' => 'herself/himself',
            'ReferenceNumber' => 'Reference Code',
            'AdhaarCard' => 'Adhaar Card Number',
            'cheque_no' => 'Cheque No.',
            'company' => 'Company Name'
        ];
    }

    public function getReferenceNumber()
    {
        return "Ref:HR/" . date('Y') . "/" . $this->id;
    }

    public function getAdhaarCard()
    {
        return $this->employee->identity->adhaar_number;
    }

    public function getfull_name()
    {
        $user = $this->employee;
        return Html::encode($user->full_name);
    }

    public function getDepartment()
    {
        return $this->employee->user->department;
    }

    public function getPassport()
    {
        return $this->employee->identity->passport_no;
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

    public function getAddress()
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

    public function getCompanyName()
    {
        return $this->employee->company->legal_name;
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
        $userExitQuery = Relieve::find()->where([
            'employee_id' => $this->employee_id
        ])->andWhere([
            'not in',
            'state_id',
            [
                Relieve::STATE_CANCELLED,
                Relieve::STATE_REJECTED
            ]
        ]);
        $userExitQuery->orderBy('id DESC');
        $user_exit = $userExitQuery->one();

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

    public function updateContent($template = null)
    {
        if ($template == null) {
            $template = Template::find()->where([
                'id' => $this->type_id
            ])->one();

            if (empty($template)) {
                return false;
            }
        }

        $this->content = preg_replace_callback('/{(\w+)}/', function ($matches) {
            $name = $matches[1];
            if ($this->hasProperty($name)) {
                return $this->{$name};
            } elseif (strstr($name, 'ComapnyName')) {
                return $this->getCompanyName();
            }
            return $name;
        }, $template->content);

        return $this->content;
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        $employee = array_keys(self::getEmployeeOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->content = $faker->text;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->employee_id = $employee[rand(0, count($employee) - 1)];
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

            $model->content = isset($item['content']) ? $item['content'] : $faker->text;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->employee_id = isset($item['employee_id']) ? $item['employee_id'] : 1;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::hasAccess(1000, 'HR')) {
            return true;
        }
        if (\Yii::$app->user->id == $this->employee_id) {
            return true;
        }
        return false;
    }
}
