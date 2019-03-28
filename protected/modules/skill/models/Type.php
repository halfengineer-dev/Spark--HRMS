<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_skill_type".
 *
 * @property integer $id
 * @property string $title
<<<<<<< Updated upstream
 * @property integer $state_id
 * @property integer $type_id
=======
 * @property integer $type_id
 * @property integer $state_id
>>>>>>> Stashed changes
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property Skill[] $skills
 * @property User $createdBy
 */
namespace app\modules\skill\models;

use app\models\User;
use Yii;

class Type extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

<<<<<<< Updated upstream
=======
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

>>>>>>> Stashed changes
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

<<<<<<< Updated upstream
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

=======
>>>>>>> Stashed changes
    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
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
        return '{{%skill_type}}';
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
                    'state_id',
<<<<<<< Updated upstream
                    'type_id',
=======
>>>>>>> Stashed changes
                    'created_on',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
<<<<<<< Updated upstream
                    'state_id',
                    'type_id',
=======
                    'type_id',
                    'state_id',
>>>>>>> Stashed changes
                    'created_by_id'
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
                    'title'
                ],
                'string',
                'max' => 256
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
                    'title'
                ],
                'trim'
            ],
            [
                [
<<<<<<< Updated upstream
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
=======
                    'type_id'
                ],
                'in',
                'range' => array_keys(self::getTypeOptions())
            ],
            [
                [
                    'state_id'
                ],
                'in',
                'range' => array_keys(self::getStateOptions())
>>>>>>> Stashed changes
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
<<<<<<< Updated upstream
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
=======
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
>>>>>>> Stashed changes
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSkills()
    {
        return $this->hasMany(Skill::className(), [
            'type_id' => 'id'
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

    public static function getHasManyRelations()
    {
        $relations = [];
        
        $relations['Skills'] = [
            'skills',
            'Skill',
            'id',
            'type_id'
        ];
<<<<<<< Updated upstream
        $relations['id'] = [
=======
        $relations['feeds'] = [
>>>>>>> Stashed changes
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
        return $relations;
    }

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
            return false;
        }
        // TODO : start here
        // Skill::deleteRelatedAll(['type_id'=>$this->id]);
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
<<<<<<< Updated upstream
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
=======
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
>>>>>>> Stashed changes
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // skills
            $list = $this->skills;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['skills'] = $relationData;
            } else {
<<<<<<< Updated upstream
                $json['Skills'] = $list;
=======
                $json['skills'] = $list;
>>>>>>> Stashed changes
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
<<<<<<< Updated upstream
                $json['CreatedBy'] = $list;
=======
                $json['createdBy'] = $list;
>>>>>>> Stashed changes
            }
        }
        return $json;
    }

<<<<<<< Updated upstream
    public function getUrl($action = 'view', $id = null)
    {
        $params = [
            '/skill/' . $this->getControllerID() . '/' . $action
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
=======
    public function getControllerID()
    {
        return '/skill/' . parent::getControllerID();
>>>>>>> Stashed changes
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            
            $model->title = $faker->text(10);
<<<<<<< Updated upstream
            $model->state_id = 0;
            $model->type_id = 0;
            $model->save();
        }
    }
=======
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states)-1)];
            $model->save();
        }
    }

>>>>>>> Stashed changes
    public static function addData($data)
    {
        if (self::find()->count() != 0)
            return;
<<<<<<< Updated upstream
        foreach( $data as $item) {
            $model = new self();
            
            $model->title = $item['title'];
            $model->state_id = self::STATE_ACTIVE;
           // $model->type_id = 0;
=======
        foreach ($data as $item) {
            $model = new self();
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : $faker->text(10);
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : 0;
            $model->state_id = self::STATE_ACTIVE;
>>>>>>> Stashed changes
            $model->save();
        }
    }
}
