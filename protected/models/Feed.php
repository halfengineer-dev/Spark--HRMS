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
namespace app\models;

use app\components\TActiveRecord;
use app\components\helpers\TDeviceHelper;
use app\modules\pms\models\Project;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\Url;
use yii\helpers\VarDumper;
use yii\caching\TagDependency;

/**
 * This is the model class for table "tbl_feed".
 *
 * @property integer $id
 * @property string $content
 * @property integer $state_id
 * @property integer $type_id
 * @property string $model_type
 * @property string $user_ip
 * @property string $user_agent
 * @property integer $model_id
 * @property integer $project_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Project $Project
 */
class Feed extends TActiveRecord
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

    public function getActionOptions()
    {
        $states = self::getStateOptions();
        $allowed_states = [];
        foreach (self::getStateWorkflow()[$this->state_id] as $id) {
            $allowed_states[$id] = $states[$id];
        }
        return $allowed_states;
    }
    
    public static function getStateWorkflow()
    {
        return [
            self::STATE_INACTIVE => [
                self::STATE_ACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_ACTIVE => [
                self::STATE_INACTIVE,
                self::STATE_DELETED
            ],
            self::STATE_DELETED => [
                self::STATE_INACTIVE,
                self::STATE_ACTIVE
            ]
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
                $this->created_by_id = self::getCurrentUser();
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

    public static function tables()
    {
        $pattern = '/^' . Yii::$app->db->tablePrefix . 'feed' . '.*/';
        $m_array = preg_grep($pattern, Yii::$app->db->schema->tableNames);
        return $m_array;
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableNameYear($n = 0)
    {
        return $n ? date('Y', strtotime("-$n years")) : date('Y');
    }

    public static function createPartition($days = 365)
    {
        VarDumper::dump(self::tables());

        $count = self::find()->count();

        if ($count < 100000) // less than 100K
        {
            return 'Partition not required';
        }
        $table_name_year = self::tableNameYear();

        if (\Yii::$app->db->getTableSchema("{{%feed_$table_name_year}}")) {
            return $table_name_year . ' already there';
        }
        $table_name_year_old = self::tableNameYear(1);

        $cmd = \Yii::$app->db->createCommand("CREATE TABLE {{%feed_$table_name_year}} LIKE {{%feed}}");
        $cmd->execute();

        $cmd = \Yii::$app->db->createCommand("ALTER TABLE {{%feed_$table_name_year}} add primary key (id)");
        $cmd->execute();

        $cmd = \Yii::$app->db->createCommand("INSERT INTO {{%feed_$table_name_year}} SELECT * FROM {{%feed}} WHERE YEAR(created_on)>=$table_name_year");
        $cmd->execute();

        $cmd = \Yii::$app->db->createCommand("RENAME TABLE {{%feed}} TO {{%feed_$table_name_year_old}}");
        $cmd->execute();

        $cmd = \Yii::$app->db->createCommand("RENAME TABLE {{%feed_$table_name_year}} TO {{%feed}} ");
        $cmd->execute();

        return 'created';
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
                    'created_on',
                    'user_ip',
                    'user_agent'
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
                    'user_ip',
                    'user_agent'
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
                'targetClass' => User::class,
                'targetAttribute' => [
                    'created_by_id' => 'id'
                ]
            ],
         /*  [
                [
                    'project_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Project::class,
                'targetAttribute' => [
                    'project_id' => 'id'
                ]
            ], */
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
            ]
            /*
         * [
         * [
         * 'type_id'
         * ],
         * 'in',
         * 'range' => array_keys(self::getTypeOptions())
         * ]
         */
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
            'user_ip' => Yii::t('app', 'User Ip'),
            'user_agent' => Yii::t('app', 'User Agent'),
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
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::class, [
            'id' => 'project_id'
        ])->cache();
    }

    public function getModel()
    {
        $modelType = $this->model_type;
        if (class_exists($modelType)) {
            return $modelType::find()->cache()
                ->where([
                'id' => $this->model_id
            ])
                ->one();
        }
        return null;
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

    protected function processFeed($insert, $changedAttributes)
    {
        // feeds not required
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['content'] = $this->content;
        $json['model_type'] = $this->model_type;
        $json['model_id'] = $this->model_id;
        $json['user_ip'] = $this->user_ip;
        $json['user_agent'] = $this->user_agent;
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
        Feed::purgeOld($obj, 100);

        // Dont add feed for console updates.
        if (\Yii::$app instanceof \yii\console\Application) {
            return null;
        }
        $model = new self();
        $class = get_class($obj);
        $model->model_type = $class;
        $model->model_id = $obj->id;
        if (\Yii::$app instanceof \yii\web\Application) {
            $model->user_ip = \Yii::$app->request->getUserIP();
            $model->user_agent = \Yii::$app->request->getUserAgent();
        }
        $model->content = $content;
        if ($obj->hasAttribute('project_id')) {
            $model->project_id = $obj->project_id;
        }
        if ($obj instanceof Project) {
            $model->project_id = $obj->id;
        }
        $model->state_id = Feed::STATE_ACTIVE;

        return $model->save();
    }

    public static function getRecentFeeds($project_id = null, $page = 20)
    {
        $query = Feed::find()->cache();

        if (! User::isAdmin()) {

            $query->where([
                'created_by_id' => \Yii::$app->user->id
            ])->andWhere([
                'in',
                'project_id',

                Project::getMy()->select('id')
            ]);
        }
        if ($project_id !== null)
            $query->andWhere([
                'project_id' => $project_id
            ]);
        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $page
            ],
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
    }

    public static function getRecentFeedsWhere($conditions = [], $page = null)
    {
        $query = Feed::find()->cache();

        if (! User::isAdmin()) {

            $query->where([
                'created_by_id' => \Yii::$app->user->id
            ]);
        }
        if (is_array($conditions)) {

            $query->andWhere($conditions);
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

    public static function getModelUrl($model)
    {
        return Url::toRoute([
            '/feed/get',
            'model' => get_class($model),
            'id' => $model->id
        ]);
    }

    public function isMobile()
    {
        return TDeviceHelper::isMobile($this->user_agent);
    }

    public static function purgeOld($model, $keep = 100)
    {
        $query = $model->getFeeds();
        $query->orderBy('id ASC');
        $n = $query->count();
        if ($n < $keep) {
            return;
        }
        self::log('purging data as: ' . $n . ' > ' . $keep);
        foreach ($query->each() as $feed) {
            if ($n > $keep) {
                $feed->delete();
                $n --;
            }
        }
    }

    /**
     *
     * {@inheritdoc}
     * @see \app\base\TBaseActiveRecord::afterDelete()
     */
    function afterDelete()
    {
        TagDependency::invalidate(Yii::$app->cache, $this->getCacheTag('feeds'));
        return parent::afterDelete();
    }
}
