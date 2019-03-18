<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_training_feedback".
 *
 * @property integer $id
 * @property integer $knowledge
 * @property integer $content
 * @property integer $communication
 * @property integer $confidence
 * @property string $comment
 * @property integer $state_id
 * @property integer $training_id
 * @property integer $created_by_id
 * @property string $created_on === Related data ===
 * @property User $createdBy
 * @property Session $training
 */
namespace app\modules\training\models;

use app\models\User;
use Yii;

class Feedback extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->knowledge;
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

    public static function getTrainingOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
        // return ArrayHelper::Map ( Session::findActive ()->all (), 'id', 'title' );
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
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
        return '{{%training_feedback}}';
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
                    'knowledge',
                    'content',
                    'communication',
                    'confidence',
                    'state_id',
                    'training_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'comment'
                ],
                'string'
            ],
            [
                [
                    'training_id',
                    'created_by_id',
                    'created_on'
                ],
                'required'
            ],
            [
                [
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
                    'training_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Session::className(),
                'targetAttribute' => [
                    'training_id' => 'id'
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
            'knowledge' => Yii::t('app', 'Knowledge'),
            'content' => Yii::t('app', 'Content'),
            'communication' => Yii::t('app', 'Communication'),
            'confidence' => Yii::t('app', 'Confidence'),
            'comment' => Yii::t('app', 'Comment'),
            'state_id' => Yii::t('app', 'State'),
            'training_id' => Yii::t('app', 'Training'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On')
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
    public function getTraining()
    {
        return $this->hasOne(Session::className(), [
            'id' => 'training_id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
        
        $relations['feeds'] = [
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
        $relations['training_id'] = [
            'training',
            'Session',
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
        $json['knowledge'] = $this->knowledge;
        $json['content'] = $this->content;
        $json['communication'] = $this->communication;
        $json['confidence'] = $this->confidence;
        $json['comment'] = $this->comment;
        $json['state_id'] = $this->state_id;
        $json['training_id'] = $this->training_id;
        $json['created_by_id'] = $this->created_by_id;
        $json['created_on'] = $this->created_on;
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
                $json['createdBy'] = $list;
            }
            // training
            $list = $this->training;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['training'] = $relationData;
            } else {
                $json['training'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/training/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            
            $model->knowledge = $faker->text(10);
            $model->content = $faker->text(10);
            $model->communication = $faker->text(10);
            $model->confidence = $faker->text(10);
            $model->comment = $faker->text;
            $model->state_id = $states[rand(0, count($states))];
            $model->training_id = 1;
            $model->save();
        }
    }

    public static function addData($data)
    {
        if (self::find()->count() != 0)
            return;
        foreach ($data as $item) {
            $model = new self();
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : $faker->text(10);
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : $faker->text(10);
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : $faker->text(10);
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : $faker->text(10);
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : $faker->text;
            $model->state_id = self::STATE_ACTIVE;
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : 1;
            $model->save();
        }
    }
}
