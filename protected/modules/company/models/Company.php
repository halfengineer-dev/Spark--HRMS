<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
namespace app\modules\company\models;

use app\models\User;
use app\modules\asset\models\Device as AssetDevice;
use app\modules\employee\models\Profile as EmployeeProfile;
use app\modules\finance\models\Expense as FinanceExpense;
use app\modules\finance\models\Income as FinanceIncome;
use app\modules\finance\models\Projection as FinanceProjection;
use app\modules\pms\models\Client as PmsClient;
use app\modules\pms\models\Project as PmsProject;
use Yii;
use app\models\File;
use app\components\helpers\World;

/**
 * This is the model class for table "tbl_company".
 *
 * @property integer $id
 * @property string $title
 * @property string $legal_name
 * @property string $logo_file
 * @property string $address
 * @property string $country
 * @property integer $state_id
 * @property integer $type_id
 * @property integer $created_by_id
 * @property string $created_on === Related data ===
 * @property AssetDevice[] $assetDevices
 * @property User $createdBy
 * @property Bank[] $banks
 * @property Branch[] $branches
 * @property Contact[] $contacts
 * @property Identity[] $entities
 * @property EmployeeProfile[] $employeeProfiles
 * @property FinanceExpense[] $financeExpenses
 * @property FinanceIncome[] $financeIncomes
 * @property FinanceProjection[] $financeProjections
 * @property PmsClient[] $pmsClients
 * @property PmsProject[] $pmsProjects
 */
class Company extends \app\components\TActiveRecord
{

    public $user_id;

