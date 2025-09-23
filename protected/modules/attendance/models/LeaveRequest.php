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
namespace app\modules\attendance\models;

use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use app\models\Department;
use app\modules\payroll\models\Attendance;

/**
 * This is the model class for table "tbl_attendance_leave_request".
 *
 * @property integer $id
 * @property string $start_date
 * @property string $end_date
 * @property integer $is_halfday
 * @property integer $is_shortleave
 * @property integer $type_id
 * @property string $description
 * @property integer $state_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 */
class LeaveRequest extends \app\components\TActiveRecord
{

    const TYPE_AUTO = 0;

    const TYPE_CASUAL = 1;

    const TYPE_PAID = 2;

    const TYPE_OTHERS = 3;

    const STATE_PENDING = 0;

    const STATE_APPROVED = 1;

    const STATE_CANCELLED = 2;

    const STATE_REJECTED = 3;

    const IS_HALF_DAY_NO = 0;

    const IS_HALF_DAY_YES = 1;

    public function __toString()
    {
        $title = 'LeaveRequest-' . $this->id . ': ';
        if ($this->start_date) {

            $title .= str_replace(',', ', ', $this->start_date);
        }
        return $title;
    }

    public static function getTypeOptions()
    {
        return [
            self::TYPE_AUTO => "Auto",
            self::TYPE_CASUAL => "Casual",
            self::TYPE_PAID => "Paid",
            self::TYPE_OTHERS => "Others"
        ];
    }

    public function isAllowed()
    {
        if (User::hasDepartment("HR")) {
            return true;
        }

        if (Yii::$app->user->identity->role->rank_id >= 10000) {
            return true;
        }

        if ($this->createdBy->department->manager_id == Yii::$app->user->id) {
            return true;
        }

        if ($this->hasAttribute('created_by_id')) {
            return ($this->created_by_id == Yii::$app->user->id);
        }
        if ($this->isWorkflowAllowed()) {
            return true;
        }
        return false;
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getStateOptions()
    {
        return [
            self::STATE_PENDING => "Pending",
            self::STATE_APPROVED => "Approved",
            self::STATE_CANCELLED => "Cancelled",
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
            self::STATE_PENDING => "secondary",
            self::STATE_APPROVED => "success",
            self::STATE_CANCELLED => "danger",
            self::STATE_REJECTED => "info"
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
            self::STATE_PENDING => [
                self::STATE_APPROVED,
                self::STATE_REJECTED
                // self::STATE_CANCELLED
            ],
            self::STATE_APPROVED => [ // self::STATE_REJECTED,
                                       // self::STATE_CANCELLED
            ],
            self::STATE_REJECTED => [
                self::STATE_APPROVED
                // self::STATE_CANCELLED
            ],
            self::STATE_CANCELLED => []
        ];
    }

    public function isEditAllowed()
    {
        if (($this->state_id == self::STATE_APPROVED) && ! User::isAdmin()) {
            return false;
        }
        return $this->isAllowed();
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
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
        return '{{%attendance_leave_request}}';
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
                    'start_date',
                    'description',
                    'created_by_id'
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
                    'start_date'
                ],
                'leaveValidate',
                'on' => 'add'
            ],

