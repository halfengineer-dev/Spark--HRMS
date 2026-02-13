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
namespace app\modules\helpdesk\models;

use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use app\modules\asset\models\Log;
use app\modules\comment\models\Comment;
use app\modules\helpdesk\models\search\Ticket as TicketSearch;
use app\modules\notification\models\Notification;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\Html;

/**
 * This is the model class for table "tbl_helpdesk_ticket".
 *
 * @property integer $id
 * @property string $title
 * @property string $description
 * @property integer $helpdesk_id
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $rating
 * @property string $conclusion
 * @property integer $priority_id
 * @property string $planned_start_date
 * @property string $planned_end_date
 * @property string $start_date
 * @property string $end_date
 * @property integer $estimated_time
 * @property integer $actual_time
 * @property string $created_on
 * @property integer $pending_on_id
 * @property integer $assign_to_id
 * @property integer $created_by_id === Related data ===
 * @property User $assignTo
 * @property User $createdBy
 * @property Type $helpdesk
 * @property TicketType $type
 */
class Ticket extends \app\components\TActiveRecord
{

    public function __toString()
    {
        $title = 'Ticket-' . $this->id . ':' . $this->title . ' [' . $this->getPriority() . '] ';

        if ($this->end_date) {
            $title .= " [ " . date('Y-m-d', strtotime($this->end_date)) . " ]  ";
        }

        return (string) $title;
    }

    public static function getHelpdeskOptions()
    {
        return self::listData(Type::findActive()->all());
    }

    public static function getTypeOptions()
    {
        return self::listData(TicketType::findActive()->all());
    }

    const STATE_NEW = 0;

    const STATE_ASSIGNED = 1;

    const STATE_INPROGRESS = 2;

    const STATE_HOLD = 3;

    const STATE_UNDERREVIEW = 4;

    const STATE_FIXED = 5;

    const STATE_REJECTED = 6;

    public static function getStateOptions()
    {
        return [
            self::STATE_NEW => "New",
            self::STATE_ASSIGNED => "Assigned",
            self::STATE_INPROGRESS => "InProgress",
            self::STATE_HOLD => "Hold",
            self::STATE_UNDERREVIEW => "UnderReview",
            self::STATE_FIXED => "Completed",
            self::STATE_REJECTED => "Rejected"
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
            self::STATE_NEW => "secondary",
            self::STATE_ASSIGNED => "success",
            self::STATE_INPROGRESS => "primary",
            self::STATE_HOLD => "warning",
            self::STATE_UNDERREVIEW => "secondary",
            self::STATE_FIXED => "success",
            self::STATE_REJECTED => "danger"
        ];
    }

