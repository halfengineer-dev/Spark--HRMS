<?php

/**
 * Company: ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 * Author : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_feed".
 *
 * @property integer $id
 * @property string $content
 * @property integer $state_id
 * @property integer $type_id
 * @property string $model_type
 * @property integer $model_id
 * @property integer $project_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Project $Project
 */
namespace app\models;

use app\modules\pms\models\Project;
use Yii;
use yii\data\ActiveDataProvider;
use app\modules\pms\models\Team;
use yii\helpers\VarDumper;

class Feed extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->content;
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

    const TYPE_HR = 1;

    const TYPE_DEVELOPER = 3;

    const TYPE_IT = 4;

    const TYPE_BDE = 5;

    const TYPE_ADMIN = 6;

    /*
     * public static function getStatusOptions($id = null) {
     * $list = array (
     * "Draft",
     * "Published",
     * "Archive"
     * );
     * if ($id == null)
     * return $list;
     * if (is_numeric ( $id ))
     * return $list [$id];
     * return $id;
     * }
     */
    /*
     * public static function getTypeOptions($id = null) {
     * $list = array (
     * "TYPE1",
     * "TYPE2",
     * "TYPE3"
     * );
     * if ($id == null)
     * return $list;
     * if (is_numeric ( $id ))
     * return $list [$id];
     * return $id;
     * }
     */
    public static function getTypeOptions()
    {
        return [
            self::TYPE_HR => "HR",
            self::TYPE_DEVELOPER => "Developer",
            self::TYPE_IT => "IT",
            self::TYPE_BDE => "BDE",
            self::TYPE_ADMIN => "Admin"
        ];
    }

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
            self::STATE_INACTIVE => "primary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (! isset($this->created_on))
                $this->created_on = date('Y-m-d H:i:s');
            if (! isset($this->created_by_id))
                $this->created_by_id = Yii::$app->user->id;
        } else {}
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%feed}}';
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
                    'content'
                ],
                'string'
            ],
            [
                [
                    'state_id',
                    'type_id',
                    'model_id',
                    'project_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'model_type',
                    'model_id'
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
                    'model_type'
                ],
                'string',
                'max' => 128
            ],
            [
                [
                    'created_by_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => [
                    'created_by_id' => 'id'
                ]
            ],
            [
                [
                    'project_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Project::class,
                'targetAttribute' => [
                    'project_id' => 'id'
                ]
            ],
            [
                [
                    'model_type'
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
            'content' => Yii::t('app', 'Content'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'model_type' => Yii::t('app', 'Model Type'),
            'model_id' => Yii::t('app', 'Model'),
            'project_id' => Yii::t('app', 'Project'),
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
        return $this->hasOne(User::class, [
            'id' => 'created_by_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::className(), [
            'id' => 'project_id'
        ]);
    }

    public function getModel()
    {
        $modelType = $this->model_type;
        return $modelType::findOne($this->model_id);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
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
        $relations['project_id'] = [
            'project',
            'Project',
            'id'
        ];
        return $relations;
    }

    public function afterSave($insert, $changedAttributes)
    {
        return true; // return parent::afterSave ($insert, $changedAttributes);
    }

    public function beforeDelete()
    {
        return parent::beforeDelete();
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['content'] = $this->content;
        $json['model_type'] = $this->model_type;
        $json['model_id'] = $this->model_id;
        $json['project_id'] = $this->project_id;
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
                $json['createdBy'] = $list;
            }
            // project
            $list = $this->project;
            
            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['project'] = $relationData;
            } else {
                $json['project'] = $list;
            }
        }
        return $json;
    }

    public static function add($obj, $content)
    {
        $model = new self();
        $class = get_class($obj);
        $model->model_type = $class;
        $model->model_id = $obj->id;
        $model->content = $content;
        if ($obj->hasAttribute('project_id')) {
            $model->project_id = $data->project_id;
        }
        if ($obj instanceof Project) {
            $model->project_id = $obj->id;
        }
        $model->state_id = Feed::STATE_ACTIVE;
        if (! $model->save()) {
            VarDumper::dump($model->errors);
            return false;
        }
        return true;
    }

    public static function getRecentFeeds($project_id = null, $page = null)
    {
        if (\Yii::$app->user->identity->role_id == User::ROLE_ADMIN) {
            if ($project_id != null)
                $query = Feed::find()->where([
                    'project_id' => $project_id
                ]);
            else
                $query = Feed::find();
        } else {
            if ($project_id != null) {
                $query = Feed::find()->where([
                    'project_id' => $project_id
                ]);
            } else {
                $project = Team::find()->select([
                    'project_id'
                ])->where([
                    'user_id' => \Yii::$app->user->id
                ]);
                $query = Feed::find()->where([
                    'created_by_id' => \Yii::$app->user->id
                ])->orWhere([
                    'in',
                    'project_id',
                    $project
                ]);
            }
        }
        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => ($page) ? 5 : 20
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
    }
}
