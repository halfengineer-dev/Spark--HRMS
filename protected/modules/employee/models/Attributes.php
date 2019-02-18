<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_employee_attributes".
 *
 * @property integer $id
 * @property string $activities
 * @property string $hobbies
 * @property string $intrests
 * @property string $positive_strenghts
 * @property string $negative_strengths
 * @property string $achivements
 * @property string $goal_in_life
 * @property string $create_time
 * @property integer $created_by_id
 * @property integer $employee_id === Related data ===
 * @property User $createdBy
 * @property Profile $employee
 */
namespace app\modules\employee\models;

use app\models\Feed;
use app\models\User;
use Yii;

class Attributes extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->activities;
    }

    public static function getEmployeeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->create_time)) {
                $this->create_time = date('Y-m-d H:i:s');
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
        return '{{%employee_attributes}}';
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
                    'positive_strenghts',
                    'negative_strengths',
                    'achivements',
                    'created_by_id',
                    'employee_id'
                ],
                'required'
            ],
            [
                [
                    'create_time'
                ],
                'safe'
            ],
            [
                [
                    'created_by_id',
                    'employee_id'
                ],
                'integer'
            ],
            [
                [
                    'activities',
                    'hobbies',
                    'intrests',
                    'positive_strenghts',
                    'negative_strengths',
                    'achivements'
                ],
                'string',
                'max' => 1024
            ],
            [
                [
                    'goal_in_life'
                ],
                'string',
                'max' => 255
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
                    'employee_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Profile::className(),
                'targetAttribute' => [
                    'employee_id' => 'id'
                ]
            ],
            [
                [
                    'activities',
                    'hobbies',
                    'intrests',
                    'positive_strenghts',
                    'negative_strengths',
                    'achivements',
                    'goal_in_life'
                ],
                'trim'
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
            'activities' => Yii::t('app', 'Activities'),
            'hobbies' => Yii::t('app', 'Hobbies'),
            'intrests' => Yii::t('app', 'Intrests'),
            'positive_strenghts' => Yii::t('app', 'Positive Strenghts'),
            'negative_strengths' => Yii::t('app', 'Negative Strengths'),
            'achivements' => Yii::t('app', 'Achivements'),
            'goal_in_life' => Yii::t('app', 'Goal In Life'),
            'create_time' => Yii::t('app', 'Create Time'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'employee_id' => Yii::t('app', 'Employee')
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
    public function getEmployee()
    {
        return $this->hasOne(Profile::className(), [
            'id' => 'employee_id'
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
        $relations['employee_id'] = [
            'employee',
            'Profile',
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
        $json['activities'] = $this->activities;
        $json['hobbies'] = $this->hobbies;
        $json['intrests'] = $this->intrests;
        $json['positive_strenghts'] = $this->positive_strenghts;
        $json['negative_strengths'] = $this->negative_strengths;
        $json['achivements'] = $this->achivements;
        $json['goal_in_life'] = $this->goal_in_life;
        $json['create_time'] = $this->create_time;
        $json['created_by_id'] = $this->created_by_id;
        $json['employee_id'] = $this->employee_id;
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
            // employee
            $list = $this->employee;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['employee'] = $relationData;
            } else {
                $json['Employee'] = $list;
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
            
            $model->activities = $faker->text(10);
            $model->hobbies = $faker->text(10);
            $model->intrests = $faker->text(10);
            $model->positive_strenghts = $faker->text(10);
            $model->negative_strengths = $faker->text(10);
            $model->achivements = $faker->text(10);
            $model->goal_in_life = $faker->text(10);
            $model->employee_id = 1;
            $model->save();
        }
    }
}
