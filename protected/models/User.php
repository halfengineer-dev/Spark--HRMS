<?php

/**
 * Company: ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * Author : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_user".
 *
 * @property integer $id
 * @property string $full_name
 * @property string $email
 * @property string $password
 * @property string $date_of_birth
 * @property integer $gender
 * @property string $about_me
 * @property string $contact_no
 * @property string $address
 * @property string $latitude
 * @property string $longitude
 * @property string $city
 * @property string $country
 * @property string $zipcode
 * @property string $language
 * @property string $profile_file
 * @property integer $tos
 * @property integer $role_id
 * @property integer $state_id
 * @property integer $type_id
 * @property string $last_visit_time
 * @property string $last_action_time
 * @property string $last_password_change
 * @property integer $login_error_count
 * @property string $activation_key
 * @property string $timezone
 * @property string $created_on
 * @property string $updated_on
 * @property integer $created_by_id === Related data ===
 * @property EmailAccount[] $emailAccounts
 * @property EmailAccountRule[] $emailAccountRules
 * @property LoginHistory[] $loginHistories
 * @property Page[] $pages
 * @property Rule[] $rules
 * @property Template[] $templates
 */
namespace app\models;

use app\modules\blog\models\Category;
use app\modules\blog\models\Post;
use app\modules\comment\models\Comment;
use app\modules\emailreader\helpers\RuleActionHelper;
use app\modules\emailreader\models\EmailAccount;
use app\modules\emailreader\models\EmailAccountRule;
use app\modules\emailreader\models\Rule;
use app\modules\massemailer\helpers\EmailImportHelper;
use app\modules\massemailer\models\Campaign;
use app\modules\support\models\Faq;
use app\modules\support\models\Ticket;
use Yii;
use yii\helpers\Html;
use yii\web\NotFoundHttpException;

class User extends \app\components\TActiveRecord implements \yii\web\IdentityInterface, EmailImportHelper, RuleActionHelper
{

    public $search;

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_BANNED = 2;

    const STATE_DELETED = 4;

    const MALE = 0;

    const FEMALE = 1;

    const ROLE_ADMIN = 0;

    const ROLE_MANAGER = 1;

    const ROLE_USER = 2;

    const TYPE_ON = 0;

    const TYPE_OFF = 1;

    const EMAIL_NOT_VERIFIED = 0;

    const EMAIL_VERIFIED = 1;

    public $confirm_password;

    public $newPassword;

    public $oldPassword;

    public static function getGenderOptions($id = null)
    {
        $list = array(
            self::MALE => "Male",
            self::FEMALE => "Female"
        );
        if ($id === null)
            return $list;
        return isset($list[$id]) ? $list[$id] : 'Not Defined';
    }

    public static function getRoleOptions($id = null)
    {
        $list = array(
            self::ROLE_ADMIN => "Admin",
            self::ROLE_MANAGER => "Manager",
            self::ROLE_USER => "User"
        );
        if ($id === null)
            return $list;
        return isset($list[$id]) ? $list[$id] : 'Not Defined';
    }

    public function __toString()
    {
        return (string) $this->full_name;
    }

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

