<?php
/**
*@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
*@author    : Shiv Charan Panjeta < shiv@toxsl.com >
*/
 

/**
* This is the model class for table "tbl_company_profile".
*
    * @property integer $id
    * @property string $domain
    * @property string $website
    * @property string $landline_no
    * @property string $mobile_no
    * @property string $hr_email
    * @property string $description
    * @property integer $type_id
    * @property integer $state_id
    * @property string $create_time
    * @property integer $company_id
    * @property integer $create_user_id

* === Related data ===
    * @property Company $company
    * @property User $createUser
    */

namespace app\modules\company\models;

use Yii;
use app\models\Feed;
use app\models\Company;
use app\models\User;

use yii\helpers\ArrayHelper;

class Profile extends \app\components\TActiveRecord
{
	public  function __toString()
	{
		return (string)$this->domain;
	}
public static function getTypeOptions()
	{
		return ["TYPE1","TYPE2","TYPE3"];
				}

	 	public function getType()
	{
		$list = self::getTypeOptions();
		return isset($list [$this->type_id])?$list [$this->type_id]:'Not Defined';

	}
				const STATE_INACTIVE 	= 0;
	const STATE_ACTIVE	 	= 1;
	const STATE_DELETED 	= 2;

	public static function getStateOptions()
	{
		return [
				self::STATE_INACTIVE		=> "New",
				self::STATE_ACTIVE 			=> "Active" ,
				self::STATE_DELETED 		=> "Deleted",
		];
	}
	public function getState()
	{
		$list = self::getStateOptions();
		return isset($list [$this->state_id])?$list [$this->state_id]:'Not Defined';

	}
	public function getStateBadge()
	{
		$list = [
				self::STATE_INACTIVE 		=> "default",
				self::STATE_ACTIVE 			=> "success" ,
				self::STATE_DELETED 		=> "danger",
		];
		return isset($list[$this->state_id])?\yii\helpers\Html::tag('span', $this->getState(), ['class' => 'label label-' . $list[$this->state_id]]):'Not Defined';
	}
    public static function getActionOptions()
    {
        return [
            self::STATE_INACTIVE => "Deactivate",
            self::STATE_ACTIVE => "Activate",
            self::STATE_DELETED => "Delete"
        ];
    }

		public static function getCompanyOptions()
	{
		return ["TYPE1","TYPE2","TYPE3"];
				}

			public static function getCreateUserOptions()
	{
		return ["TYPE1","TYPE2","TYPE3"];
				}

			public function beforeValidate()
	{
		if($this->isNewRecord)
		{
				if ( empty( $this->create_time )){ $this->create_time = date( 'Y-m-d H:i:s');}
				if ( empty( $this->create_user_id )){ $this->create_user_id = Yii::$app->user->id;}
			}else{
					}
		return parent::beforeValidate();
	}


	/**
	* @inheritdoc
	*/
	public static function tableName()
	{
		return '{{%company_profile}}';
	}

	/**
	* @inheritdoc
	*/
	public function rules()
	{
		return [
            [['domain', 'website', 'landline_no', 'hr_email', 'create_time', 'company_id', 'create_user_id'], 'required'],
            [['description'], 'string'],
            [['type_id', 'state_id', 'company_id', 'create_user_id'], 'integer'],
            [['create_time'], 'safe'],
            [['domain', 'website', 'landline_no', 'mobile_no', 'hr_email'], 'string', 'max' => 255],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Company::className(), 'targetAttribute' => ['company_id' => 'id']],
            [['create_user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['create_user_id' => 'id']],
            [['domain', 'website', 'landline_no', 'mobile_no', 'hr_email'], 'trim'],
            [['type_id'], 'in', 'range' => array_keys (self::getTypeOptions())],
            [['state_id'], 'in', 'range' => array_keys(self::getStateOptions())]
        ];
	}

	/**
	* @inheritdoc
	*/


	public function attributeLabels()
	{
		return [
				    'id' => Yii::t('app', 'ID'),
				    'domain' => Yii::t('app', 'Domain'),
				    'website' => Yii::t('app', 'Website'),
				    'landline_no' => Yii::t('app', 'Landline No'),
				    'mobile_no' => Yii::t('app', 'Mobile No'),
				    'hr_email' => Yii::t('app', 'Hr Email'),
				    'description' => Yii::t('app', 'Description'),
				    'type_id' => Yii::t('app', 'Type'),
				    'state_id' => Yii::t('app', 'State'),
				    'create_time' => Yii::t('app', 'Create Time'),
				    'company_id' => Yii::t('app', 'Company'),
				    'create_user_id' => Yii::t('app', 'Create User'),
				];
	}

    /**
    * @return \yii\db\ActiveQuery
    */
    public function getCompany()
    {
    	return $this->hasOne(Company::className(), ['id' => 'company_id']);
    }

    /**
    * @return \yii\db\ActiveQuery
    */
    public function getCreateUser()
    {
    	return $this->hasOne(User::className(), ['id' => 'create_user_id']);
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
		$relations['company_id'] = ['company','Company','id'];
		$relations['create_user_id'] = ['createUser','User','id'];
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

	public function beforeDelete() {
	    if (! parent::beforeDelete()) {
            return false;
        }
        //TODO : start here
		return parent::beforeDelete ();
	}
	
  	public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        //TODO : start here
        
        return true;
    }
    public function asJson($with_relations=false)
	{
		$json = [];
			$json['id'] 	= $this->id;
			$json['domain'] 	= $this->domain;
			$json['website'] 	= $this->website;
			$json['landline_no'] 	= $this->landline_no;
			$json['mobile_no'] 	= $this->mobile_no;
			$json['hr_email'] 	= $this->hr_email;
			$json['description'] 	= $this->description;
			$json['type_id'] 	= $this->type_id;
			$json['state_id'] 	= $this->state_id;
			$json['create_time'] 	= $this->create_time;
			$json['company_id'] 	= $this->company_id;
			$json['create_user_id'] 	= $this->create_user_id;
			if ($with_relations)
		    {
				// company
				$list = $this->company;

				if ( is_array($list))
				{
					$relationData = [];
					foreach( $list as $item)
					{
						$relationData [] 	= $item->asJson();
					}
					$json['company'] 	= $relationData;
				}
				else
				{
					$json['Company'] 	= $list;
				}
				// createUser
				$list = $this->createUser;

				if ( is_array($list))
				{
					$relationData = [];
					foreach( $list as $item)
					{
						$relationData [] 	= $item->asJson();
					}
					$json['createUser'] 	= $relationData;
				}
				else
				{
					$json['CreateUser'] 	= $list;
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
            
						$model->domain = $faker->text(10);
			$model->website = $faker->text(10);
			$model->landline_no = $faker->text(10);
			$model->mobile_no = $faker->text(10);
			$model->hr_email = $faker->text(10);
			$model->description = $faker->text;
			$model->type_id = 0;
			$model->state_id = 0;
			$model->company_id = 1;
			$model->create_user_id = 1;
        	$model->save();
        }
	}
}