    public function getStateBadge($onlyClass = false)
    {
        $list = self::getStateBadgeClassList();
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge bg-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_NEW => [
                self::STATE_ASSIGNED,
                self::STATE_REJECTED
            ],
            self::STATE_ASSIGNED => [
                self::STATE_INPROGRESS,
                self::STATE_HOLD,
                self::STATE_REJECTED
            ],
            self::STATE_INPROGRESS => [
                self::STATE_UNDERREVIEW,
                self::STATE_HOLD,
                self::STATE_REJECTED
            ],
            self::STATE_HOLD => [
                self::STATE_ASSIGNED,
                self::STATE_REJECTED
            ],
            self::STATE_UNDERREVIEW => [
                self::STATE_FIXED,
                self::STATE_ASSIGNED,
                self::STATE_REJECTED
            ],
            self::STATE_FIXED => [
                self::STATE_ASSIGNED,
                self::STATE_REJECTED
            ],
            self::STATE_REJECTED => [
                self::STATE_ASSIGNED,
                self::STATE_REJECTED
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

    public static function getPriorityOptions()
    {
        return [
            "Medium",
            "Low",
            "High",
            "Critical"
        ];
    }

    public function getPriority()
    {
        $list = self::getPriorityOptions();
        return isset($list[$this->priority_id]) ? $list[$this->priority_id] : 'Not Defined';
    }

    public function getAssignToOptions()
    {
        return self::listData($this->helpdesk->type->getUsers()->all());
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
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
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
            if (empty($this->assign_to_id)) {
                $this->assign_to_id = $this->getManagerId();
            }
        } else {
            if (empty($this->planned_start_date)) {
                $this->planned_start_date = date('Y-m-d', strtotime($this->start_date));
            }
            if (empty($this->planned_end_date)) {
                $this->planned_end_date = date('Y-m-d', strtotime($this->end_date));
            }
        }
        if (empty($this->pending_on_id)) {
            $this->pending_on_id = $this->assign_to_id;
        }
        return parent::beforeValidate();
    }

    public function getManagerId()
    {
        if (! $this->helpdesk->manager->isActive()) {
            $this->helpdesk->manager_id = 3;
            $this->helpdesk->save();
        }
        return $this->helpdesk->manager_id;
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%helpdesk_ticket}}';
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
                    'helpdesk_id',
                    'estimated_time',
                    'created_by_id',
                    'type_id',
                    'created_on'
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
                    'helpdesk_id',
                    'type_id',
                    'state_id',
                    'priority_id',
                    // 'estimated_time',
                    // 'actual_time',
                    // 'assign_to_id',
                    'rating',
                    'created_by_id'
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
                    'estimated_time',
                    'actual_time',
                    'assign_to_id',
                    'pending_on_id'
                ],
                'safe'
            ],

            [
                'planned_start_date',
                function ($attribute, $params, $validator) {
                    if ($this->isNewRecord && ($this->$attribute > date('Y-m-d', strtotime('+30 days')) || $this->$attribute < date('Y-m-d'))) {
                        $this->addError($attribute, 'Please enter current date or greater than 1 month date');
                    }
                }
            ],
            [
                [
                    'estimated_time'
                ],
                'validateTime'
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
                'app\components\validators\TKeywordValidator'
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
                'targetClass' => User::class,
                'targetAttribute' => [
                    'assign_to_id' => 'id'
                ]
            ],
            [
                [
                    'pending_on_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => [
                    'pending_on_id' => 'id'
                ]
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
                    'helpdesk_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Type::class,
                'targetAttribute' => [
                    'helpdesk_id' => 'id'
                ]
            ],
            [
                [
                    'type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => TicketType::class,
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
                'planned_end_date',
                'compare',
                'compareAttribute' => 'planned_start_date',
                'operator' => '>=',
                'message' => "End date can not be less than Start date.",
                'type' => 'date'
            ],
            [
                [
                    'title'
                ],
                'titleUniqueCheck'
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

    public function titleUniqueCheck($attribute)
    {
        if (! $this->isNewRecord) {
            return true;
        }
        $valid = true;
        $ticket = self::find()->where([
            'title' => $this->title,
            'helpdesk_id' => $this->helpdesk_id,
            'created_by_id' => $this->created_by_id
        ])
            ->andWhere([
            '>',
            'created_on',
            date('Y-m-d H:i:s', strtotime('-7 days'))
        ])
            ->one();
        if (! empty($ticket)) {
            $ticketLink = Html::a($ticket->id, [
                '/helpdesk/ticket/view',
                'id' => $ticket->id
            ]);
            $this->addError('title', 'This title has already been taken in ' . $ticketLink);
            $valid = false;
        }
        return $valid;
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
            'helpdesk_id' => Yii::t('app', 'Helpdesk'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'conclusion' => Yii::t('app', 'Conclusion'),
            'priority_id' => Yii::t('app', 'Priority'),
            'planned_start_date' => Yii::t('app', 'Planned Start Date'),
            'planned_end_date' => Yii::t('app', 'Planned End Date'),
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
            'estimated_time' => Yii::t('app', 'Estimated Time'),
            'actual_time' => Yii::t('app', 'Actual Time'),
            'created_on' => Yii::t('app', 'Created On'),
            'assign_to_id' => Yii::t('app', 'Assign To'),
            'pending_on_id' => Yii::t('app', 'Pending On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssignTo()
    {
        return $this->hasOne(User::class, [
            'id' => 'assign_to_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPendingOn()
    {
        return $this->hasOne(User::class, [
            'id' => 'pending_on_id'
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
    public function getHelpdesk()
    {
        return $this->hasOne(Type::class, [
            'id' => 'helpdesk_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(TicketType::class, [
            'id' => 'type_id'
        ]);
    }

    /**
     * Check if the last comment on this record was added by the assigned user.
     *
     * This method retrieves the most recent comment and compares its creator ID
     * with the current `assign_to_id` of the model.
     *
     * @return bool Returns true if the last comment exists and was created by the assignee,
     *         otherwise false.
     */
    public function isCommented()
    {
        if (User::isAdmin()) {
            return true;
        }
        $lastComment = $this->getComments()
            ->andWhere([
            'not like',
            'comment',
            'State Changed'
        ])
            ->andWhere([
            'created_by_id' => Yii::$app->user->id
        ])
            ->orderBy([
            'created_on' => SORT_DESC
        ])
            ->one();

        return $lastComment ? true : false;
    }

    /**
     * get last commented user id.
     */
    public function getLastComment()
    {
        return $this->hasOne(Comment::class, [
            'model_id' => 'id'
        ])
            ->alias('lc')
            ->onCondition([
            'lc.model_type' => self::class,
            'lc.id' => Comment::find()->select('MAX(id)')
                ->where([
                'model_type' => self::class
            ])
        ]);
    }

    public function isAllowed($manager = false)
    {
        if (User::hasRankGreaterThan(10000)) {
            return true;
        }
        if (User::hasDepartment('HR')) {
            return true;
        }
        if ($this->created_by_id == Yii::$app->user->id) {
            return true;
        }
        if ($this->assign_to_id == Yii::$app->user->id) {
            return true;
        }
        if (! empty($this->helpdesk->manager_id) && $this->helpdesk->manager_id == Yii::$app->user->id) {
            return true;
        }

        if (! empty($this->helpdesk->manager->type_id) && $this->helpdesk->manager->type_id == Yii::$app->user->identity->type_id) {
            return true;
        }

        if (User::hasRankGreaterThan(5000) && Yii::$app->user->identity->isManagedUser($this->created_by_id)) {
            return true;
        }

        if ($this->isWorkflowAllowed()) {
            return true;
        }

        return false;
    }

    public function isReassignAllowed($manager = false)
    {
        if (User::isAdmin()) {
            return true;
        }

        if ($this->assign_to_id == Yii::$app->user->id) {
            return true;
        }
        if (! empty($this->helpdesk->manager_id) && $this->helpdesk->manager_id == Yii::$app->user->id) {
            return true;
        }

        if (! empty($this->helpdesk->manager->type_id) && $this->helpdesk->manager->type_id == Yii::$app->user->identity->type_id) {
            return true;
        }

        if ($this->isWorkflowAllowed()) {
            return true;
        }

        return false;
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
        $relations['assign_to_id'] = [
            'assignTo',
            'User',
            'id'
        ];
        $relations['pending_on_id'] = [
            'pendingOn',
            'User',
            'id'
        ];
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['helpdesk_id'] = [
            'helpdesk',
            'Type',
            'id'
        ];
        $relations['type_id'] = [
            'type',
            'TicketType',
            'id'
        ];
        return $relations;
    }

    public static function getWeeklyTicket($start_date, $end_date, $state = null)
    {
        $ticket = self::find();
        if ($start_date == null || $end_date == null) {
            $start_date = date('Y-m-d', strtotime('monday this week'));
            $end_date = date('Y-m-d', strtotime('+6 days' . $start_date));
        }
        if ($state == null) {
            $ticket->andWhere([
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
            $ticket->andWhere([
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
            $ticket->andWhere([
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
        return isset($ticket) ? (int) $ticket->count() : 0;
    }

    public static function getTicketSummary($date, $state = null)
    {
        $ticket = self::find()->alias('r');
        if ($state == null) {
            $ticket->where([
                'r.state_id' => self::STATE_ASSIGNED
            ])->andWhere([
                'like',
                'r.created_on',
                $date
            ]);
        } elseif ($state == self::STATE_INPROGRESS) {
            $ticket->andWhere([
                'r.state_id' => self::STATE_INPROGRESS
            ])->andWhere([
                'like',
                'r.start_date',
                $date
            ]);
            ;
        } elseif ($state == self::STATE_UNDERREVIEW) {
            $ticket->andWhere([
                'r.state_id' => self::STATE_UNDERREVIEW
            ])->andWhere([
                'like',
                'r.end_date',
                $date
            ]);
        }

        return isset($ticket) ? (int) $ticket->count() : 0;
    }

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
            return false;
        }
        // TODO : start here
        Timer::deleteRelatedAll([
            'helpdesk_id' => $this->id
        ]);
        return true;
    }

    public function beforeSave($insert)
    {
        if (\Yii::$app instanceof \yii\console\Application) {

            return true;
        }

        if (! parent::beforeSave($insert)) {
            return false;
        }

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_FIXED:
                    if (! User::isAdmin() && ! ($this->createdBy->isSelf() || $this->helpdesk->manager->isSelf())) {
                        return false;
                    }
                    break;
                case self::STATE_NEW:
                    return false;
                    break;
                case self::STATE_ASSIGNED:
                    $this->pending_on_id = $this->assign_to_id;
                    break;
                case self::STATE_INPROGRESS:
                    if (! User::isAdmin() && ! $this->assignTo->isSelf()) {
                        return false;
                    }
                    break;
                case self::STATE_UNDERREVIEW:
                    $this->stopTimer();
                    if (empty($this->conclusion)) {
                        Yii::$app->response->redirect($this->getUrl('conclusion'))
                            ->send();
                        return false;
                    }

                    $this->end_date = date('Y-m-d H:i:s');
                    break;
                case self::STATE_HOLD:

                    break;
                case self::STATE_REJECTED:

                    break;
            }
        }
        // TODO : start here

        return true;
    }

    public function getSubject()
    {
        $subject = $this . ' :State Changed to ' . $this->getState();
        return $subject;
    }

    public function getBodyContent($old_state)
    {
        $msg = ' State Changed : from ' . $this->getStateOptions()[$old_state] . ' to ' . $this->getStateOptions()[$this->state_id];
        $msg .= $this->linkify();
        return $msg;
    }

    public function afterSave($insert, $changedAttributes)
    {
        if (\Yii::$app instanceof \yii\console\Application) {
            return true;
        }
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;
        if ($insert || $old_state != $this->state_id) {
            $sub = $this->getSubject();
            $content = $this->getBodyContent($old_state);

            switch ($this->state_id) {
                case self::STATE_NEW:
                    $this->mailSendToAssignedUser($sub, $content);
                    $this->mailSendToAssignUser($sub, $content);
                    break;
                case self::STATE_ASSIGNED:
                    $this->userMail($sub);
                    break;
                case self::STATE_INPROGRESS:
                    break;
                case self::STATE_UNDERREVIEW:
                    break;
                case self::STATE_HOLD:
                    break;
                case self::STATE_FIXED:
                    break;
                case self::STATE_REJECTED:
                    $this->rejectedTicketMailToUser($sub, $content);
                    break;
            }
            // $this->updateHistory($sub);
        }
        if (isset($changedAttributes['pending_on_id'])) {
            // $this->updateHistory('Pending On Changed to : ' . $this->assignTo);
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function mailSendToDirectors()
    {
        $sub = $this->getSubject();

        $message = TEmailTemplateHelper::renderFile('@app/modules/helpdesk/template/ticket.php', [
            'model' => $this
        ]);
        if (! empty($message)) {
            // $to_email = User::

            EmailQueue::sendEmailToAdmins([
                'from' => yii::$app->user->identity->email,
                'subject' => $sub,
                'html' => $message
            ], false);
        }
    }

    public function mailSendToAssignedUser($sub, $content)
    {
        $message = TEmailTemplateHelper::renderFile('@app/modules/helpdesk/template/user.php', [
            'model' => $this
        ]);
        if (! empty($message)) {
            $email = User::find()->where([
                'id' => $this->assign_to_id
            ])->one();

            $to_mail = $email->email;
            EmailQueue::add([
                'from' => yii::$app->user->identity->email,
                'to' => $to_mail,
                'subject' => $sub,
                'html' => $message
            ], true);
        }
    }

    public function rejectedTicketMailToUser($sub, $content)
    {
        $message = TEmailTemplateHelper::renderFile('@app/modules/helpdesk/template/rejected.php', [
            'model' => $this
        ]);
        if (! empty($message)) {
            $email = User::find()->where([
                'id' => $this->created_by_id
            ])->one();

            $to_mail = $email->email;
            EmailQueue::add([
                'from' => yii::$app->user->identity->email,
                'to' => $to_mail,
                'subject' => $sub,
                'html' => $message
            ], true);
        }
    }

    public function userMail($sub)
    {
        $message = TEmailTemplateHelper::renderFile('@app/modules/helpdesk/template/ticket.php', [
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

    public function getTickets()
    {
        $query = self::find()->alias('l')->where([
            'created_by_id' => $this->created_by_id,
            'helpdesk_id' => $this->helpdesk_id
        ]);
        return $query;
    }

    public function getSimilarTickets()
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

    public function mailSendToAssignUser($sub, $content)
    {
        $message = TEmailTemplateHelper::renderFile('@app/modules/helpdesk/template/ticket.php', [
            'model' => $this
        ]);
        if (! empty($message)) {
            $email = User::find()->where([
                'id' => $this->created_by_id
            ])->one();

            $to_mail = $email->email;
            EmailQueue::add([
                'from' => yii::$app->user->identity->email,
                'to' => $to_mail,
                'subject' => $sub,
                'html' => $message
            ], true);
        }
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['description'] = $this->description;
        $json['helpdesk_id'] = $this->helpdesk_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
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
                $json['assignTo'] = $list;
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
            // helpdesk
            $list = $this->helpdesk;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['helpdesk'] = $relationData;
            } else {
                $json['helpdesk'] = $list;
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
        return '/helpdesk/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->description = $faker->text;
            $model->helpdesk_id = 1;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->conclusion = $faker->text(10);
            $model->priority_id = 1;
            $model->start_date = $faker->dateTime($max = 'now', $timezone = null);
            $model->end_date = $faker->dateTime($max = 'now', $timezone = null);
            $model->estimated_time = $faker->text(10);
            $model->actual_time = $faker->text(10);
            $model->assign_to_id = 1;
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

            $model->description = isset($item['description']) ? $item['description'] : $faker->text;

            $model->helpdesk_id = isset($item['helpdesk_id']) ? $item['helpdesk_id'] : 1;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->conclusion = isset($item['conclusion']) ? $item['conclusion'] : $faker->text(10);

            $model->priority_id = isset($item['priority_id']) ? $item['priority_id'] : 1;

            $model->start_date = isset($item['start_date']) ? $item['start_date'] : $faker->dateTime($max = 'now', $timezone = null);

            $model->end_date = isset($item['end_date']) ? $item['end_date'] : $faker->dateTime($max = 'now', $timezone = null);

            $model->estimated_time = isset($item['estimated_time']) ? $item['estimated_time'] : $faker->text(10);

            $model->actual_time = isset($item['actual_time']) ? $item['actual_time'] : $faker->text(10);

            $model->assign_to_id = isset($item['assign_to_id']) ? $item['assign_to_id'] : 1;
            if (! $model->save()) {
                self::log($model->getErrorsString());
            }
        }
    }

    public static function convert_seconds($time)
    {
        return Yii::$app->formatter->asHours($time);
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

    public function stopTimer()
    {
        $timers = $this->timers;
        foreach ($timers as $timer) {
            if ($timer->state_id == Timer::STATE_START) {
                $timer->stopTimer();
            }
        }
    }

    public static function getTicket()
    {
        $searchModel = new TicketSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->where([
            'state_id' => Ticket::STATE_FIXED,
            'assign_to_id' => \Yii::$app->user->id
        ]);

        return $dataProvider;
    }

    public static function getOpenTickets()
    {
        $query = Ticket::find()->where([
            'in',
            'state_id',
            [
                Ticket::STATE_NEW,
                Ticket::STATE_ASSIGNED,
                Ticket::STATE_INPROGRESS
            ]
        ]);
        if (! User::isAdmin() && ! User::hasRankGreaterThan('1000')) {
            $query->andWhere([
                'created_by_id' => \Yii::$app->user->id
            ]);
        }

        return $query;
    }

    public function getTimers()
    {
        return $this->hasMany(Timer::class, [
            'helpdesk_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getActiveTimer()
    {
        return Timer::find()->where([
            'helpdesk_id' => $this->id,
            'state_id' => Timer::STATE_START
        ])->one();
    }

    public static function reassign($assign_user_id, $id)
    {
        $tickets = Ticket::find()->where([
            'assign_to_id' => $id
        ])->andWhere([
            'not in',
            'state_id',
            Ticket::STATE_FIXED
        ]);

        foreach ($tickets->each() as $ticket) {
            $ticket->assign_to_id = $assign_user_id;
            $ticket->save();
        }
    }

    public static function getMy($user_id = null)
    {
        if ($user_id == null) {
            $user_id = \Yii::$app->user->id;
        }
        $query = self::find();
        $query->andWhere([
            'assign_to_id' => $user_id
        ]);

        return $query;
    }

    public static function getMyProvider()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => self::getMy()
        ]);
        return $dataProvider;
    }

    public function getEstimatedTime()
    {
        return Yii::$app->formatter->asHours($this->estimated_time);
    }

    public function validateTime($attribute, $params)
    {
        $valid = true;
        $timecheck = '0:30';
        $time1 = strtotime($timecheck) - strtotime('TODAY');
        $time2 = $this->estimated_time;
        if (strstr($this->estimated_time, ':')) {
            $time2 = strtotime($this->estimated_time) - strtotime('TODAY');
        }

        if ($time2 < $time1) {
            $this->addError($attribute, $this->getAttributeLabel('Estimated Time should be greater than 30 minutes'));
            $valid = false;
        }
        return $valid;
    }

    public function getTimerStatus()
    {
        $timer = Timer::find()->where([
            'helpdesk_id' => $this->id,
            'state_id' => Timer::STATE_START
        ])->one();
        if ($timer != null) {
            return Html::tag('span', 'Running', [
                'class' => 'badge bg-warning'
            ]);
        }
        return false;
    }

    public function getSubdeparments()
    {
        $dept_id = $this->helpdesk->type;
        return $dept_id->getSubDepartmentsIds();
    }

    public function isDelayed()
    {
        $now = strtotime(date('Y-m-d'));
        $end = ! empty($this->planned_end_date) ? strtotime($this->planned_end_date) : '';
        if ($now > $end && $this->state_id < self::STATE_UNDERREVIEW) {
            return true;
        }
        return false;
    }

    public static function getTodoTicket($user_id, $absolute = false)
    {
        $data = self::getMy($user_id);
        $data->andWhere([
            'in',
            'state_id',
            [
                Ticket::STATE_ASSIGNED,
                Ticket::STATE_NEW,
                Ticket::STATE_INPROGRESS
            ]
        ]);
        $data->andWhere([
            '<=',
            'planned_start_date',
            date('Y-m-d')
        ]);
        $html = '';
        if ($data->count()) {

            $html .= '<ul>';
            foreach ($data->each() as $ticket) {
                $badge = $ticket->getTimerStatus();
                $html .= '<li title="' . $ticket->title . '">';
                if ($ticket->isDelayed()) {
                    $html .= " <span class='badge bg-danger'> Delayed </span> &nbsp;";
                }
                $date = ! empty($ticket->planned_end_date) ? date('Y-m-d', strtotime($ticket->planned_end_date)) : '';

                $html .= ' [' . $date . '] ' . ' ] ';
                $html .= $badge . $ticket->getStateBadge();
                $html .= $ticket->linkify('Ticket -' . $ticket->id, $absolute) . ' [' . $ticket->type . '] ' . ' - ' . $ticket->title . ' [' . \Yii::$app->formatter->asHours($ticket->estimated_time) . '] ' . $ticket->getPriority() . '] ';

                $html .= '</li>';
            }
            $html .= '</ul>';

            $html = '<h4> Tickets [' . \Yii::$app->formatter->asHours($data->sum('estimated_time')) . ']</h4>' . $html;
        }

        return $html;
    }

    protected function processFeed($insert, $changedAttributes)
    {
        if ($insert)
            $msg = 'Create new ' . $this->label();
        else {
            $msg = 'Modified ' . $this->label();

            foreach ($changedAttributes as $key => $change) {
                if (! empty($change)) {
                    if ($key == 'state_id') {
                        $change = $this->getState();
                    }
                    if ($key == 'type_id') {
                        $change = $this->type;
                    }
                    $list = self::attributeLabels();
                    $msg .= " " . $list[$key] . " : $change ,";
                }
            }
        }

        if ($this->hasAttribute('id')) {
            $this->updateFeeds($msg);
        }
    }

    public function onComment($comment)
    {
        $sub = 'New Comment on Ticket #' . $this->id;
        $message = TEmailTemplateHelper::renderFile('@app/modules/helpdesk/template/comment.php', [
            'model' => $this,
            'comment' => $comment
        ]);

        EmailQueue::add([
            'to' => $this->createdBy->email,
            'subject' => $sub,
            'html' => $message
        ], false);

        if ($comment->created_by_id == $this->pending_on_id) {
            $this->pending_on_id = $this->assign_to_id;
            $this->save();
        }
    }

    public function getLogs()
    {
        $query = Log::find()->where([
            'user_id' => $this->created_by_id
        ])->andWhere([
            'in',
            'state_id',
            [
                Log::STATE_ACTIVE
            ]
        ]);
        return $query;
    }
}
