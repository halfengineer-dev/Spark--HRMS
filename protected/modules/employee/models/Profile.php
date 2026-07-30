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

use app\components\TPdfWriter;
use app\components\helpers\TFileHelper;
use app\models\Department;
use app\models\EmailQueue;
use app\models\File;
use app\models\User;
use app\modules\attendance\models\AccessCard;
use app\modules\calling\models\Log;
use app\modules\company\models\Company;
use app\modules\employee\models\WfhRequest as HrisWfhRequest;
use app\modules\review\models\Feedback;
use app\modules\review\models\Goal;
use app\modules\travel\models\Request;
use app\modules\vaccination\models\Record as VaccinationRecord;
use app\modules\ytd\models\Investment;
use Yii;
use yii\helpers\Html;
use yii\helpers\Url;

/**
 * This is the model class for table "tbl_employee_profile".
 *
 * @property integer $id
 * @property string $full_name
 * @property integer $designation_id
 * @property string $job_description
 * @property string $joining_date
 * @property string $emp_code
 * @property string $profile_image
 * @property string $contact_no
 * @property string $private_email
 * @property string $date_of_birth
 * @property integer $gender_type_id
 * @property integer $matrial_type_id
 * @property integer $notice_period_days
 * @property string $exit_date
 * @property string $alternate_contact
 * @property integer $time_tracking_required
 * @property integer $working_in_night_shift
 * @property string $working_hours
 * @property integer $resume_id
 * @property string $probation_till
 * @property string $probation_completed
 * @property integer $type_id
 * @property integer $state_id
 * @property string $created_on
 * @property integer $company_id
 * @property integer $created_by_id
 * @property Address[] $addresses
 * @property Attributes[] $attributes0
 * @property AwardNominee[] $awardNominees
 * @property AwardNominee[] $awardNominees0
 * @property Award[] $awards
 * @property Bank[] $banks
 * @property Bond[] $bonds
 * @property Company $company
 * @property User $createdBy
 * @property Designation $designation
 * @property Document[] $documents
 * @property Education[] $educations
 * @property Family[] $families
 * @property Fitness[] $fitnesses
 * @property HealthCard[] $healthCards
 * @property Identity[] $identities
 * @property Package[] $packages
 * @property Reference[] $references
 * @property Relieve[] $relieves
 * @property Skill[] $skills
 * @property Warning[] $warnings
 * @property WorkHistory[] $workHistories
 */
class Profile extends \app\components\TActiveRecord
{

    public $email;

    private $_roaster = null;

    public function __toString()
    {
        return (string) $this->user;
    }

    public static function getDesignationOptions()
    {
        return self::listData(Designation::findActive()->all());
    }

    public static function getGenderTypeOptions()
    {
        return [
            "Male",
            "Female",
            "Others"
        ];
    }

    public static function getWorkingTypeOptions()
    {
        return [
            "Day Shift [09:00am-06:30pm]",
            "Early Morning Shift [08:00am-05:30pm]",
            "Late Evening Shift [04:00pm-01:30am]",
            "Night Shift [08:00pm-05:30am]"
        ];
    }

    public function getWorkingType()
    {
        $list = self::getWorkingTypeOptions();
        return isset($list[$this->working_hours]) ? $list[$this->working_hours] : 'Not Defined';
    }

    public function getGenderType()
    {
        $list = self::getGenderTypeOptions();
        return isset($list[$this->gender_type_id]) ? $list[$this->gender_type_id] : 'Not Defined';
    }

    public static function getMatrialTypeOptions()
    {
        return [
            "Single",
            "Married",
            "Others"
        ];
    }

    public function getMatrialType()
    {
        $list = self::getMatrialTypeOptions();
        return isset($list[$this->matrial_type_id]) ? $list[$this->matrial_type_id] : 'Not Defined';
    }

