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
use app\modules\qa\models\Request as TestRequest;

/**
 * This is the model class for table "tbl_pms_project_report".
 *
 * @property integer $id
 * @property string $title
 * @property string $content
 * @property string $learnings
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $show_in_portfolio
 * @property string $demo_links
 * @property string $performance
 * @property string $comment
 * @property string $next_action
 * @property integer $current_status_id
 * @property integer $project_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property Project $project
 */
class ProjectReport extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    public static function getTypeOptions()
    {
        return [
            self::TYPE_PROGRESS => "Progress",
            self::TYPE_CLOSURE => "Closure"
        ];
    }

    const TYPE_PROGRESS = 0;

    const TYPE_CLOSURE = 1;

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const STATE_NORMAL = 0;

    const STATE_GOOD_RATING = 1;

    const STATE_WARNING = 2;

    const STATE_HIGH_RISK = 3;

    const STATE_DISPUTE = 4;

    const STATE_NOT_RESPONDING = 5;

    const STATE_NOT_PROFITABLE = 6;

    public static function getStateOptions()
    {
        return [
            self::STATE_NORMAL => "Normal",
            self::STATE_GOOD_RATING => "5-Star Rating",
            self::STATE_WARNING => "Warning",
            self::STATE_HIGH_RISK => "High Risk/May Fail",
            self::STATE_DISPUTE => "Disputed",
            self::STATE_NOT_RESPONDING => "Client Not-Responding",
            self::STATE_NOT_PROFITABLE => "Not Profitable"
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_NORMAL => "primary",
            self::STATE_GOOD_RATING => "success",
            self::STATE_WARNING => "warning",
            self::STATE_HIGH_RISK => "info",
            self::STATE_DISPUTE => "danger",
            self::STATE_NOT_RESPONDING => "danger",
            self::STATE_NOT_PROFITABLE => "danger"
        ];
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_NORMAL => [
                self::STATE_GOOD_RATING,
                self::STATE_WARNING,
                self::STATE_HIGH_RISK,
                self::STATE_DISPUTE,
                self::STATE_NOT_RESPONDING,
                self::STATE_NOT_PROFITABLE
            ],
            self::STATE_GOOD_RATING => [
                self::STATE_NORMAL,
                self::STATE_WARNING,
                self::STATE_HIGH_RISK,
                self::STATE_DISPUTE,
                self::STATE_NOT_RESPONDING,
                self::STATE_NOT_PROFITABLE
            ],
            self::STATE_WARNING => [
                self::STATE_NORMAL,
                self::STATE_GOOD_RATING,
                self::STATE_HIGH_RISK,
                self::STATE_DISPUTE,
                self::STATE_NOT_RESPONDING,
                self::STATE_NOT_PROFITABLE
            ],
            self::STATE_HIGH_RISK => [
                self::STATE_NORMAL,
                self::STATE_GOOD_RATING,
                self::STATE_WARNING,
                self::STATE_DISPUTE,
                self::STATE_NOT_RESPONDING,
                self::STATE_NOT_PROFITABLE
            ],
            self::STATE_DISPUTE => [
                self::STATE_NORMAL,
                self::STATE_GOOD_RATING,
                self::STATE_WARNING,
                self::STATE_HIGH_RISK,
                self::STATE_NOT_RESPONDING,
                self::STATE_NOT_PROFITABLE
            ],
            self::STATE_NOT_RESPONDING => [
                self::STATE_NORMAL,
                self::STATE_GOOD_RATING,
                self::STATE_WARNING,
                self::STATE_HIGH_RISK,
                self::STATE_DISPUTE,
                self::STATE_NOT_PROFITABLE
            ],
            self::STATE_NOT_PROFITABLE => [
                self::STATE_NORMAL,
                self::STATE_GOOD_RATING,
                self::STATE_WARNING,
                self::STATE_HIGH_RISK,
                self::STATE_DISPUTE,
                self::STATE_NOT_RESPONDING
            ]
        ];
    }

    public function getStateBadge($onlyClass = false)
    {
        $list = self::getStateBadgeClassList();
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public function isAllowed($manager = false)
    {
        if (User::isAdmin())
            return true;

        if ($this->isInTeam()) {
            return true;
        }

        if (User::hasRankGreaterThan(9000)) {
            return true;
        }

        return false;
    }

    public function isInTeam()
    {
        $query = Team::find()->where([
            'user_id' => \Yii::$app->user->identity->id
        ])->andWhere([
            'project_id' => $this->id
        ]);
        $count = $query->count();
        if ($count > 0) {
            return true;
        }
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

    public static function getProjectOptions()
    {
        return self::listData(Project::findActive()->all());
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = \date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
            if (empty($this->title)) {
                $this->title = $this->type . ':' . $this->state;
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
        return '{{%pms_project_report}}';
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
                    // 'title',
                    'content',
                    'learnings',
                    'project_id',
                    'state_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'content',
                    'learnings',
                    'demo_links',
                    'performance'
                ],
                'string'
            ],
            [
                [
                    'type_id',
                    'state_id',
                    'show_in_portfolio',
                    'current_status_id',
                    'project_id',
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
                    'title',
                    'comment',
                    'next_action'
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
                    'title',
                    'comment',
                    'next_action',
                    'show_in_portfolio'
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
            'content' => Yii::t('app', 'Why Its in Loss?'),
            'learnings' => Yii::t('app', 'What should we do it make it profitable?'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'show_in_portfolio' => Yii::t('app', 'Show In Portfolio'),
            'demo_links' => Yii::t('app', 'Demo Links'),
            'performance' => Yii::t('app', 'Performance Data'),
            'comment' => Yii::t('app', 'Client Feedback'),
            'next_action' => Yii::t('app', 'Next Action'),
            'current_status_id' => Yii::t('app', 'Project Performance'),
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
        if (! $this->project->isAllowed()) {
            return false;
        }
        if (! $this->project->isNotClosed()) {
            return false;
        }
        return true;
    }

    /**
     * Calculates all-related data for Project
     *
     * @return string
     */
    public function getPerformanceData()
    {
        $total_hours = $this->project->getTotalTime();
        $estimated_hours = $this->project->getEstimatedHours();
        $actual_hours = $this->project->getTotalProjectTime();
        $pending_hours = $this->project->getPendingTaskHours();
        $milestones = $this->project->getMilestones()->count();
        $completed_milestones = $this->project->getMilestones()
            ->andWhere([
            'state_id' => Milestone::STATE_COMPLETED
        ])
            ->count();
        $total_amount = $this->project->getMilestonesTotal() . ' USD';
        $paid_amount = $this->project->getPaidInvoices() . ' USD';
        $tasks_completed = $this->project->getTasks()
            ->andWhere([
            'in',
            'state_id',
            [
                Task::STATE_FIXED,
                Task::STATE_UNDERREVIEW,
                Task::STATE_CLOSED
            ]
        ])
            ->count();
        $tr_completed = $this->project->getTestRequests()
            ->andWhere([
            'in',
            'state_id',
            [
                TestRequest::STATE_INREVIEW,
                TestRequest::STATE_COMPLETED
            ]
        ])
            ->count();
        $performance = 'Total Hours: ' . $total_hours . '<br>' . ' Estimated Hours: ' . $estimated_hours . '<br>' . ' Actual Hours: ' . $actual_hours . '<br>' . ' Pending Hours: ' . $pending_hours . '<br>';
        $performance .= ' Total Milestones: ' . $milestones . '<br>' . ' Completed Milestones: ' . $completed_milestones . '<br>' . ' Total Amount: ' . $total_amount . '<br>';
        $performance .= ' Paid Amount: ' . $paid_amount . '<br>' . ' Tasks Completed: ' . $tasks_completed . '<br>' . ' TR Completed: ' . $tr_completed;
        return $performance;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['content'] = $this->content;
        $json['learnings'] = $this->learnings;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['show_in_portfolio'] = $this->show_in_portfolio;
        $json['demo_links'] = $this->demo_links;
        $json['performance'] = $this->performance;
        $json['comment'] = $this->comment;
        $json['next_action'] = $this->next_action;
        $json['current_status_id'] = $this->current_status_id;
        $json['project_id'] = $this->project_id;
        $json['created_on'] = $this->created_on;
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

            $model->title = $faker->text(10);
            $model->content = $faker->text;
            $model->learnings = $faker->text;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->show_in_portfolio = $faker->boolean;
            $model->demo_links = $faker->text;
            $model->performance = $faker->text;
            $model->comment = $faker->text(10);
            $model->next_action = $faker->text(10);
            $model->current_status_id = 0;
            $model->project_id = 1;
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

            $model->title = isset($item['title']) ? $item['title'] : $faker->text(10);

            $model->content = isset($item['content']) ? $item['content'] : $faker->text;

            $model->learnings = isset($item['learnings']) ? $item['learnings'] : $faker->text;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->show_in_portfolio = isset($item['show_in_portfolio']) ? $item['show_in_portfolio'] : $faker->boolean;

            $model->demo_links = isset($item['demo_links']) ? $item['demo_links'] : $faker->text;

            $model->performance = isset($item['performance']) ? $item['performance'] : $faker->text;

            $model->comment = isset($item['comment']) ? $item['comment'] : $faker->text(10);

            $model->next_action = isset($item['next_action']) ? $item['next_action'] : $faker->text(10);

            $model->current_status_id = isset($item['current_status_id']) ? $item['current_status_id'] : 0;

            $model->project_id = isset($item['project_id']) ? $item['project_id'] : 1;
            $model->save();
        }
    }

    public function afterSave($insert, $changedAttributes)
    {
        return parent::afterSave($insert, $changedAttributes);
    }
}
