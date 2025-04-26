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
namespace app\modules\qa\models;

use app\components\helpers\TArrayHelper;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use app\models\UserRole;
use app\modules\notification\models\Notification;
use app\modules\pms\models\Platform;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use Yii;
use yii\helpers\Html;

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
 * @property integer $estimated_time
 * @property integer $actual_time
 * @property string $result
 * @property string $created_on
 * @property string $update_time
 * @property integer $assign_to_id
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property TestPlan $testPlan
 * @property Type $type
 * @property Project $project
 */
class Request extends \app\components\TActiveRecord
{

    public function __toString()
    {
        $duration = \Yii::$app->formatter->asHours($this->estimated_time, '%02d:%02d') . '=>' . \Yii::$app->formatter->asHours($this->actual_time, '%02d:%02d');
        return 'TR-' . $this->id . ':' . $this->title . ' [' . $this->getPriority() . '] ' . '  [' . date('Y-m-d', strtotime($this->end_date)) . '] ' . '  [' . $duration . '] ';
    }

    public function getPlatformOptions()
    {
        return $this->project->getPlatformsOptions();
    }

    public function getPlatforms()
    {
        $list = self::getPlatformOptions();
        return isset($list[$this->platform_id]) ? $list[$this->platform_id] : 'Not Defined';
    }

    public function getPlatform()
    {
        return $this->hasOne(Platform::class, [
            'id' => 'platform_id'
        ]);
    }

    public static function getTestPlanOptions()
    {
        return self::listData(TestPlan::findActive()->all());
    }

    public function getProject()
    {
        return $this->hasOne(Project::class, [
            'id' => 'project_id'
        ]);
    }

    public static function getTypeOptions()
    {
        return self::listData(Type::findActive()->all());
    }

    public $old_assign_to_id = null;

    const STATE_REJECTED = 0;

    const STATE_ASSIGNED = 1;

    const STATE_INPROGRESS = 2;

    const STATE_COMPLETED = 3;

    const STATE_CLOSED = 4;

    const STATE_HOLD = 5;

    const STATE_INREVIEW = 6;

    const RESULT_PASS = 0;

    const RESULT_FAIL = 1;

    public static function getStateOptions()
    {
        return [
            self::STATE_REJECTED => "Rejected",
            self::STATE_ASSIGNED => "Assigned",
            self::STATE_INPROGRESS => "InProgress",
            self::STATE_INREVIEW => "InReview",
            self::STATE_CLOSED => "Closed",
            self::STATE_HOLD => "Hold",
            self::STATE_COMPLETED => "Completed"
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
            self::STATE_REJECTED => "danger",
            self::STATE_ASSIGNED => "success",
            self::STATE_INPROGRESS => "primary",
            self::STATE_INREVIEW => "secondary",
            self::STATE_CLOSED => "danger",
            self::STATE_HOLD => "warning",
            self::STATE_COMPLETED => "success"
        ];
    }

