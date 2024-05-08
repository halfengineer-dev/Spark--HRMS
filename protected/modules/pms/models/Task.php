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

use app\components\helpers\TArrayHelper;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\Feed;
use app\models\User;
use app\modules\comment\models\Comment;
use app\modules\gitlab\models\Commit;
use app\modules\helpdesk\models\Ticket;
use app\modules\notification\models\Notification;
use app\modules\qa\models\Request;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\ActiveQuery;
use yii\helpers\Html;
use yii\helpers\Url;
use app\models\File;
use app\components\helpers\TStringHelper;

/**
 * This is the model class for table "tbl_pms_task".
 *
 * @property integer $id
 * @property string $title
 * @property string $description
 * @property integer $project_id
 * @property integer $git_commit_required
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $platform_id
 * @property integer $test_request_id
 * @property integer $milestone_id
 * @property integer $duplicate_id
 * @property string $conclusion
 * @property integer $priority_id
 * @property string $planned_start_date
 * @property string $planned_end_date
 * @property string $start_date
 * @property string $end_date
 * @property integer $estimated_time
 * @property integer $actual_time
 * @property string $created_on
 * @property integer $assign_to_id
 * @property integer $created_by_id === Related data ===
 * @property User $assignTo
 * @property integer $responsible_user_id
 * @property User $createdBy
 * @property Project $project
 * @property TaskLink[] $taskLinks
 * @property TaskLink[] $taskLinks0
 * @property Timer[] $timers
 * @property TaskType $type
 * @property Milestone $milestone
 */
class Task extends \app\components\TActiveRecord
{

    public $old_assign_to_id = null;

    public $user;

    public $total_bugs;

    const PRIORITY_MEDIUM = 0;

    const PRIORITY_LOW = 1;

    const PRIORITY_HIGH = 2;

    const PRIORITY_CRITICAL = 3;

    const STATE_NEW = 0;

    const STATE_ASSIGNED = 1;

    const STATE_INPROGRESS = 2;

    const STATE_UNDERREVIEW = 3;

    const STATE_FIXED = 4;

    const STATE_HOLD = 5;

    const STATE_CLOSED = 6;

    const IS_NOT_ARCHIVED = 0;

    const IS_ARCHIVED = 1;

    const TYPE_ISSUE = 1;

    const FIFTEEN = 15;

    const THIRTY = 30;

    public function __toString()
    {
        $duration = \Yii::$app->formatter->asHours($this->estimated_time, '%02d:%02d') . '=>' . \Yii::$app->formatter->asHours($this->actual_time, '%02d:%02d');
        $milestone = empty($this->milestone) ? $this->getPriority() : 'M-' . $this->milestone->code . '][' . $this->getPriority();
        return 'Task-' . $this->id . ': ' . $this->title . '  [' . $milestone . '] ' . '  [' . $this->platform . '] ' . '  [' . $duration . '] ';
    }

    public static function getProjectOptions()
    {
        if (User::hasRankGreaterThan(9000)) {
            return self::listData(Project::findActive()->orderBy('id DESC')->all());
        }
        return self::listData(Project::getMy()->orderBy('id DESC')->all());
    }

    public static function getTypeOptions()
    {
        return self::listData(TaskType::findActive()->all());
    }

    public function getTypes()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_NEW => [
                self::STATE_ASSIGNED,
                self::STATE_HOLD,
                self::STATE_CLOSED
            ],
            self::STATE_ASSIGNED => [
                self::STATE_INPROGRESS,
                self::STATE_HOLD,
                self::STATE_FIXED,
                self::STATE_CLOSED
            ],
            self::STATE_INPROGRESS => [
                self::STATE_UNDERREVIEW,
                self::STATE_HOLD,
                self::STATE_FIXED,
                self::STATE_CLOSED
            ],
            self::STATE_UNDERREVIEW => [
                self::STATE_ASSIGNED,
                self::STATE_FIXED,
                self::STATE_CLOSED
            ],
            self::STATE_FIXED => [
                self::STATE_CLOSED,
                self::STATE_ASSIGNED
            ],
            self::STATE_HOLD => [
                self::STATE_ASSIGNED,
                self::STATE_CLOSED
            ],
            self::STATE_CLOSED => [
                self::STATE_ASSIGNED,
                self::STATE_CLOSED
            ]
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

