<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_training_session".
 *
 * @property integer $id
 * @property string $title
 * @property string $agenda
 * @property string $date
 * @property integer $room_id
 * @property integer $trainer_id
 * @property string $notes
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property integer $department_id
 * @property integer $created_by_id === Related data ===
 * @property Attendee[] $attendees
 * @property Feedback[] $feedbacks
 * @property User $createdBy
 * @property Department $department
 * @property User $trainer
 * @property Skill[] $skills
 */
namespace app\modules\training\models;

use app\models\Department;
use app\models\User;
use Yii;
use yii\helpers\ArrayHelper;

class Session extends \app\components\TActiveRecord
{
    public $ids; 

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getRoomOptions()
    {
        return [
            "ConferenceRoom",
            "TrainingRoom1",
            "TrainingRoom2",
            "TrainingRoom3"
        ];
    }

    public function getRoom()
    {
        $list = self::getRoomOptions();
        return isset($list[$this->room_id]) ? $list[$this->room_id] : 'Not Defined';
    }

    public static function getTrainerOptions()
    {
        return ArrayHelper::Map(User::findActive()->all(), 'id', 'full_name');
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

    public static function getTypeOptions()
    {
        return [
            "Internal/Technical",
            "External",
            "Others"
        ];
    }

  /*   public static function getUsers($id) {
        
        
        $user = Session::find()->select('session_id')->where([
            'user_id' => $id
        ])->all();
    } */
    
    
    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getDepartmentOptions()
    {
        return ArrayHelper::Map(Department::find()->all(), 'id', 'title');
    }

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
        return '{{%training_session}}';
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
                    'agenda',
                    'date',
                    'room_id',
                    'trainer_id',
                    'department_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'agenda',
                    'notes'
                ],
                'string'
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
                    'room_id',
                    'trainer_id',
                    'state_id',
                    'type_id',
                    'department_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'title'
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
                    'department_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Department::className(),
                'targetAttribute' => [
                    'department_id' => 'id'
                ]
            ],
            [
                [
                    'trainer_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'trainer_id' => 'id'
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
            'title' => Yii::t('app', 'Title'),
            'agenda' => Yii::t('app', 'Agenda'),
            'date' => Yii::t('app', 'Date'),
            'room_id' => Yii::t('app', 'Room'),
            'trainer_id' => Yii::t('app', 'Trainer'),
            'notes' => Yii::t('app', 'Notes'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'created_on' => Yii::t('app', 'Created On'),
            'department_id' => Yii::t('app', 'Department'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAttendees()
    {
        return $this->hasMany(Attendee::className(), [
            'session_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFeedbacks()
    {
        return $this->hasMany(Feedback::className(), [
            'training_id' => 'id'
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
    public function getDepartment()
    {
        return $this->hasOne(Department::className(), [
            'id' => 'department_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTrainer()
    {
        return $this->hasOne(User::className(), [
            'id' => 'trainer_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSkills()
    {
        return $this->hasMany(Skill::className(), [
            'session_id' => 'id'
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
        
        $relations['Attendees'] = [
            'attendees',
            'Attendee',
            'id',
            'session_id'
        ];
        $relations['Feedbacks'] = [
            'feedbacks',
            'Feedback',
            'id',
            'training_id'
        ];
        
        $relations['Skills'] = [
            'skills',
            'Skill',
            'id',
            'session_id'
        ];
        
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
        $relations['department_id'] = [
            'department',
            'Department',
            'id'
        ];
        $relations['trainer_id'] = [
            'trainer',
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
        Attendee::deleteRelatedAll([
            'session_id' => $this->id
        ]);
        Feedback::deleteRelatedAll([
            'training_id' => $this->id
        ]);
        Skill::deleteRelatedAll([
            'session_id' => $this->id
        ]);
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
        $json['agenda'] = $this->agenda;
        $json['date'] = $this->date;
        $json['room_id'] = $this->room_id;
        $json['trainer_id'] = $this->trainer_id;
        $json['notes'] = $this->notes;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['created_on'] = $this->created_on;
        $json['department_id'] = $this->department_id;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // attendees
            $list = $this->attendees;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['attendees'] = $relationData;
            } else {
                $json['attendees'] = $list;
            }
            // feedbacks
            $list = $this->feedbacks;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['feedbacks'] = $relationData;
            } else {
                $json['feedbacks'] = $list;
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
                $json['createdBy'] = $list;
            }
            // department
            $list = $this->department;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['department'] = $relationData;
            } else {
                $json['department'] = $list;
            }
            // trainer
            $list = $this->trainer;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['trainer'] = $relationData;
            } else {
                $json['trainer'] = $list;
            }
            // skills
            $list = $this->skills;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['skills'] = $relationData;
            } else {
                $json['skills'] = $list;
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
            
            $model->title = $faker->text(10);
            $model->agenda = $faker->text;
            $model->date = $faker->dateTime($max = 'now', $timezone = null);
            $model->room_id = 1;
            $model->trainer_id = 1;
            $model->notes = $faker->text;
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
            $model->department_id = 1;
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
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : $faker->text;
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : $faker->dateTime($max = 'now', $timezone = null);
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : 1;
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : 1;
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : $faker->text;
            $model->state_id = self::STATE_ACTIVE;
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : 0;
            
            $model->$attribute = isset($item['$attribute']) ? $item['$attribute'] : 1;
            $model->save();
        }
    }
}
