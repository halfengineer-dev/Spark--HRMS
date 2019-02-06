<?php

/**
 * This is the model class for table "tbl_currency".
 *
 * @property integer $id
 * @property string $name
 * @property string $symbol
 * @property double $ex_rate
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property string $updated_on
 * @property integer $created_by_id
 
 * === Related data ===
 * @property User $createdBy
 * @property ProjectInvoice[] $projectInvoices
 * @property ProjectMilestone[] $projectMilestones
 */
namespace app\models;

use Yii;

class Currency extends \app\components\TActiveRecord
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
            self::STATE_DELETED => "Archived"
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
            self::STATE_INACTIVE => "primary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
        ];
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
        // return ArrayHelper::Map ( Type::findActive ()->all (), 'id', 'title' );
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getCreatedByOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
        // return ArrayHelper::Map ( CreatedBy::findActive ()->all (), 'id', 'title' );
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
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%currency}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'name',
                    'symbol'
                ],
                'required'
            ],
            [
                [
                    'ex_rate'
                ],
                'number'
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
                    'updated_on'
                ],
                'safe'
            ],
            [
                [
                    'name'
                ],
                'string',
                'max' => 16
            ],
            [
                [
                    'symbol'
                ],
                'string',
                'max' => 8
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
                    'name',
                    'symbol'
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
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'name' => Yii::t('app', 'Name'),
            'symbol' => Yii::t('app', 'Symbol'),
            'ex_rate' => Yii::t('app', 'Ex Rate'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'created_on' => Yii::t('app', 'Created On'),
            'updated_on' => Yii::t('app', 'Updated On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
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
    public function getProjectInvoices()
    {
        return $this->hasMany(ProjectInvoice::className(), [
            'currency_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjectMilestones()
    {
        return $this->hasMany(ProjectMilestone::className(), [
            'currency_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
        $relations['ProjectInvoices'] = [
            'projectInvoices',
            'ProjectInvoice',
            'id',
            'currency_id'
        ];
        $relations['ProjectMilestones'] = [
            'projectMilestones',
            'ProjectMilestone',
            'id',
            'currency_id'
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
        // ProjectInvoice::deleteRelatedAll(['currency_id'=>$this->id]);
        ProjectMilestone::deleteRelatedAll([
            'currency_id' => $this->id
        ]);
        return parent::beforeDelete();
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['name'] = $this->name;
        $json['symbol'] = $this->symbol;
        $json['ex_rate'] = $this->ex_rate;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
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
            // projectInvoices
            $list = $this->projectInvoices;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['projectInvoices'] = $relationData;
            } else {
                $json['ProjectInvoices'] = $list;
            }
            // projectMilestones
            $list = $this->projectMilestones;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['projectMilestones'] = $relationData;
            } else {
                $json['ProjectMilestones'] = $list;
            }
        }
        return $json;
    }

    public static function getByType($type)
    {
        if (is_numeric($type)) {
            $modelold = self::find()->where([
                'id' => $type
                // 'state_id' => self::STATE_PUBLISHED
            ]);
            $type = $modelold->name;
        }
        
        $model = Yii::$app->cache->get($type);
        
        if ($model == null) {
            $model = self::find()->where([
                'name' => $type,
                'state_id' => self::STATE_PUBLISHED
            ]);
            Yii::$app->cache->set($type, $model);
        }
        return $model;
    }

    public static function getByName($name = 'USD')
    {
        $model = Yii::$app->cache->get($name);
        
        if ($model == null) {
            $model = self::find()->where([
                'name' => $name,
                'state_id' => self::STATE_ACTIVE
            ]);
            Yii::$app->cache->set($name, $model);
        }
        return $model;
    }

    public static function sync()
    {
        $all = Currency::getActiveCurrencies();
        $url = 'http://api.fixer.io/latest?base=USD&symbols=' . implode(',', $all);
        
        $response = @file_get_contents($url);
        
        $data = json_decode($response);
        
        foreach ($all as $name) {
            
            if (isset($data->rates->$name)) {
                echo $data->rates->$name;
                $c_model = Currency::getByName($name);
                
                $new_model = new Currency();
                $new_model->name = trim($name);
                $format = new \NumberFormatter('en_US', \NumberFormatter::CURRENCY);
                
                $new_model->symbol = self::get_currency_symbol($format->formatCurrency(123456789, $name));
                $new_model->ex_rate = $data->rates->$name;
                $new_model->state_id = self::STATE_ACTIVE;
                $new_model->created_by_id = User::isAdmin();
                
                if (! $new_model->save()) {
                    print_R($new_model->getErrorsString());
                    exit();
                }
            }
        }
    }

    public static function get_currency_symbol($string)
    {
        $symbol = '';
        $length = mb_strlen($string, 'utf-8');
        for ($i = 0; $i < $length; $i ++) {
            $char = mb_substr($string, $i, 1, 'utf-8');
            if (! ctype_digit($char) && ! ctype_punct($char))
                $symbol .= $char;
        }
        return $symbol;
    }

    public static function getActiveCurrencies()
    {
        $all = self::find()->where([
            'state_id' => self::STATE_ACTIVE
        
        ])->all();
        
        if ($all == null)
            $all = [
                'USD',
                'AUD',
                'SGD',
                'EUR',
                'INR',
                'GBP'
            ];
        return $all;
    }
}