    public static function getStateOptions()
    {
        return [
            self::STATE_NEW => "New",
            self::STATE_ASSIGNED => "Assigned",
            self::STATE_INPROGRESS => "In-Progress",
            self::STATE_UNDERREVIEW => "In-Review",
            self::STATE_FIXED => "Fixed",
            self::STATE_HOLD => "Hold",
            self::STATE_CLOSED => "Closed"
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
            self::STATE_NEW => "secondary",
            self::STATE_ASSIGNED => "success",
            self::STATE_INPROGRESS => "primary",
            self::STATE_UNDERREVIEW => "secondary",
            self::STATE_FIXED => "success",
            self::STATE_HOLD => "warning",
            self::STATE_CLOSED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getPlatformOptions()
    {
        return self::listData(Platform::find()->all());
    }

    public function getMilestoneOptions()
    {
        return self::listData($this->project->getMilestonesPending()->all());
    }

    public function getPlatform()
    {
        return $this->hasOne(Platform::className(), [
            'id' => 'platform_id'
        ])->cache();
    }

    public function getTestRequest()
    {
        return $this->hasOne(Request::className(), [
            'id' => 'test_request_id'
        ])->cache();
    }

    public function getMilestone()
    {
        return $this->hasOne(Milestone::className(), [
            'id' => 'milestone_id'
        ]);
    }

    public function getDuplicateOptions()
    {
        return self::listData($this->project->getTasks());
    }

    public function getDuplicate()
    {
        return $this->hasOne(Task::className(), [
            'id' => 'duplicate_id'
        ]);
    }

    public function getSimilarTasks()
    {
        $query = self::find()->where([
            'like',
            'title',
            $this->title
        ])->andWhere([
            'not in',
            'id',
            [
                $this->id
            ]
        ]);
        return $query;
    }

    public static function getPriorityOptions()
    {
        return [
            self::PRIORITY_MEDIUM => "Medium",
            self::PRIORITY_LOW => "Low",
            self::PRIORITY_HIGH => "High",
            self::PRIORITY_CRITICAL => "Client"
        ];
    }

    public function getPriority()
    {
        $list = self::getPriorityOptions();
        return isset($list[$this->priority_id]) ? $list[$this->priority_id] : 'Not Defined';
    }

    public function getAssignToOptions()
    {
        return $this->project->getTeamUsers();
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {

            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->assign_to_id)) {
                $this->assign_to_id = isset($this->project) ? $this->project->manager_id : null;
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = User::getCurrentUser();
            }
        }
        if ($this->type_id != self::TYPE_ISSUE) {
            $this->responsible_user_id = null;
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%pms_task}}';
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
                    'project_id',
                    'estimated_time',
                    'assign_to_id',
                    'created_by_id',
                    'milestone_id'
                ],
                'required'
            ],
            [
                [
                    'description'
                ],
                'string'
            ],
            [
                [
                    'project_id',
                    'type_id',
                    'state_id',
                    'platform_id',
                    'test_request_id',
                    'milestone_id',
                    'duplicate_id',
                    'priority_id',
                    'assign_to_id',
                    'created_by_id',
                    'responsible_user_id',
                    'git_commit_required'
                ],
                'integer'
            ],
            [
                [
                    'planned_start_date',
                    'planned_end_date',
                    'start_date',
                    'end_date',
                    'created_on',
                    'actual_time'
                ],
                'safe'
            ],
            [
                'responsible_user_id',
                'required',
                'when' => function ($model) {
                    return $model->type_id == self::TYPE_ISSUE;
                },
                'on' => [
                    'add',
                    'update'
                ]
            ],
            [
                [
                    'estimated_time'
                ],
                'validateTime'
            ],
            [
                [
                    'title'
                ],
                'titleUniqueCheck',
                'on' => "add"
            ],
            [
                'planned_end_date',
                'compare',
                'compareAttribute' => 'planned_start_date',
                'operator' => '>=',
                'message' => "End date can not be less than from Start date.",
                'type' => 'date'
            ],
            [
                [
                    'planned_end_date'
                ],
                function ($attribute, $params, $validator) {
                    $end_date = date('Y-m-d', strtotime("$this->planned_start_date +7 days"));
                    if ($this->isNewRecord && $this->$attribute > $end_date) {
                        $this->addError($attribute, 'End date should not be greater than 7 days from start date');
                    }
                    if ($this->milestone && $this->$attribute > $this->milestone->planned_end_date) {
                        $this->addError($attribute, 'End date should not be more than from milestone end date: ' . $this->milestone->planned_end_date);
                    }
                }
            ],

            [
                [
                    'planned_start_date'
                ],
                function ($attribute, $params, $validator) {
                    if ($this->isNewRecord && $this->$attribute < date('Y-m-d')) {
                        $this->addError($attribute, 'Start date should not be less than from current date');
                    }
                    if ($this->milestone && $this->$attribute > $this->milestone->planned_end_date) {
                        $this->addError($attribute, 'Start date should not be more than from milestone end date: ' . $this->milestone->planned_end_date);
                    }
                }
            ],
            [
                [
                    'title',
                    'conclusion'
                ],
                'string',
                'max' => 256
            ],
            [
                'conclusion',
                'app\components\validators\TKeywordValidator',
                'on' => "conclusion"
            ],
            [
                [
                    'conclusion'
                ],
                'required',
                'on' => "conclusion"
            ],
            [
                [
                    'assign_to_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'assign_to_id' => 'id'
                ]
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
                'targetClass' => TaskType::className(),
                'targetAttribute' => [
                    'type_id' => 'id'
                ]
            ],
            [
                [
                    'title',
                    'conclusion'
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
            'project_id' => Yii::t('app', 'Project'),
            'git_commit_required' => Yii::t('app', 'Git Commit Required'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'platform_id' => Yii::t('app', 'Platform'),
            'test_request_id' => Yii::t('app', 'Test Request'),
            'milestone_id' => Yii::t('app', 'Milestone'),
            'duplicate_id' => Yii::t('app', 'Duplicate'),
            'conclusion' => Yii::t('app', 'Conclusion'),
            'priority_id' => Yii::t('app', 'Priority'),
            'responsible_user_id' => Yii::t('app', 'Bug caused by '),
            'planned_start_date' => Yii::t('app', 'Planned Start Date'),
            'planned_end_date' => Yii::t('app', 'Planned End Date'),
            'start_date' => Yii::t('app', 'Actual Start Date'),
            'end_date' => Yii::t('app', 'Actual End Date'),
            'estimated_time' => Yii::t('app', 'Estimated Time'),
            'actual_time' => Yii::t('app', 'Actual Time'),
            'created_on' => Yii::t('app', 'Created On'),
            'assign_to_id' => Yii::t('app', 'Assign To'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $scenarios['conclusion'] = [
            'conclusion'
        ];

        $scenarios['title'] = [
            'add'
        ];

        $scenarios['responsible_user_id'] = [
            'update'
        ];

        return $scenarios;
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssignTo()
    {
        return $this->hasOne(User::className(), [
            'id' => 'assign_to_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getResponsibleUser()
    {
        return $this->hasOne(User::className(), [
            'id' => 'responsible_user_id'
        ])->cache();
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
    public function getProject()
    {
        return $this->hasOne(Project::className(), [
            'id' => 'project_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(TaskType::className(), [
            'id' => 'type_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTaskLinks()
    {
        return $this->hasMany(TaskLink::className(), [
            'link_task_id' => 'id'
        ]);
    }

    public static function getPendingTask()
    {
        $query = Task::find()->where([
            'in',
            'state_id',
            [
                Task::STATE_INPROGRESS,
                // Task::STATE_HOLD,
                Task::STATE_ASSIGNED
            ]
        ]);
        return $query;
    }

    public static function getPendingTaskTime()
    {
        $query = self::getPendingTask();
        $time = $query->sum('estimated_time');
        return \Yii::$app->formatter->asHours($time);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLinkTasks()
    {
        return $this->hasMany(TaskLink::className(), [
            'task_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTimers()
    {
        return $this->hasMany(Timer::className(), [
            'task_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTimersRunning()
    {
        return $this->getTimers()->andWhere([
            'state_id' => Timer::STATE_START
        ]);
    }

    public function getCommits()
    {
        return $this->hasMany(Commit::className(), [
            'task_id' => 'id'
        ]);
    }

    public function getTodaysCommits()
    {
        return $this->getCommits()->andWhere([
            'DATE(created_on)' => date('Y-m-d')
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveTimer()
    {
        return Timer::find()->where([
            'task_id' => $this->id,
            'state_id' => Timer::STATE_START
        ])->one();
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['TaskLinks'] = [
            'taskLinks',
            'TaskLink',
            'id',
            'task_id'
        ];
        $relations['Timers'] = [
            'timers',
            'Timer',
            'id',
            'task_id'
        ];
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
        $relations['assign_to_id'] = [
            'assignTo',
            'User',
            'id'
        ];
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
            'TaskType',
            'id'
        ];
        $relations['platform_id'] = [
            'platform',
            'ProjectPlatform',
            'id'
        ];
        $relations['milestone_id'] = [
            'milestone',
            'Milestone',
            'id'
        ];
        $relations['responsible_user_id'] = [
            'responsibleUser',
            'User',
            'id'
        ];
        return $relations;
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
        TaskLink::deleteRelatedAll([
            'task_id' => $this->id
        ]);
        Timer::deleteRelatedAll([
            'task_id' => $this->id
        ]);
        Commit::deleteRelatedAll([
            'task_id' => $this->id
        ]);
        return true;
    }

    public function archive()
    {
        Timer::deleteRelatedAll([
            'task_id' => $this->id
        ]);
        Commit::deleteRelatedAll([
            'task_id' => $this->id
        ]);
        Comment::deleteRelatedAll($this->getComments());
        File::deleteRelatedAll($this->getFiles());
        Feed::deleteRelatedAll($this->getFeeds());
        return true;
    }

    public function beforeSave($insert)
    {
        if (! $this->project->isActive()) {
            return false;
        }
        if (! $this->project->isAllowed()) {
            return false;
        }

        if (! parent::beforeSave($insert)) {
            return false;
        }

        if (\Yii::$app instanceof \yii\console\Application || defined('MIGRATION_IN_PROGRESS')) {
            return true;
        }

        $this->updateActualTime();

        if ($this->milestone) {
            self::log('  overrun :' . $this->milestone->isDelayed());
            if (! User::hasRankGreaterThan(9000) && $this->milestone->isDelayed()) {
                self::log('  Form Error :milestone overrun');
                $this->addError('title', 'milestone overrun');
            }
        } /*
           * $settings = new SettingsForm();
           *
           * if (! $settings->enable) {
           * self::log("Not enabled");
           * return 0;
           * }
           * // if (! User::hasRankGreaterThan(9000) && $this->planned_end_date != $this->oldAttributes['planned_end_date']) {
           * // if ($settings->allowExtendTaskEndDate) {
           * // return true;
           * // }
           * // $this->addError('planned_end_date', 'You are not allowed to extend end date');
           * // return false;
           * // }
           *
           */

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            if ($this->state_id != self::STATE_INPROGRESS) {
                $this->stopTimer();
            }
            switch ($this->state_id) {
                case self::STATE_NEW:
                    if (! User::isAdmin()) {
                        return false;
                    }
                    break;
                case self::STATE_ASSIGNED:
                    $this->conclusion = null;

                    break;
                case self::STATE_INPROGRESS:
                    if ($this->assign_to_id != Yii::$app->user->identity->id) {
                        return false;
                    }
                    $this->start_date = date("Y-m-d H:i:s");
                    // $this->end_date = null;
                    break;
                case self::STATE_UNDERREVIEW:
                    if ($this->project->git_enabled && $this->git_commit_required) {
                        if (! $this->hasCommit() && ! (Yii::$app->user->identity->hasRank(9000))) {
                            $this->addError('state_id', 'You cannot mark the task under-review as there is no commit on the task.');
                            return false;
                        }
                    }
                    if (empty($this->conclusion)) {
                        Yii::$app->response->redirect($this->getUrl('conclusion'))
                            ->send();
                        return false;
                    }
                    $this->end_date = date('Y-m-d H:i:s');
                    break;
                case self::STATE_FIXED:
                    if (! User::hasRankGreaterThan(5000) && $this->assignTo->isSelf()) {
                        $this->addError('assign_to_id', 'You cannot mark the task fixed.');
                        return false;
                    }
                    if (empty($this->end_date)) {
                        $this->end_date = date("Y-m-d H:i:s");
                    }
                    break;
                case self::STATE_HOLD:
                    if (! User::hasRankGreaterThan(9000)) {
                        return false;
                    }

                    break;
                case self::STATE_CLOSED:
                    if (empty($this->end_date)) {
                        $this->end_date = date("Y-m-d H:i:s");
                    }
                    if ($old_state >= self::STATE_INPROGRESS && empty($this->conclusion)) {
                        Yii::$app->response->redirect($this->getUrl('conclusion'))
                            ->send();
                        return false;
                    }
                    if (! User::hasRankGreaterThan(9000)) {
                        return false;
                    }
                    break;
            }
        }

        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $sendEmail = true;

        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

        if (! \Yii::$app instanceof \yii\console\Application && ! defined('MIGRATION_IN_PROGRESS') && ($insert || $old_state != $this->state_id)) {
            $sub = $this->getSubject();
            $content = $this->getBodyContent($old_state);
            switch ($this->state_id) {
                case self::STATE_NEW:
                    $sendEmail = false;
                    $sub = 'New Task Created : ' . $this->id . ': ' . $this->title;
                    break;
                case self::STATE_ASSIGNED:
                    $sub = 'New Task Assigned : ' . $this->id . ': ' . $this->title;
                    $this->updateHistory('New Task Assigned to: ' . $this->assignTo);
                    $this->assignTaskMail($sub);
                    break;
                case self::STATE_INPROGRESS:
                    $sendEmail = false;
                    if ($this->milestone) {
                        $this->milestone->markInProgress();
                    }

                    break;
                case self::STATE_UNDERREVIEW:
                    $sendEmail = false;
                    if ($this->milestone) {
                        $this->milestone->markInProgress();
                    }
                    break;
                case self::STATE_FIXED:

                    $sendEmail = false;
                    if ($this->milestone) {
                        $this->milestone->markInProgress();
                    }
                    break;
                case self::STATE_HOLD:
                    break;
                case self::STATE_CLOSED:
                    $sendEmail = false;
                    $this->archive();
                    break;
            }
            if ($sendEmail) {

                EmailQueue::add([
                    'model' => $this,
                    'to' => $this->project->manager->email,
                    'subject' => $sub,
                    'html' => $content
                ], true);
                EmailQueue::add([
                    'model' => $this,
                    'to' => $this->assignTo->email,
                    'subject' => $sub,
                    'html' => $content
                ], true);
                // $this->updateHistory($sub);
            }
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function getTimerStatus()
    {
        $timer = Timer::find()->where([
            'task_id' => $this->id,
            'state_id' => Timer::STATE_START
        ])->one();
        if ($timer != null) {
            return Html::tag('span', 'Running', [
                'class' => 'badge bg-warning'
            ]);
        }
        return false;
    }

    public function getSubject()
    {
        $subject = 'Task-' . $this->id . ' :State Changed to ' . $this->getState();
        return $subject;
    }

    public function getBodyContent($old_state)
    {
        $msg = ' State Changed from :  ' . $this->getStateOptions()[$old_state] . ' to : ' . $this->getStateOptions()[$this->state_id];

        if ($this->state_id == Task::STATE_NEW) {
            $msg = 'New Task Created : ' . $this->id . ': ' . $this->title;
        }
        // $msg .= $this->linkify();
        $html = TEmailTemplateHelper::renderFile('@app/modules/pms/template/task.php', [
            'model' => $this,
            'content' => $msg
        ]);

        return $html;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['description'] = $this->description;
        $json['project_id'] = $this->project_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['platform_id'] = $this->platform_id;
        $json['test_request_id'] = $this->test_request_id;
        $json['milestone_id'] = $this->milestone_id;
        $json['duplicate_id'] = $this->duplicate_id;
        $json['conclusion'] = $this->conclusion;
        $json['priority_id'] = $this->priority_id;
        $json['start_date'] = $this->start_date;
        $json['end_date'] = $this->end_date;
        $json['estimated_time'] = $this->estimated_time;
        $json['actual_time'] = $this->actual_time;
        $json['created_on'] = $this->created_on;
        $json['assign_to_id'] = $this->assign_to_id;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // assignTo
            $list = $this->assignTo;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['assignTo'] = $relationData;
            } else {
                $json['AssignTo'] = $list;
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
            // taskLinks
            $list = $this->taskLinks;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['taskLinks'] = $relationData;
            } else {
                $json['TaskLinks'] = $list;
            }
            // taskLinks0
            $list = $this->taskLinks0;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['taskLinks0'] = $relationData;
            } else {
                $json['TaskLinks0'] = $list;
            }
            // timers
            $list = $this->timers;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['timers'] = $relationData;
            } else {
                $json['Timers'] = $list;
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
        $types = array_keys(self::getTypeOptions());
        $projects = array_keys(self::getProjectOptions());
        $platforms = array_keys(self::getPlatformOptions());
        $priority = array_keys(self::getPriorityOptions());
        $user = array_keys(self::getAssignToOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();

            $model->title = $faker->text(10);

            $model->description = $faker->text;
            $model->project_id = $projects[rand(0, count($projects) - 1)];
            $model->type_id = $types[rand(0, count($types) - 1)];
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->platform_id = $platforms[rand(0, count($platforms) - 1)];

            $model->test_request_id = 1;

            $model->milestone_id = 1;
            $model->duplicate_id = 1;
            $model->conclusion = $faker->text(10);
            $model->priority_id = $priority[rand(0, count($priority) - 1)];

            $model->start_date = $faker->dateTime;
            $model->end_date = $faker->dateTime;
            $model->estimated_time = 1;

            $model->actual_time = 1;
            $model->assign_to_id = $user[rand(0, count($user) - 1)];

            $model->created_by_id = User::getCurrentUser();

            $model->save();
        }
    }

    public static function pendingTasks($user_id = 0)
    {
        $user_id = $user_id == 0 ? \Yii::$app->user->id : $user_id;
        $projectid = Team::find()->select([
            'project_id'
        ])->where([
            'user_id' => $user_id
        ]);
        $task = self::find()->Where([
            'not in',
            'state_id',
            [
                self::STATE_CLOSED,
                self::STATE_FIXED
            ]
        ])->andWhere([
            'in',
            'project_id',
            $projectid
        ]);
        return $task;
    }

    public static function getMyTasksFormatted($user_id, $absolute = false)
    {
        $dataQuery = self::getMy($user_id);

        $dataQuery->orderBy([
            'planned_end_date' => SORT_ASC,
            'priority_id' => SORT_DESC
        ]);

        // $data->limit(30);
        $tasksCount = $dataQuery->count();
        $html = '<div>';
        if ($tasksCount) {
            $pending = $dataQuery->sum('estimated_time') - $dataQuery->sum('actual_time');

            if ($pending < 36000) {
                $html = '<div class="bg-warning">';
            }
            $html .= '<h4> Tasks [ ' . $tasksCount . ' ][ ' . \Yii::$app->formatter->asHours($pending) . ' ] </h4>';

            $html .= self::formatTasksByQuery($dataQuery, 0, $absolute);
            $html .= self::formatTasksByQuery($dataQuery, 1, $absolute);
            $html .= self::formatTasksByQuery($dataQuery, 2, $absolute);
        }
        $request = Request::getMy($user_id);

        $request->orderBy('planned_end_date ASC');
        $testsCount = $request->count();

        if ($testsCount) {
            $pending = $request->sum('estimated_time') - $request->sum('actual_time');
            $html .= '<h4> Test Requests [ ' . $testsCount . ' ][ ' . \Yii::$app->formatter->asHours($pending) . ' ] </h4>';
            $html .= '<ol>';
            foreach ($request->each() as $request) {
                $badge = $request->getTimerStatus();
                $date = date('Y-m-d', strtotime($request->planned_end_date));
                $html .= '<li>';
                if ($request->isDelayed()) {
                    $html .= '<span class="badge bg-danger"> Delayed </span> ';
                }
                $html .= $request->linkify(null, $absolute) . ' - ' . $request->project . ' [' . $date . '] ' . ' ] ' . ' [' . $request->getPriority() . '] ' . $badge . $request->getStateBadge();
                $html .= '</li>';
            }
            $html .= '</ol>';
        }

        $html .= Ticket::getTodoTicket($user_id, $absolute);
        return $html;
    }

    /**
     *
     * @param
     *            dataQuery
     * @param
     *            tasksCount
     * @param
     *            date
     * @param
     *            pending
     */
    private static function formatTasksByQuery($dataQuery, $days = 0, $absolute = 0)
    {
        $localQuery = clone $dataQuery;
        $targetDate = date('Y-m-d', strtotime($days . ' days'));

        if ($days == 0) {
            $localQuery->andWhere([
                '<=',
                'DATE(planned_end_date)',
                $targetDate
            ]);
        } elseif ($days < 2) {
            $localQuery->andWhere([
                'DATE(planned_end_date)' => $targetDate
            ]);
        } else {
            $localQuery->andWhere([
                '>=',
                'DATE(planned_end_date)',
                $targetDate
            ]);
        }

        if ($localQuery->count() == 0) {
            return '';
        }

        $pending = $localQuery->sum('estimated_time') - $localQuery->sum('actual_time');
        $html = '<b> Date  [ ' . $targetDate . ' ][ ' . \Yii::$app->formatter->asHours($pending) . ' ] </b>';

        $html .= '<ol>';
        foreach ($localQuery->each() as $task) {
            $badge = $task->getTimerStatus();
            $html .= '<li>';
            if ($task->isDelayed()) {
                $html .= '<span class="badge bg-danger"> Delayed </span> ';
            }
            if ($task->priority_id == self::PRIORITY_HIGH || $task->priority_id == self::PRIORITY_CRITICAL) {
                $html .= '<span class="badge bg-warning"> ' . $task->priority . ' </span> ';
            }
            $date = date('Y-m-d', strtotime($task->planned_end_date ?? date('Y-m-d')));

            $html .= $task->linkify(null, $absolute) . ' - ' . $task->project . ' [' . $date . '] ' . ' ] ' . $task->getStateBadge() . $badge;
            $html .= '</li>';
        }
        $html .= '</ol>';
        $html .= '</div>';
        return $html;
    }

    public function getTasksByTitle($absolute = false)
    {
        $html = '';
        $html .= '<ol>';
        $badge = $this->getTimerStatus();
        $html .= '<li class="mt-1">';
        if ($this->isDelayed()) {
            $html .= '<span class="badge bg-danger"> Delayed </span> ';
        }
        if ($this->priority_id == self::PRIORITY_HIGH || $this->priority_id == self::PRIORITY_CRITICAL) {
            $html .= '<span class="badge bg-warning"> ' . $this->priority . ' </span> ';
        }
        $date = date('Y-m-d', strtotime($this->planned_end_date ?? date('Y-m-d')));
        $html .= $this->linkify(null, $absolute) . ' - ' . $this->project . ' [' . $date . '] ' . ' ] ' . $this->getStateBadge() . $badge;
        $html .= '</li>';

        $html .= '</ol>';

        return $html;
    }

    public static function getMy($user_id = null)
    {
        if ($user_id === null) {
            $user_id = \Yii::$app->user->id;
        }
        $task = self::find()->Where([
            'in',
            'state_id',
            [
                // self::STATE_HOLD,
                self::STATE_INPROGRESS,
                self::STATE_ASSIGNED,
                self::STATE_NEW
            ]
        ]);

        if (! is_array($user_id)) {
            $user_id = [
                $user_id
            ];
        }
        $task->andWhere([
            'in',
            'assign_to_id',
            $user_id
        ]);

        return $task;
    }

    public static function getMyProvider($user_id = null)
    {
        $dataProvider = new ActiveDataProvider([
            'query' => self::getMy($user_id),
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        return $dataProvider;
    }

    public static function completeTasks()
    {
        $projectid = Team::find()->select([
            'project_id'
        ])->where([
            'user_id' => \Yii::$app->user->id
        ]);
        $task = self::find()->Where([
            'state_id' => Task::STATE_CLOSED
        ])->andWhere([
            'in',
            'project_id',
            $projectid
        ]);

        return $task;
    }

    public static function assignedTasks($state_id = self::STATE_NEW, $company_id = null)
    {
        $task = self::find()->alias('t');

        if ($company_id != null) {
            $task->where([
                't.state_id' => $state_id
            ])
                ->joinWith('project as p')
                ->andWhere([
                'p.company_id' => $company_id
            ]);
        } else {
            $task->where([
                't.state_id' => $state_id
            ]);
        }
        $task->joinWith('project as p')->andFilterWhere([
            'like',
            'p.company_id',
            \Yii::$app->user->company
        ]);

        return $task;
    }

    public static function timerReport($company_id = null)
    {
        $query = self::find()->alias('t');
        $query->andWhere([
            '!=',
            't.estimated_time',
            '0'
        ]);
        $query->andWhere([
            '!=',
            't.actual_time',
            '0'
        ]);

        $query->andWhere([
            'not in',
            't.state_id',
            [
                self::STATE_UNDERREVIEW,
                self::STATE_CLOSED,
                self::STATE_FIXED
            ]
        ]);
        $query->andFilterWhere([
            '>',
            't.actual_time',
            't.estimated_time'
        ]);
        if ($company_id != null) {
            $query->joinWith("project as p")->andWhere([
                'p.company_id' => $company_id
            ]);
        }

        return new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
    }

    public function getTeamUsers()
    {
        return $this->project->getTeamUsers();
    }

    public static function findActive($state_id = 1)
    {
        return Yii::createObject(ActiveQuery::class, [
            get_called_class()
        ])->andWhere([
            'in',
            'state_id',
            [
                self::STATE_ASSIGNED,
                self::STATE_INPROGRESS,
                self::STATE_UNDERREVIEW,
                self::STATE_HOLD
            ]
        ]);
    }

    public static function monthly($state = null, $created_by_id = null, $dateAttribute = 'created_on', $company = null)
    {
        $date = new \DateTime(date('Y-m'));

        $date->modify('-1 year');
        $count = [];
        $query = self::find()->cache()
            ->alias('t')
            ->joinWith('project as p');
        for ($i = 1; $i <= 12; $i ++) {
            $date->modify('+1 months');
            $year = $date->format('Y');
            $month = $date->format('m');

            $query->where([
                "MONTH(t." . $dateAttribute . ")" => $month,
                "YEAR(t." . $dateAttribute . ")" => $year
            ]);

            if ($created_by_id !== null) {
                $query->andWhere([
                    't.created_by_id' => $created_by_id
                ]);
            }
            if ($state !== null) {
                $state = is_array($state) ? $state : [
                    $state
                ];
                $query->andWhere([
                    'in',
                    't.state_id',
                    $state
                ]);
            }
            if ($company != null) {
                $query->andWhere([
                    'p.company_id' => $company
                ]);
            } else {
                $query->andFilterWhere([
                    'like',
                    'p.company_id',
                    \Yii::$app->user->company
                ]);
            }

            $count[$month] = (int) $query->count();
        }
        return $count;
    }

    public static function monthlyTime($timeAttribute = 'estimated_time')
    {
        $date = new \DateTime(date('Y-m'));

        $date->modify('-1 year');
        $count = [];
        $query = self::find()->cache()->alias('t');
        for ($i = 1; $i <= 12; $i ++) {
            $date->modify('+1 months');
            $year = $date->format('Y');
            $month = $date->format('m');

            $query->where([
                "MONTH(t.created_on)" => $month,
                "YEAR(t.created_on)" => $year
            ]);

            $count[$month] = floor($query->sum($timeAttribute) / 3600);
        }
        return $count;
    }

    public static function monthlyReport($state = null, $dateAttribute = 'created_on', $company_id = null)
    {
        return self::monthly($state, null, $dateAttribute, $company_id);
    }

    protected function processFeed($insert, $changedAttributes)
    {
        if ($insert)
            $msg = 'Create new ' . $this->label();
        else {
            $msg = 'Modified ' . $this->label();

            $msg .= ' ' . $this->getChangedContent($changedAttributes);
        }

        if ($this->hasAttribute('id')) {
            $this->updateFeeds($msg);
        }
    }

    public function validateTime($attribute, $params)
    {
        $valid = true;
        $timecheck = '0:15';
        $time1 = strtotime($timecheck) - strtotime('TODAY');
        $time2 = $this->estimated_time;
        if (strstr($this->estimated_time, ':')) {
            $time2 = strtotime($this->estimated_time) - strtotime('TODAY');
        }

        if ($time2 < $time1) {
            $this->addError($attribute, $this->getAttributeLabel('Estimated Time should be greater than 15 minutes'));
            $valid = false;
        }
        return $valid;
    }

    public function titleUniqueCheck($attribute)
    {
        $valid = true;
        $task = self::find()->where([
            'title' => $this->title,
            'project_id' => $this->project_id
        ])->one();
        if (! empty($task)) {
            $resendActivationLink = Html::a($task->id, Url::toRoute([
                '/pms/task/view',
                'id' => $task->id
            ]));
            $this->addError('title', 'This title has already been taken in ' . $resendActivationLink);
            $valid = false;
        }
        return $valid;
    }

    public function getEstimatedTime()
    {
        return Yii::$app->formatter->asHours($this->estimated_time);
    }

    public function updateActualTime($saveNow = false)
    {
        if ($this->state_id != self::STATE_INPROGRESS) {
            return $this->actual_time;
        }
        $this->actual_time = $this->getTimers()
            ->andWhere([
            'state_id' => Timer::STATE_STOP
        ])
            ->sum('work_time');

        $runningTimer = $this->getTimers()
            ->andWhere([
            'state_id' => Timer::STATE_START
        ])
            ->one();
        if ($runningTimer) {
            $this->actual_time += $runningTimer->calculateWorkTime();
        }

        if (is_null($this->actual_time)) {
            $this->actual_time = 0;
        }
        if ($saveNow) {
            $this->updateAttributes([
                'actual_time'
            ]);
        }
    }

    public function getActualTime()
    {
        return Yii::$app->formatter->asHours($this->actual_time);
    }

    public function hasTimerOverRun()
    {
        // if time is 1.5 time the estimated time
        $factor = 0.5;

        $limit = floor($this->estimated_time * $factor);

        if ($limit > 1800) {
            $limit = 1800; // 30 minutes
        }

        $allowed = $this->estimated_time + $limit;

        Yii::warning(' Timer : Actual: ' . $this->actual_time . ' and Limit : ' . $allowed);

        if ($this->actual_time > $allowed)
            return true;

        return false;
    }

    public function isDelayed()
    {
        $now = strtotime(date('Y-m-d'));
        $end = $this->planned_end_date ? strtotime($this->planned_end_date) : time();
        if ($now > $end && $this->state_id < self::STATE_UNDERREVIEW)
            return true;

        return false;
    }

    public function assignTaskMail($sub)
    {
        $message = \yii::$app->view->renderFile('@app/modules/pms/template/task.php', [
            'model' => $this
        ]);

        Notification::create([
            'to_user_id' => $this->assignTo->id,
            'created_by_id' => yii::$app->user->id,
            'model' => $this,
            'title' => $sub,
            'html' => $message
        ], false);
    }

    public static function reassign($assign_user_id, $id)
    {
        $tasks = Task::find()->where([
            'assign_to_id' => $id
        ])->andWhere([
            'not in',
            'state_id',
            Task::STATE_CLOSED
        ]);

        foreach ($tasks->each() as $task) {
            $task->assign_to_id = $assign_user_id;
            $error = '';
            if (! $task->save()) {
                foreach ($task->errors as $e) {
                    $error .= implode(', ', $e);
                }
                Yii::$app->session->setFlash('error', Yii::$app->user->getFlash('info') . "Task id : " . $task->id . "Error : " . $error);
            }
        }
    }

    public function stopTimer()
    {
        $timers = $this->timersRunning;
        foreach ($timers as $timer) {
            $timer->stopTimer();
        }
    }

    public function hasCommit()
    {
        $model = Commit::findOne([
            'task_id' => $this->id
        ]);
        if ($model != null) {
            return true;
        }
        return false;
    }

    public function getCommitsAdapter()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => $this->getCommits(),
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);

        return $dataProvider;
    }

    public static function getWeeklyTask($start_date, $end_date, $state = null)
    {
        $task = self::find();
        if ($start_date == null || $end_date == null) {
            $start_date = date('Y-m-d', strtotime('monday this week'));
            $end_date = date('Y-m-d', strtotime('+6 days' . $start_date));
        }
        if ($state == null) {
            $task->andWhere([
                'state_id' => self::STATE_ASSIGNED
            ])
                ->andWhere([
                '>=',
                'DATE(`created_on`)',
                $start_date
            ])
                ->andWhere([
                '<=',
                'DATE(`created_on`)',
                $end_date
            ]);
        } elseif ($state == self::STATE_INPROGRESS) {
            $task->andWhere([
                'state_id' => self::STATE_INPROGRESS
            ])
                ->andWhere([
                '>=',
                'DATE(`start_date`)',
                $start_date
            ])
                ->andWhere([
                '<=',
                'DATE(`start_date`)',
                $end_date
            ]);
        } elseif ($state == self::STATE_UNDERREVIEW) {
            $task->andWhere([
                'state_id' => self::STATE_UNDERREVIEW
            ])
                ->andWhere([
                '>=',
                'DATE(`end_date`)',
                $start_date
            ])
                ->andWhere([
                '<=',
                'DATE(`end_date`)',
                $end_date
            ]);
        }
        return isset($task) ? (int) $task->count() : 0;
    }

    public static function getTasksPerUsersQuery($dates, $state = null, $company_id = null, $users = null, $manager = true)
    {
        $dateStart = TArrayHelper::first($dates);
        $dateEnd = TArrayHelper::last($dates);

        $query = self::find()->alias('t')->cache();
        $query->joinWith('project as p');
        if ($company_id != null) {
            $query->andWhere([
                'p.company_id' => $company_id
            ]);
        }

        if (! empty($users)) {
            $users = is_array($users) ? $users : [
                $users
            ];
            if ($manager) {
                $query->andWhere([
                    'in',
                    'p.manager_id',
                    $users
                ]);
            } else {
                $query->andWhere([
                    'in',
                    'p.assign_to_id',
                    $users
                ]);
            }
        }

        if ($state === null) {
            $query->andWhere([
                'between',
                'DATE(t.created_on)',
                $dateStart,
                $dateEnd
            ]);
        } elseif ($state == self::STATE_INPROGRESS) {
            $query->andWhere([
                'in',
                't.state_id',
                [
                    self::STATE_ASSIGNED,
                    self::STATE_INPROGRESS,
                    self::STATE_NEW
                ]
            ]);
        } elseif ($state == self::STATE_UNDERREVIEW) {
            $query->andWhere([
                'in',
                't.state_id',
                [
                    self::STATE_UNDERREVIEW,
                    self::STATE_FIXED,
                    self::STATE_CLOSED
                ]
            ])->andWhere([
                'between',
                'DATE(t.end_date)',
                $dateStart,
                $dateEnd
            ]);
        }

        // self::logQuery($query);exit;
        return $query;
    }

    public static function getTaskSummaryQuery($date, $state = null, $company_id = null, $client = null)
    {
        $query = self::find()->alias('t');
        if ($state === null) {
            $query->andWhere([
                'like',
                'DATE(t.created_on)',
                $date
            ]);
        } elseif ($state == self::STATE_INPROGRESS) {
            $query->andWhere([
                'in',
                't.state_id',
                [
                    self::STATE_ASSIGNED,
                    self::STATE_INPROGRESS,
                    self::STATE_NEW
                ]
            ])/* ->andWhere([
                '>=',
                'DATE(t.created_on)',
                $date
                ]) */;
        } elseif ($state == self::STATE_UNDERREVIEW) {
            $query->andWhere([
                'in',
                't.state_id',
                [
                    self::STATE_UNDERREVIEW,
                    self::STATE_FIXED,
                    self::STATE_CLOSED
                ]
            ])->andWhere([
                'like',
                'DATE(t.end_date)',
                $date
            ]);
        }
        $query->joinWith('project as p');
        if ($company_id != null) {
            $query->andFilterWhere([
                'p.company_id' => $company_id
            ]);
        } else {
            $query->andFilterWhere([
                'p.company_id' => Yii::$app->user->company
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
        return $query;
    }

    public static function getTaskSummary($date, $state = null, $company_id = null)
    {
        $query = self::getTaskSummaryQuery($date, $state, $company_id);
        return isset($query) ? (int) $query->count() : 0;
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

        if ($this->hasAttribute('assign_to_id') && $this->assign_to_id == Yii::$app->user->id) {
            return true;
        }

        if (Yii::$app->user->identity->type_id == $this->assignTo->type_id) {
            return true;
        }

        return false;
    }

    public function isActive()
    {
        return in_array($this->state_id, [
            self::STATE_ASSIGNED,
            self::STATE_INPROGRESS,
            self::STATE_NEW
        ]);
    }

    public function onComment()
    {
        $message = TEmailTemplateHelper::renderFile('@app/modules/pms/template/newComment.php', [
            'user' => $this->assignTo,
            'model' => $this
        ]);
        $subject = "A New Comment:" . $this;
        EmailQueue::add([
            'to' => $this->createdBy->email,
            'subject' => $subject,
            'html' => $message
        ], true);
    }

    public static function optimiseMyTasksAll($user_id)
    {
        $max = 0;

        while ($max < 20) {
            self::log('optimiseMyTasksAll attempt =' . $max);
            $max += 1;

            $try = self::optimiseMyTasks($user_id);
            if (! $try) {
                break;
            }
        }
    }

    public static function optimiseMyTasks($user_id)
    {
        self::log('optimiseMyTasks for User:' . $user_id);

        $dataQuery = self::getMy($user_id);

        $dataQuery->orderBy([
            'planned_end_date' => SORT_ASC,
            'priority_id' => SORT_DESC
        ]);

        $tasksCount = $dataQuery->count();

        if ($tasksCount == 0) {
            self::log('no tasks');
            return false;
        }
        self::log('tasksCount: ' . $tasksCount);
        $pending = $dataQuery->sum('estimated_time') - $dataQuery->sum('actual_time');

        if ($pending < 3600 * 10) { // 10 hours
            self::log('total time too less < 10 hours  > ' . $pending);
        }

        $timeTaken = 0;
        $timeNow = date('z');
        $nextdate = date('Y-m-d');

        foreach ($dataQuery->each() as $task) {
            self::log($task->planned_end_date . ' :checking: ' . $task);
            $timeTaskEnd = date('z', strtotime($task->planned_end_date ?? 'today'));
            $timeTaskStart = date('z', strtotime($task->planned_start_date ?? 'today'));
            self::log("timeNow: $timeNow  <==>  timeTaskEnd:  $timeTaskEnd  <==> timeTaskStart:$timeTaskStart");
            if ($timeNow != $timeTaskEnd && $timeNow < $timeTaskEnd && $timeTaskStart <= $timeNow) {
                self::log("date change detected and $timeTaken");
                // date change
                if ($timeTaken < 10 * 3600) { // 10 hours
                    self::log($timeTaken . '  time too less for the day ' . $nextdate);
                    $task->planned_end_date = $nextdate;
                    $task->updateAttributes([
                        'planned_end_date'
                    ]);
                    $task->updateFeeds('adjusted planned_end_date ' . $nextdate);
                    self::log($task . ': adjusted planned_end_date ' . $nextdate);

                    return true;
                }
                $timeNow = $timeTaskEnd;
                $timeTaken = 0;
            }
            // fix end date less than start
            if ($timeTaskStart > $timeTaskEnd) {
                $dateTimeUpdated = strtotime('+1 days', strtotime($task->planned_start_date));

                $task->planned_end_date = date('Y-m-d', $dateTimeUpdated);
                $task->updateAttributes([
                    'planned_end_date'
                ]);
            }
            $pendingTime = $task->estimated_time - $task->actual_time;
            $timeTaken += $pendingTime > 0 ? $pendingTime : 0;
            $nextdate = $task->planned_end_date;
        }
        self::log('Nothing to do.');
        return false;
    }
}