    public function __toString()
    {
        return (string) $this->legal_name ?? $this->title;
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    const ALL_COMPANY = 0;

    const MAIN_COMPANY = 1;

    const OZVID_COMPANY = 3;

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
    

    public static function getTypeOptions()
    {
        return [
            "Startup",
            "Coporation",
            "individual"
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
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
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
        return '{{%company}}';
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
                    'legal_name',
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'state_id',
                    'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on',
                    'user_id'
                ],
                'safe'
            ],
            [
                [
                    'title',
                    'logo_file',
                    'address',
                    'country'
                ],
                'string',
                'max' => 255
            ],
            [
                [
                    'legal_name'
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
                    'title',
                    'address',
                    'country',
                    'legal_name'
                ],
                'trim'
            ],
            [

                'legal_name',
                'match',
                'pattern' => "/^(?:[\d,\/().]*[a-zA-Z][a-zA-Z\d,\/()\s&_.]*)?$/",
                'message' => 'Company name is invalid'
            ],
            [
                [
                    'title'
                ],
                'unique'
            ],
            [
                [
                    'logo_file'
                ],
                'file',
                'skipOnEmpty' => true,
                'extensions' => 'png, jpg,jpeg'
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
            'legal_name' => Yii::t('app', 'Legal Name'),
            'logo_file' => Yii::t('app', 'Logo File'),
            'address' => Yii::t('app', 'Address'),
            'country' => Yii::t('app', 'Country'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssetDevices()
    {
        return $this->hasMany(AssetDevice::class, [
            'company_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPolicies()
    {
        return $this->hasMany(GroupHealthPolicy::class, [
            'company_id' => 'id'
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

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBanks()
    {
        return $this->hasMany(Bank::class, [
            'company_id' => 'id'
        ])->active();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBranches()
    {
        return $this->hasMany(Branch::class, [
            'company_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getContacts()
    {
        return $this->hasMany(Contact::class, [
            'company_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveContact()
    {
        return $this->getContacts()
            ->active()
            ->one();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEntities()
    {
        return $this->hasMany(Identity::class, [
            'company_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveEntity()
    {
        return $this->getEntities()
            ->active()
            ->one();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmployeeProfiles()
    {
        return $this->hasMany(EmployeeProfile::class, [
            'company_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFinanceExpenses()
    {
        return $this->hasMany(FinanceExpense::class, [
            'company_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFinanceIncomes()
    {
        return $this->hasMany(FinanceIncome::class, [
            'company_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFinanceProjections()
    {
        return $this->hasMany(FinanceProjection::class, [
            'company_id' => 'id'
        ]);
    }

    public function getFinanceBalance()
    {
        $total = 0;
        foreach ($this->banks as $bank) {
            $total += $bank->getBalance();
        }
        return $total;
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsClients()
    {
        return $this->hasMany(PmsClient::class, [
            'company_id' => 'id'
        ]);
    }

    public function getClientsCount()
    {
        return $this->getPmsClients()->count();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsProjects()
    {
        return $this->hasMany(PmsProject::class, [
            'company_id' => 'id'
        ]);
    }

    public function getProjectsCount()
    {
        return $this->getPmsProjects()->count();
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['AssetDevices'] = [
            'assetDevices',
            'AssetDevice',
            'id',
            'company_id'
        ];
        $relations['Banks'] = [
            'banks',
            'Bank',
            'id',
            'company_id'
        ];
        $relations['Branches'] = [
            'branches',
            'Branch',
            'id',
            'company_id'
        ];
        $relations['Contacts'] = [
            'contacts',
            'Contact',
            'id',
            'company_id'
        ];
        $relations['Entities'] = [
            'entities',
            'Identity',
            'id',
            'company_id'
        ];
        $relations['EmployeeProfiles'] = [
            'employeeProfiles',
            'EmployeeProfile',
            'id',
            'company_id'
        ];
        $relations['FinanceExpenses'] = [
            'financeExpenses',
            'FinanceExpense',
            'id',
            'company_id'
        ];
        $relations['FinanceIncomes'] = [
            'financeIncomes',
            'FinanceIncome',
            'id',
            'company_id'
        ];
        $relations['FinanceProjections'] = [
            'financeProjections',
            'FinanceProjection',
            'id',
            'company_id'
        ];
        $relations['PmsClients'] = [
            'pmsClients',
            'PmsClient',
            'id',
            'company_id'
        ];
        $relations['PmsProjects'] = [
            'pmsProjects',
            'PmsProject',
            'id',
            'company_id'
        ];
        $relations['feeds'] = [
            'feeds',
            'Feed',
            'model_id'
        ];
        $relations['policies'] = [
            'policies',
            'GroupHealthPolicy',
            'company_id'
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
        return $relations;
    }

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
            return false;
        }
        // TODO : start here
        AssetDevice::deleteRelatedAll([
            'company_id' => $this->id
        ]);
        Bank::deleteRelatedAll([
            'company_id' => $this->id
        ]);
        Branch::deleteRelatedAll([
            'company_id' => $this->id
        ]);
        Contact::deleteRelatedAll([
            'company_id' => $this->id
        ]);
        Identity::deleteRelatedAll([
            'company_id' => $this->id
        ]);
        EmployeeProfile::deleteRelatedAll([
            'company_id' => $this->id
        ]);
        FinanceExpense::deleteRelatedAll([
            'company_id' => $this->id
        ]);
        FinanceIncome::deleteRelatedAll([
            'company_id' => $this->id
        ]);
        FinanceProjection::deleteRelatedAll([
            'company_id' => $this->id
        ]);
        PmsClient::deleteRelatedAll([
            'company_id' => $this->id
        ]);
        PmsProject::deleteRelatedAll([
            'company_id' => $this->id
        ]);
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
        $json['legal_name'] = $this->legal_name;
        if (isset($this->logo_file))
            $json['logo_file'] = \Yii::$app->createAbsoluteUrl('company/download', array(
                'file' => $this->logo_file
            ));
        $json['address'] = $this->address;
        $json['country'] = $this->country;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['created_by_id'] = $this->created_by_id;
        $json['created_on'] = $this->created_on;
        if ($with_relations) {
            // assetDevices
            $list = $this->assetDevices;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['assetDevices'] = $relationData;
            } else {
                $json['assetDevices'] = $list;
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
            // branches
            $list = $this->branches;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['branches'] = $relationData;
            } else {
                $json['branches'] = $list;
            }
            // contacts
            $list = $this->contacts;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['contacts'] = $relationData;
            } else {
                $json['contacts'] = $list;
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
                $json['entities'] = $list;
            }
            // employeeProfiles
            $list = $this->employeeProfiles;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['employeeProfiles'] = $relationData;
            } else {
                $json['employeeProfiles'] = $list;
            }
            // financeExpenses
            $list = $this->financeExpenses;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['financeExpenses'] = $relationData;
            } else {
                $json['financeExpenses'] = $list;
            }
            // financeIncomes
            $list = $this->financeIncomes;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['financeIncomes'] = $relationData;
            } else {
                $json['financeIncomes'] = $list;
            }
            // financeProjections
            $list = $this->financeProjections;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['financeProjections'] = $relationData;
            } else {
                $json['financeProjections'] = $list;
            }
            // pmsClients
            $list = $this->pmsClients;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['pmsClients'] = $relationData;
            } else {
                $json['pmsClients'] = $list;
            }
            // pmsProjects
            $list = $this->pmsProjects;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['pmsProjects'] = $relationData;
            } else {
                $json['pmsProjects'] = $list;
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
        $types = array_keys(self::getTypeOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->legal_name = $faker->name;
            $model->logo_file = $faker->text(10);
            $model->address = $faker->address;
            $model->country = $faker->country;
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->type_id = $types[rand(0, count($types) - 1)];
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

            $model->legal_name = isset($item['legal_name']) ? $item['legal_name'] : $faker->name;

            $model->logo_file = isset($item['logo_file']) ? $item['logo_file'] : null;

            $model->address = isset($item['address']) ? $item['address'] : $faker->text(10);

            $model->country = isset($item['country']) ? $item['country'] : $faker->text(10);
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->save();
        }
    }

    public function getImagePath()
    {
        $logo_file = null;
        if (is_numeric($this->logo_file)) {
            $file = File::findOne($this->logo_file);
            if (! empty($file)) {
                $logo_file = $file->getDownloadedPath();
            }
        }
        if (! empty($this->files)) {
            $logo_file = $this->files[0]->getDownloadedPath();
        }
        return $logo_file;
    }

    public function getImageUrl($thumbnail = false)
    {
        $params = [
            $this->getControllerID() . '/image'
        ];
        $params['id'] = $this->id;

        if ($thumbnail)
            $params['thumbnail'] = is_numeric($thumbnail) ? $thumbnail : 100;

        return Yii::$app->getUrlManager()->createUrl($params);
    }

    public function isAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }
        if (User::hasDepartment('HR') && User::hasRankGreaterThan(5000)) {
            return true;
        }
        if (User::hasDepartment('Finance') && User::hasRankGreaterThan(5000)) {
            return true;
        }

        return false;
    }

    public static function getCountryOptions()
    {
        $countries = World::countries();
        return array_combine($countries, $countries);
    }

    public function getCountry()
    {
        if (! is_numeric($this->country)) {
            return $this->country;
        }
        $countries = array_values(World::countries());
        return $countries[$this->country];
    }
}
