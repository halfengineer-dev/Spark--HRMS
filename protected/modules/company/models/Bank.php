<?php
/**
*@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
*@author    : Shiv Charan Panjeta < shiv@toxsl.com >
*/
 

/**
* This is the model class for table "tbl_company_bank".
*
    * @property integer $id
    * @property string $title
    * @property string $debit_account_no
    * @property string $swift_code
    * @property string $ifsc_code
    * @property string $branch
    * @property string $address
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

class Bank extends \app\components\TActiveRecord
{
	public  function __toString()
	{
		return (string)$this->title;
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
		return '{{%company_bank}}';
	}

	/**
	* @inheritdoc
	*/
	public function rules()
	{
		return [
            [['title', 'debit_account_no', 'swift_code', 'ifsc_code', 'branch', 'address', 'create_time', 'company_id', 'create_user_id'], 'required'],
            [['type_id', 'state_id', 'company_id', 'create_user_id'], 'integer'],
            [['create_time'], 'safe'],
            [['title', 'debit_account_no', 'swift_code', 'ifsc_code', 'branch', 'address'], 'string', 'max' => 255],
            [['company_id'], 'exist', 'skipOnError' => true, 'targetClass' => Company::className(), 'targetAttribute' => ['company_id' => 'id']],
            [['create_user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['create_user_id' => 'id']],
            [['title', 'debit_account_no', 'swift_code', 'ifsc_code', 'branch', 'address'], 'trim'],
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
				    'title' => Yii::t('app', 'Title'),
				    'debit_account_no' => Yii::t('app', 'Debit Account No'),
				    'swift_code' => Yii::t('app', 'Swift Code'),
				    'ifsc_code' => Yii::t('app', 'Ifsc Code'),
				    'branch' => Yii::t('app', 'Branch'),
				    'address' => Yii::t('app', 'Address'),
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
			$json['title'] 	= $this->title;
			$json['debit_account_no'] 	= $this->debit_account_no;
			$json['swift_code'] 	= $this->swift_code;
			$json['ifsc_code'] 	= $this->ifsc_code;
			$json['branch'] 	= $this->branch;
			$json['address'] 	= $this->address;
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
            
						$model->title = $faker->text(10);
			$model->debit_account_no = $faker->text(10);
			$model->swift_code = $faker->text(10);
			$model->ifsc_code = $faker->text(10);
			$model->branch = $faker->text(10);
			$model->address = $faker->text(10);
			$model->type_id = 0;
			$model->state_id = 0;
			$model->company_id = 1;
			$model->create_user_id = 1;
        	$model->save();
        }
	}
}