    public function getStateBadge()
    {
        $list = [
            self::STATE_INACTIVE => "default",
            self::STATE_ACTIVE => "success",
            self::STATE_BANNED => "warning",
            self::STATE_DELETED => "danger"
        ];
        // return isset($list[$this->state_id])?\yii\helpers\Html::tag('span', $this->getState(), ['class' => 'badge bg-' . $list[$this->state_id]]):'Not Defined';
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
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
            if (! isset($this->created_on))
                $this->created_on = date('Y-m-d H:i:s');
            if (! isset($this->updated_on))
                $this->updated_on = date('Y-m-d H:i:s');
            if (! isset($this->created_by_id))
                $this->created_by_id = Yii::$app->user->id;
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
        return '{{%user}}';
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
            'email' => Yii::t('app', 'Email'),
            'password' => Yii::t('app', 'Password'),
            'date_of_birth' => Yii::t('app', 'Date Of Birth'),
            'gender' => Yii::t('app', 'Gender'),
            'about_me' => Yii::t('app', 'About Me'),
            'contact_no' => Yii::t('app', 'Contact No'),
            'address' => Yii::t('app', 'Address'),
            'latitude' => Yii::t('app', 'Latitude'),
            'longitude' => Yii::t('app', 'Longitude'),
            'city' => Yii::t('app', 'City'),
            'country' => Yii::t('app', 'Country'),
            'zipcode' => Yii::t('app', 'Zipcode'),
            'language' => Yii::t('app', 'Language'),
            'profile_file' => Yii::t('app', 'Profile File'),
            'tos' => Yii::t('app', 'Tos'),
            'role_id' => Yii::t('app', 'Role'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'last_visit_time' => Yii::t('app', 'Last Visit Time'),
            'last_action_time' => Yii::t('app', 'Last Action Time'),
            'last_password_change' => Yii::t('app', 'Last Password Change'),
            'login_error_count' => Yii::t('app', 'Login Error Count'),
            'activation_key' => Yii::t('app', 'Activation Key'),
            'timezone' => Yii::t('app', 'Timezone'),
            'created_on' => Yii::t('app', 'Created On'),
            'updated_on' => Yii::t('app', 'Updated On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmailAccounts()
    {
        return $this->hasMany(EmailAccount::className(), [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmailAccountRules()
    {
        return $this->hasMany(EmailAccountRule::className(), [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLoginHistories()
    {
        return $this->hasMany(LoginHistory::className(), [
            'user_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPages()
    {
        return $this->hasMany(Page::className(), [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRules()
    {
        return $this->hasMany(Rule::className(), [
            'created_by_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompanies()
    {
        return $this->hasMany(Company::className(), [
            'created_by_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
        $relations['created_by_id'] = [
            'templates',
            'Template',
            'id'
        ];
        $relations['user_id'] = [
            'loginHistories',
            'LoginHistory',
            'id'
        ];
        
        return $relations;
    }

    public static function getHasOneRelations()
    {
        $relations = [];
        return $relations;
    }

    public function getLoginUrl()
    {
        return Yii::$app->urlManager->createAbsoluteUrl([
            'user/login'
        ]);
    }

    public function getVerified()
    {
        return Yii::$app->urlManager->createAbsoluteUrl([
            'user/confirm-email',
            'id' => $this->activation_key
        ]);
    }

    public function sendVerificationMailtoUser()
    {
        $sub = "Welcome! Your new account is ready at " . \Yii::$app->name;
        EmailQueue::add([
            'model' => $this,
            'from' => \Yii::$app->params['adminEmail'],
            'to' => $this->email,
            'subject' => $sub,
            'html' => \Yii::$app->mailer->render('verification', [
                'user' => $this
            ])
        ], true);
    }

    public function sendRegistrationMailtoAdmin()
    {
        $sub = 'New user registered';
        $content = Html::a($this, \Yii::$app->urlManager->createAbsoluteUrl([
            '/user/view',
            'id' => $this->id
        ]));
        
        EmailQueue::sendEmailToAdmins([
            'from' => $this->email,
            'subject' => $sub,
            'viewArgs' => [
                'content' => $content
            ]
        ], true);
    }

    public function sendPasswordResetEmail()
    {
        EmailQueue::add([
            'to' => $this->email,
            'from' => \Yii::$app->params['adminEmail'],
            'subject' => "Recover Your Account at: " . \Yii::$app->name,
            'view' => 'passwordResetToken',
            'viewArgs' => [
                'user' => $this
            ]
        ], true);
    }

    public function sendRegistrationPasswordMailtoUser($model)
    {
        $email = $model->email;
        $view = 'sendPassword';
        $sub = "Welcome! Your new account is ready " . \Yii::$app->params['company'];
        EmailQueue::add([
            'to' => $email,
            'from' => \Yii::$app->params['adminEmail'],
            'subject' => $sub,
            'view' => 'sendPassword',
            'viewArgs' => [
                'user' => $model,
                'pass' => $model->password
            
            ]
        ], true);
    }

    public function beforeDelete()
    {
        if ($this->id == \Yii::$app->user->id)
            return false;
        
        Comment::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        Page::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        LoginHistory::deleteRelatedAll([
            'user_id' => $this->id
        ]);
        EmailAccount::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        Campaign::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        Rule::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        Feed::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        Project::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        ProjectInvoice::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        ProjectMilestone::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        ProjectPlatform::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        ProjectRole::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        ProjectSkill::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        ProjectStatus::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        ProjectTeam::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        ProjectType::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        Skill::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        SkillType::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        Task::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        TaskType::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        ProjectInvitation::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        Message::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        Category::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        Post::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        Ticket::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        Faq::deleteRelatedAll([
            'created_by_id' => $this->id
        ]);
        return parent::beforeDelete();
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        
        $scenarios['register'] = [
            'full_name',
            'email',
            'confirm_password',
            'password'
        ];
        
        $scenarios['update'] = [
            'full_name',
            'email',
            'password',
            'role_id',
            'state_id'
        ];
        
        $scenarios['add'] = [
            'full_name',
            'email',
            'password',
            'role_id',
            'state_id'
        ];
        
        $scenarios['signup'] = [
            'full_name',
            'email',
            // 'city',
            // 'country',
            'password',
            'confirm_password'
        ];
        $scenarios['changepassword'] = [
            'newPassword',
            // 'oldPassword',
            'confirm_password'
        ];
        $scenarios['resetpassword'] = [
            'password'
        ];
        
        return $scenarios;
    }

    /**
     *
     * @inheritdoc
     */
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
                    'email',
                    // 'password',
                    'role_id',
                    'state_id',
                    'created_on'
                ],
                'required'
            ],
            [
                'email',
                'unique'
            ],
            [
                [
                    'newPassword',
                    'confirm_password'
                ],
                'required',
                'on' => 'changepassword'
            ],
            [
                [
                    'newPassword'
                ],
                'string',
                'min' => 8,
                'on' => 'changepassword'
            ],
            [
                'confirm_password',
                'compare',
                'compareAttribute' => 'newPassword',
                'message' => "Passwords don't match",
                'on' => [
                    'changepassword'
                ]
            ],
            [
                [
                    'full_name',
                    'email',
                    'password',
                    'confirm_password'
                ],
                'required',
                'on' => 'signup'
            ],
            [
                'confirm_password',
                'compare',
                'compareAttribute' => 'password',
                'message' => "Passwords don't match",
                'on' => [
                    'signup'
                ]
            ],
            [
                'password',
                'app\components\TPasswordValidator'
            ],
            [
                [
                    'password'
                ],
                'required',
                'on' => 'resetpassword'
            ],
            [
                [
                    'full_name'
                ],
                'match',
                'pattern' => '/^[a-zA-Z ]*$/'
            ],
            [
                [
                    'full_name'
                ],
                'filter',
                'filter' => 'ucwords'
            ],
            [
                
                'email',
                'email'
            ],
            
            [
                [
                    'search',
                    'date_of_birth',
                    'last_visit_time',
                    'last_action_time',
                    'last_password_change',
                    'created_on',
                    'updated_on'
                ],
                'safe'
            ],
            [
                [
                    'gender',
                    'tos',
                    'role_id',
                    'state_id',
                    'type_id',
                    'login_error_count',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'full_name',
                    'email',
                    'about_me',
                    'contact_no',
                    'city',
                    'country',
                    'zipcode',
                    'language',
                    'profile_file',
                    'timezone'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'full_name',
                    'email',
                    'about_me',
                    'contact_no',
                    'city',
                    'country',
                    'zipcode',
                    'language',
                    'profile_file',
                    'timezone',
                    // 'password',
                    'activation_key',
                    'address',
                    'latitude',
                    'longitude'
                ],
                'trim'
            
            ],
            [
                [
                    'password',
                    'activation_key'
                ],
                'string',
                'max' => 128
            ],
            [
                [
                    'address',
                    'latitude',
                    'longitude'
                ],
                'string',
                'max' => 512
            ]
        ];
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['full_name'] = $this->full_name;
        $json['email'] = $this->email;
        $json['date_of_birth'] = $this->date_of_birth;
        $json['gender'] = $this->gender;
        $json['about_me'] = $this->about_me;
        $json['contact_no'] = $this->contact_no;
        $json['address'] = $this->address;
        $json['latitude'] = $this->latitude;
        $json['longitude'] = $this->longitude;
        $json['city'] = $this->city;
        $json['country'] = $this->country;
        $json['zipcode'] = $this->zipcode;
        $json['language'] = $this->language;
        if (isset($this->profile_file))
            $json['profile_file'] = \Yii::$app->createAbsoluteUrl('user/download', array(
                'file' => $this->profile_file
            ));
        $json['tos'] = $this->tos;
        $json['role_id'] = $this->role_id;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['last_visit_time'] = $this->last_visit_time;
        $json['last_action_time'] = $this->last_action_time;
        $json['last_password_change'] = $this->last_password_change;
        $json['login_error_count'] = $this->login_error_count;
        $json['timezone'] = $this->timezone;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // EmailAccounts
            $list = $this->getEmailAccounts()->all();
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['EmailAccounts'] = $relationData;
            } else {
                $json['EmailAccounts'] = $list;
            }
            // EmailAccountRules
            $list = $this->getEmailAccountRules()->all();
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['EmailAccountRules'] = $relationData;
            } else {
                $json['EmailAccountRules'] = $list;
            }
            // LoginHistories
            $list = $this->getLoginHistories()->all();
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['LoginHistories'] = $relationData;
            } else {
                $json['LoginHistories'] = $list;
            }
            // Pages
            $list = $this->getPages()->all();
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['Pages'] = $relationData;
            } else {
                $json['Pages'] = $list;
            }
            // Rules
            $list = $this->getRules()->all();
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['Rules'] = $relationData;
            } else {
                $json['Rules'] = $list;
            }
            // Templates
            $list = $this->getTemplates()->all();
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['Templates'] = $relationData;
            } else {
                $json['Templates'] = $list;
            }
        }
        return $json;
    }

    /**
     *
     * @inheritdoc
     */
    public static function findIdentity($id)
    {
        return static::findOne([
            'id' => $id,
            'state_id' => [
                self::STATE_ACTIVE
            ]
        ]);
    }

    /**
     *
     * @inheritdoc
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne([
            'activation_key' => $token
        ]);
    }

    /**
     * Finds user by email
     *
     * @param string $email
     * @return static|null
     */
    public static function findByUsername($username)
    {
        return static::findOne([
            'email' => $username
        ]);
    }

    /**
     * Finds user by password reset token
     *
     * @param string $token
     *            password reset token
     * @return static|null
     */
    public static function findByPasswordResetToken($token)
    {
        if (! static::isPasswordResetTokenValid($token)) {
            return null;
        }
        return static::findOne([
            'activation_key' => $token,
            'state_id' => self::STATE_ACTIVE
        ]);
    }

    /**
     * Finds out if password reset token is valid
     *
     * @param string $token
     *            password reset token
     * @return boolean
     */
    public function getResetUrl()
    {
        return Yii::$app->urlManager->createAbsoluteUrl([
            'user/resetpassword',
            'token' => $this->activation_key
        ]);
    }

    public static function isPasswordResetTokenValid($token)
    {
        if (empty($token)) {
            return false;
        }
        $expire = Yii::$app->params['user.passwordResetTokenExpire'];
        $parts = explode('_', $token);
        $timestamp = (int) end($parts);
        return $timestamp + $expire >= time();
    }

    /**
     *
     * @inheritdoc
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     *
     * @inheritdoc
     */
    public function getAuthKey()
    {
        return $this->activation_key;
    }

    /**
     *
     * @inheritdoc
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Generates password hash from password and sets it to the model
     *
     * @param string $password
     */
    public function setPassword($password)
    {
        $this->password = $this->hashPassword($password);
    }

    public function hashPassword($password)
    {
        $password = utf8_encode(Yii::$app->security->generatePasswordHash(yii::$app->name . $password));
        return $password;
    }

    /**
     * Validates password
     *
     * @param string $password
     *            password to validate
     * @return boolean if password provided is valid for current user
     */
    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword(yii::$app->name . $password, utf8_decode($this->password));
    }

    /**
     * convert normal password to hash password before saving it to database
     */
    
    /**
     * Generates "remember me" authentication key
     */
    public function generateAuthKey()
    {
        $this->activation_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Generates new password reset token
     */
    public function generatePasswordResetToken()
    {
        $this->activation_key = Yii::$app->security->generateRandomString() . '_' . time();
    }

    /**
     * Removes password reset token
     */
    public function removePasswordResetToken()
    {
        $this->activation_key = null;
    }

    public static function isUser()
    {
        $user = Yii::$app->user->identity;
        if ($user == null)
            return false;
        
        return ($user->isActive() && $user->role_id == User::ROLE_USER || self::isManager() || self::isAdmin());
    }

    public static function isManager()
    {
        $user = Yii::$app->user->identity;
        if ($user == null)
            return false;
        
        return ($user->isActive() && $user->role_id == User::ROLE_MANAGER || self::isAdmin());
    }

    public function isSelf()
    {
        if ($this->id == Yii::$app->user->identity->id)
            return true;
        
        return false;
    }

    public static function isAdmin()
    {
        $user = Yii::$app->user->identity;
        if ($user == null)
            return false;
        
        return ($user->isActive() && $user->role_id == User::ROLE_ADMIN);
    }

    public static function isGuest()
    {
        if (Yii::$app->user->isGuest) {
            return true;
        }
        return false;
    }

    public function sendProfileImage()
    {
        $user = Yii::$app->user->identity;
        $image_path = UPLOAD_PATH . $user->profile_file;
        
        if (! isset($user->profile_file) || ! file_exists($image_path))
            throw new NotFoundHttpException(Yii::t('app', "File not found"));
        
        return \yii::$app->response->sendFile($image_path, $user->profile_file);
    }

    public function isProjectUser($project_id)
    {
        $model = ProjectTeam::find()->where([
            'user_id' => $this->id,
            'project_id' => $project_id
        ])->one();
        if (! empty($model)) {
            return true;
        } else {
            return false;
        }
    }

    public static function getUserById($id)
    {
        $user = User::find()->where([
            'id' => $id
        ]);
        return $user;
    }

    public static function getEmails($states, $types)
    {}

    public static function checkExt($file)
    {}

    public static function getExtUrlBase()
    {}

    public static function handleAction($rule, $data)
    {}

    public static function findByEmail($email)
    {
        return static::findOne([
            'email' => $email
        ]);
    }

    public function isActive()
    {
        return ($this->state_id == User::STATE_ACTIVE);
    }

    public function getTasks()
    {
        return $this->hasMany(Task::className(), [
            'assign_to_id' => 'id'
        ]);
    }

    public function getProjectPlatforms()
    {
        return $this->hasMany(ProjectPlatform::className(), [
            'project_id' => 'id'
        ]);
    }

    public function getProjectSkills()
    {
        return $this->hasMany(ProjectSkill::className(), [
            'project_id' => 'id'
        ]);
    }

    public function getProjectStatuses()
    {
        return $this->hasMany(ProjectStatus::className(), [
            'project_id' => 'id'
        ]);
    }

    public function getUserFiles()
    {
        return $this->hasMany(File::className(), [
            'created_by_id' => 'id'
        ]);
    }

    public function getTickets()
    {
        return $this->hasMany(Ticket::className(), [
            'created_by_id' => 'id'
        ]);
    }

    public function getInvitations()
    {
        return $this->hasMany(ProjectInvitation::className(), [
            'id' => 'id'
        ]);
    }

    public function getProjects()
    {
        return $this->hasMany(Project::className(), [
            'id' => 'id'
        ]);
    }

    public function getMessages()
    {
        return $this->hasMany(Message::className(), [
            'created_by_id' => 'id'
        ]);
    }

    public function getFeeds()
    {
        return $this->hasMany(Feed::className(), [
            'created_by_id' => 'id'
        ]);
    }

    public function getFiles()
    {
        return $this->hasMany(File::className(), [
            'model_id' => 'id'
        ])->andWhere([
            'model_type' => self::className()
        ]);
    }

    public function assignTaskMail($sub)
    {
        EmailQueue::add([
            'model' => $this,
            'from' => \Yii::$app->user->identity->email,
            'to' => $this->email,
            'subject' => $sub,
            'html' => \Yii::$app->controller->renderPartial('../../mail/taskstatus', [
                'model' => $this
            ])
        
        ], true);
    }

    public function getSecurityRules()
    {
        return $this->hasMany(\app\modules\security\models\Rule::className(), [
            'user_id' => 'id'
        ]);
    }
}