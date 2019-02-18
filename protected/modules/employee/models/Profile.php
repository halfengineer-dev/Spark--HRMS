<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_employee_profile".
 *
 * @property integer $id
 * @property string $name
 * @property string $offered_designation
 * @property string $job_description
 * @property string $joining_date
 * @property integer $emp_id
 * @property string $profile_image
 * @property string $contact_no
 * @property string $private_email_id
 * @property string $date_of_birth
 * @property integer $gender_type_id
 * @property integer $matrial_state_id
 * @property integer $notice_period_days
 * @property string $exit_date
 * @property string $alternate_contact
 * @property integer $time_tracking_required
 * @property integer $in_night_shift
 * @property string $working_hours
 * @property integer $resume_id
 * @property string $create_time
 * @property integer $employee_id
 * @property integer $create_user_id === Related data ===
 * @property Address[] $addresses
 * @property Attributes[] $attributes0
 * @property Bank[] $banks
 * @property Document[] $documents
 * @property Education[] $educations
 * @property Exit[] $exits
 * @property Family[] $families
 * @property Fitness[] $fitnesses
 * @property HealthCard[] $healthCards
 * @property Identity[] $entities
 * @property User $createUser
 * @property Profile $employee
 * @property Profile[] $profiles
 * @property Reference[] $references
 * @property Warning[] $warnings
 * @property WorkHistory[] $workHistories
 */
namespace app\modules\employee\models;

use app\models\Feed;
use app\models\User;
use Yii;

