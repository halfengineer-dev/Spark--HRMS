<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_finance_projection".
 *
 * @property integer $id
 * @property string $date
 * @property integer $income
 * @property integer $expense
 * @property integer $currency_id
 * @property integer $state_id
 * @property integer $company_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property Company $company
 * @property User $createdBy
 * @property Currency $currency
 */
namespace app\modules\finance\models;

use app\models\Feed;
use app\models\User;
use app\modules\company\models\Company;
use Yii;
use yii\helpers\ArrayHelper;

class Projection extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->date;
    }

    public static function getCurrencyOptions()
    {
        return ArrayHelper::Map(Currency::findActive()->all(), 'id', 'name');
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

    public static function getCompanyOptions()
    {
        return ArrayHelper::Map(Company::findActive()->all(), 'id', 'title');
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = Yii::$app->user->id;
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
        return '{{%finance_projection}}';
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
                    'date',
                    'income',
                    'expense',
                    'currency_id'
                ],
                'required'
            ],
            [
                [
                    'date',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'date'
                ],
                'validateDate'
            ],
            [
                [
                    'income',
                    'expense',
                    'currency_id',
                    'state_id',
                    'company_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'company_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Company::className(),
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
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'created_by_id' => 'id'
                ]
            ],
            [
                [
                    'currency_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Currency::className(),
                'targetAttribute' => [
                    'currency_id' => 'id'
                ]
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
            'date' => Yii::t('app', 'Date'),
            'income' => Yii::t('app', 'Income'),
            'expense' => Yii::t('app', 'Expense'),
            'currency_id' => Yii::t('app', 'Currency'),
            'state_id' => Yii::t('app', 'State'),
            'company_id' => Yii::t('app', 'Company'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCompany()
    {
        return $this->hasOne(Company::className(), [
            'id' => 'company_id'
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
    public function getCurrency()
    {
        return $this->hasOne(Currency::className(), [
            'id' => 'currency_id'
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
        $relations['currency_id'] = [
            'currency',
            'Currency',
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
        $json['date'] = $this->date;
        $json['income'] = $this->income;
        $json['expense'] = $this->expense;
        $json['currency_id'] = $this->currency_id;
        $json['state_id'] = $this->state_id;
        $json['company_id'] = $this->company_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // company
            $list = $this->company;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['company'] = $relationData;
            } else {
                $json['Company'] = $list;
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
            // currency
            $list = $this->currency;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['currency'] = $relationData;
            } else {
                $json['Currency'] = $list;
            }
        }
        return $json;
    }

    public function getUrl($action = 'view', $id = null)
    {
        $params = [
            '/finance/' . $this->getControllerID() . '/' . $action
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
            
            $model->date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->income = $faker->text(10);
            $model->expense = $faker->text(10);
            $model->currency_id = 1;
            $model->state_id = 0;
            $model->company_id = 1;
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
                
                $model->date = isset($item['date']) ? $item['date'] : $faker->date($format = 'Y-m-d', $max = 'now');
                $model->income = isset($item['income']) ? $item['income'] :  $faker->text(10);
                $model->expense = isset($item['expense']) ? $item['expense'] :$faker->text(10);
                $model->currency_id = isset($item['currency_id']) ? $item['currency_id'] : 1;
                $model->state_id = self::STATE_ACTIVE;
                $model->company_id = isset($item['company_id']) ? $item['company_id'] : 1;
                
                $model->save();
            }
    }
    /**
     * Get Ammount reaned in each month
     *
     * @param integer $state
     * @param integer $created_by_id
     * @param string $dateAttribute
     * @return number[]
     */
    public static function monthly($state = null, $created_by_id = null, $dateAttribute = 'created_on')
    {
        $date = new \DateTime(date('Y-m'));
        
        $date->modify('-1 year');
        
        $count = [];
        $query = self::find();
        for ($i = 1; $i <= 12; $i ++) {
            $date->modify('+1 months');
            $month = $date->format('Y-m');
            
            $query->where([
                'like',
                'created_on',
                $month
            ]);
          
            if ($state !== null) {
                $state = is_array($state) ? $state : [
                    $state
                ];
                $query->andWhere([
                    'in',
                    'state_id',
                    $state
                ]);
            }
            $query->select('SUM(' . $created_by_id.  ') as subtotal');
            $query->groupBy('currency_id');
            $total = 0;
            foreach ($query->each() as $group) {
                $total += $group->subtotal;
            }
            $count[$month] = $total;
        }
        return $count;
    }
    
    public $subtotal;
    
    public function setPrevProjection()
    {
        $model = self::find()->orderBy(['id' => SORT_DESC ])->one();
        if( $model != null ){
            $this->date = $model->date;
            $this->income  = $model->income;
            $this->expense = $model->expense;
            $this->currency_id = $model->currency_id;
            $this->company_id = $model->company_id;
        }
        return $this;
    }
    
    public function validateDate(){
        
        $month = date('Y-m', strtotime($this->date));
     
        $date = new Projection();
        $date = Projection::find()->where([
            'like',
            'date',
            $month,
        ]);
        
        if( !$this->isNewRecord ){
            $date = Projection::find()->where([
            '!=',
            'id',
            $this->id
        ]);
        }
        if( $date->one() != null ){
            $this->addError('date','Project Projection is already added for this month and year.');
        }else{
            return true;
        }
    }
    public static function getProjectionAmount($date, $attribute ){
        $amount = 0;
        $model =  self::find()->where([
            'like',
            'date',
            $date,
        ])->one();
        if( $model != null ){
            if( $attribute == "project" ){
                $amount = $model->getExchangedAmount("project");
            }
            elseif( $attribute == "income" ){
                $amount = $model->getExchangedAmount("income");
            }
            elseif( $attribute == "expense" ){
                $amount = $model->getExchangedAmount("expense");
            }
        }
        
        return $amount;
    }
    public function getExchangedAmount($attribute = null, $auto = true)
    {
        $currency = 'USD';
        $amount = 0;
        if ($attribute == null) {
            if ($this->hasAttribute('amount'))
                $attribute = 'amount';
                if ($this->hasAttribute('ammount'))
                    $attribute = 'ammount';
        }
        
        $currency_model = null;
        if ($this->hasAttribute('currency_type') && isset($this->currency_type))
            $currency_model = Currency::getByType($this->currency_type);
            
            if ($this->hasAttribute('currency') && isset($this->currency))
                $currency_model = Currency::getByType($this->currency);
                
                if ($this->hasAttribute('currency_id') && isset($this->currency_id))
                    $currency_model = Currency::getByType($this->currency_id);
                    
                    if ($currency_model == null) {
                        $currency_model = Currency::getByName($currency);
                    }
                    $currency = $currency_model->name;
                    
                    $amount = isset($this->$attribute) ? $this->$attribute : 0;
                    
                    if ($auto && $currency !== 'USD') {
                        $amount = $amount / $currency_model->ex_rate;
                        $currency = 'USD';
                    }
                    
                    return round($amount);
    }
}
