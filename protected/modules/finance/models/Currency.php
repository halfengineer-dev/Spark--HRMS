<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_finance_currency".
 *
 * @property integer $id
 * @property string $name
 * @property string $symbol
 * @property double $ex_rate
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on === Related data ===
 * @property Projection[] $projections
 */
namespace app\modules\finance\models;

use app\models\Feed;
use app\modules\pms\models\Milestone;
use Yii;
use app\modules\pms\models\Invoice;
use yii\helpers\VarDumper;

class Currency extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->name;
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;
    
    const STATE_DRAFT = 3; 
    
    const STATE_PUBLISHED = 4;
    
    const STATE_ARCHIVED = 5;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_ACTIVE => "Active",
            self::STATE_DELETED => "Deleted",
            self::STATE_DRAFT => "Draft",
            self::STATE_PUBLISHED => "Published",
            self::STATE_ARCHIVED => "Archive"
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
            self::STATE_DELETED => "danger",
            self::STATE_DRAFT => "primary",
            self::STATE_PUBLISHED => "info",
            self::STATE_ARCHIVED => "warning"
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
            self::STATE_DELETED => "Delete",
            self::STATE_DRAFT => "Draft",
            self::STATE_PUBLISHED => "Published",
            self::STATE_ARCHIVED => "Archived"
        ];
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
        return '{{%finance_currency}}';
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
                    'type_id'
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
                    'name',
                    'symbol'
                ],
                'string',
                'max' => 512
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
     *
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
            'created_on' => Yii::t('app', 'Created On')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInvoices()
    {
        return $this->hasMany(Invoice::className(), [
            'currency_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMilestones()
    {
        return $this->hasMany(Milestone::className(), [
            'currency_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjections()
    {
        return $this->hasMany(Projection::className(), [
            'currency_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['Projections'] = [
            'projections',
            'Projection',
            'id',
            'currency_id'
        ];
        $relations['id'] = [
            'feeds',
            'Feed',
            'model_id'
        ];
        $relations['Invoices'] = [
            'invoices',
            'PInvoice',
            'id',
            'currency_id'
        ];
        $relations['Milestones'] = [
            'milestones',
            'Milestone',
            'id',
            'currency_id'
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
        // Projection::deleteRelatedAll(['currency_id'=>$this->id]);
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
        $json['name'] = $this->name;
        $json['symbol'] = $this->symbol;
        $json['ex_rate'] = $this->ex_rate;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['created_on'] = $this->created_on;
        if ($with_relations) {
            // projections
            $list = $this->projections;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['projections'] = $relationData;
            } else {
                $json['Projections'] = $list;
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

            $model->name = $faker->text(10);
            $model->symbol = $faker->text(10);
            $model->ex_rate = $faker->text(10);
            $model->state_id = 0;
            $model->type_id = 0;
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
                
                $model->name = isset($item['name']) ? $item['name'] :  $faker->text(10);
                $model->symbol = isset($item['symbol']) ? $item['symbol'] : $faker->text(10);
                $model->ex_rate = isset($item['ex_rate']) ? $item['ex_rate'] :$faker->text(10);
                $model->state_id = self::STATE_ACTIVE;
                $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
                
                $model->save();
            }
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
        $model = false; // Yii::$app->cache->get($name);

        if ($model == false) {
            $model = self::find()->where([
                'name' => $name,
                'state_id' => self::STATE_ACTIVE
            ])->one();
            Yii::$app->cache->set($name, $model);
        }
        return $model;
    }

    public static function sync()
    {
        $all = Currency::getActiveCurrencies();

        foreach ($all as $name) {
            $url = 'http://free.currencyconverterapi.com/api/v6/convert?compact=ultra&apiKey=d8f1e7df03d0d75a1115&q=USD_' . $name;

            $response = file_get_contents($url);
            $data = json_decode($response, true);

            if (isset($data['USD_' . $name])) {

                $model = Currency::getByName($name);

                $new_model = new Currency();
                $new_model->name = trim($name);

                $new_model->symbol = self::getCurrencySymbol($name);
                $new_model->ex_rate = $data['USD_' . $name];
                $new_model->state_id = self::STATE_ACTIVE;

                if ($new_model->save()) {

                    if ($model != null) {
                        VarDumper::dump($model);
                        $model->state_id = self::STATE_DELETED;
                        $model->updateAttributes([
                            'state_id'
                        ]);
                    }
                }
                self::log(VarDumper::dumpAsString($new_model->attributes));
            }
        }
    }

    public static function getCurrencySymbol($currencyCode, $locale = 'en_US')
    {
        $formatter = new \NumberFormatter($locale . '@currency=' . $currencyCode, \NumberFormatter::CURRENCY);
        return $formatter->getSymbol(\NumberFormatter::CURRENCY_SYMBOL);
    }

    public static function get_currency_symbol($string)
    {
        $format = new \NumberFormatter('en_US', \NumberFormatter::CURRENCY);
        $string = $format->formatCurrency(123456789, $string);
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
