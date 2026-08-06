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

namespace app\modules\review\models;

use app\components\helpers\TEmailTemplateHelper;
use app\models\Department;
use app\models\EmailQueue;
use app\models\User;
use app\models\UserRole;
use app\models\UserStatus;
use app\modules\attendance\models\Record;
use app\modules\helpdesk\models\Ticket;
use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use app\modules\pms\models\Team;
use app\modules\qa\models\Request;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\Query;
use app\modules\employee\models\Package;
use yii\helpers\VarDumper;

/**
 * This is the model class for table "tbl_review_goal".
 *
 * @property integer $id
 * @property string $title
 * @property string $start_date
 * @property string $end_date
 * @property string $primary_targets
 * @property string $secondary_targets
 * @property string $other_targets
 * @property integer $final_rating
 * @property string $comments
 * @property integer $state_id
 * @property integer $type_id
 * @property integer $manager_id
 * @property integer $user_id
 * @property integer $created_by_id
 * @property string $created_on === Related data ===
 * @property Feedback[] $feedbacks
 * @property User $createdBy
 * @property User $manager
 * @property User $user
 * @property My[] $mies
 */
class Goal extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->title;
    }

    const STATE_INACTIVE = 0;

    const STATE_DEFINED = 1;

    const STATE_INREVIEW = 2;

    const STATE_COMPLETED = 3;

    const STATE_DELETED = 4;

    const TYPE_MONTHLY = 0;

    const TYPE_QUARTERLY = 1;

    const TYPE_HALF_YEARLY = 2;

    const TYPE_YEARLY = 3;

    public function isAllowed()
    {
        if (User::hasDepartment('HR')) {
            return true;
        }
        if ($this->user_id == \Yii::$app->user->identity->id) {
            return true;
        }
        if ($this->hasAttribute('manager_id')) {
            return ($this->manager_id == Yii::$app->user->id);
        }
        return parent::isAllowed();
    }

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_DEFINED => "Defined",
            self::STATE_INREVIEW => "In-Review",
            self::STATE_COMPLETED => "Completed",
            self::STATE_DELETED => "Deleted"
        ];
    }

    public static function getDepartmentOptions()
    {
        return self::listData(Department::findActive()->cache()->all(), 'id', 'title');
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_INACTIVE => "secondary",
            self::STATE_DEFINED => "primary",
            self::STATE_INREVIEW => "info",
            self::STATE_COMPLETED => "success",
            self::STATE_DELETED => "danger"
        ];
    }

    public function getStateBadge($onlyClass = false)
    {
        $list = self::getStateBadgeClassList();
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_DEFINED => "Defined",
            self::STATE_INREVIEW => "In-Review",
            self::STATE_COMPLETED => "Completed",
            self::STATE_DELETED => "Delete"
        ];
    }

    public static function getTypeOptions()
    {
        return [
            self::TYPE_MONTHLY => "Monthly",
            self::TYPE_QUARTERLY => "Quartely",
            self::TYPE_HALF_YEARLY => "Half Yearly",
            self::TYPE_YEARLY => "Yearly"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getManagerOptions()
    {
        return self::listData(User::getUsersByRank(1000)->all());
    }

    public static function getUserOptions()
    {
        return User::getActiveUsers();
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->start_date)) {
                $this->start_date = date('Y-m-d');
            }
            if (empty($this->end_date)) {
                $this->end_date = date('Y-m-d', strtotime('+1 year'));
            }
            if (empty($this->manager_id)) {
                $this->manager_id = self::getCurrentUser();
            }
            if (empty($this->user_id)) {
                $this->user_id = self::getCurrentUser();
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
        } else {
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%review_goal}}';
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
                    'start_date',
                    'end_date',
                    'manager_id',
                    'user_id',
                    'created_on',
                    'final_rating'
                ],
                'required'
            ],
            [
                [
                    'start_date',
                    'end_date',
                    'created_on',
                    'primary_targets',
                    'secondary_targets'
                ],
                'safe'
            ],
            [
                [
                    'primary_targets',
                    'secondary_targets',
                    'other_targets',
                    'comments'
                ],
                'string'
            ],
            [
                [
                    'final_rating',
                    'state_id',
                    'type_id',
                    'manager_id',
                    'user_id',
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
                    'end_date'
                ],
                'compare',
                'compareAttribute' => "start_date",
                'operator' => '>'
            ],
            [
                [
                    'secondary_targets',
                    'primary_targets'
                ],
                'required',
                'on' => 'target'
            ],
            [
                [
                    'comments, final_rating'
                ],
                'required',
                'on' => 'final'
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
                    'manager_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => [
                    'manager_id' => 'id'
                ]
            ],
            [
                [
                    'user_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => [
                    'user_id' => 'id'
                ]
            ],
            [
                [
                    'user_id'
                ],
                'checkReviewGoal'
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

    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $scenarios['final'] = [
            'comments',
            'final_rating'
        ];

        $scenarios['target'] = [
            'secondary_targets',
            'primary_targets'
        ];

        return $scenarios;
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
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
            'primary_targets' => Yii::t('app', 'Primary Targets'),
            'secondary_targets' => Yii::t('app', 'Secondary Targets'),
            'other_targets' => Yii::t('app', 'Other Targets'),
            'final_rating' => Yii::t('app', 'Final Rating'),
            'comments' => Yii::t('app', 'Comments'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'manager_id' => Yii::t('app', 'Manager'),
            'user_id' => Yii::t('app', 'User'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On')
        ];
    }

    public function checkReviewGoal($attribute, $params)
    {
        $query = Goal::find()->andFilterCompare('user_id', $this->user_id)->andWhere([
            'state_id' => [
                self::STATE_INACTIVE,
                self::STATE_DEFINED,
                self::STATE_INREVIEW
            ]
        ]);

        if (! $this->isNewRecord) {
            $query->andWhere([
                'not',
                [
                    'id' => $this->id
                ]
            ]);
        }

        $model_count = $query->count();
        if ($model_count > 0) {
            $this->addError($attribute, 'You already have new or in-review goal for this user. So you cannot add a new goal.');
        }
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFeedbacks()
    {
        return $this->hasMany(Feedback::class, [
            'goal_id' => 'id'
        ]);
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
    public function getManager()
    {
        return $this->hasOne(User::class, [
            'id' => 'manager_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, [
            'id' => 'user_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMies()
    {
        return $this->hasMany(My::class, [
            'goal_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveMy()
    {
        return $this->hasOne(My::class, [
            'goal_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPreviousAll()
    {
        return self::find()->where([
            'user_id' => $this->user_id
        ])->andWhere([
            'not in',
            'id',
            [
                $this->id
            ]
        ]);
    }

    public static function getHasManyRelations()
    {
        $relations = [];

        $relations['Feedbacks'] = [
            'feedbacks',
            'Feedback',
            'id',
            'goal_id'
        ];
        $relations['Mies'] = [
            'mies',
            'My',
            'id',
            'goal_id'
        ];
        $relations['previousAll'] = [
            'previousAll',
            'Goal',
            'user_id',
            'user_id'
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
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['manager_id'] = [
            'manager',
            'User',
            'id'
        ];
        $relations['user_id'] = [
            'user',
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
        Feedback::deleteRelatedAll([
            'goal_id' => $this->id
        ]);
        My::deleteRelatedAll([
            'goal_id' => $this->id
        ]);
        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        // TODO : start here
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;

        if ($old_state != $this->state_id) {
            switch ($this->state_id) {

                case self::STATE_DEFINED:
                    if ( User::isAdmin()){
                        return true;
                    }
                    if (! User::isManager()) {
                        return false;
                    }
                    if ($this->primary_targets == null) {
                        $this->addError('danger', 'Define targets first to mark the goal defined.');
                        return false;
                    } elseif ($old_state != self::STATE_INACTIVE) {
                        if (self::STATE_DEFINED)
                            $this->addError('state_id', 'Goal cannot move to this state.');
                        return false;
                    }
                    break;
                case self::STATE_INACTIVE:
                    if ( User::isAdmin()){
                        return true;
                    }
                    if ( $old_state != self::STATE_DEFINED) {
                        $this->addError('state_id', 'Goal cannot be marked new after defining targets.');
                        return false;
                    }
                    break;
                case self::STATE_INREVIEW:
                    // Calculates the overall rating from all feedbacks of the Goal
                    $this->final_rating = $this->getFinalRating();
                    if ( User::isAdmin()){
                        return true;
                    }
                    if ( $old_state != self::STATE_DEFINED) {
                        $this->addError('state_id', 'Goal cannot be marked inreview before defining targets');
                        return false;
                    }
         
                    break;
            }
        }
        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_INREVIEW:
                case self::STATE_COMPLETED:
                case self::STATE_COMPLETED:
                case self::STATE_DELETED:
                case self::STATE_INACTIVE:
                case self::STATE_DEFINED:
                    $this->sendGoalMailtoUser();
                    $this->sendGoalMailtoCurrentUser();
                    break;
            }
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function getEndDate()
    {
        if ($this->start_date != null && $this->type_id != null) {

            if ($this->type_id == self::TYPE_MONTHLY) {
                $this->end_date = date('Y-m-d', strtotime("+1 month" . $this->start_date));
            } elseif ($this->type_id == self::TYPE_QUARTERLY) {
                $this->end_date = date('Y-m-d', strtotime("+3 months" . $this->start_date));
            } elseif ($this->type_id == self::TYPE_HALF_YEARLY) {
                $this->end_date = date('Y-m-d', strtotime("+6 months" . $this->start_date));
            } elseif ($this->type_id == self::TYPE_YEARLY) {
                $this->end_date = date('Y-m-d', strtotime("+1 year" . $this->start_date));
            } else {
                $this->end_date = date('Y-m-d', strtotime("+1 month" . date('Y-m-d')));
            }
        }

        return $this->end_date;
    }

    public function getUpdateData($month = null)
    {
        $data = array();

        $goal = $this->id;
        if ($goal != null && $this->createdBy != null) {
            $user = $this->createdBy;
            // TODO : start here
            if ($month) {
                $start_date = date('Y-m-01');
                $end_date = date('Y-m-d');
            } else {
                $start_date = $this->start_date;
                $end_date = $this->end_date;
            }
            $data['approved_leaves'] = self::getLeaveDays($start_date, $end_date, true);
            $data['unapproved_leaves'] = self::getAbsentDays($start_date, $end_date, true);
            $data['completed_tasks'] = self::getCompletedTasks($start_date, $end_date, 'Task');
            $data['completed_test_requests'] = self::getCompletedTasks($start_date, $end_date, 'Request');
            $data['completed_tickets'] = self::getCompletedTasks($start_date, $end_date, 'Ticket');
            $data['completed_projects'] = self::getCompletedProjects($start_date, $end_date);
            $data['not_sent_status'] = self::getUserStatusNotSent($this->user_id, $start_date, $end_date);
            $data['attendance'] = self::getUserReviewAttendances($this->user_id, $start_date, $end_date, true);
            $data['working_hour'] = self::getReviewWorkingHours($this->user_id, $start_date, $end_date);
        }
        return json_encode($data);
    }

    public static function getUserReviewAttendances($id, $start_date, $end_date, $count = null)
    {
        $count = 0;
        $query = Record::find()->where([
            'user_id' => $id
        ])
            ->andFilterWhere([
                'between',
                'day',
                $start_date,
                $end_date
            ])
            ->andWhere([
                'state_id' => [
                    Record::STATE_PRESENT
                ]
            ]);

        $count = $query->count();
        return $count;
    }

    public function getCompletedProjects($start_date, $end_date)
    {
        $count = 0;
        $query = Team::find()->where([
            'user_id' => $this->id
        ])
            ->joinWith('project as p')
            ->andWhere([
                'state_id' => [
                    Project::STATE_MAINTANCE,
                    Project::STATE_DEV,
                    Project::STATE_PLAN
                ]
            ])
            ->andFilterWhere([
                'between',
                'p.actual_end_date',
                $start_date,
                $end_date
            ]);
        $count = $query->count();
        return $count;
    }

    public function getReviewWorkingHours($id, $start_date, $end_date)
    {
        $total = 0;
        $avg = 0;
        $count = 0;
        $query = Record::find()->where([
            'user_id' => $id
        ])->andFilterWhere([
            'between',
            'day',
            $start_date,
            $end_date
        ]);

        if (! empty($query)) {

            foreach ($query->each() as $result) {

                if ($result->total_time != 0) {

                    $total += $result->total_time;
                    $count++;
                }
            }

            if (! $count == 0)
                $avg = $total / $count;
        }
        return Yii::$app->formatter->asHours($avg);
    }

    public function getLeaveDays($month, $year, $range = false)
    {
        $leaves_count = 0;
        $query = Record::find()->where([
            'user_id' => $this->user_id
        ])->andWhere([
            'state_id' => [
                Record::STATE_LEAVE,
                Record::STATE_HALFDAY,
                Record::STATE_SHORTLEAVE
            ]
        ]);
        if ($range) {
            $query->andFilterWhere([
                'between',
                'day',
                $month,
                $year
            ]);
        } else {
            $query->andFilterCompare('MONTH(`day`)', $month)->andFilterCompare('YEAR(`day`)', $year);
        }
        if (! empty($query)) {
            $absentees = $query->each();
            foreach ($absentees as $absent) {
                if ($absent->state_id == Record::STATE_LEAVE) {
                    $leaves_count += 1;
                } elseif ($absent->state_id == Record::STATE_HALFDAY) {
                    $leaves_count += 0.5;
                } else {
                    $leaves_count += 0.25;
                }
            }
        }

        return $leaves_count;
    }

    public function getAbsentDays($month, $year, $range = false)
    {
        $absent_count = 0;
        $query = Record::find()->where([
            'user_id' => $this->user_id
        ])->andWhere([
            'state_id' => [
                Record::STATE_ABSENT,
                Record::STATE_UNAPPROVED_HD
            ]
        ]);

        if ($range) {
            $query->andFilterWhere([
                'between',
                'day',
                $month,
                $year
            ]);
        } else {
            $query->andWhere([
                'MONTH(`day`)' => $month,
                'YEAR(`day`)' => $year
            ]);
        }

        if (! empty($query)) {
            $absentees = $query->each();
            foreach ($absentees as $absent) {
                if ($absent->state_id == Record::STATE_ABSENT) {
                    $absent_count += 1;
                } else {
                    $absent_count += 0.5;
                }
            }
        }

        return $absent_count;
    }

    public static function getCompleteReviews()
    {
        $query = Goal::findActive()->alias('t')
            ->where([
                '<',
                't.end_date',
                date('Y-m-d')
            ])
            ->joinWith('user as u')
            ->andwhere([
                'u.state_id' => User::STATE_ACTIVE
            ]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => 't.id DESC'
            ]
        ]);
        return $dataProvider;
    }

    public static function getGoalUsers()
    {
        $query = Goal::find()->alias('t')
            ->andFilterWhere([
                'not',
                [
                    't.state_id' => self::STATE_COMPLETED
                ]
            ])
            ->joinWith('user as u')
            ->andwhere([
                'u.state_id' => User::STATE_ACTIVE
            ]);

        $model = self::listData($query->all());
        return $model;
    }

    public static function getCompletedGoals()
    {
        $query = Goal::find()->where([
            'state_id' => Goal::STATE_COMPLETED
        ]);
        return $query;
    }

    public static function getRoleOptions()
    {
        return self::listData(UserRole::findActive()->OrderBy('rank_id DESC')->all(), 'id', 'title');
    }

    public function getCompletedTasks($start_date, $end_date, $model_type)
    {
        $query = new Query();

        if ($model_type == 'Task') {
            $query = Task::find()->where([
                'assign_to_id' => $this->user_id
            ])
                ->andWhere([
                    'state_id' => [
                        Task::STATE_UNDERREVIEW,
                        Task::STATE_FIXED,
                        Task::STATE_CLOSED
                    ]
                ])
                ->andFilterWhere([
                    'between',
                    'end_date',
                    $start_date,
                    $end_date
                ]);
        }

        if ($model_type == 'Request') {
            $query = Request::find()->where([
                'assign_to_id' => $this->user_id
            ])
                ->andWhere([
                    'state_id' => [
                        Request::STATE_CLOSED
                    ]
                ])
                ->andFilterWhere([
                    'between',
                    'end_date',
                    $start_date,
                    $end_date
                ]);
        }

        if ($model_type == 'Ticket') {
            $query = Ticket::find()->where([
                'assign_to_id' => $this->user_id
            ])->andWhere([
                'state_id' => [
                    Ticket::STATE_UNDERREVIEW
                ]
            ]);
        }
        return $query->count();
    }

    public function sendGoalMailtoManger()
    {
        $sub = '[Review]' . "New Goal Created";
        $message = TEmailTemplateHelper::renderFile('@app/modules/review/template/goal.php', [
            'model' => $this
        ]);
        $to_mail = $this->manager->email;
        EmailQueue::add([
            'to' => $to_mail,
            'subject' => $sub,
            'html' => $message
        ], true);
    }

    public function sendGoalMailtoCurrentUser()
    {
        $sub = '[Review]' . " :Change State to " . $this->getState();
        $message = TEmailTemplateHelper::renderFile('@app/modules/review/template/goal.php', [
            'model' => $this
        ]);
        EmailQueue::add([
            'to' => yii::$app->user->identity->email,
            'subject' => $sub,
            'html' => $message
        ], true);
    }

    /**
     * Sends state change goal mail to user
     */
    public function sendGoalMailtoUser()
    {
        $sub = '[Review]' . ' :State Changed to ' . $this->getState();
        $message = TEmailTemplateHelper::renderFile('@app/modules/review/template/goaldefined.php', [
            'model' => $this
        ]);
        EmailQueue::add([
            'to' => $this->user->email,
            'subject' => $sub,
            'html' => $message
        ], true);
    }

    public function getUserStatusNotSent($id, $start_date, $end_date)
    {
        $query = Record::find()->where([
            'user_id' => $id
        ])
            ->andFilterWhere([
                'between',
                'day',
                $start_date,
                $end_date
            ])
            ->andWhere([
                'state_id' => [
                    Record::STATE_ABSENT,
                    Record::STATE_LEAVE,
                    Record::STATE_WEEKLY_OFF,
                    Record::STATE_OFFICIAL_OFF
                ]
            ])
            ->all();

        $present = $query;
        $sent = UserStatus::find()->where([
            'created_by_id' => $id
        ])->all();
        $diff = array_diff($present, $sent);
        return count($diff);
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['start_date'] = $this->start_date;
        $json['end_date'] = $this->end_date;
        $json['primary_targets'] = $this->primary_targets;
        $json['secondary_targets'] = $this->secondary_targets;
        $json['other_targets'] = $this->other_targets;
        $json['final_rating'] = $this->final_rating;
        $json['comments'] = $this->comments;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['manager_id'] = $this->manager_id;
        $json['user_id'] = $this->user_id;
        $json['created_by_id'] = $this->created_by_id;
        $json['created_on'] = $this->created_on;
        if ($with_relations) {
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
            // manager
            $list = $this->manager;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['manager'] = $relationData;
            } else {
                $json['manager'] = $list;
            }
            // user
            $list = $this->user;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['user'] = $relationData;
            } else {
                $json['user'] = $list;
            }
            // mies
            $list = $this->mies;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['mies'] = $relationData;
            } else {
                $json['mies'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/review/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->start_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->end_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->primary_targets = $faker->text;
            $model->secondary_targets = $faker->text;
            $model->other_targets = $faker->text;
            $model->final_rating = $faker->text(10);
            $model->comments = $faker->text;
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
            $model->manager_id = 1;
            $model->user_id = 1;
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

            $model->title = isset($item['title']) ? $item['title'] : $faker->text(10);

            $model->start_date = isset($item['start_date']) ? $item['start_date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->end_date = isset($item['end_date']) ? $item['end_date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->primary_targets = isset($item['primary_targets']) ? $item['primary_targets'] : $faker->text;

            $model->secondary_targets = isset($item['secondary_targets']) ? $item['secondary_targets'] : $faker->text;

            $model->other_targets = isset($item['other_targets']) ? $item['other_targets'] : $faker->text;

            $model->final_rating = isset($item['final_rating']) ? $item['final_rating'] : $faker->text(10);

            $model->comments = isset($item['comments']) ? $item['comments'] : $faker->text;
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;

            $model->manager_id = isset($item['manager_id']) ? $item['manager_id'] : 1;

            $model->user_id = isset($item['user_id']) ? $item['user_id'] : 1;
            $model->save();
        }
    }

    public static function convertToFilename($string)
    {
        // Replace spaces with underscores and makes the string lowercase
        $string = str_replace(" ", "_", $string);

        $string = str_replace("..", ".", $string);
        $string = strtolower($string);

        // Match any character that is not in our whitelist
        preg_match_all("/[^0-9^a-z^_^.]/", $string, $matches);

        // Loop through the matches with foreach
        foreach ($matches[0] as $value) {
            $string = str_replace($value, "", $string);
        }
        return $string;
    }

    /**
     * Return active goals of active users
     */
    public static function getActiveGoals()
    {
        return self::find()->alias('g')
            ->joinWith('user as u')
            ->andWhere([
                'u.state_id' => User::STATE_ACTIVE,
                'g.state_id' => Goal::STATE_DEFINED
            ])
            ->andWhere([
                '>',
                'g.end_date',
                date('Y-m-d')
            ]);
    }

    /**
     * Return pending goals of active users
     */
    public static function getPendingGoals()
    {
        $ids = Goal::find()->select('user_id')
            ->where([
                'in',
                'state_id',
                [
                    Goal::STATE_INACTIVE,
                    Goal::STATE_DEFINED,
                    Goal::STATE_DELETED,
                    Goal::STATE_INREVIEW
                ]
            ])
            ->andWhere([
                '<',
                'start_date',
                date('Y-m-d')
            ])
            ->andWhere([
                '>',
                'end_date',
                date('Y-m-d')
            ])
            ->distinct('user_id')
            ->column();

        return User::find()->where([
            'state_id' => User::STATE_ACTIVE
        ])->andWhere([
            'not in',
            'id',
            $ids
        ]);
    }

    /**
     * Returns the average rating of all feedbacks of the goal
     *
     * @return mixed|number|boolean|string
     */
    public function getFinalRating()
    {
        $feedbacks = $this->getFeedbacks()->andWhere([
            'state_id' => Feedback::STATE_COMPLETED
        ]);
        $rating = 0;
        foreach ($feedbacks->each() as $feedback) {
            $rating = $rating + $feedback->getOverallRate();
        }
        if ($feedbacks->count() == 0) {
            return 0;
        }
        return round($rating / $feedbacks->count());
        // return $this->getFeedbacks()->average('rating');
    }

    /**
     * Returns the percentage increment based on final rating of Goal
     *
     * @return number
     */
    public function getAveragePercentage()
    {
        $rating = $this->getFinalRating();
        switch ($rating) {
            case '5':
                return 10;

            case '6':
                return 20;

            case '7':
                return 30;

            case '8':
                return 40;

            case '9':
                return 45;

            case '10':
                return 50;
            default:
                return 0;
        }
    }

    /**
     * Return Packages of the employee
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEmployeePackages()
    {
        return $this->user->getEmployeePackages();
    }

    /**
     * Creates a revised package based on percentage increment
     *
     * @param integer $percent
     * @return \app\modules\employee\models\Package
     */
    public function getUpdatedPackage($percent = null, $gross_amount = null, $in_hand = null)
    {
        $active_package = $this->user->getEmployeePackages()
            ->andWhere([
                'state_id' => Package::STATE_ACTIVE
            ])
            ->one();
        if ($active_package) {
            $model = new Package();
            $model->loadDefaultValues();
            $model->state_id = Package::STATE_INACTIVE;
            $model->type_id = Package::TYPE_APPRAISAL;
            $model->employee_id = $this->user_id;
            $model->effective_from_date = self::updateStartDate($this->end_date);
            $model->next_review_date = self::updateEndDate($model->effective_from_date);
            if ($percent != 0) {
                $in_hand = round($active_package->in_hand + ($percent / 100 * $active_package->in_hand));
            }
            if ($in_hand >= 20600) {
                $model->gross = (int) ($in_hand + 200) + (($active_package->insurance != 0) ? $active_package->insurance : 300);
            }
            if ($gross_amount != 0) {
                $model->gross = $gross_amount;
            }
            $model->calculateSalary();
            return $model;
        }
    }

    /**
     * Returns whether to display Add Self-feedback button to user
     *
     * @return boolean
     */
    public function isAddFeedbackVisible()
    {
        if ($this->user_id == User::getCurrentUser()) {
            if ($this->state_id == Goal::STATE_INREVIEW && ! ($this->getMies()->one())) {
                return true;
            }
        }
        return false;
    }

    /**
     * returns the start date of user's last package
     *
     * @return integer|string
     */
    public function getUserLastPackageMonth()
    {
        $package = Package::find()->where([
            'employee_id' => $this->user_id,
            'state_id' => Package::STATE_ACTIVE
        ])
            ->orderBy('effective_from_date DESC')
            ->one();
        if ($package) {
            return $package->effective_from_date;
        }
        return '-';
    }

    public function getGoalUser()
    {
        return self::find()->where([
            'user_id' => $this->user_id
        ])->one();
    }

    /**
     * returns the calculated ctc based on user's rating
     *
     * @return number
     */
    public function getExpectedPackage()
    {
        $current = (! empty($this->user->profile->currentPackage->ctc)) ? $this->user->profile->currentPackage->ctc : 0;
        $rating = ($this->final_rating != 0) ? $this->final_rating : $this->getFinalRating();
        switch ($rating) {
            case '3':
                $per = 10;
                break;
            case '4':
                $per = 20;
                break;
            case '5':
                $per = 30;
                break;
            case '6':
                $per = 40;
                break;
            case '7':
                $per = 50;
                break;
            case '8':
                $per = 60;
                break;
            case '9':
                $per = 70;
                break;
            case '10':
                $per = 80;
                break;
            default:
                $per = 0;
                break;
        }
        return intval($current + (($per / 100) * $current));
    }

    /**
     * returns attributes to be exported
     *
     * @return string[]|string[][]|NULL[][]
     */
    public static function getExportColumn()
    {
        return [

            [
                'class' => 'yii\grid\SerialColumn',
                'header' => '<a>S.No.<a/>'
            ],
            'id',
            [
                'attribute' => 'user_id',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user->full_name;
                }
            ],
            [
                'label' => 'Department',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user->department;
                }
            ],
            [
                'label' => 'Inc. Cycle',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getType();
                }
            ],
            [
                'label' => 'Appraisal Month',
                'format' => 'raw',
                'value' => function ($data) {
                    return date('Y-m', strtotime('+21 day', strtotime($data->end_date)));
                }
            ],
            [
                'label' => 'Last Increment',
                'format' => 'raw',
                'value' => function ($data) {
                    return date('Y-m', strtotime($data->start_date));
                }
            ],
            [
                'label' => 'Total Experience',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user->getExperience();
                }
            ],
            [
                'label' => 'Current Experience',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->user->getCurrentExperience();
                }
            ],
            [
                'attribute' => 'final_rating',
                'format' => 'raw',
                'value' => function ($data) {
                    return ($data->final_rating != 0) ? $data->final_rating : $data->getFinalRating();
                }
            ],
            [
                'label' => 'Self-Rating',
                'format' => 'raw',
                'value' => function ($data) {
                    return ($data->activeMy) ? $data->activeMy->getOverallRate() : 0;
                }
            ],
            [
                'label' => 'CTC',
                'format' => 'raw',
                'value' => function ($data) {
                    return (! empty($data->user->profile->currentPackage->ctc)) ? $data->user->profile->currentPackage->ctc : '';
                }
            ],
            [
                'label' => 'NTH',
                'format' => 'raw',
                'value' => function ($data) {
                    return (! empty($data->user->profile->currentPackage->in_hand)) ? $data->user->profile->currentPackage->in_hand : '';
                }
            ],
            [
                'label' => 'Expected CTC',
                'format' => 'raw',
                'value' => function ($data) {
                    return $data->getExpectedPackage();
                }
            ]
        ];
    }

    public function cloneFrom()
    {
        $model = new Goal();
        $model->loadDefaultValues();
        $model->state_id = Goal::STATE_INACTIVE;

        $model->start_date = self::updateStartDate($this->end_date);
        $model->end_date = self::updateEndDate($model->start_date);

        $model->title = ' Goal - ' . $this->user->full_name . ':' . date('Y-m', strtotime($model->end_date));
        $model->primary_targets =  $this->primary_targets;
        $model->secondary_targets = $this->secondary_targets;
        $model->type_id = self::TYPE_YEARLY;
        $model->user_id = $this->goalUser->user_id;
        $model->manager_id = $this->user->department->manager_id;

        $model->save();
        return $model;
    }

    public static function updateStartDate($date = null)
    {
        $start = strtotime($date);
        $quaterStart = strtotime('+1 day', $start);

        return date('Y-m-d', $quaterStart);
    }

    public static function updateEndDate($date = null)
    {
        if (!empty($date)) {
            $start = strtotime($date);
            $end = strtotime('+ 1 year -1 day', $start);
            $m = date('n', $end);

            $offset = $m % 3;

            if ($offset == 1) {
                $offset = -1;
            } elseif ($offset == 2) {
                $offset = 1;
            }

            self::log($m . ': m => offset: ' . $offset);

            $quaterEnd = strtotime("last day of {$offset} month midnight", $end);
            $end_date = date('Y-m-d', $quaterEnd);
            // VarDumper::dump($this);
            return $end_date;
        }
    }
}