    public static function getTypeOptions()
    {
        return [
            "Permanent",
            "Contract",
            "Temporary"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_BANNED = 2;

    const STATE_DELETED = 3;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "Inactive",
            self::STATE_ACTIVE => "Active",
            self::STATE_BANNED => "Banned",
            self::STATE_DELETED => "Deleted"
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public function getRoasters()
    {
        return $this->hasMany(Roaster::class, [
            'user_id' => 'id'
        ]);
    }

    public function getTravels()
    {
        return $this->hasMany(Request::class, [
            'employee_id' => 'id'
        ]);
    }

    public function getAccessCard()
    {
        return $this->hasMany(AccessCard::class, [
            'user_id' => 'id'
        ])->cache(10);
    }

    public static function getCompanyOptions()
    {
        return self::listData(Company::findActive()->all());
    }

    public function getCallHistory()
    {
        return Log::find()->where([
            'to_mobile' => $this->contact_no
        ])->cache(10);
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_INACTIVE => [
                self::STATE_ACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_ACTIVE => [
                self::STATE_BANNED,
                self::STATE_DELETED
            ],
            self::STATE_BANNED => [
                self::STATE_ACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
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

    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_BANNED => "secondary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger",
            self::STATE_INACTIVE => "primary"
        ];
    }

    public function getStateBadge($onlyClass = false)
    {
        $list = self::getStateBadgeClassList();
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->joining_date)) {
                $this->joining_date = date('Y-m-d');
            }
            if (empty($this->probation_till)) {
                $this->probation_till = date('Y-m-d', strtotime('+3 months'));
            }
            if (empty($this->created_on)) {
                $this->created_on = \date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
        } else {}

        if ($this->user) {
            $this->full_name = $this->user->full_name;
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%employee_profile}}';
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
                    'full_name',
                    'designation_id',
                    'job_description',
                    'joining_date',
                    'contact_no',
                    'date_of_birth',
                    'gender_type_id',
                    'matrial_type_id',
                    'working_hours',
                    'created_on',
                    'company_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'designation_id',
                    'gender_type_id',
                    'matrial_type_id',
                    'notice_period_days',
                    'time_tracking_required',
                    'working_in_night_shift',
                    'resume_id',
                    'type_id',
                    'state_id',
                    'company_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'job_description'
                ],
                'string'
            ],
            [
                [
                    'joining_date',
                    'date_of_birth',
                    'exit_date',
                    'probation_till',
                    'created_on',
                    'probation_completed'
                ],
                'safe'
            ],

            [
                [
                    'joining_date',
                    'date_of_birth',
                    'exit_date',
                    'probation_till',
                    'probation_completed'
                ],
                'date'
            ],
            [
                'joining_date',
                function ($attribute, $params, $validator) {

                    if ($this->isNewRecord && ($this->$attribute > date('Y-m-d') || $this->$attribute < date('Y-m-d', strtotime('-30 days')))) {
                        $this->addError($attribute, 'Please fill valid date ');
                    }
                }
            ],

            [
                [
                    'exit_date',
                    'probation_till'
                ],
                'compare',
                'compareAttribute' => 'joining_date',
                'operator' => '>='
            ],
            [
                [
                    'full_name',
                    'working_hours'
                ],
                'string',
                'max' => 128
            ],
            [
                [
                    'emp_code'
                ],
                'string',
                'max' => 32
            ],
            [
                [
                    // 'profile_image',
                    'private_email'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'profile_image'
                ],
                'file',
                'skipOnEmpty' => true,
                'extensions' => 'png, jpg,jpeg',
                'maxSize' => 1024 * 1024 * 1
            ],
            [
                [
                    'contact_no',
                    'alternate_contact'
                ],
                'string',
                'max' => 20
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
                    'designation_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Designation::class,
                'targetAttribute' => [
                    'designation_id' => 'id'
                ]
            ],
            [
                [
                    'full_name',
                    'working_hours',
                    'emp_code',
                    'private_email',
                    'contact_no',
                    'alternate_contact',
                    'working_in_night_shift'
                ],
                'trim'
            ],
            // [
            //     [
            //         'full_name'
            //     ],
            //     'app\components\validators\TNameValidator'
            // ],
            [
                [
                    'gender_type_id'
                ],
                'in',
                'range' => array_keys(self::getGenderTypeOptions())
            ],
            [
                [
                    'matrial_type_id'
                ],
                'in',
                'range' => array_keys(self::getMatrialTypeOptions())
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
            'full_name' => Yii::t('app', 'Full Name'),
            'designation_id' => Yii::t('app', 'Designation'),
            'job_description' => Yii::t('app', 'Job Description'),
            'joining_date' => Yii::t('app', 'Joining Date'),
            'emp_code' => Yii::t('app', 'Emp Code'),
            'profile_image' => Yii::t('app', 'Profile Image'),
            'contact_no' => Yii::t('app', 'Contact No'),
            'private_email' => Yii::t('app', 'Private Email'),
            'date_of_birth' => Yii::t('app', 'Date Of Birth'),
            'gender_type_id' => Yii::t('app', 'Gender Type'),
            'matrial_type_id' => Yii::t('app', 'Marital Status'),
            'notice_period_days' => Yii::t('app', 'Notice Period Days'),
            'exit_date' => Yii::t('app', 'Exit Date'),
            'alternate_contact' => Yii::t('app', 'Alternate Contact'),
            'time_tracking_required' => Yii::t('app', 'Time Tracking Required'),
            'working_in_night_shift' => Yii::t('app', 'Working In Night Shift'),
            'working_hours' => Yii::t('app', 'Working Hours'),
            'resume_id' => Yii::t('app', 'Resume'),
            'probation_till' => Yii::t('app', 'Probation Till'),
            'probation_completed' => Yii::t('app', 'Probation Completed'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On'),
            'company_id' => Yii::t('app', 'Company'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAddresses()
    {
        return $this->hasMany(Address::class, [
            'employee_id' => 'id'
        ])->cache(300);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAttributes0()
    {
        return $this->hasMany(Attributes::class, [
            'employee_id' => 'id'
        ])->cache(60);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAwardNominees()
    {
        return $this->hasMany(AwardNominee::class, [
            'employee_id' => 'id'
        ])->cache(60);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAwardNominees0()
    {
        return $this->hasMany(AwardNominee::class, [
            'recommended_by_id' => 'id'
        ])->cache(60);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAwards()
    {
        return $this->hasMany(Award::class, [
            'employee_id' => 'id'
        ])->cache(60);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGifts()
    {
        return $this->hasMany(Gift::class, [
            'employee_id' => 'id'
        ])->cache(60);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getClaims()
    {
        return $this->hasMany(Claim::class, [
            'user_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFines()
    {
        return $this->hasMany(Fine::class, [
            'user_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveAwards()
    {
        return $this->getAwards()->onCondition([
            'AND',
            [
                '=',
                'state_id',
                Award::STATE_ACTIVE
            ]
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBanks()
    {
        return $this->hasMany(Bank::class, [
            'employee_id' => 'id'
        ]);
    }

    public function getActiveBank()
    {
        return Bank::find()->where([
            'employee_id' => $this->id
        ])
            ->active()
            ->one();
    }

    public function getActiveBond()
    {
        return $this->hasMany(Bond::class, [
            'employee_id' => 'id'
        ])
            ->cache()
            ->having([
            'state_id' => Bond::STATE_ACTIVE
        ])
            ->one();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBonds()
    {
        return $this->hasMany(Bond::class, [
            'employee_id' => 'id'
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

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDesignation()
    {
        return $this->hasOne(Designation::class, [
            'id' => 'designation_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocuments()
    {
        return $this->hasMany(Document::class, [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEducations()
    {
        return $this->hasMany(Education::class, [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFamilies()
    {
        return $this->hasMany(Family::class, [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFitnesses()
    {
        return $this->hasMany(Fitness::class, [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBonus()
    {
        return $this->hasMany(Bonus::class, [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHealthCards()
    {
        return $this->hasMany(HealthCard::class, [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveHealthCards()
    {
        return $this->getHealthCards()
            ->active()
            ->andWhere([
            '>',
            'expiring_on',
            date('Y-m-d')
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdentity()
    {
        return $this->hasOne(Identity::class, [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdentities()
    {
        return $this->hasMany(Identity::class, [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInvestments()
    {
        return $this->hasMany(Investment::class, [
            'employee_id' => 'id'
        ]);
    }

    public function getCurrentInvestment()
    {
        return Investment::find()->where([
            'employee_id' => 'employee_id'
        ])
            ->orderBy('year DESC')
            ->one();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPackages()
    {
        return $this->hasMany(Package::class, [
            'employee_id' => 'id'
        ]);
    }

    public function getActivePackages()
    {
        return $this->getPackages()->onCondition([
            'AND',
            [
                'not in',
                'state_id',
                [Package::STATE_INACTIVE, Package::STATE_DELETED]
            ]
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReferences()
    {
        return $this->hasMany(Reference::class, [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRelieves()
    {
        return $this->hasMany(Relieve::class, [
            'employee_id' => 'id'
        ]);
    }

    /**
     * get package from month-year
     *
     * @param string $month
     * @return \yii\db\ActiveRecord|array|NULL
     */
    public function getSalaryPackages($month_year) // 2022-06
    {
        $package = $this->getActivePackages()
            ->onCondition([
            'AND',
            [
                '<=',
                'DATE_FORMAT(effective_from_date,"%Y-%m")',
                $month_year
            ],

            [
                '>=',
                'DATE_FORMAT(next_review_date, "%Y-%m")',
                $month_year
            ]
        ])
            ->one();

        if (empty($package)) {
            return $this->getCurrentPackage();
        }

        return $package;
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSkills()
    {
        return $this->hasMany(Skill::class, [
            'employee_id' => 'id'
        ]);
    }

    public function getCurrentRoaster($autoAdd = true)
    {
        if ($this->_roaster == null) {
            $this->_roaster = $this->getRoasters()
                ->active()
                ->one();
            if ($this->user->isActive() && $this->_roaster == null && $autoAdd) {
                $this->_roaster = Roaster::add($this->user);
            }
        }
        if ($this->_roaster == null) {
            $this->_roaster = $this->getRoasters()->one();
        }
        return $this->_roaster;
    }

    public function deleteActiveRoasters()
    {
        $roasters = $this->getRoasters()->active();
        foreach ($roasters->each() as $roaster) {
            $roaster->state_id = Roaster::STATE_DELETED;
            $roaster->save();
        }
    }

    public function getWFHStatus()
    {
        $roaster = $this->getCurrentRoaster(false);
        if ($roaster) {
            return $roaster->is_on_site;
        }
        return false;
    }

    public function getWorkingHours()
    {
        $roaster = $this->getCurrentRoaster(false);
        if ($roaster) {
            return date("h:i A", strtotime($roaster->start_time)) . ' - ' . date("h:i A", strtotime($roaster->end_time));
        }
        return false;
    }

    public function getUser()
    {
        return $this->hasOne(User::class, [
            'id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWarnings()
    {
        return $this->hasMany(Warning::class, [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWorkHistories()
    {
        return $this->hasMany(WorkHistory::class, [
            'employee_id' => 'id'
        ]);
    }

    public function getWorkHistoriesAll()
    {
        $list = $this->workHistories;

        $list[] = $this->currentWorkHistory();
        return $list;
    }

    public function currentWorkHistory()
    {
        $model = new WorkHistory();
        $model->loadDefaultValues();

        $model->company_name = $this->company->legal_name;
        $model->is_current_job = 0;
        $model->designation = $this->designation->title;
        $model->relieving_type_id = $this->relieves[0]->type_id;

        if ($this->currentPackage) {
            $model->salary = $this->currentPackage->getYearlyCTC();
        } else if ($this->packages) {
            $model->salary = $this->packages[0]->getYearlyCTC();
        }
        $model->work_description = $this->job_description;
        $model->projects_done = '';
        $model->leaving_reason = strip_tags($this->relieves[0]->reason);
        $model->start_date = $this->joining_date;
        $model->end_date = $this->exit_date;
        $model->employee_id = $this->id;
        $model->state_id = 1;
        $model->created_by_id = User::getCurrentUser();

        return $model;
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCurrentPackage()
    {
        return $this->getPackages()
            ->active()
            ->one();
    }

    public function getProfileImage()
    {
        return $this->hasOne(File::class, [
            'id' => 'profile_image'
        ]);
    }

    public function getLastReview()
    {
        $goal = Goal::find()->where([
            'user_id' => $this->id
        ])
            ->orderBy('created_on DESC')
            ->one();
        if ($goal) {
            return Feedback::find()->where([
                'goal_id' => $goal->id
            ])
                ->orderBy('created_on DESC')
                ->one();
        }
        return null;
    }

    public function getGratuity()
    {
        return $this->hasMany(Gratuity::class, [
            'employee_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['Addresses'] = [
            'addresses',
            'Address',
            'id',
            'employee_id'
        ];
        $relations['Attributes0'] = [
            'attributes0',
            'Attributes',
            'id',
            'employee_id'
        ];
        $relations['Awards'] = [
            'awards',
            'Award',
            'id',
            'employee_id'
        ];
        $relations['AwardNominees'] = [
            'awardNominees',
            'AwardNominee',
            'id',
            'recommended_by_id'
        ];
        $relations['Banks'] = [
            'banks',
            'Bank',
            'id',
            'employee_id'
        ];
        $relations['Bonds'] = [
            'bonds',
            'Bond',
            'id',
            'employee_id'
        ];
        $relations['Documents'] = [
            'documents',
            'Document',
            'id',
            'employee_id'
        ];
        $relations['Educations'] = [
            'educations',
            'Education',
            'id',
            'employee_id'
        ];
        $relations['Families'] = [
            'families',
            'Family',
            'id',
            'employee_id'
        ];
        $relations['Fitnesses'] = [
            'fitnesses',
            'Fitness',
            'id',
            'employee_id'
        ];
        $relations['HealthCards'] = [
            'healthCards',
            'HealthCard',
            'id',
            'employee_id'
        ];
        $relations['Packages'] = [
            'packages',
            'Package',
            'id',
            'employee_id'
        ];
        $relations['References'] = [
            'references',
            'Reference',
            'id',
            'employee_id'
        ];
        $relations['Relieves'] = [
            'relieves',
            'Relieve',
            'id',
            'employee_id'
        ];
        $relations['Skills'] = [
            'skills',
            'Skill',
            'id',
            'employee_id'
        ];
        $relations['Warnings'] = [
            'warnings',
            'Warning',
            'id',
            'employee_id'
        ];
        $relations['WorkHistories'] = [
            'workHistories',
            'WorkHistory',
            'id',
            'employee_id'
        ];

        $relations['Packages'] = [
            'packages',
            'Package',
            'id',
            'employee_id'
        ];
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
        $relations['designation_id'] = [
            'designation',
            'Designation',
            'id'
        ];
        $relations['id'] = [
            'identity',
            'Identity',
            'employee_id'
        ];
        return $relations;
    }

    public function beforeDelete()
    {
        $this->softDelete();

        if (! parent::beforeDelete()) {
            return false;
        }
        // TODO : start here
        Address::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        Attributes::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        Award::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        AwardNominee::deleteRelatedAll([
            'recommended_by_id' => $this->id
        ]);
        Bank::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        Bond::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        Document::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        Education::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        Family::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        Fitness::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        HealthCard::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        Identity::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        Reference::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        Relieve::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        Skill::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        Warning::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        WorkHistory::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        Package::deleteRelatedAll([
            'employee_id' => $this->id
        ]);
        Roaster::deleteRelatedAll([
            'user_id' => $this->id
        ]);
        AccessCard::deleteRelatedAll([
            'user_id' => $this->id
        ]);
        Vehicle::deleteRelatedAll([
            'user_id' => $this->id
        ]);
        Claim::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        Fine::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        WfhRequest::deleteRelatedAll([
            'user_id' => $this->id
        ]);
        return true;
    }

    public function softDelete()
    {
        $this->state_id = Profile::STATE_DELETED;
        $this->exit_date = date('Y-m-d');

        $this->save();
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        if (\Yii::$app instanceof \yii\web\Application && ! User::hasAccess(1000, 'HR')) {
            return false;
        }

        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

        if ($insert || $old_state != $this->state_id) {
            switch ($this->state_id) {

                case self::STATE_ACTIVE:
                    // TODO
                    break;

                case self::STATE_INACTIVE:
                    // TODO
                    break;

                case self::STATE_DELETED:
                     /* $this->softDeleteRelated(Address::class, [
                        'employee_id' => $this->id
                    ]);
                    $this->softDeleteRelated(Attributes::class, [
                        'employee_id' => $this->id
                    ]);
                    $this->softDeleteRelated(Award::class, [
                        'employee_id' => $this->id
                    ]);
                   $this->softDeleteRelated(Bank::class, [
                        'employee_id' => $this->id
                    ]);
                    $this->softDeleteRelated(HealthCard::class, [
                        'employee_id' => $this->id
                    ]);
                    $this->softDeleteRelated(Document::class, [
                        'employee_id' => $this->id
                    ]);
                    $this->softDeleteRelated(Family::class, [
                        'employee_id' => $this->id
                    ]);
                    $this->softDeleteRelated(WorkHistory::class, [
                        'employee_id' => $this->id
                    ]);*/
                    $this->softDeleteRelated(Vehicle::class, [
                        'user_id' => $this->id
                    ]);
                    break;
            }
        }

        Yii::$app->cache->flush();

        parent::afterSave($insert, $changedAttributes);
    }

    protected function softDeleteRelated($modelClass, $condition)
    {
        return $modelClass::updateAll([
            'state_id' => $modelClass::STATE_DELETED
        ], $condition);
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['full_name'] = $this->full_name;
        $json['designation_id'] = $this->designation_id;
        $json['job_description'] = $this->job_description;
        $json['joining_date'] = $this->joining_date;
        $json['emp_code'] = $this->emp_code;
        if (isset($this->profile_image))
            $json['profile_image'] = Url::toRoute([
                'profile/image',
                'id' => $this->id
            ], true);
        $json['contact_no'] = $this->contact_no;
        $json['private_email'] = $this->private_email;
        $json['date_of_birth'] = $this->date_of_birth;
        $json['gender_type_id'] = $this->gender_type_id;
        $json['matrial_type_id'] = $this->matrial_type_id;
        $json['notice_period_days'] = $this->notice_period_days;
        $json['exit_date'] = $this->exit_date;
        $json['alternate_contact'] = $this->alternate_contact;
        $json['time_tracking_required'] = $this->time_tracking_required;
        $json['working_in_night_shift'] = $this->working_in_night_shift;
        $json['working_hours'] = $this->working_hours;
        $json['resume_id'] = $this->resume_id;
        $json['probation_till'] = $this->probation_till;
        $json['probation_completed'] = $this->probation_completed;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['created_on'] = $this->created_on;
        $json['company_id'] = $this->company_id;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // addresses
            $list = $this->addresses;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['addresses'] = $relationData;
            } else {
                $json['addresses'] = $list;
            }
            // attributes0
            $list = $this->attributes0;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['attributes0'] = $relationData;
            } else {
                $json['attributes0'] = $list;
            }
            // awardNominees
            $list = $this->awardNominees;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['awardNominees'] = $relationData;
            } else {
                $json['awardNominees'] = $list;
            }
            // awardNominees0
            $list = $this->awardNominees0;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['awardNominees0'] = $relationData;
            } else {
                $json['awardNominees0'] = $list;
            }
            // awards
            $list = $this->awards;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['awards'] = $relationData;
            } else {
                $json['awards'] = $list;
            }
            // banks
            $list = $this->banks;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['banks'] = $relationData;
            } else {
                $json['banks'] = $list;
            }
            // bonds
            $list = $this->bonds;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['bonds'] = $relationData;
            } else {
                $json['bonds'] = $list;
            }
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
            // designation
            $list = $this->designation;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['designation'] = $relationData;
            } else {
                $json['designation'] = $list;
            }
            // // documents
            // $list = $this->documents;

            // if (is_array($list)) {
            // $relationData = [];
            // foreach ($list as $item) {
            // $relationData[] = $item->asJson();
            // }
            // $json['documents'] = $relationData;
            // } else {
            // $json['documents'] = $list;
            // }
            // educations
            $list = $this->educations;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['educations'] = $relationData;
            } else {
                $json['educations'] = $list;
            }
            // families
            $list = $this->families;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['families'] = $relationData;
            } else {
                $json['families'] = $list;
            }
            // fitnesses
            $list = $this->fitnesses;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['fitnesses'] = $relationData;
            } else {
                $json['fitnesses'] = $list;
            }
            // healthCards
            $list = $this->healthCards;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['healthCards'] = $relationData;
            } else {
                $json['healthCards'] = $list;
            }
            // entities
            $list = $this->identity;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['identity'] = $relationData;
            } else {
                $json['identity'] = $list;
            }
            // company
            $list = $this->company;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['company'] = $relationData;
            } else {
                $json['company'] = $list;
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
            // designation
            $list = $this->designation;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['designation'] = $relationData;
            } else {
                $json['designation'] = $list;
            }
            // references
            $list = $this->references;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['references'] = $relationData;
            } else {
                $json['references'] = $list;
            }
            // relieves
            $list = $this->relieves;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['relieves'] = $relationData;
            } else {
                $json['relieves'] = $list;
            }
            // skills
            $list = $this->skills;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['skills'] = $relationData;
            } else {
                $json['skills'] = $list;
            }
            // warnings
            $list = $this->warnings;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['warnings'] = $relationData;
            } else {
                $json['warnings'] = $list;
            }
            // workHistories
            $list = $this->getWorkHistoriesAll();

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['workHistories'] = $relationData;
            } else {
                $json['workHistories'] = $list;
            }
            $review = $this->getLastReview();
            if ($review) {
                $json['Feedbacks'] = $review->asJson();
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        // return '/user';
        return '/employee/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        $designation = array_keys(self::getDesignationOptions());
        $gender = array_keys(self::getGenderTypeOptions());
        $material = array_keys(self::getMatrialTypeOptions());
        $working = array_keys(self::getWorkingTypeOptions());
        $company = array_keys(self::getCompanyOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->full_name = $faker->name;
            $model->designation_id = $designation[rand(0, count($designation) - 1)];
            $model->job_description = $faker->text;
            $model->joining_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->emp_code = $faker->text(10);
            $model->profile_image = $faker->image();
            $model->contact_no = '9988445566';
            $model->private_email = $faker->email;
            $model->date_of_birth = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->gender_type_id = $gender[rand(0, count($gender) - 1)];
            $model->matrial_type_id = $material[rand(0, count($material) - 1)];
            $model->notice_period_days = $faker->randomDigit;
            $model->exit_date = $faker->date($format = 'Y-m-d', $max = 'now');
            // $model->alternate_contact = $faker->phoneNumber(20);
            $model->time_tracking_required = 1;
            $model->working_in_night_shift = 1;
            $model->working_hours = "Day Shift [09:00am-06:30pm]";
            // $model->resume_id = 1;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->company_id = $company[rand(0, count($company) - 1)];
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
            $model->loadDefaultValues();

            $model->full_name = isset($item['full_name']) ? $item['full_name'] : $faker->name;

            $model->designation_id = isset($item['designation_id']) ? $item['designation_id'] : 1;

            $model->job_description = isset($item['job_description']) ? $item['job_description'] : $faker->text;

            $model->joining_date = isset($item['joining_date']) ? $item['joining_date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->emp_code = isset($item['emp_code']) ? $item['emp_code'] : $faker->text(10);

            $model->profile_image = isset($item['profile_image']) ? $item['profile_image'] : $faker->text(10);

            $model->contact_no = isset($item['contact_no']) ? $item['contact_no'] : $faker->text(10);

            $model->private_email = isset($item['private_email']) ? $item['private_email'] : $faker->text(10);

            $model->date_of_birth = isset($item['date_of_birth']) ? $item['date_of_birth'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->gender_type_id = isset($item['gender_type_id']) ? $item['gender_type_id'] : 0;

            $model->matrial_type_id = isset($item['matrial_type_id']) ? $item['matrial_type_id'] : 0;

            $model->notice_period_days = isset($item['notice_period_days']) ? $item['notice_period_days'] : $faker->text(10);

            $model->exit_date = isset($item['exit_date']) ? $item['exit_date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->time_tracking_required = isset($item['time_tracking_required']) ? $item['time_tracking_required'] : $faker->text(10);

            $model->working_in_night_shift = isset($item['working_in_night_shift']) ? $item['working_in_night_shift'] : $faker->text(10);

            $model->working_hours = isset($item['working_hours']) ? $item['working_hours'] : $faker->boolean;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : $faker->text(10);

            $model->probation_till = isset($item['probation_till']) ? $item['probation_till'] : \date('Y-m-d');

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->company_id = isset($item['company_id']) ? $item['company_id'] : 1;
            $model->save();
        }
    }

    public static function getChartData()
    {
        $departmentArray = [];
        $departmentModel = self::listData(Department::findActive()->all());

        // get unique array

        $departmentModel = array_unique($departmentModel);

        if (! empty($departmentModel)) {
            foreach ($departmentModel as $key => $department) {
                $userCount = User::find()->where([
                    'type_id' => $key
                ])->count();

                $departmentArray[$department] = [
                    'name' => $department,
                    // 'color' => '#0096ff',
                    'y' => (int) $userCount
                    // 'selected' => true
                ];
            }
        }

        // for change keys
        sort($departmentArray);

        return $departmentArray;
    }

    public function isAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }
        if (User::hasRankGreaterThan(9000)) {
            return true;
        }
        if (\Yii::$app->user->identity->hasAccess(1000, 'HR')) {
            return true;
        }
        if (\Yii::$app->user->identity->hasAccess(100, 'Finance')) {
            return true;
        }
        if (\Yii::$app->user->id == $this->id) {
            return true;
        }
        return false;
    }

    public static function getEmails($states, $types)
    {
        $query = self::find()->cache();

        $query->select([
            '*',
            'private_email as email'
        ]);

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
        return $query;
    }

    public function getEmailsOut()
    {
        return EmailQueue::find()->where([
            'like',
            'to',
            $this->private_email
        ])->cache(10);
    }

    public function getEmailsIn()
    {
        return EmailQueue::find()->where([
            'like',
            'from',
            $this->private_email
        ])->cache(10);
    }

    /**
     * returns attributes to be exported
     *
     * @return string[]|string[][]|NULL[][]
     */
    public static function getExportColumn()
    {
        return [
            'id',
            'full_name',
            [
                'attribute' => 'designation_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return isset($data->currentPackage) ? $data->currentPackage->designation : '';
                }
            ],
            'joining_date:date',
            'emp_code',
            [
                'attribute' => 'adhaar_number',
                'format' => 'raw',
                'value' => function ($data) {
                    return isset($data->identity) ? $data->identity->adhaar_number : '';
                }
            ],
            'contact_no',
            'private_email:email',
            [
                'attribute' => 'age',
                'format' => 'raw',
                'value' => function ($data) {
                    return isset($data->date_of_birth) ? (date("Y") - date("Y", strtotime($data->date_of_birth))) : '';
                }
            ],
            [
                'attribute' => 'state_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getStateBadge();
                }
            ],
            'created_on:datetime',
            [
                'attribute' => 'company_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getRelatedDataLink('company_id');
                }
            ]
        ];
    }

    public function updateContent($template)
    {
        return preg_replace_callback('/{(\w+)}/', function ($matches) {
            $name = $matches[1];
            if ($this->hasProperty($name)) {
                return $this->{$name};
            }
            return $name;
        }, $template->content);
    }

    /**
     * Finds user by email
     *
     * @param string $email
     * @return static|null
     */
    public static function findByEmail($email)
    {
        return self::findOne([
            'private_email' => $email,
            'state_id' => self::STATE_ACTIVE
        ]);
    }

    public function getUserExitProgressQuery()
    {
        return $this->getRelieves()->andWhere([
            'in',
            'state_id',
            [
                Relieve::STATE_ACCEPTED,
                Relieve::STATE_NOTICE_PERIOD
            ]
        ]);
    }

    public function getPdfFile($watermark = false)
    {
        $mpdf = new TPdfWriter();

        $html = Yii::$app->view->render('/profile/access_card', [
            'model' => $this
        ]);
        $mpdf->WriteHTML($html);
        $path = TFileHelper::getTempDirectory() . '/' . $this->id . '.pdf';
        $mpdf->Output($path, 'F');
        return $path;
    }

    public function getIsUserExitInProgress()
    {
        return $this->getUserExitProgressQuery()->count();
    }

    public function getUserExitDoneQuery()
    {
        return $this->getRelieves()->andWhere([
            'state_id' => Relieve::STATE_UNDERCLEARANCE
        ]);
    }

    public function getNoticeServedLessDays()
    {
        $relieve = $this->getUserExitDoneQuery()->one();

        if ($relieve) {
            return $relieve->getNoticePeriodLessDays();
        }
        return 0;
    }

    public function getVehicles()
    {
        $vehicle = Vehicle::find()->where([
            'user_id' => $this->id
        ]);
        return $vehicle;
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHrisWfhRequests()
    {
        return $this->hasMany(HrisWfhRequest::class, [
            'user_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getVaccinations()
    {
        return $this->hasMany(VaccinationRecord::class, [
            'user_id' => 'id'
        ]);
    }

    public function getProbationComplete()
    {
        return Html::a('Mark Complete', $this->getUrl('probation-complete'), [
            'class' => 'btn btn-success ms-5'
        ]);
    }
}
