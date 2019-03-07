<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_qa_request".
 *
 * @property integer $id
 * @property string $title
 * @property string $description
 * @property string $build_path
 * @property string $build_access
 * @property integer $platform_id
 * @property integer $test_plan_id
 * @property integer $project_id
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $priority_id
 * @property integer $progress_id
 * @property string $check_date
 * @property string $start_date
 * @property string $end_date
 * @property string $result
 * @property string $created_on
 * @property string $update_time
 * @property integer $assign_to_id
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property TestPlan $testPlan
 * @property Type $type
 */
namespace app\modules\qa\models;

use app\models\User;
use Yii;

class Request extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getPlatformOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getPlatform()
    {
        $list = self::getPlatformOptions();
        return isset($list[$this->platform_id]) ? $list[$this->platform_id] : 'Not Defined';
    }

    public static function getTestPlanOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
        // return ArrayHelper::Map ( TestPlan::findActive ()->all (), 'id', 'title' );
    }

    public static function getProjectOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getProject()
    {
        $list = self::getProjectOptions();
        return isset($list[$this->project_id]) ? $list[$this->project_id] : 'Not Defined';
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

    public static function getPriorityOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getPriority()
    {
        $list = self::getPriorityOptions();
        return isset($list[$this->priority_id]) ? $list[$this->priority_id] : 'Not Defined';
    }

    public static function getProgressOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getProgress()
    {
        $list = self::getProgressOptions();
        return isset($list[$this->progress_id]) ? $list[$this->progress_id] : 'Not Defined';
    }

    public static function getAssignToOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
        ];
    }

    public function getAssignTo()
    {
        $list = self::getAssignToOptions();
        return isset($list[$this->assign_to_id]) ? $list[$this->assign_to_id] : 'Not Defined';
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->check_date)) {
                $this->check_date = date('Y-m-d');
            }
            if (empty($this->start_date)) {
                $this->start_date = date('Y-m-d');
            }
            if (empty($this->end_date)) {
                $this->end_date = date('Y-m-d');
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->update_time)) {
                $this->update_time = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = Yii::$app->user->id;
            }
        } else {
            $this->update_time = date('Y-m-d H:i:s');
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%qa_request}}';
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
                    'build_path',
                    'build_access',
                    'platform_id',
                    'test_plan_id',
                    'project_id',
                    'result',
                    'assign_to_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'description',
                    'build_access',
                    'result'
                ],
                'string'
            ],
            [
                [
                    'platform_id',
                    'test_plan_id',
                    'project_id',
                    'type_id',
                    'state_id',
                    'priority_id',
                    'progress_id',
                    'assign_to_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'check_date',
                    'start_date',
                    'end_date',
                    'created_on',
                    'update_time'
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
                    'build_path'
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
                    'test_plan_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => TestPlan::className(),
                'targetAttribute' => [
                    'test_plan_id' => 'id'
                ]
            ],
            [
                [
                    'type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Type::className(),
                'targetAttribute' => [
                    'type_id' => 'id'
                ]
            ],
            [
                [
                    'title',
                    'build_path'
                ],
                'trim'
            ],
            [
                [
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
            'description' => Yii::t('app', 'Description'),
            'build_path' => Yii::t('app', 'Build Path'),
            'build_access' => Yii::t('app', 'Build Access'),
            'platform_id' => Yii::t('app', 'Platform'),
            'test_plan_id' => Yii::t('app', 'Test Plan'),
            'project_id' => Yii::t('app', 'Project'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'priority_id' => Yii::t('app', 'Priority'),
            'progress_id' => Yii::t('app', 'Progress'),
            'check_date' => Yii::t('app', 'Check Date'),
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
            'result' => Yii::t('app', 'Result'),
            'created_on' => Yii::t('app', 'Created On'),
            'update_time' => Yii::t('app', 'Update Time'),
            'assign_to_id' => Yii::t('app', 'Assign To'),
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
    public function getTestPlan()
    {
        return $this->hasOne(TestPlan::className(), [
            'id' => 'test_plan_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(Type::className(), [
            'id' => 'type_id'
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
        $relations['test_plan_id'] = [
            'testPlan',
            'TestPlan',
            'id'
        ];
        $relations['type_id'] = [
            'type',
            'Type',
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
        $json['title'] = $this->title;
        $json['description'] = $this->description;
        $json['build_path'] = $this->build_path;
        $json['build_access'] = $this->build_access;
        $json['platform_id'] = $this->platform_id;
        $json['test_plan_id'] = $this->test_plan_id;
        $json['project_id'] = $this->project_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['priority_id'] = $this->priority_id;
        $json['progress_id'] = $this->progress_id;
        $json['check_date'] = $this->check_date;
        $json['start_date'] = $this->start_date;
        $json['end_date'] = $this->end_date;
        $json['result'] = $this->result;
        $json['created_on'] = $this->created_on;
        $json['assign_to_id'] = $this->assign_to_id;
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
            // testPlan
            $list = $this->testPlan;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['testPlan'] = $relationData;
            } else {
                $json['TestPlan'] = $list;
            }
            // type
            $list = $this->type;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['type'] = $relationData;
            } else {
                $json['Type'] = $list;
            }
        }
        return $json;
    }

    public function getUrl($action = 'view', $id = null)
    {
        $params = [
            '/qa/' . $this->getControllerID() . '/' . $action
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
            $model->description = $faker->text;
            $model->build_path = $faker->text(10);
            $model->build_access = $faker->text;
            $model->platform_id = 1;
            $model->test_plan_id = 1;
            $model->project_id = 1;
            $model->type_id = 0;
            $model->state_id = 0;
            $model->priority_id = 1;
            $model->progress_id = 1;
            $model->check_date = $faker->dateTime($max = 'now', $timezone = null);
            $model->start_date = $faker->dateTime($max = 'now', $timezone = null);
            $model->end_date = $faker->dateTime($max = 'now', $timezone = null);
            $model->result = $faker->text;
            $model->assign_to_id = 1;
            $model->save();
        }
    }
}
