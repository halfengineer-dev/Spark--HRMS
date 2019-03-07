<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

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
 * @property Profile[] $profiles
 * @property EmployeeProfile[] $employeeProfiles
 * @property FinanceExpense[] $financeExpenses
 * @property FinanceIncome[] $financeIncomes
 * @property FinanceProjection[] $financeProjections
 * @property PmsClient[] $pmsClients
 * @property PmsProject[] $pmsProjects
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

class Company extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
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

    public function getStateBadge()
    {
        $list = [
            self::STATE_INACTIVE => "default",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_INACTIVE => "Deactivate",
            self::STATE_ACTIVE => "Activate",
            self::STATE_DELETED => "Delete"
        ];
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
                $this->created_by_id = Yii::$app->user->id;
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
                    'created_on'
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
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'created_by_id' => 'id'
                ]
            ],
            [
                [
                    'title',
                    'logo_file',
                    'address',
                    'country',
                    'legal_name'
                ],
                'trim'
            ],
            [
                [
                    'legal_name'
                ],
                'app\components\TNameValidator'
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
            'legal_name' => Yii::t('app', 'Full Name'),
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
        return $this->hasMany(AssetDevice::className(), [
            'company_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), [
            'id' => 'created_by_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBanks()
    {
        return $this->hasMany(Bank::className(), [
            'company_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProfiles()
    {
        return $this->hasMany(Profile::className(), [
            'company_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmployeeProfiles()
    {
        return $this->hasMany(EmployeeProfile::className(), [
            'company_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFinanceExpenses()
    {
        return $this->hasMany(FinanceExpense::className(), [
            'company_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFinanceIncomes()
    {
        return $this->hasMany(FinanceIncome::className(), [
            'company_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFinanceProjections()
    {
        return $this->hasMany(FinanceProjection::className(), [
            'company_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsClients()
    {
        return $this->hasMany(PmsClient::className(), [
            'company_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPmsProjects()
    {
        return $this->hasMany(PmsProject::className(), [
            'company_id' => 'id'
        ]);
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
        $relations['Profiles'] = [
            'profiles',
            'Profile',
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
        return $relations;
    }

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
            return false;
        }
        // TODO : start here
        // AssetDevice::deleteRelatedAll(['company_id'=>$this->id]);
        // Bank::deleteRelatedAll(['company_id'=>$this->id]);
        // Profile::deleteRelatedAll(['company_id'=>$this->id]);
        // EmployeeProfile::deleteRelatedAll(['company_id'=>$this->id]);
        // FinanceExpense::deleteRelatedAll(['company_id'=>$this->id]);
        // FinanceIncome::deleteRelatedAll(['company_id'=>$this->id]);
        // FinanceProjection::deleteRelatedAll(['company_id'=>$this->id]);
        // PmsClient::deleteRelatedAll(['company_id'=>$this->id]);
        // PmsProject::deleteRelatedAll(['company_id'=>$this->id]);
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
                $json['AssetDevices'] = $list;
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
                $json['CreatedBy'] = $list;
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
            // employeeProfiles
            $list = $this->employeeProfiles;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['employeeProfiles'] = $relationData;
            } else {
                $json['EmployeeProfiles'] = $list;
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
                $json['FinanceExpenses'] = $list;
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
                $json['FinanceIncomes'] = $list;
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
                $json['FinanceProjections'] = $list;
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
                $json['PmsClients'] = $list;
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
                $json['PmsProjects'] = $list;
            }
        }
        return $json;
    }

    public function getUrl($action = 'view', $id = null)
    {
        $params = [
            '/company/' . $this->getControllerID() . '/' . $action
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
            
            $model->title = $faker->text(10);
            $model->legal_name = $faker->name;
            $model->logo_file = $faker->text(10);
            $model->address = $faker->text(10);
            $model->country = $faker->text(10);
            $model->state_id = 0;
            $model->type_id = 0;
            $model->save();
        }
    }
}
