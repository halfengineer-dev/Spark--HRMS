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

use app\models\Feed;
use app\models\User;
use app\modules\qa\models\Request;
use Yii;
use app\modules\gitlab\models\Merge;

/**
 * This is the model class for table "tbl_pms_release_sheet_item".
 *
 * @property integer $id
 * @property string $description
 * @property integer $project_id
 * @property integer $milestone_id
 * @property integer $platform_id
 * @property integer $type_id
 * @property integer $state_id
 * @property string $comment
 * @property string $release_date
 * @property string $release_time
 * @property string $client_date
 * @property integer $created_by_id
 * @property User $createdBy
 * @property Project $project
 */
class ReleaseSheetItem extends \app\components\TActiveRecord
{

    public $status;

    const TYPE_MEDIUM = 0;

    const TYPE_CRITICAL = 1;

    public function __toString()
    {
        if (! empty($this->release_time)) {
            $release_date = $this->release_date . ' ' . $this->release_time;
        } else {
            $release_date = $this->release_date;
        }
        return (string) $release_date . ' : ' . $this->platform;
    }

    public static function getPlatformOptions()
    {
        return self::listData(Platform::find()->all());
    }

    public static function getProjectStateOptions()
    {
        return Project::getStateOptions();
    }

    public static function getTypeOptions()
    {
        return [
            "Medium",
            "Critical"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const STATE_DRAFT = 0;

    const STATE_RELEASED = 1;

    const STATE_NOT_RELEASED = 2;

    const STATE_CANCELLED = 3;

    const STATE_PENDING = 4;

    public static function getStateOptions()
    {
        return [
            self::STATE_DRAFT => "Draft",
            self::STATE_PENDING => "Pending",
            self::STATE_RELEASED => "Released",
            self::STATE_NOT_RELEASED => "Not Released",
            self::STATE_CANCELLED => "Cancelled"
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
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
            self::STATE_DRAFT => [
                self::STATE_PENDING,
                self::STATE_CANCELLED
            ],
            self::STATE_PENDING => [
                self::STATE_RELEASED,
                self::STATE_NOT_RELEASED,
                self::STATE_CANCELLED
            ],
            self::STATE_RELEASED => [
                self::STATE_NOT_RELEASED,
                self::STATE_PENDING
            ],
            self::STATE_NOT_RELEASED => [
                self::STATE_RELEASED,
                self::STATE_PENDING
            ],
            self::STATE_CANCELLED => [
                self::STATE_DRAFT
            ]
        ];
    }

    public function getMilestoneOptions()
    {
        return self::listData($this->project->getMilestonesPending()->all());
    }

    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_DRAFT => "secondary",
            self::STATE_PENDING => "primary",
            self::STATE_RELEASED => "success",
            self::STATE_NOT_RELEASED => "danger",
            self::STATE_CANCELLED => "warning"
        ];
    }