    public function getStateBadge($onlyClass = false)
    {
        $list = self::getStateBadgeClassList();
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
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
            self::STATE_REJECTED => [
                self::STATE_ASSIGNED,
                self::STATE_COMPLETED
            ],
            self::STATE_ASSIGNED => [
                self::STATE_INPROGRESS,
                self::STATE_HOLD,
                self::STATE_COMPLETED,
                self::STATE_REJECTED
            ],
            self::STATE_INPROGRESS => [
                self::STATE_INREVIEW,
                self::STATE_HOLD,
                self::STATE_COMPLETED,
                self::STATE_REJECTED
            ],
            self::STATE_INREVIEW => [
                self::STATE_ASSIGNED,
                self::STATE_COMPLETED,
                self::STATE_REJECTED
            ],
            self::STATE_COMPLETED => [
                self::STATE_ASSIGNED,
                self::STATE_INREVIEW,
                self::STATE_REJECTED
            ],
            self::STATE_HOLD => [
                self::STATE_ASSIGNED,
                self::STATE_COMPLETED,
                self::STATE_REJECTED
            ],
            self::STATE_CLOSED => []
        ];
    }

    public static function getResultOptions()
    {
        return [
            self::RESULT_PASS => "Pass",
            self::RESULT_FAIL => "Fail"
        ];
    }

    public function getResult()
    {
        $list = self::getResultOptions();
        return isset($list[$this->result]) ? $list[$this->result] : 'Not Defined';
    }

    public function getResultBadge()
    {
        $list = [
            self::RESULT_PASS => "success",
            self::RESULT_FAIL => "danger"
        ];
        return isset($list[$this->result]) ? \yii\helpers\Html::tag('span', $this->getResult(), [
            'class' => 'badge bg-' . $list[$this->result]
        ]) : 'Not Defined';
    }

    const PRIORITY_MEDIUM = 0;

    const PRIORITY_LOW = 1;

    const PRIORITY_HIGH = 2;

    const PRIORITY_CRITICAL = 3;

    public static function getPriorityOptions()
    {
        return [
            self::PRIORITY_MEDIUM => "Medium",
            self::PRIORITY_LOW => "Low",
            self::PRIORITY_HIGH => "High",
            self::PRIORITY_CRITICAL => "Critical"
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
        return self::listData(User::findActive()->andWhere([
            'role_id' => UserRole::findByRank('1000')->id
        ])
            ->cache()
            ->all());
    }

    public function getAssignTo()
    {
        return $this->hasOne(User::class, [
            'id' => 'assign_to_id'
        ]);
    }

    public function getAssignedOptions()
    {
        return User::getActiveUsers();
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
            if (empty($this->actual_time)) {
                $this->actual_time = 0;
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->update_time)) {
                $this->update_time = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
            if (empty($this->assign_to_id)) {
                $this->assign_to_id = $this->getManagerId();
            }
        } else {
            $this->update_time = date('Y-m-d H:i:s');
            if (empty($this->planned_start_date)) {
                $this->planned_start_date = date('Y-m-d', strtotime($this->start_date));
            }
            if (empty($this->planned_end_date)) {
                $this->planned_end_date = date('Y-m-d', strtotime($this->end_date));
            }
        }
        return parent::beforeValidate();
    }

    public function getManagerId()
    {
        $manager = $this->project->manager;

        if ($manager != null) {
            return $manager->id;
        }
        return self::getCurrentUser();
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
                    'estimated_time',
                    'state_id',
                    // 'result',
                    'planned_start_date',
                    'planned_end_date',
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
                    'estimated_time'
                ],
                'validateTime'
            ],
            [
                [
                    'platform_id',
                    'test_plan_id',

                    'type_id',
                    'state_id',
                    'priority_id',
                    'progress_id',

                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'check_date',
                    'project_id',

                    'start_date',
                    'end_date',
                    'assign_to_id',
                    'created_on',
                    'update_time',
                    'result',
                    'actual_time'
                ],
                'safe'
            ],
            [
                'planned_end_date',
                'compare',
                'compareAttribute' => 'planned_start_date',
                'operator' => '>=',
                'message' => "End date must be greater then or equal to start date.",
                'type' => 'date'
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
                'targetClass' => User::class,
                'targetAttribute' => [
                    'created_by_id' => 'id'
                ]
            ],
            // [
            // [
            // 'test_plan_id'
            // ],
            // 'exist',
            // 'skipOnError' => true,
            // 'targetClass' => TestPlan::class,
            // 'targetAttribute' => [
            // 'test_plan_id' => 'id'
            // ]
            // ],
            [
                [
                    'type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Type::class,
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
            'planned_start_date' => Yii::t('app', 'Planned Start Date'),
            'planned_end_date' => Yii::t('app', 'Planned End Date'),
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
            'estimated_time' => Yii::t('app', 'Estimated Time'),
            'actual_time' => Yii::t('app', 'Actual Time'),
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
        return $this->hasOne(User::class, [
            'id' => 'created_by_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTestPlan()
    {
        return $this->hasOne(TestPlan::class, [
            'id' => 'test_plan_id'
        ]);
    }

    public function getTasks()
    {
        return $this->hasMany(Task::class, [
            'project_id' => 'id'
        ]);
    }

    public static function getPendingRequest()
    {
        $query = Request::find()->where([
            'in',
            'state_id',
            [
                Request::STATE_INPROGRESS,
                Request::STATE_HOLD,
                Request::STATE_ASSIGNED
            ]
        ]);
        return $query;
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(Type::class, [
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
        Timer::deleteRelatedAll([
            'request_id' => $this->id
        ]);
        Issue::deleteRelatedAll([
            'test_request_id' => $this->id
        ]);
        // TODO : start here
        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }

        if (\Yii::$app instanceof \yii\console\Application) {
            return true;
        }
        if (! $this->project->isNotClosed()) {
            return false;
        }
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            if ($old_state == self::STATE_CLOSED) {
                return false;
            }
            switch ($this->state_id) {
                case self::STATE_REJECTED:
                    break;
                case self::STATE_ASSIGNED:
                    break;
                case self::STATE_INPROGRESS:
                    $this->start_date = date("Y-m-d");
                    break;
                case self::STATE_INREVIEW:
                    $this->end_date = date('Y-m-d');

                    $tasksCount = $this->project->getTasks()
                        ->andWhere([
                        'state_id' => Task::STATE_UNDERREVIEW
                    ])
                        ->count();

                    if ($tasksCount > 0) {
                        $this->addError('title', 'Underreview tasks not cleared');
                        return false;
                    }

                    break;
                case self::STATE_HOLD:
                    // $this->start_date = date("Y-m-d");
                    break;
                case self::STATE_COMPLETED:
                    if (! User::hasRankGreaterThan(5000)) {
                        return false;
                    }
                    if ($this->project->isActive() && $this->getIssues()
                        ->active()
                        ->count() > 0) {
                        $this->addError('title', 'Reported Issues not cleared');
                        return false;
                    }
                    break;
                case self::STATE_CLOSED:
                    break;
            }
        }

        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        if (! \Yii::$app instanceof \yii\console\Application) {
            // only if not update from command line

            $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

            if ($insert || $old_state != $this->state_id) {
                $sub = $this->getSubject();
                $content = $this->getBodyContent($old_state);
                switch ($this->state_id) {
                    case self::STATE_REJECTED:
                        $sub = 'New Test Request : ' . $this->id . $this->title;
                        $content = 'A New [' . $this->id . ']' . $this->title . ' Assigned to ' . $this->assignTo;
                        $this->assignTaskMail($sub);
                        break;
                    case self::STATE_ASSIGNED:
                        $sub = 'New Test Request : ' . $this->id . $this->title;
                        $content = 'A New [' . $this->id . ']' . $this->title . ' Assigned to ' . $this->assignTo;
                        $this->updateHistory('New Test Request Assigned to: ' . $this->assign_to_id);
                        $this->assignTaskMail($sub);
                        break;
                    case self::STATE_COMPLETED:
                        $this->mailSendToAdmin($sub, $content);
                        break;
                    case self::STATE_CLOSED:
                        $this->mailSendToAdmin($sub, $content);
                        $this->deleteTimers();
                        break;
                }
            }
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function getSubject()
    {
        $subject = $this . ' :moved to state:' . $this->getState();
        return $subject;
    }

    public function getBodyContent($old_state)
    {
        $msg = ' State Changed : from ' . $this->getStateOptions()[$old_state] . ' to ' . $this->getStateOptions()[$this->state_id];
        $msg .= $this->linkify();
        return $msg;
    }

    public function assignTaskMail($sub)
    {
        $message = TEmailTemplateHelper::renderFile('@app/modules/qa/template/test-request.php', [
            'model' => $this
        ]);

        Notification::create([
            'to_user_id' => $this->assignTo->id,
            'created_by_id' => \Yii::$app->user->id,
            'model' => $this,
            'title' => $sub,
            'html' => $message
        ], true);
    }

    public function mailSendToAdmin($sub, $content)
    {
        if (! isset($this->assignTo)) {
            return;
        }
        $message = TEmailTemplateHelper::renderFile('@app/modules/qa/template/test-request.php', [
            'model' => $this
        ]);
        $to_mail = $this->assignTo->email;
        EmailQueue::add([
            'to' => $to_mail,
            'subject' => $sub,
            'html' => $message
        ], true);
        EmailQueue::add([
            'to' => $this->project->manager->email,
            'subject' => $sub,
            'html' => $message
        ], true);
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
        $json['estimated_time'] = $this->estimated_time;
        $json['actual_time'] = $this->actual_time;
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

    public function getControllerID()
    {
        return '/qa/' . parent::getControllerID();
    }

    public static function getLast12Months()
    {
        $date = new \DateTime(date('Y-m'));
        $date->modify('-1 year');
        $months = [];
        for ($i = 0; $i < 12; $i ++) {
            $date->modify('+1 months');
            $months[] = $date->format('Y-m');
        }
        return $months;
    }

    public static function getMonthlyOpen($month, $company_id = null)
    {
        $query = self::find()->alias('r');
        $query->where([
            'like',
            'start_date',
            $month
        ]);

        if ($company_id != null) {
            $query->joinWith('project as p')->andWhere([
                'p.company_id' => $company_id
            ]);
        } else {
            if (! User::isUser()) {
                $query->joinWith('project as p');
                $query->andFilterWhere([
                    'like',
                    'p.company_id',
                    \Yii::$app->user->company
                ]);
            }
        }

        return (int) $query->count();
    }

    public static function getMonthlyClosed($month, $company_id = null)
    {
        $query = self::find()->alias('r');
        $query->where([
            'like',
            'end_date',
            $month
        ]);

        $query->andWhere([
            'r.state_id' => self::STATE_COMPLETED
        ]);
        if ($company_id != null) {
            $query->joinWith('project as p')->andWhere([
                'p.company_id' => $company_id
            ]);
        }
        return (int) $query->count();
    }

    public static function getMonthlyResult($month, $result, $company_id = null)
    {
        $query = self::find()->alias('r');
        $query->where([
            'like',
            'end_date',
            $month
        ]);
        $query->andWhere([
            'r.result' => $result
        ]);
        if ($company_id != null) {
            $query->joinWith('project as p')->andWhere([
                'p.company_id' => $company_id
            ]);
        } else {
            $query->joinWith('project as p');
            $query->andFilterWhere([
                'like',
                'p.company_id',
                \Yii::$app->user->company
            ]);
        }

        return (int) $query->count();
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
            $model->estimated_time = 1;
            $model->actual_time = 1;
            $model->result = $faker->text;
            $model->assign_to_id = 1;
            $model->save();
        }
    }

    public function getEstimatedTime()
    {
        return Yii::$app->formatter->asHours($this->estimated_time);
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

    public static function getTestingCount()
    {
        $request = Request::find()->where([
            'not in',
            'state_id',
            Request::STATE_CLOSED,
            Request::STATE_HOLD
        ]);
        return $request->count();
    }

    public function getTimers()
    {
        return $this->hasMany(Timer::class, [
            'request_id' => 'id'
        ]);
    }

    public function getIssues()
    {
        return $this->hasMany(Issue::class, [
            'test_request_id' => 'id'
        ]);
    }

    public function getRequestTasks()
    {
        return $this->hasMany(Task::class, [
            'test_request_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveTimer()
    {
        return $this->getTimers()
            ->andWhere([
            'state_id' => Timer::STATE_START
        ])
            ->one();
    }

    public static function reassign($assign_user_id, $id)
    {
        $requests = Request::find()->where([
            'assign_to_id' => $id
        ]);

        foreach ($requests->each() as $request) {
            $request->assign_to_id = $assign_user_id;
            $request->save();
        }
    }

    public function isDelayed()
    {
        $end_date = $this->planned_end_date;
        if (empty($end_date)) {
            return true;
        }
        $now = time() - (1 * 24 * 60 * 60);
        $end = strtotime($end_date);
        if ($now > $end && $this->state_id < self::STATE_INREVIEW)
            return true;

        return false;
    }

    public static function getWeeklyTestRequest($start_date, $end_date, $state = null)
    {
        $test = self::find();
        if ($start_date == null || $end_date == null) {
            $start_date = date('Y-m-d', strtotime('monday this week'));
            $end_date = date('Y-m-d', strtotime('+6 days' . $start_date));
        }

        if ($state == null) {
            $test->andWhere([
                '>=',
                'DATE(`created_on`)',
                $start_date
            ])->andWhere([
                '<=',
                'DATE(`created_on`)',
                $end_date
            ]);
        } elseif ($state == self::STATE_INPROGRESS) {
            $test->andWhere([
                '>=',
                'DATE(`start_date`)',
                $start_date
            ])
                ->andWhere([
                '<=',
                'DATE(`start_date`)',
                $end_date
            ])
                ->andWhere([
                'state_id' => $state
            ]);
        } elseif ($state == self::STATE_COMPLETED) {
            $test->andWhere([
                '>=',
                'DATE(`end_date`)',
                $start_date
            ])
                ->andWhere([
                '<=',
                'DATE(`end_date`)',
                $end_date
            ])
                ->andWhere([
                'state_id' => $state
            ]);
        }

        return isset($test) ? (int) $test->count() : 0;
    }

    public static function getTestRequestPerUsersQuery($dates, $state = null, $company_id = null, $users = null)
    {
        $dateStart = TArrayHelper::first($dates);
        $dateEnd = TArrayHelper::last($dates);

        $test = self::find()->alias("r");
        $test->joinWith('project as p');
        if ($company_id != null) {
            $test->andWhere([
                'p.company_id' => $company_id
            ]);
        }

        if ($users !== null) {
            $users = is_array($users) ? $users : [
                $users
            ];
            $test->andWhere([
                'in',
                'r.assign_to_id',
                $users
            ]);
        }

        if ($state === null) {
            $test->andWhere([
                'between',
                'DATE(r.created_on)',
                $dateStart,
                $dateEnd
            ]);
        } elseif ($state == self::STATE_INPROGRESS) {
            $test->andWhere([
                'in',
                'r.state_id',
                [
                    self::STATE_INPROGRESS
                ]
            ]);
        } elseif ($state == self::STATE_COMPLETED) {
            $test->andWhere([
                'in',
                'r.state_id',
                [
                    self::STATE_COMPLETED,
                    self::STATE_INREVIEW
                ]
            ])->andWhere([
                'between',
                'DATE(r.end_date)',
                $dateStart,
                $dateEnd
            ]);
        }
        return $test;
    }

    public static function getTestRequestQuery($date, $state = null, $company_id = null, $client = null)
    {
        $test = self::find()->alias("r");

        if ($state == null) {
            $test->andWhere([
                'r.state_id' => self::STATE_REJECTED
            ])->andWhere([
                'like',
                'r.created_on',
                $date
            ]);
        } elseif ($state == self::STATE_INPROGRESS) {
            $test->andWhere([
                'r.state_id' => self::STATE_INPROGRESS
            ])->andWhere([
                'like',
                'r.start_date',
                $date
            ]);
        } elseif ($state == self::STATE_COMPLETED) {
            $test->andWhere([
                'r.state_id' => self::STATE_COMPLETED
            ])->andWhere([
                'like',
                'r.end_date',
                $date
            ]);
        }

        if ($company_id != null) {
            $test->joinWith('project as p');
            $test->andWhere([
                'p.company_id' => $company_id
            ]);
        }
        if ($client !== null) {
            if ($client == 1) {
                $test->andWhere([
                    'in',
                    'p.client_id',
                    [
                        '1'
                    ]
                ]);
            } else {
                $test->andWhere([
                    'not in',
                    'p.client_id',
                    [
                        '1'
                    ]
                ]);
            }
        }

        return $test;
    }

    public static function getTestRequestSummary($date, $state = null, $company_id = null)
    {
        $test = self::getTestRequestQuery($date, $state, $company_id);
        return isset($test) ? (int) $test->count() : 0;
    }

    public function getProgressContext()
    {
        $per = $this->progress_id;
        if ($per >= 100) {
            $context = 'progress-bar-success';
        } elseif ($per >= 40 && $per < 100) {
            $context = 'progress-bar-warning';
        } else {
            $context = 'progress-bar-danger';
        }
        return $context;
    }

    public function getWorkTime()
    {
        $this->actual_time = $this->getTimers()
            ->where([
            'state_id' => Timer::STATE_STOP
        ])
            ->sum('work_time');

        if (is_null($this->actual_time)) {
            $this->actual_time = 0;
        }
        $this->updateAttributes([
            'actual_time'
        ]);

        return Yii::$app->formatter->asHours($this->actual_time); // gmdate("H:i:s", $this->actual_time);
    }

    public function isAllowed()
    {
        if (User::hasDepartment("QA")) {
            return true;
        }

        if (User::hasRankGreaterThan(1000)) {
            return true;
        }

        if ($this->hasAttribute('assign_to_id') && $this->assign_to_id == Yii::$app->user->id) {
            return true;
        }
        if ($this->project->isAllowed()) {
            return true;
        }
        return false;
    }

    public function getTimerStatus()
    {
        $timer = Timer::find()->where([
            'request_id' => $this->id,
            'state_id' => Timer::STATE_START
        ])->one();
        if ($timer != null) {
            return Html::tag('span', 'Running', [
                'class' => 'badge bg-warning'
            ]);
        }
        return false;
    }

    public static function getMy($user_id = null, $dates = [])
    {
        if ($user_id == null) {
            $user_id = \Yii::$app->user->id;
        }
        $request = self::find()->alias('r')->where([
            'not in',
            'state_id',
            [
                self::STATE_CLOSED,
                self::STATE_COMPLETED,
                self::STATE_HOLD
            ]
        ]);

        if (! is_array($user_id)) {
            $user_id = [
                $user_id
            ];
        }
        $request->andWhere([
            'in',
            'assign_to_id',
            $user_id
        ]);

        if (! empty($dates)) {
            $dateStart = TArrayHelper::first($dates);
            $dateEnd = TArrayHelper::last($dates);

            $request->andWhere([
                'between',
                'DATE(r.created_on)',
                $dateStart,
                $dateEnd
            ]);
        }
        return $request;
    }

    public static function getManaged($user_id = null, $dates = [])
    {
        if ($user_id == null) {
            $user_id = \Yii::$app->user->id;
        }
        $query = self::find()->alias('r');

        $query->joinWith('project as p');
        $query->andWhere([
            'p.manager_id' => $user_id
        ]);

        if (! empty($dates)) {
            $dateStart = TArrayHelper::first($dates);
            $dateEnd = TArrayHelper::last($dates);

            $query->andWhere([
                'between',
                'DATE(r.created_on)',
                $dateStart,
                $dateEnd
            ]);
        }
        return $query;
    }

    public function getActualTime()
    {
        $this->actual_time = $this->getTimers()
            ->where([
            'state_id' => Timer::STATE_STOP
        ])
            ->sum('work_time');

        if (is_null($this->actual_time)) {
            $this->actual_time = 0;
        }
        $this->updateAttributes([
            'actual_time'
        ]);

        return Yii::$app->formatter->asHours($this->actual_time);
    }

    public static function cleanupTimers($closedProjectsQuery = null)
    {
        self::log('Request cleanupTimers');
        $query = Request::find();

        if ($closedProjectsQuery && $closedProjectsQuery->count() > 0) {
            $query->where([
                'in',
                'project_id',
                $closedProjectsQuery
            ]);
        } else {
            $query->where([
                'in',
                'state_id',
                [
                    Request::STATE_CLOSED
                ]
            ]);
        }

        self::log('Request count() :' . $query->count());

        foreach ($query->each() as $request) {
            self::log('checking  :' . $request);
            if (! in_array($request->state_id, [
                Request::STATE_CLOSED
            ])) {
                $request->state_id = Request::STATE_CLOSED;
                $request->updateAttributes([
                    'state_id'
                ]);
            }

            $request->deleteTimers();
        }
    }

    public function deleteTimers()
    {
        Timer::deleteRelatedAll([
            'request_id' => $this->id
        ]);
        Issue::deleteRelatedAll([
            'test_request_id' => $this->id
        ]);
    }

    public static function cleanupOldFiles($closedProjectsQuery = null)
    {
        self::log('Request cleanupOldFiles');
        $query = Request::find();

        if (! $closedProjectsQuery || $closedProjectsQuery->count() == 0) {
            $closedProjectsQuery = Project::find()->select([
                'id'
            ]);
            $closedProjectsQuery->andWhere([
                'in',
                'state_id',
                [
                    Project::STATE_CLOSED,
                    Project::STATE_ARCHIVED,
                    Project::STATE_FAILED
                ]
            ]);
        }
        $query->where([
            'in',
            'project_id',
            $closedProjectsQuery
        ]);
        self::log('Request count() :' . $query->count());

        self::deleteRelatedFiles($query, true);
    }
}
