<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
namespace app\modules\pms\models;

use app\models\Feed;
use app\models\User;
use app\modules\qa\models\Request;
use Yii;

/**
 * This is the model class for table "tbl_pms_release_sheet_item".
 *
 * @property integer $id
 * @property integer $project_id
 * @property integer $milestone_id
 * @property integer $platform_id
 * @property integer $type_id
 * @property integer $state_id
 * @property string $comment
 * @property integer $release_sheet_id
 * @property integer $release_date
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Project $project
 * @property ReleaseSheet $releaseSheet
 */
class ReleaseSheetItem extends \app\components\TActiveRecord
{

    const TYPE_MEDIUM = 0;

    const TYPE_CRITICAL = 1;

    public function __toString()
    {
        return (string) $this->release_date . ' : ' . $this->platform;
    }

    public static function getPlatformOptions()
    {
        return self::listData(Platform::find()->all());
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

    const STATE_PENDING = 0;

    const STATE_RELEASED = 1;

    const STATE_NOT_RELEASED = 2;

    public static function getStateOptions()
    {
        return [
            self::STATE_PENDING => "Pending",
            self::STATE_RELEASED => "Released",
            self::STATE_NOT_RELEASED => "Not Released"
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public function getMilestoneOptions()
    {
        return self::listData($this->project->ongoingMilestones);
    }

    public function getStateBadge()
    {
        $list = [
            self::STATE_PENDING => "secondary",
            self::STATE_RELEASED => "success",
            self::STATE_NOT_RELEASED => "primary"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge badge-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_PENDING => "Pending",
            self::STATE_RELEASED => "Released",
            self::STATE_NOT_RELEASED => "Not Released"
        ];
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_by_id)) {
                $this->created_by_id = User::getCurrentUser();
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
                    'project_id',
                    'release_date',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'project_id',
                    'platform_id',
                    'milestone_id',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'release_date'
                ],
                'safe'
            ],
            [
                [
                    'comment'
                ],
                'string'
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
                    'comment'
                ],
                'required',
                'on' => "update"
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
            'project_id' => Yii::t('app', 'Project'),
            'milestone_id' => Yii::t('app', 'Milestone'),
            'platform_id' => Yii::t('app', 'Platform'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'comment' => Yii::t('app', 'Comment'),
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
    public function getProject()
    {
        return $this->hasOne(Project::className(), [
            'id' => 'project_id'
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

    public function getPlatform()
    {
        return $this->hasOne(Platform::className(), [
            'id' => 'platform_id'
        ]);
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
        if (\Yii::$app instanceof yii\console\Application) {

            return true;
        }

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_NOT_RELEASED:

                    break;
                case self::STATE_RELEASED:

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
        $json['project_id'] = $this->project_id;
        $json['milestone_id'] = $this->milestone_id;
        $json['platform_id'] = $this->platform_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['comment'] = $this->comment;
        $json['release_sheet_id'] = $this->release_sheet_id;
        $json['release_date'] = $this->release_date;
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
            // project
            $list = $this->project;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['project'] = $relationData;
            } else {
                $json['Project'] = $list;
            }
            // releaseSheet

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['releaseSheet'] = $relationData;
            } else {
                $json['ReleaseSheet'] = $list;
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

            $model->project_id = 1;
            $model->milestone_id = 1;
            $model->platform_id = 1;
            $model->type_id = 0;
            $model->state_id = 0;
            $model->comment = \Helper::faker()->text;
            $model->release_sheet_id = 1;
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

            $model->project_id = isset($item['project_id']) ? $item['project_id'] : 1;

            $model->platform_id = isset($item['platform_id']) ? $item['platform_id'] : 1;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->comment = isset($item['comment']) ? $item['comment'] : \Helper::faker()->text;

            $model->save();
        }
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
                $timer = "&nbsp;<span class='badge badge-success'> Timer Running </span>";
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
            'not in',
            'state_id',
            [
                Request::STATE_COMPLETED,
                Request::STATE_CLOSED,
                Request::STATE_HOLD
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
}