    public function getStateBadge($onlyClass = false)
    {
        $list = self::getStateBadgeClassList();
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public function getPlatformBadge()
    {
        $query = $this->platform;
        $stateBadge = $query ? $query->getTitleBadge() : '';

        return $stateBadge;
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->release_date)) {
                $this->release_date = date('Y-m-d');
            }
            if (empty($this->client_date)) {
                $this->client_date = date('Y-m-d', strtotime('+1 day', strtotime($this->release_date)));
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
        return '{{%pms_release_sheet_item}}';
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
                    'description',
                    'comment'
                ],
                'string'
            ],
            [
                [
                    'project_id',
                    'release_date',
                    'release_time',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'project_id',
                    'milestone_id',
                    'platform_id',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'client_date',
                    'status'
                ],
                'safe'
            ],

            [
                [

                    'release_date',
                    'client_date'
                ],

                function ($attribute, $params, $validator) {
                    if ($this->isNewRecord && ($this->$attribute < date('Y-m-d') || $this->$attribute > date('Y-m-d', strtotime('+30 days')))) {
                        $this->addError($attribute, 'Date should not be greater than 1 month date and not less than from current date.');
                    }
                }
            ],

            [
                [
                    'client_date',
                    'release_date'
                ],
                'date'
            ],
            [
                [
                    'comment'
                ],
                'required',
                'on' => "update"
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
                    'release_date'
                ],
                'unique',
                'skipOnError' => true,
                'targetAttribute' => [
                    'release_date',
                    'project_id',
                    'platform_id'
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
            'description' => Yii::t('app', 'Description'),
            'project_id' => Yii::t('app', 'Project'),
            'milestone_id' => Yii::t('app', 'Milestone'),
            'platform_id' => Yii::t('app', 'Platform'),
            'type_id' => Yii::t('app', 'Type'),
            'status' => Yii::t('app', 'Project State'),
            'state_id' => Yii::t('app', 'State'),
            'comment' => Yii::t('app', 'Comment'),
            'release_date' => Yii::t('app', 'Release Date'),
            'release_time' => Yii::t('app', 'Release Time'),
            'client_date' => Yii::t('app', 'Client Date'),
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
        return $this->hasOne(Project::class, [
            'id' => 'project_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMilestone()
    {
        return $this->hasOne(Milestone::class, [
            'id' => 'milestone_id'
        ]);
    }

    public function getReleases()
    {
        $query = self::find()->where([
            'project_id' => $this->project_id
        ])
            ->andWhere([
            'not in',
            'id',
            [
                $this->id
            ]
        ])
            ->orderBy('release_date DESC');

        if ($this->platform_id) {
            $query->andWhere([
                'platform_id' => $this->platform_id
            ]);
        }
        return $query;
    }

    public function getLastRelease()
    {
        return $this->getReleases()
            ->andWhere([
            'in',
            'state_id',
            [
                ReleaseSheetItem::STATE_RELEASED
            ]
        ])
            ->one();
    }

    public function getReleasesDateTime()
    {
        $query = self::find()->where([
            'project_id' => $this->project_id
        ])
            ->andWhere([
            'in',
            'id',
            [
                $this->id
            ]
        ])
            ->orderBy('release_date DESC');

        if ($this->platform_id) {
            $query->andWhere([
                'platform_id' => $this->platform_id
            ]);
        }
        return $query;
    }

    public function getCurrentRelease()
    {
        return $this->getReleasesDateTime()
            ->andWhere([
            'not in',
            'state_id',
            [
                ReleaseSheetItem::STATE_RELEASED
            ]
        ])
            ->one();
    }

    public function getPlatform()
    {
        return $this->hasOne(Platform::class, [
            'id' => 'platform_id'
        ])->cache();
    }

    public function scenario()
    {
        $scenario = parent::scenario();

        $scenario['update'] = [
            'comments'
        ];

        return $scenario;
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

        $relations['platform_id'] = [
            'platform',
            'Platform',
            'id'
        ];

        return $relations;
    }

    public function getTasks()
    {
        $query = Task::find()->where([
            'project_id' => $this->project_id
        ])->orderBy('state_id ASC');
        return $query;
    }

    public function getTestRequests()
    {
        $query = Request::find()->where([
            'project_id' => $this->project_id
        ]);

        return $query;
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

        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        // TODO : start here
        if (\Yii::$app instanceof \yii\console\Application) {

            return true;
        }
        if (! $this->project->isAllowed()) {
            return false;
        }
        if (! $this->project->isNotClosed()) {
            return false;
        }

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_NOT_RELEASED:
                    if (! User::hasRankGreaterThan(9000)) {
                        return false;
                    }
                    break;
                case self::STATE_RELEASED:
                    if (! User::hasRankGreaterThan(9000)) {
                        return false;
                    }
                    break;
                case self::STATE_CANCELLED:
                    if (! User::hasRankGreaterThan(9000)) {
                        return false;
                    }
                    break;
                case self::STATE_PENDING:
                    break;
            }
        }

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['description'] = $this->description;
        $json['project_id'] = $this->project_id;
        $json['milestone_id'] = $this->milestone_id;
        $json['platform_id'] = $this->platform_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['comment'] = $this->comment;
        $json['release_date'] = $this->release_date;
        $json['release_time'] = $this->release_time;
        $json['client_date'] = $this->client_date;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // createdBy
            $list = $this->createdBy;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['createdBy'] = $relationData;
            } else {
                $json['createdBy'] = $list;
            }
            // project
            $list = $this->project;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['project'] = $relationData;
            } else {
                $json['project'] = $list;
            }
        }
        return $json;
    }

    public function getProjectTotalTasks()
    {
        $query = Task::find()->where([
            'project_id' => $this->project_id
        ]);
        $query->andWhere([
            'in',
            'state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS
            ]
        ]);
        return $query;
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
            $model->description = $faker->text;
            $model->project_id = 1;
            $model->milestone_id = 1;
            $model->platform_id = 1;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->comment = $faker->text;
            $model->release_date = \date('Y-m-d');
            $model->release_time = \date('H:i:s');
            $model->client_date = \date('Y-m-d');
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

            $model->description = isset($item['description']) ? $item['description'] : $faker->text;

            $model->project_id = isset($item['project_id']) ? $item['project_id'] : 1;

            $model->milestone_id = isset($item['milestone_id']) ? $item['milestone_id'] : 1;

            $model->platform_id = isset($item['platform_id']) ? $item['platform_id'] : 1;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->comment = isset($item['comment']) ? $item['comment'] : $faker->text;

            $model->release_date = isset($item['release_date']) ? $item['release_date'] : \date('Y-m-d');

            $model->client_date = isset($item['client_date']) ? $item['client_date'] : \date('Y-m-d');
            $model->save();
        }
    }

    public function getProjectTasksQueryAll()
    {
        $query = Task::find()->where([
            'project_id' => $this->project_id
        ]);

        $query->andWhere([
            'in',
            'state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS,
                Task::STATE_UNDERREVIEW,
                Task::STATE_FIXED
            ]
        ]);
        $query->orderBy('priority_id  DESC');

        $query->andWhere([
            'platform_id' => $this->platform_id
        ]);

        return $query;
    }

    public function getProjectTasksQuery()
    {
        $query = Task::find()->where([
            'project_id' => $this->project_id
        ]);

        $query->andWhere([
            'in',
            'state_id',
            [
                Task::STATE_ASSIGNED,
                Task::STATE_INPROGRESS
            ]
        ]);
        $query->orderBy('priority_id  DESC');

        $query->andWhere([
            'platform_id' => $this->platform_id
        ]);

        return $query;
    }

    public function getProjectTasks()
    {
        $query = $this->getProjectTasksQuery();

        $value = '<ul>';

        foreach ($query->each() as $task) {

            $timer_state = $task->getTimerStatus();

            if ($timer_state != null) {
                $timer = "&nbsp;<span class='badge bg-success'> Timer Running </span>";
            } else {
                $timer = null;
            }
            $value .= '<li>' . $task->linkify(null, true) . ' (' . $task->getState($task->state_id) . ') - ' . $task->assignTo . $timer . '</li>';
        }
        $value .= '</ul>';

        return $value;
    }

    public function getTestingCount()
    {
        $query = Request::find()->where([
            'project_id' => $this->project_id,
            'platform_id' => $this->platform_id
        ])->andWhere([
            'in',
            'state_id',
            [
                Request::STATE_ASSIGNED,
                Request::STATE_INPROGRESS
            ]
        ]);
        return $query->count();
    }

    public function isAllowed($manager = false)
    {
        if (User::isAdmin()) {
            return true;
        }

        if ($this->project->isInTeam()) {
            return true;
        }
        if ($this->project->isAllowed()) {
            return true;
        }

        return false;
    }

    public function getReleaseTime($company_id = null, $client = null)
    {
        $last_release = $this->getLastRelease();

        $start_date = $last_release ? date('Y-m-d', strtotime($last_release->release_date)) : date('Y-m-d', strtotime('-30 days'));

        $query = Task::find()->cache();

        $query->joinWith('project as p');

        $query->where([
            '>',
            'end_date',
            $start_date
        ]);
        $query->andWhere([
            'project_id' => $this->project_id
        ]);
        if ($this->platform_id !== null) {
            $query->andWhere([
                'platform_id' => $this->platform_id
            ]);
        }
        if ($company_id !== null) {
            $query->andWhere([
                'p.company_id' => $company_id
            ]);
        }
        if ($client !== null) {
            if ($client == 1) {
                $query->andWhere([
                    'in',
                    'p.client_id',
                    [
                        '1'
                    ]
                ]);
            } else {
                $query->andWhere([
                    'not in',
                    'p.client_id',
                    [
                        '1'
                    ]
                ]);
            }
        }
        $hours = floor($query->sum('actual_time') / 3600);

        return $hours;
    }

    /**
     * Returns test-requests created between last and current releases
     */
    public function getReleaseTestRequests()
    {
        $last_release = $this->getLastRelease();

        $start_date = $last_release ? date('Y-m-d', strtotime($last_release->release_date)) : date('Y-m-d', strtotime('-30 days'));

        $query = Request::find()->where([
            'project_id' => $this->project_id
        ]);

        $query->andWhere([
            'between',
            'DATE(created_on)',
            $start_date,
            $this->release_date
        ]);
        $query->andWhere([
            'platform_id' => $this->platform_id
        ]);
        return $query;
    }

    /**
     * Returns merge counts created between last and current releases
     */
    public function getMergeCount()
    {
        $last_release = $this->getLastRelease();

        $start_date = $last_release ? date('Y-m-d', strtotime($last_release->release_date)) : date('Y-m-d', strtotime('-30 days'));

        $query = Merge::find()->where([
            'git_project_id' => $this->project_id
        ]);
        $query = $query->andWhere([
            'between',
            'created_on',
            $start_date,
            $this->release_date
        ]);
        return $query->count();
    }

    public function inToday()
    {
        return $this->release_date == date('Y-m-d');
    }
}