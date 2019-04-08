<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_attendance_event".
 *
 * @property integer $id
 * @property integer $event_type_id
 * @property string $date
 * @property string $time
 * @property integer $machine_event_id
 * @property integer $user_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property User $user
 */
namespace app\modules\attendance\models;

use app\models\Feed;
use app\models\User;
use Yii;
use yii\helpers\ArrayHelper;

class Event extends \app\components\TActiveRecord
{

    const MACHINE_TYPE_IN = 0;

    const MACHINE_TYPE_OUT = 1;

    const TYPE_ALLOWED = 0;

    const TYPE_NOT_ALLOWED = 1;

    public function __toString()
    {
        return (string) $this->event_type_id;
    }

    public static function getEventTypeOptions()
    {
        return [
            self::TYPE_ALLOWED => "Allowed",
            self::TYPE_NOT_ALLOWED => "Not Allowed"
        ];
    }

    public function getEventType()
    {
        $list = self::getEventTypeOptions();
        return isset($list[$this->event_type_id]) ? $list[$this->event_type_id] : 'Not Defined';
    }

    public static function getMachineEventOptions()
    {
        return [
            self::MACHINE_TYPE_IN => "In",
            self::MACHINE_TYPE_OUT => "Out"
        ];
    }

    public function getMachineEvent()
    {
        $list = self::getMachineEventOptions();
        return isset($list[$this->machine_event_id]) ? $list[$this->machine_event_id] : 'Not Defined';
    }

    public static function getUserOptions()
    {
        return ArrayHelper::Map(User::findActive()->all(), 'id', 'full_name');
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->user_id)) {
                $this->user_id = Yii::$app->user->id;
            }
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
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%attendance_event}}';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [
                [
                    'event_type_id',
                    'date',
                    'time',
                    'machine_event_id',
                    'user_id',
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'event_type_id',
                    'machine_event_id',
                    'user_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'date',
                    'time',
                    'created_on'
                ],
                'safe'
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
                    'user_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'user_id' => 'id'
                ]
            ],
            [
                [
                    'event_type_id'
                ],
                'in',
                'range' => array_keys(self::getEventTypeOptions())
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
            'event_type_id' => Yii::t('app', 'Event Type'),
            'date' => Yii::t('app', 'Date'),
            'time' => Yii::t('app', 'Time'),
            'machine_event_id' => Yii::t('app', 'Machine Event'),
            'user_id' => Yii::t('app', 'User'),
            'created_on' => Yii::t('app', 'Created On'),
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
    public function getUser()
    {
        return $this->hasOne(User::className(), [
            'id' => 'user_id'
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
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['user_id'] = [
            'user',
            'User',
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
        $json['event_type_id'] = $this->event_type_id;
        $json['date'] = $this->date;
        $json['time'] = $this->time;
        $json['machine_event_id'] = $this->machine_event_id;
        $json['user_id'] = $this->user_id;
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
            // user
            $list = $this->user;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['user'] = $relationData;
            } else {
                $json['User'] = $list;
            }
        }
        return $json;
    }

    public function getUrl($action = 'view', $id = null)
    {
        $params = [
            '/attendance/' . $this->getControllerID() . '/' . $action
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
            
            $model->event_type_id = 0;
            $model->date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->time = $faker->time($format = 'H:i:s', $max = 'now');
            $model->machine_event_id = 1;
            $model->user_id = 1;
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
                
                $model->event_type_id = isset($item['event_type_id']) ? $item['event_type_id'] : 0;
                $model->date = isset($item['date']) ? $item['date'] : $faker->date($format = 'Y-m-d', $max = 'now');
                $model->time = isset($item['time']) ? $item['time'] : $faker->date($format = 'Y-m-d', $max = 'now');
                $model->machine_event_id = isset($item['machine_event_id']) ? $item['machine_event_id'] : 1;
                $model->user_id = isset($item['user_id']) ? $item['user_id'] : 1;
                
                $model->save();
            }
    }
}
