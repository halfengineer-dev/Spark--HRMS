<?php
/**
*@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
*@author    : Shiv Charan Panjeta < shiv@toxsl.com >
*/
 

/**
* This is the model class for table "tbl_employee_identity".
*
    * @property integer $id
    * @property string $adhaar_number
    * @property string $contact_no
    * @property string $passport_no
    * @property string $pan_number
    * @property string $epf_number
    * @property string $esi_number
    * @property string $create_time
    * @property integer $employee_id
    * @property integer $create_user_id

* === Related data ===
    * @property User $createUser
    * @property Profile $employee
    */

namespace app\modules\employee\models;

use app\models\Feed;
use app\models\User;
use Yii;

class Identity extends \app\components\TActiveRecord
{
	public  function __toString()
	{
		return (string)$this->adhaar_number;
	}
public static function getEmployeeOptions()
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
		return '{{%employee_identity}}';
	}

	/**
	* @inheritdoc
	*/
	public function rules()
	{
		return [
            [['adhaar_number', 'contact_no', 'employee_id', 'create_user_id'], 'required'],
            [['create_time'], 'safe'],
            [['employee_id', 'create_user_id'], 'integer'],
            [['adhaar_number', 'passport_no'], 'string', 'max' => 255],
            [['contact_no'], 'string', 'max' => 20],
            [['pan_number', 'epf_number', 'esi_number'], 'string', 'max' => 256],
            [['create_user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['create_user_id' => 'id']],
            [['employee_id'], 'exist', 'skipOnError' => true, 'targetClass' => Profile::className(), 'targetAttribute' => ['employee_id' => 'id']],
            [['adhaar_number', 'passport_no', 'contact_no', 'pan_number', 'epf_number', 'esi_number'], 'trim']
        ];
	}

	/**
	* @inheritdoc
	*/


	public function attributeLabels()
	{
		return [
				    'id' => Yii::t('app', 'ID'),
				    'adhaar_number' => Yii::t('app', 'Adhaar Number'),
				    'contact_no' => Yii::t('app', 'Contact No'),
				    'passport_no' => Yii::t('app', 'Passport No'),
				    'pan_number' => Yii::t('app', 'Pan Number'),
				    'epf_number' => Yii::t('app', 'Epf Number'),
				    'esi_number' => Yii::t('app', 'Esi Number'),
				    'create_time' => Yii::t('app', 'Create Time'),
				    'employee_id' => Yii::t('app', 'Employee'),
				    'create_user_id' => Yii::t('app', 'Create User'),
				];
	}

    /**
    * @return \yii\db\ActiveQuery
    */
    public function getCreateUser()
    {
    	return $this->hasOne(User::className(), ['id' => 'create_user_id']);
    }

    /**
    * @return \yii\db\ActiveQuery
    */
    public function getEmployee()
    {
    	return $this->hasOne(Profile::className(), ['id' => 'employee_id']);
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
		$relations['create_user_id'] = ['createUser','User','id'];
		$relations['employee_id'] = ['employee','Profile','id'];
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
			$json['adhaar_number'] 	= $this->adhaar_number;
			$json['contact_no'] 	= $this->contact_no;
			$json['passport_no'] 	= $this->passport_no;
			$json['pan_number'] 	= $this->pan_number;
			$json['epf_number'] 	= $this->epf_number;
			$json['esi_number'] 	= $this->esi_number;
			$json['create_time'] 	= $this->create_time;
			$json['employee_id'] 	= $this->employee_id;
			$json['create_user_id'] 	= $this->create_user_id;
			if ($with_relations)
		    {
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
				// employee
				$list = $this->employee;

				if ( is_array($list))
				{
					$relationData = [];
					foreach( $list as $item)
					{
						$relationData [] 	= $item->asJson();
					}
					$json['employee'] 	= $relationData;
				}
				else
				{
					$json['Employee'] 	= $list;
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
            
						$model->adhaar_number = $faker->text(10);
			$model->contact_no = $faker->text(10);
			$model->passport_no = $faker->text(10);
			$model->pan_number = $faker->text(10);
			$model->epf_number = $faker->text(10);
			$model->esi_number = $faker->text(10);
			$model->employee_id = 1;
			$model->create_user_id = 1;
        	$model->save();
        }
	}
}