            [
                [
                    'end_date',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'is_halfday',
                    'type_id',
                    'state_id',
                    'created_by_id'
                ],
                'integer'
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
                    'is_halfday'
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

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['update'] = [
            'start_date',
            'description'
        ];
        $scenarios['add'] = [
            'start_date',
            'description'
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
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
            'is_halfday' => Yii::t('app', 'Is Halfday'),
            'is_shortleave' => Yii::t('app', 'Is Shortleave'),
            'type_id' => Yii::t('app', 'Type'),
            'description' => Yii::t('app', 'Description'),
            'state_id' => Yii::t('app', 'State'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Applied By')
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
        return $relations;
    }

    public function getTeamLeaves()
    {
        $leaves = self::find()->alias('l')
            ->joinWith('createdBy as u')
            ->where([
            '>=',
            'start_date',
            date('Y-m-d')
        ])
            ->andWhere([
            'in',
            'u.type_id',
            $this->createdBy->type_id
        ])
            ->andWhere([
            'not in',
            'l.id',
            $this->id
        ]);

        return $leaves;
    }

    public function getOneMonthLeaves()
    {
        $ids = [];
        $date = date('Y-m-d', strtotime('-30 days' . date('Y-m-d')));
        $leaves = self::find()->where([
            'created_by_id' => $this->created_by_id
        ])
            ->andWhere([
            'in',
            'state_id',
            [
                LeaveRequest::STATE_PENDING,
                LeaveRequest::STATE_APPROVED
            ]
        ])
            ->all();

        if ($leaves != null) {

            foreach ($leaves as $leave) {
                $dates = explode(", ", $leave->start_date);

                foreach ($dates as $leave_date) {
                    if ($leave_date > $date) {
                        $ids[] = $leave->id;
                    }
                }
            }
        }

        if (! empty($ids)) {
            $ids = array_unique($ids);
        }
        return self::find()->andWhere([
            'in',
            'id',
            $ids
        ]);
    }

    public function getSixMonthsLeaves($month = null)
    {
        $ids = [];
        $months[] = date('m');
        $limitmonth = 5;
        if ($month !== null) {
            $limitmonth = $month;
        }
        for ($i = 1; $i < $limitmonth; $i ++) {
            $months[] = date("m", strtotime(" -$i month"));
        }

        $leaves = self::find()->where([
            'created_by_id' => $this->created_by_id
        ])
            ->andWhere([
            'in',
            'state_id',
            [
                LeaveRequest::STATE_PENDING,
                LeaveRequest::STATE_APPROVED
            ]
        ])
            ->all();

        if ($leaves != null) {
            foreach ($leaves as $leave) {
                $dates = explode(",", $leave->start_date);
                foreach ($dates as $leave_date) {
                    $leave_month = date('m', strtotime($leave_date));
                    if (in_array($leave_month, $months)) {
                        $ids[] = $leave->id;
                    }
                }
            }
        }

        if (! empty($ids)) {
            $ids = array_unique($ids);
        }

        return self::find()->andWhere([
            'in',
            'id',
            $ids
        ]);
    }

    public function getUserAttendance()
    {
        $date = date('Y-m-d', strtotime('-30 days' . date('Y-m-d')));
        $state = [
            Record::STATE_ABSENT,
            Record::STATE_LEAVE,
            Record::STATE_HALFDAY,
            Record::STATE_UNAPPROVED_HD,
            Record::STATE_SHORTLEAVE
        ];

        return Record::find()->Where([
            '>=',
            'day',
            $date
        ])
            ->andWhere([
            'in',
            'state_id',
            $state
        ])
            ->andWhere([
            'user_id' => $this->created_by_id
        ]);
    }

    public function getEmailsIn()
    {
        $dates = explode(",", $this->start_date);
        return EmailQueue::find()->where([
            'like',
            'from',
            $this->createdBy->profile->private_email
        ])->andWhere([
            'in',
            'DATE(created_on)',
            $dates
        ]);
    }

    public function getSixMonthsAttendance()
    {
        $present = date('Y-m');
        $limitMonth = 12;
        $date = date("Y-m-01", strtotime("-{$limitMonth} month", strtotime($present)));

        $state = [
            Record::STATE_ABSENT,
            Record::STATE_LEAVE,
            Record::STATE_HALFDAY,
            Record::STATE_UNAPPROVED_HD,
            Record::STATE_SHORTLEAVE
        ];

        return Record::find()->Where([
            '>=',
            'day',
            $date
        ])
            ->andWhere([
            'in',
            'state_id',
            $state
        ])
            ->andWhere([
            'user_id' => $this->created_by_id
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

        if (\Yii::$app instanceof \yii\console\Application) {
            return true;
        }
        $start_date = explode(',', $this->start_date);
        if (strtotime($start_date[0]) < strtotime(date('Y-m-d')) && ! User::isAdmin()) {
            \Yii::$app->session->setFlash('info', 'You are not allowed to update leave after date is passed.');
            return false;
        }

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;

        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_PENDING:
                case self::STATE_CANCELLED:
                    if (in_array($old_state, [
                        self::STATE_APPROVED,
                        self::STATE_REJECTED
                    ])) {
                        return true;
                    }

                    break;

                case self::STATE_APPROVED:
                    if ($this->createdBy->isSelf()) {
                        return false;
                    }
                    if (! (User::isAdmin() || User::hasDepartment('HR'))) {
                        return false;
                    }
                    break;
                case self::STATE_REJECTED:
                    if (! (User::isAdmin() || User::hasDepartment('HR'))) {
                        return false;
                    }
                    break;
            }
        }

        // TODO : start here

        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $to = Department::findByTitle('HR')->email;
        $from = $this->createdBy->email;
        $view = "@app/modules/attendance/template/leave-request-reply.php";
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;
        if ($insert || $old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_PENDING:
                    $view = "@app/modules/attendance/template/leave-request.php";
                    $subject = "Leave Requested : " . $this->start_date;
                    break;
                case self::STATE_APPROVED:
                    {
                        $to = $this->createdBy->email;
                        $from = \Yii::$app->user->identity->email;
                        $subject = "Leave Approved: " . $this->start_date;
                    }
                    break;

                case self::STATE_REJECTED:
                    {

                        $subject = "Leave Rejected : " . $this->start_date;
                    }
                    break;
                case self::STATE_CANCELLED:
                    {
                        $subject = "Leave Cancelled : " . $this->start_date;
                    }
                    break;
            }

            if ($to != null && $from != null) {
                $message = TEmailTemplateHelper::renderFile($view, [
                    'model' => $this
                ]);
                EmailQueue::add([
                    'from' => $from,
                    'to' => $to,
                    'subject' => $subject,
                    'html' => $message
                ], true);
            }
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['start_date'] = $this->start_date;
        $json['end_date'] = $this->end_date;
        $json['is_halfday'] = $this->is_halfday;
        $json['is_shortleave'] = $this->is_shortleave;
        $json['type_id'] = $this->type_id;
        $json['description'] = $this->description;
        $json['state_id'] = $this->state_id;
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
                $json['CreatedBy'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/attendance/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->start_date = $faker->text;
            $model->end_date = $faker->dateTime($max = 'now', $timezone = null);
            $model->is_halfday = $faker->boolean;
            $model->is_shortleave = $faker->text(10);
            $model->type_id = 0;
            $model->description = $faker->text;
            $model->state_id = 0;
            $model->save();
        }
    }

    public function getDays()
    {
        $dates = explode(',', $this->start_date);
        $count = count($dates);
        if ($this->is_halfday == 1) {
            return 0.5;
        } elseif ($this->is_shortleave == 1) {
            return 0.25;
        } else {
            return $count;
        }
    }

    public static function isOnLeave($user_id, $date)
    {
        $leave = LeaveRequest::find()->where([
            'state_id' => LeaveRequest::STATE_APPROVED,
            'created_by_id' => $user_id
        ]);

        $leave->andWhere([
            'like',
            'start_date',
            $date
        ]);

        if ($leave->count()) {
            return $leave->one();
        }
        return null;
    }

    public static function getPendingRequests()
    {
        $leave = new LeaveRequest();
        $leave = LeaveRequest::findActive(LeaveRequest::STATE_PENDING);
        if (! User::isAdmin() && ! User::hasRankGreaterThan('1000')) {
            $leave->andWhere([
                'created_by_id' => \Yii::$app->user->id
            ]);
        }
        return $leave;
    }

    public static function getFutureLeaves($past = false)
    {
        $future_ids = [];

        $leaves = self::find()->andWhere([
            'state_id' => self::STATE_PENDING
        ]);
        if ($past) {
            $leaves->andWhere([
                '<',
                'start_date',
                date('Y-m-d')
            ]);
        } else {
            $leaves->andWhere([
                '>=',
                'start_date',
                date('Y-m-d')
            ]);
        }

        if (! User::isAdmin() && ! (\Yii::$app->user->identity->department->title == "HR"))
            $leaves->andWhere([
                'created_by_id' => \Yii::$app->user->id
            ]);
        if (! empty($leaves)) {
            foreach ($leaves->each() as $leave) {
                $future_ids[] = $leave->id;
            }
        }
        return $future_ids;
    }

    public static function getMy()
    {
        $query = LeaveRequest::find()->cache(10);

        $query->andWhere([
            'state_id' => self::STATE_PENDING
        ]);
        if (! User::isAdmin() && ! (\Yii::$app->user->identity->department->title == "HR"))
            $query->andWhere([
                'created_by_id' => \Yii::$app->user->id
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

    public function validateLeave($attribute, $params)
    {
        if (defined('MIGRATION_IN_PROGRESS')) {
            return true;
        }
        $valid = true;
        $new_date = $this->start_date;
        $dates = explode(",", $new_date);
        $count = count($dates);
        $past_leaves_dates = [];
        foreach ($dates as $key => $value) {
            $leave = self::find()->where([
                'created_by_id' => \Yii::$app->user->id
            ])->andWhere([
                '!=',
                'state_id',
                self::STATE_CANCELLED
            ]);

            if ($this->scenario == 'update') {
                $leave->andWhere([
                    '!=',
                    'id',
                    $this->id
                ]);
            }

            $expression = new Expression('CONCAT(",", `start_date`, ",") REGEXP "(' . $value . ')" ');
            $leave->andWhere($expression);
            $past_leaves_dates = $leave->all();
            if ($past_leaves_dates != null) {

                $this->addError($attribute, $this->getAttributeLabel($value . "Leave applied for past dates"));
                $valid = true;
            }
            if ($count > 1) {
                if ($this->is_halfday == 1 || $this->is_shortleave == 1) {
                    $this->addError($attribute, $this->getAttributeLabel(" Please apply separately for separate days in case of halfday."));
                    $valid = false;
                }
            }
        }
        return $valid;
    }

    public function leaveValidate($attribute, $params)
    {
        $valid = true;
        $dates = explode(',', $this->start_date);
        foreach ($dates as $date) {
            $query = self::find()->where([
                'like',
                'start_date',
                $date
            ])
                ->andWhere([
                'created_by_id' => $this->created_by_id
            ])
                ->andWhere([
                'in',
                'state_id',
                [
                    self::STATE_PENDING,
                    self::STATE_APPROVED
                ]
            ]);
            foreach ($query->each() as $leave) {
                if ($leave) {
                    $this->addError($attribute, "Leave already applied for date '" . $date . "' cannot apply for same date again.");
                    return false;
                }
            }
        }
        return $valid;
    }

    /**
     * Returns true if created by id matches logged in user id
     *
     * @return boolean
     */
    public function my()
    {
        return ($this->created_by_id == \Yii::$app->user->identity->id);
    }

    public static function getBalanceLeaveDays($user_id = null)
    {
        if (is_null($user_id)) {
            $user_id = \Yii::$app->user->identity->id;
        }
        $leaves = 0;
        $date = date('Y-m-d');
        // finds latest payroll attendance record
        $attendance = Attendance::find()->where([
            'employee_id' => $user_id
        ])
            ->orderBy('month DESC')
            ->one();
        if ($attendance) {
            // if record is of currnet month then return exact leave_balance days
            if ($attendance->month == date('Y-m')) {
                return $attendance->leave_balance;
            }
            // else finds the diff between record month and current month
            $diff = date_diff(date_create($attendance->month), date_create(date('Y-m-d')))->m;
            $leaves += $diff;
            // leaves will be record's balance_leave + expected 1 leave per month
            $leaves += $attendance->leave_balance;
            $date = date('Y-m-01', strtotime("-" . ($diff - 1) . "months"));
        }
        // finds the user's (leave and half-day leave) attendance from payroll record's next month to current date
        $query = Record::find()->where([
            'user_id' => $user_id
        ])->andWhere([
            'between',
            'day',
            $date,
            date('Y-m-d')
        ]);

        $query2 = clone $query;
        $full_day = $query->andWhere([
            'state_id' => Record::STATE_LEAVE
        ])->count();
        $query3 = clone $query;
        $half_day = $query3->andWhere([
            'state_id' => Record::STATE_HALFDAY
        ])->count();
        // calculates the used leaves
        $used_leaves = $full_day + ($half_day / 2);
        // total balance leaves will be leaves - used leaves
        $result = ($leaves - $used_leaves);
        return ($result > 0) ? $result : 0;
    }
}
