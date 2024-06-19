<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\modules\pms\models;

use app\models\User;
use Yii;
use app\modules\gitlab\models\Node;
use yii\web\Application;

/**
 * This is the model class for table "tbl_pms_project_platform".
 *
 * @property integer $id
 * @property integer $type_id
 * @property integer $project_id
 * @property integer $git_node_id
 * @property integer $git_project_id
 * @property string $repo_url
 * @property integer $state_id
 * @property integer $created_by_id
 * @property string $created_on === Related data ===
 * @property User $createdBy
 * @property Project $project
 * @property Platform $type
 */
class ProjectPlatform extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->type . '-' . $this->project->id;
    }

    public static function getTypeOptions()
    {
        return self::listData(Platform::findActive()->all());
    }

    public static function getNodeOptions()
    {
        return self::listData(Node::findActive()->all());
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
            self::STATE_INACTIVE => "secondary",
            self::STATE_ACTIVE => "success",
            self::STATE_DELETED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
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

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->repo_url)) {
                $project_path = $this->project->title;
                $project_path = preg_replace('/[^a-zA-Z0-9]+/', '-', $project_path);
                $project_path = $this->type . '/' . $project_path . '-' . $this->type . '-' . $this->project_id;
                $project_path = strtolower($project_path);
                $project_path = str_replace('--', '-', $project_path);
                if (! empty($this->node)) {
                    $this->repo_url = $this->node->getUri() . '/' . $project_path;
                }
            }
        } else {}
        return parent::beforeValidate();
    }

    public static function getProjectOptions()
    {
        if (User::hasRankGreaterThan(9000)) {
            return self::listData(Project::findActive()->all());
        }
        return self::listData(Project::getMy()->all());
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%pms_project_platform}}';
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
                    'type_id',
                    'project_id',
                    // 'repo_url',
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'type_id',
                    'project_id',
                    'git_node_id',
                    'git_project_id',
                    'state_id',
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
                    'repo_url'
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
                    'project_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Project::className(),
                'targetAttribute' => [
                    'project_id' => 'id'
                ]
            ],
            [
                [
                    'type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Platform::className(),
                'targetAttribute' => [
                    'type_id' => 'id'
                ]
            ],
            [
                [
                    'repo_url'
                ],
                'trim'
            ],
            [
                [
                    'repo_url'
                ],
                'unique',
                'targetAttribute' => [
                    'repo_url',
                    'project_id'
                ]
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
            'type_id' => Yii::t('app', 'Type'),
            'project_id' => Yii::t('app', 'Project'),
            'git_node_id' => Yii::t('app', 'Git Node'),
            'git_project_id' => Yii::t('app', 'Git Project'),
            'repo_url' => Yii::t('app', 'Repo Url'),
            'state_id' => Yii::t('app', 'State'),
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
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNode()
    {
        return Node::findOne($this->git_node_id);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::className(), [
            'id' => 'project_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTasks()
    {
        return Task::find()->andWhere([
            'project_id' => $this->project_id,
            'platform_id' => $this->type_id
        ]);
    }

    public function getConsumedTaskTime()
    {
        $query = $this->getTasks()->andWhere([
            'in',
            'state_id',
            [
                Task::STATE_UNDERREVIEW,
                Task::STATE_FIXED,
                Task::STATE_FIXED
            ]
        ]);
        ;
        $time = $query->sum('actual_time');

        return \Yii::$app->formatter->asHours($time);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPendingTasks()
    {
        return $this->getTasks()->andWhere([
            'in',
            'state_id',
            [
                Task::STATE_INPROGRESS,
                // Task::STATE_HOLD,
                Task::STATE_ASSIGNED
            ]
        ]);
    }

    public function getPendingTaskTime()
    {
        $query = $this->getPendingTasks();
        $time = $query->sum('estimated_time');
        return \Yii::$app->formatter->asHours($time);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(Platform::className(), [
            'id' => 'type_id'
        ])->cache();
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
        $relations['project_id'] = [
            'project',
            'Project',
            'id'
        ];
        $relations['type_id'] = [
            'type',
            'Platform',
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
        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        if (\Yii::$app instanceof Application) {
            // $comment = "Updating Platform";
            // $this->updateHistory($comment);
            return true;
        }

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;

        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        switch ($this->state_id) {
            case self::STATE_ACTIVE:
                $this->gitCreateProject();
                break;
        }
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['type_id'] = $this->type_id;
        $json['project_id'] = $this->project_id;
        $json['git_node_id'] = $this->git_node_id;
        $json['git_project_id'] = $this->git_project_id;
        $json['repo_url'] = $this->repo_url;
        $json['state_id'] = $this->state_id;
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
            // type
            $list = $this->type;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['type'] = $relationData;
            } else {
                $json['type'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/pms/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->type_id = 0;
            $model->project_id = 1;
            $model->git_node_id = 1;
            $model->git_project_id = 1;
            $model->repo_url = $faker->text(10);
            $model->state_id = $states[rand(0, count($states))];
            $model->save();
        }
    }

    public static function addData($data)
    {
        if (self::find()->count() != 0) {
            return;
        }

        $faker = \Faker\Factory::create();
        foreach ($data as $item) {
            $model = new self();
            $model->loadDefaultValues();

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;

            $model->project_id = isset($item['project_id']) ? $item['project_id'] : 1;

            $model->git_node_id = isset($item['git_node_id']) ? $item['git_node_id'] : 1;

            $model->git_project_id = isset($item['git_project_id']) ? $item['git_project_id'] : 1;

            $model->repo_url = isset($item['repo_url']) ? $item['repo_url'] : $faker->text(10);
            $model->state_id = self::STATE_ACTIVE;
            $model->save();
        }
    }

    public function gitCreateProject()
    {
        if (! $this->isActive()) {
            return false;
        }
        $git_project_id = Node::addProject($this->repo_url);
        if (is_numeric($git_project_id)) {
            $this->git_project_id = $git_project_id;
            return $this->updateAttributes([
                'git_project_id'
            ]);
        }
        return false;
    }

    public function isAllowed()
    {
        if (User::hasRankGreaterThan(9000)) {
            return true;
        }
        if ($this->project->isAllowed()) {
            return true;
        }
        return false;
    }
}