class Profile extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->name;
    }

    public static function getEmpOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getEmp()
    {
        $list = self::getEmpOptions();
        return isset($list[$this->emp_id]) ? $list[$this->emp_id] : 'Not Defined';
    }

    public static function getPrivateEmailOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getPrivateEmail()
    {
        $list = self::getPrivateEmailOptions();
        return isset($list[$this->private_email_id]) ? $list[$this->private_email_id] : 'Not Defined';
    }

    public static function getGenderTypeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getGenderType()
    {
        $list = self::getGenderTypeOptions();
        return isset($list[$this->gender_type_id]) ? $list[$this->gender_type_id] : 'Not Defined';
    }

    public static function getResumeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getResume()
    {
        $list = self::getResumeOptions();
        return isset($list[$this->resume_id]) ? $list[$this->resume_id] : 'Not Defined';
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
            if (empty($this->joining_date)) {
                $this->joining_date = date('Y-m-d');
            }
            if (empty($this->exit_date)) {
                $this->exit_date = date('Y-m-d');
            }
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
                    'name',
                    'job_description',
                    'joining_date',
                    'contact_no',
                    'date_of_birth',
                    'gender_type_id',
                    'matrial_state_id',
                    'working_hours',
                    'create_time',
                    'employee_id',
                    'create_user_id'
                ],
                'required'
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
                    'create_time'
                ],
                'safe'
            ],
            [
                [
                    'emp_id',
                    'gender_type_id',
                    'matrial_state_id',
                    'notice_period_days',
                    'time_tracking_required',
                    'in_night_shift',
                    'resume_id',
                    'employee_id',
                    'create_user_id'
                ],
                'integer'
            ],
            [
                [
                    'name',
                    'offered_designation',
                    'working_hours'
                ],
                'string',
                'max' => 128
            ],
            [
                [
                    'profile_image',
                    'private_email_id'
                ],
                'string',
                'max' => 255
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
                    'name',
                    'offered_designation',
                    'working_hours',
                    'profile_image',
                    'private_email_id',
                    'contact_no',
                    'alternate_contact',
                    'in_night_shift'
                ],
                'trim'
            ],
            [
                [
                    'name'
                ],
                'app\components\TNameValidator'
            ],
            [
                [
                    'gender_type_id'
                ],
                'in',
                'range' => array_keys(self::getGenderTypeOptions())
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
            'offered_designation' => Yii::t('app', 'Offered Designation'),
            'job_description' => Yii::t('app', 'Job Description'),
            'joining_date' => Yii::t('app', 'Joining Date'),
            'emp_id' => Yii::t('app', 'Emp'),
            'profile_image' => Yii::t('app', 'Profile Image'),
            'contact_no' => Yii::t('app', 'Contact No'),
            'private_email_id' => Yii::t('app', 'Private Email'),
            'date_of_birth' => Yii::t('app', 'Date Of Birth'),
            'gender_type_id' => Yii::t('app', 'Gender Type'),
            'matrial_state_id' => Yii::t('app', 'Matrial State'),
            'notice_period_days' => Yii::t('app', 'Notice Period Days'),
            'exit_date' => Yii::t('app', 'Exit Date'),
            'alternate_contact' => Yii::t('app', 'Alternate Contact'),
            'time_tracking_required' => Yii::t('app', 'Time Tracking Required'),
            'in_night_shift' => Yii::t('app', 'In Night Shift'),
            'working_hours' => Yii::t('app', 'Working Hours'),
            'resume_id' => Yii::t('app', 'Resume'),
            'create_time' => Yii::t('app', 'Create Time'),
            'employee_id' => Yii::t('app', 'Employee'),
            'create_user_id' => Yii::t('app', 'Create User')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAddresses()
    {
        return $this->hasMany(Address::className(), [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAttributes0()
    {
        return $this->hasMany(Attributes::className(), [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBanks()
    {
        return $this->hasMany(Bank::className(), [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocuments()
    {
        return $this->hasMany(Document::className(), [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEducations()
    {
        return $this->hasMany(Education::className(), [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRelieves()
    {
        return $this->hasMany(Relieve::className(), [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFamilies()
    {
        return $this->hasMany(Family::className(), [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFitnesses()
    {
        return $this->hasMany(Fitness::className(), [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHealthCards()
    {
        return $this->hasMany(HealthCard::className(), [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEntities()
    {
        return $this->hasMany(Identity::className(), [
            'employee_id' => 'id'
        ]);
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

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProfiles()
    {
        return $this->hasMany(Profile::className(), [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getReferences()
    {
        return $this->hasMany(Reference::className(), [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWarnings()
    {
        return $this->hasMany(Warning::className(), [
            'employee_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWorkHistories()
    {
        return $this->hasMany(WorkHistory::className(), [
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
        $relations['Banks'] = [
            'banks',
            'Bank',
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
        $relations['Exits'] = [
            'exits',
            'Exit',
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
        $relations['Entities'] = [
            'entities',
            'Identity',
            'id',
            'employee_id'
        ];
        $relations['Profiles'] = [
            'profiles',
            'Profile',
            'id',
            'employee_id'
        ];
        $relations['References'] = [
            'references',
            'Reference',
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
        // Address::deleteRelatedAll(['employee_id'=>$this->id]);
        // Attributes::deleteRelatedAll(['employee_id'=>$this->id]);
        // Bank::deleteRelatedAll(['employee_id'=>$this->id]);
        // Document::deleteRelatedAll(['employee_id'=>$this->id]);
        // Education::deleteRelatedAll(['employee_id'=>$this->id]);
        // Exit::deleteRelatedAll(['employee_id'=>$this->id]);
        // Family::deleteRelatedAll(['employee_id'=>$this->id]);
        // Fitness::deleteRelatedAll(['employee_id'=>$this->id]);
        // HealthCard::deleteRelatedAll(['employee_id'=>$this->id]);
        // Identity::deleteRelatedAll(['employee_id'=>$this->id]);
        // Profile::deleteRelatedAll(['employee_id'=>$this->id]);
        // Reference::deleteRelatedAll(['employee_id'=>$this->id]);
        // Warning::deleteRelatedAll(['employee_id'=>$this->id]);
        // WorkHistory::deleteRelatedAll(['employee_id'=>$this->id]);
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
        $json['offered_designation'] = $this->offered_designation;
        $json['job_description'] = $this->job_description;
        $json['joining_date'] = $this->joining_date;
        $json['emp_id'] = $this->emp_id;
        if (isset($this->profile_image))
            $json['profile_image'] = \Yii::$app->createAbsoluteUrl('profile/download', array(
                'file' => $this->profile_image
            ));
        $json['contact_no'] = $this->contact_no;
        $json['private_email_id'] = $this->private_email_id;
        $json['date_of_birth'] = $this->date_of_birth;
        $json['gender_type_id'] = $this->gender_type_id;
        $json['matrial_state_id'] = $this->matrial_state_id;
        $json['notice_period_days'] = $this->notice_period_days;
        $json['exit_date'] = $this->exit_date;
        $json['alternate_contact'] = $this->alternate_contact;
        $json['time_tracking_required'] = $this->time_tracking_required;
        $json['in_night_shift'] = $this->in_night_shift;
        $json['working_hours'] = $this->working_hours;
        $json['resume_id'] = $this->resume_id;
        $json['create_time'] = $this->create_time;
        $json['employee_id'] = $this->employee_id;
        $json['create_user_id'] = $this->create_user_id;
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
                $json['Addresses'] = $list;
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
                $json['Attributes0'] = $list;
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
                $json['Banks'] = $list;
            }
            // documents
            $list = $this->documents;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['documents'] = $relationData;
            } else {
                $json['Documents'] = $list;
            }
            // educations
            $list = $this->educations;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['educations'] = $relationData;
            } else {
                $json['Educations'] = $list;
            }
            // exits
            $list = $this->exits;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['exits'] = $relationData;
            } else {
                $json['Exits'] = $list;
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
                $json['Families'] = $list;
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
                $json['Fitnesses'] = $list;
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
                $json['HealthCards'] = $list;
            }
            // entities
            $list = $this->entities;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['entities'] = $relationData;
            } else {
                $json['Entities'] = $list;
            }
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
            // profiles
            $list = $this->profiles;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['profiles'] = $relationData;
            } else {
                $json['Profiles'] = $list;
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
                $json['References'] = $list;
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
                $json['Warnings'] = $list;
            }
            // workHistories
            $list = $this->workHistories;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['workHistories'] = $relationData;
            } else {
                $json['WorkHistories'] = $list;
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
            
            $model->name = $faker->text(10);
            $model->offered_designation = $faker->text(10);
            $model->job_description = $faker->text;
            $model->joining_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->emp_id = 1;
            $model->profile_image = $faker->text(10);
            $model->contact_no = $faker->text(10);
            $model->private_email_id = 1;
            $model->date_of_birth = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->gender_type_id = 0;
            $model->matrial_state_id = 0;
            $model->notice_period_days = $faker->text(10);
            $model->exit_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->alternate_contact = $faker->text(10);
            $model->time_tracking_required = $faker->text(10);
            $model->in_night_shift = $faker->boolean;
            $model->working_hours = $faker->text(10);
            $model->resume_id = 1;
            $model->employee_id = 1;
            $model->create_user_id = 1;
            $model->save();
        }
    }
}
