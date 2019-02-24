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
 * @property string $name
 * @property string $logo_file
 * @property string $address
 * @property string $country
 * @property integer $state_id
 * @property integer $type_id
 * @property integer $create_user_id
 * @property string $create_time === Related data ===
 * @property Bank[] $banks
 * @property Profile[] $profiles
 * @property PmsClient[] $pmsClients
 */
namespace app\modules\company\models;

use app\models\Feed;
use Yii;
use app\modules\pms\models\Client;

class Company extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->name;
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
            "Small",
            "Medium",
            "Large"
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
            if (empty($this->create_user_id)) {
                $this->create_user_id = Yii::$app->user->id;
            }
            if (empty($this->create_time)) {
                $this->create_time = date('Y-m-d H:i:s');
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
                    'name',
                    'create_time'
                ],
                'required'
            ],
            [
                [
                    'state_id',
                    'type_id',
                    'create_user_id'
                ],
                'integer'
            ],
            [
                [
                    'create_time'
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
                    'name'
                ],
                'string',
                'max' => 256
            ],
            [
                [
                    'title',
                    'logo_file',
                    'address',
                    'country',
                    'name'
                ],
                'trim'
            ],
            [
                [
                    'title',
                    'name',
                ],
                'unique'
            ],
            [
                [
                    'name'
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
            'name' => Yii::t('app', 'Name'),
            'logo_file' => Yii::t('app', 'Logo File'),
            'address' => Yii::t('app', 'Address'),
            'country' => Yii::t('app', 'Country'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'create_user_id' => Yii::t('app', 'Create User'),
            'create_time' => Yii::t('app', 'Create Time')
        ];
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
    public function getClients()
    {
        return $this->hasMany(Client::className(), [
            'company_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
        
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
        $relations['PmsClients'] = [
            'pmsClients',
            'PmsClient',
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
        // Bank::deleteRelatedAll(['company_id'=>$this->id]);
        // Profile::deleteRelatedAll(['company_id'=>$this->id]);
        // PmsClient::deleteRelatedAll(['company_id'=>$this->id]);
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
        $json['name'] = $this->name;
        if (isset($this->logo_file))
            $json['logo_file'] = \Yii::$app->createAbsoluteUrl('company/download', array(
                'file' => $this->logo_file
            ));
        $json['address'] = $this->address;
        $json['country'] = $this->country;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['create_user_id'] = $this->create_user_id;
        $json['create_time'] = $this->create_time;
        if ($with_relations) {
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
            $model->name = $faker->text(10);
            $model->logo_file = $faker->text(10);
            $model->address = $faker->text(10);
            $model->country = $faker->text(10);
            $model->state_id = 0;
            $model->type_id = 0;
            $model->create_user_id = 1;
            $model->save();
        }
    }
}
