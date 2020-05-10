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
namespace app\modules\attendance\models;

use app\models\Feed;
use app\models\User;
use app\models\UserStatus;
use Exception;
use Yii;
use yii\data\ActiveDataProvider;
use app\modules\employee\models\Roaster;
use app\modules\pms\models\ProjectStatus;

/**
 * This is the model class for table "tbl_attendance_record".
 *
 * @property integer $id
 * @property string $day
 * @property integer $user_id
 * @property integer $type_id
 * @property integer $state_id
 * @property string $in_time
 * @property string $out_time
 * @property integer $total_time
 * @property integer $is_verified
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property User $user
 */
class Record extends \app\components\TActiveRecord
{

    public $events;

    const TYPE_AUTO = 0;

    const TYPE_MANUAL = 1;

    const STATE_ABSENT = 0;

    const STATE_PRESENT = 1;

    const STATE_OFFICIAL_OFF = 2;

    const STATE_LEAVE = 3;

    const STATE_HALFDAY = 4;

    const STATE_SHORTLEAVE = 5;

    const STATE_REVIEW = 6;

    const STATE_WEEKLY_OFF = 7;

    const STATE_EXTRA_PAYABLE = 8;

    const STATE_EPH = 9;

    const STATE_UNAPPROVED_HD = 10;

    const STATE_EPSL = 11;

    const STATE_NOT_EXTRA_PAYABLE = 12;

    const IS_NOT_VERIFED = 0;

    const IS_VERIFIED = 1;

    public function __toString()
    {
        return (string) $this->user . " " . $this->day . " [ " . date('l', strtotime($this->day)) . " ] ";
    }

    public static function getUserOptions()
    {
        return User::getActiveUsers();
    }

    public static function getTypeOptions()
    {
        return [
            self::TYPE_AUTO => "Auto",
            self::TYPE_MANUAL => "Manual"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getStateOptions()
    {
        return [
            self::STATE_ABSENT => "Absent",
            self::STATE_PRESENT => "Present",
            self::STATE_OFFICIAL_OFF => "Official Off",
            self::STATE_LEAVE => "Leave",
            self::STATE_HALFDAY => "Approved Half Day",
            self::STATE_SHORTLEAVE => "Short Leave",
            self::STATE_REVIEW => "Review",
            self::STATE_WEEKLY_OFF => "Weekly Off",
            self::STATE_EXTRA_PAYABLE => "Extra Payable",
            self::STATE_EPH => "Extra Payable Halfday",
            self::STATE_UNAPPROVED_HD => "Unapproved Half Day",
            self::STATE_EPSL => "Extra Payable Short Leave",
            self::STATE_NOT_EXTRA_PAYABLE => "Not Extra Payable"
        ];
    }

    public function getIsPresent()
    {
        return ($this->state_id == self::STATE_PRESENT);
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public function getStateBadge()
    {
        $list = [
            self::STATE_ABSENT => "secondary",
            self::STATE_PRESENT => "success",
            self::STATE_OFFICIAL_OFF => "primary",
            self::STATE_LEAVE => "info",
            self::STATE_HALFDAY => "info",
            self::STATE_SHORTLEAVE => "success",
            self::STATE_REVIEW => "danger",
            self::STATE_WEEKLY_OFF => "secondary",
            self::STATE_EXTRA_PAYABLE => "primary",
            self::STATE_EPH => "danger",
            self::STATE_UNAPPROVED_HD => "primary",
            self::STATE_EPSL => "success",
            self::STATE_NOT_EXTRA_PAYABLE => "primary"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge badge-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_ABSENT => "Absent",
            self::STATE_PRESENT => "Present",
            self::STATE_OFFICIAL_OFF => "Official Off",
            self::STATE_LEAVE => "Leave",
            self::STATE_HALFDAY => "Approved Half Day",
            self::STATE_SHORTLEAVE => "Short Leave",
            self::STATE_REVIEW => "Review",
            self::STATE_WEEKLY_OFF => "Weekly Off",
            self::STATE_EXTRA_PAYABLE => "Extra Payable",
            self::STATE_EPH => "Extra Payable Halfday",
            self::STATE_UNAPPROVED_HD => "Unapproved Half Day",
            self::STATE_EPSL => "Extra Payable Short Leave",
            self::STATE_NOT_EXTRA_PAYABLE => "Not Extra Payable"
        ];
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->user_id)) {
                $this->user_id = self::getCurrentUser();
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
            if (empty($this->total_time)) {
                $this->total_time = 0;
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
        return '{{%attendance_record}}';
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

                    'in_time',
                    'out_time',
                    'created_on',
                    'company_id'
                ],
                'safe'
            ],
            [
                [
                    // 'user_id',
                    'id',
                    'type_id',
                    'state_id',
                    'total_time',
                    'is_verified',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'day',
                    'created_on'
                ],
                'required'
            ],
            [
                'day',
                'unique',
                'targetAttribute' => [
                    'day',
                    'user_id'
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
                    'user_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'user_id' => 'id'
                ]
            ],
            [
                [
                    'in_time',
                    'out_time'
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
            'day' => Yii::t('app', 'Day'),
            'user_id' => Yii::t('app', 'User'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'in_time' => Yii::t('app', 'In Time'),
            'out_time' => Yii::t('app', 'Out Time'),
            'total_time' => Yii::t('app', 'Total Time'),
            'is_verified' => Yii::t('app', 'Is Verified'),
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
        return $this->hasOne(User::className(), [
            'id' => 'created_by_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), [
            'id' => 'user_id'
        ]);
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
        $relations['user_id'] = [
            'user',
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
        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        if (\Yii::$app instanceof yii\console\Application) {
            $this->type_id = self::TYPE_AUTO;
            return true;
        }
        if ($this->is_verified && ! User::isAdmin()) {
            return false;
        }

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['day'] = $this->day;
        $json['user_id'] = $this->user_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['in_time'] = $this->in_time;
        $json['out_time'] = $this->out_time;
        $json['total_time'] = $this->total_time;
        $json['is_verified'] = $this->is_verified;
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
            // user
            $list = $this->user;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['user'] = $relationData;
            } else {
                $json['User'] = $list;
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
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->day = date("Y-m-d 08:00:00");
            $model->user_id = 1;
            $model->type_id = 0;
            $model->state_id = 0;
            $model->in_time = $faker->text(10);
            $model->out_time = $faker->text(10);
            $model->is_verified = $faker->text(10);
            $model->save();
        }
    }

    public function getEvents($type_id = null)
    {
        $start_date = date("Y-m-d 08:00:00", strtotime($this->day));
        $end_date = date("Y-m-d 08:00:00", strtotime(' +1 day', strtotime($this->day)));

        $query = Event::find()->active()
            ->where([

            'user_id' => $this->user_id
        ])
            ->andWhere([
            'between',
            'created_on',
            $start_date,
            $end_date
        ]);

        if ($type_id != null) {
            $query->andWhere([

                'type_id' => $type_id
            ]);
        }
        return $query;
    }

    public function getInTimeOptions()
    {
        $event = $this->getEvents(Event::TYPE_IN)
            ->orderBy('created_on ASC')
            ->one();
        if ($event != null) {
            $this->in_time = strtotime($event->date . " " . $event->time);
        }

        return $this->in_time;
    }

    public function getOutTimeOptions($date = null)
    {
        $event = $this->getEvents(Event::TYPE_OUT)
            ->orderBy('created_on DESC')
            ->one();
        if ($event != null) {
            $this->out_time = strtotime($event->date . " " . $event->time);
        }
        return $this->out_time;
    }

    public function getTotalWorkHours()
    {
        if ($this->total_time) {
            return Yii::$app->formatter->asHours($this->total_time);
        }
        if ($this->in_time) {
            return \Yii::$app->formatter->asHours(strtotime(date('Y-m-d H:i:s')) - $this->in_time);
        }
    }

    public function getTotalTime()
    {
        if ($this->type_id == Record::TYPE_AUTO) {
            $in_time = $this->getInTimeOptions();
            $out_time = $this->getOutTimeOptions();

            if ($out_time > $in_time) {
                $this->total_time = (integer) $out_time - (integer) $in_time;
                return $this->total_time;
            }
        }
        if ($this->out_time != '00:00') {
            if ($this->out_time > $this->in_time) {
                $this->total_time = $this->out_time - $this->in_time;
                return $this->total_time;
            }
        }
        return 0;
    }

    public static function getPresentEmployees()
    {
        $present = Record::find()->andWhere([
            'day' => date('Y-m-d'),
            'state_id' => Record::STATE_PRESENT
        ])->all();

        return $present;
    }

    public static function mark($date, $user = null)
    {
        $query = self::find();
        if ($user != null && $user->hasJoinedBeforeDate($date)) {

            $attendance = Record::find()->andWhere([
                'user_id' => $user->id,
                'day' => $date
            ])->one();

            if ($attendance == null) {
                $user_model = new Record();
                $user_model->user_id = $user->id;
                $dayname = date('l', strtotime($date));

                if ($dayname == "Sunday") {
                    $user_model->state_id = Record::STATE_WEEKLY_OFF;
                } elseif ($dayname == "Saturday") {
                    $user_model->state_id = Record::STATE_OFFICIAL_OFF;
                } else {
                    $user_model->state_id = Record::STATE_ABSENT;
                }
                $user_model->is_verified = 0;
                $user_model->day = $date;
                $user_model->total_time = 0;

                $dates = Holiday::find()->all();

                foreach ($dates as $d) {
                    if ($date == $d->day) {
                        $user_model->state_id = Record::STATE_OFFICIAL_OFF;
                        $user_model->is_verified = 1;
                    }
                }

                $result = LeaveRequest::find()->andWhere([
                    'created_by_id' => $user->id
                ])
                    ->andWhere([
                    'like',
                    'start_date',
                    $date
                ])
                    ->one();

                if ($result) {

                    if ($result->state_id == LeaveRequest::STATE_APPROVED) {
                        if ($result->is_halfday == 1) {
                            $user_model->state_id = Record::STATE_HALFDAY;
                        } else {
                            $user_model->state_id = Record::STATE_LEAVE;
                        }
                    } else {
                        if ($result->is_halfday == 1) {
                            $user_model->state_id = Record::STATE_UNAPPROVED_HD;
                        } elseif ($result->is_shortleave == 1) {
                            $user_model->state_id = Record::STATE_REVIEW;
                        } else {
                            if ($dayname == "Saturday") {
                                $user_model->state_id = Record::STATE_OFFICIAL_OFF;
                            } else {
                                $user_model->state_id = Record::STATE_ABSENT;
                            }
                        }
                    }
                }

                $user_model->save();
            } else {
                if ($attendance->state_id == self::STATE_ABSENT && $attendance->is_verified == Record::IS_NOT_VERIFED) {
                    if ($attendance->getRecordInTimeOptions() > 0) {
                        $attendance->state_id = self::STATE_PRESENT;
                        $attendance->in_time = $attendance->getRecordInTimeOptions();
                        $attendance->save(false);
                    }
                }
            }
        } else {
            $query->andWhere([
                'day' => $date
            ]);

            $dataProvider = new ActiveDataProvider([
                'query' => $query,
                'sort' => [
                    'defaultOrder' => [
                        'id' => SORT_DESC
                    ]
                ]
            ]);
            return $dataProvider;
        }
    }

    public function isDelayed()
    {
        $time = $this->getTotalTime();
        $worktime = 33480;
        if ($time < $worktime && $this->state_id == self::STATE_PRESENT) {
            return true;
        }
    }

    /**
     *
     * @return string
     */
    public function getStatus()
    {
        $status = UserStatus::find()->where([
            'date' => $this->day,
            'created_by_id' => $this->user_id
        ])->one();

        if ($status != null) {
            return "Sent";
        } else {
            return "Not Sent";
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }
        if (User::hasDepartment('HR')) {
            return true;
        }
        return false;
    }

    public function isEditAllowed()
    {
        if (($this->is_verified) && ! User::isAdmin()) {
            return false;
        }
        return $this->isAllowed();
    }

    public static function sync($date)
    {
        $active_users = User::find()->alias('u')->joinWith('profile as p');
        $active_users->andWhere([
            '!=',
            'u.role_id',
            User::ROLE_ADMIN
        ]);

        // to ignore user user joined later than this date and exit before this date
        $active_users->andWhere([
            '<=',
            'p.joining_date',
            $date
        ]);
        $active_users->andWhere([
            'or',
            [
                '>=',
                'p.exit_date',
                $date
            ],
            [

                'p.exit_date' => null
            ]
        ]);
        {
            // update previous day attendance
            $previousDate = date('Y-m-d', strtotime('-1 day', strtotime($date)));
            $holiday = Holiday::find()->where([
                'day' => $previousDate
            ])->one();
            foreach ($active_users->each() as $active_user) {

                $previousDayAttendence = Record::findOne([
                    'day' => $previousDate,
                    'user_id' => $active_user->id
                ]);

                if ($previousDayAttendence == null || $previousDayAttendence->type_id == self::TYPE_MANUAL || $previousDayAttendence->is_verified) {
                    self::log("MANUAL or Verified so skipping  user :$active_user  Attandance date: " . $previousDate);
                    continue;
                }

                $previousDateDay = date('l', strtotime($previousDate));
                if ($previousDateDay != "Sunday") {
                    self::log("Updating user :$active_user Attandance date: " . $previousDate);
                    // / if is not saturday and total time is greater than zero .
                    if ($previousDateDay != 'Saturday') {
                        $previousDayAttendence->state_id = $previousDayAttendence->getAttendanceState();
                    } else {
                        // / if is saturday get attendance according to saturday roaster created for the employee
                        $previousDayAttendence->state_id = $previousDayAttendence->getSaturdayAttendanceState();
                        $roaster = $active_user->profile->getCurrentRoaster();
                        if (! empty($roaster)) {
                            if ($roaster->no_saturday_working > 0) {
                                if ($previousDayAttendence->getMonthPresentSaturday() > $roaster->no_saturday_working && $roaster->is_payable == ROASTER::PAYABLE) {
                                    $previousDayAttendence->state_id = $previousDayAttendence->getSaturdayAttendanceState();
                                }
                            }
                            $previousDayAttendence->state_id = $previousDayAttendence->getAttendanceState();
                        }
                    }
                    // // Attendance check if marked holiday in calendar
                    if ($holiday) {
                        if ($holiday->is_working == Holiday::IS_NOT_WORKING) {
                            $previousDayAttendence->state_id = Record::STATE_OFFICIAL_OFF;
                            // // Attendance if is holiday and record is there
                            if ($previousDayAttendence->total_time > 0) {
                                $previousDayAttendence->state_id = $previousDayAttendence->getSaturdayAttendanceState();
                            }
                        }
                        // // Attendance if is holiday is marked working
                        if ($holiday->is_working == Holiday::IS_WORKING) {
                            // echo $previousDayAttendence->user_id;
                            $previousDayAttendence->state_id = $previousDayAttendence->getAttendanceState();
                        }
                    }
                    $previousDayAttendence->save();
                } else {
                    if ($previousDayAttendence != null && $previousDayAttendence->getWeekLeaves() > 2) {
                        self::log("changing   :$active_user  Attandance STATE_ABSENT  Sunday date: " . $previousDate);
                        $previousDayAttendence->state_id = Record::STATE_ABSENT;
                        $previousDayAttendence->save();
                    }
                }
            }
        }

        $dayname = date('l', strtotime($date));
        $is_holiday = Holiday::find()->where([
            'day' => $date
        ])->one();
        foreach ($active_users->each() as $active_user) {
            self::log("Checking user :$active_user  Attandance date: " . $date);
            $attendence = Record::findOne([
                'day' => $date,
                'user_id' => $active_user->id
            ]);

            if (empty($attendence)) {
                self::log("Creating user :$active_user  Attandance date: " . $date);
                $attendence = new Record();
                $attendence->loadDefaultValues();
                $attendence->user_id = $active_user->id;
                $attendence->type_id = Record::TYPE_AUTO;

                $attendence->day = $date;
                $in = $attendence->getInTimeOptions();
                self::log("Check-in Time :$active_user  Time : " . Yii::$app->formatter->asTime($in));

                $attendence->state_id = Record::STATE_ABSENT;

                if ($dayname == 'Sunday' || $dayname == 'Saturday') {
                    $attendence->state_id = Record::STATE_WEEKLY_OFF;
                }
                if ($is_holiday) {
                    // check if is holiday and is not working than
                    if ($is_holiday->is_working == Holiday::IS_NOT_WORKING) {
                        $attendence->state_id = Record::STATE_OFFICIAL_OFF;
                    } // check if is holiday and is working than and in time not found than absent
                    if ($is_holiday->is_working == Holiday::IS_WORKING) {
                        if (empty($in)) {
                            $attendence->state_id = Record::STATE_ABSENT;
                        }
                    }
                }
                if ($in) {
                    $attendence->state_id = ($dayname != "Saturday") ? Record::STATE_PRESENT : Record::STATE_EXTRA_PAYABLE;
                    if ($is_holiday) {
                        // check if is holiday and is working than and in time not found than absent
                        if ($is_holiday->is_working == Holiday::IS_WORKING) {
                            $attendence->state_id = Record::STATE_PRESENT;
                        }
                    }
                } else {
                    $onLeave = LeaveRequest::find()->where([
                        'created_by_id' => $active_user->id,
                        'state_id' => LeaveRequest::STATE_APPROVED
                    ])
                        ->andWhere([
                        'like',
                        'start_date',
                        $date
                    ])
                        ->one();
                    if (! empty($onLeave)) {
                        $attendence->state_id = ($onLeave->is_halfday) ? Record::STATE_HALFDAY : Record::STATE_LEAVE;
                    }
                }
                try {
                    $attendence->save();
                } catch (Exception $e) {
                    self::log($e->getMessage());
                    self::log($e->getTraceAsString());
                }
            } else {

                if ($attendence->type_id == self::TYPE_MANUAL || $attendence->is_verified) {
                    self::log("MANUAL or Verified so skipping  user :$active_user  Attandance date: " . $date);

                    continue;
                }

                if ($attendence->total_time > 0) {
                    self::log("Updating user attendance for : " . $active_user . " Attandance date: " . $date);
                    if ($dayname != 'Saturday') {
                        $attendence->state_id = $attendence->getAttendanceState($attendence);
                    } else {
                        $attendence->state_id = $attendence->getSaturdayAttendanceState($attendence);
                    }
                }
                // // Attendance check if marked holiday in calendar
                if ($is_holiday) {
                    if ($is_holiday->is_working == Holiday::IS_NOT_WORKING) {
                        self::log("Check attendance for holiday  on " . $date . " of " . $active_user);
                        $attendence->state_id = Record::STATE_OFFICIAL_OFF;
                        if ($attendence->total_time > 0) {
                            $attendence->state_id = $attendence->getSaturdayAttendanceState();
                        }
                    }
                    if ($is_holiday->is_working == Holiday::IS_WORKING) {
                        self::log("Check attendance for holiday marked Working of " . $active_user);
                        $attendence->state_id = $attendence->getAttendanceState();
                    }
                }
                if ($dayname == 'Sunday' || $dayname == 'Saturday') {
                    $attendence->state_id = Record::STATE_WEEKLY_OFF;
                }
                $attendence->type_id = self::TYPE_AUTO;
                $attendence->getTotalTime();
                $attendence->save();
            }
        }
    }

    public static function getRecordCount($userId, $state, $date)
    {
        $records = Record::find()->where([
            'user_id' => $userId,
            'state_id' => $state
        ])->andWhere([
            '>',
            'day',
            $date
        ]);
        return $records->count();
    }

    public static function statusAttendance($status)
    {
        if ($status->state_id != UserStatus::STATE_APPROVED) {
            return null;
        }
        $record = Record::find()->where([
            'user_id' => $status->created_by_id,
            'day' => $status->date
        ])->one();

        if (! empty($record)) {
            $record->total_time = $status->work_time;

            $record->state_id = $record->getAttendanceState();
            $record->save();
            return $record;
        }

        $model = new Record();
        $model->day = $status->date;
        $model->user_id = $status->created_by_id;
        $model->total_time = $status->final_time; // $status->work_time;
        $model->is_verified = self::IS_NOT_VERIFED;
        $model->type_id = self::TYPE_MANUAL;

        $model->state_id = $model->getAttendanceState();
        if ($model->save()) {
            self::log(' AttendanceState : ' . $model);
        }
        return $model;
    }

    public static function updateAttendance($event)
    {
        $record = Record::find()->where([
            'user_id' => $event->user_id,
            'day' => $event->date
        ])->one();

        if (empty($event->user->profile->currentRoaster)) {
            Roaster::add($event->user);
        }
        if (! empty($record)) {
            $record->state_id = self::STATE_PRESENT;
            $record->in_time = strtotime($event->created_on);
            $record->save();
            return $record;
        }
        if (! $event->user->profile->currentRoaster) {
            Roaster::add($event->user);
        }
        $model = new Record();
        $model->day = $event->date;
        $model->user_id = $event->user_id;
        $model->state_id = self::STATE_PRESENT;
        $model->in_time = strtotime($event->created_on);
        $model->is_verified = self::IS_VERIFIED;
        $model->type_id = self::TYPE_AUTO;
        $model->save();
        return $model;
    }

    public function syncUserAttendance()
    {
        $previousDateDay = date('l', strtotime(strtotime($this->day)));
        $holiday = Holiday::find()->where([
            'day' => $this->day
        ])->one();
        if ($previousDateDay != "Sunday") {
            if ($this != null && ! ($this->is_verified) && $this->type_id == self::TYPE_AUTO) {
                $this->getInTimeOptions();
                $this->getOutTimeOptions();
                $this->getTotalTime();
                // / if is not saturday and total time is greater than zero .
                if ($previousDateDay != 'Saturday') {
                    $this->state_id = $this->getAttendanceState();
                } else {
                    // / if is saturday get attendance according to saturday roaster created for the employee
                    $this->state_id = $this->getSaturdayAttendanceState();
                    $roaster = $this->user->profile->getCurrentRoaster();
                    if (! empty($roaster)) {
                        if ($roaster->no_saturday_working >= 0) {
                            if (($this->getMonthPresentSaturday() > $roaster->no_saturday_working) && $roaster->is_payable == Roaster::PAYABLE) {
                                $this->state_id = $this->getSaturdayAttendanceState();
                            }
                            $this->state_id = $this->getAttendanceState();
                        }
                    }
                }
                // // Attendance check if marked holiday in calendar
                if ($holiday) {
                    if ($holiday->is_working == Holiday::IS_NOT_WORKING) {
                        $this->state_id = Record::STATE_OFFICIAL_OFF;
                        // // Attendance if is holiday and record is there
                        if ($this->total_time > 0) {
                            $this->state_id = $this->getSaturdayAttendanceState();
                        }
                    }
                    // // Attendance if is holiday is marked working
                    if ($holiday->is_working == Holiday::IS_WORKING) {
                        $this->state_id = $this->getAttendanceState();
                    }
                }
                $this->save();
            }
        } else {
            if ($this != null && $this->getWeekLeaves() > 2) {
                $this->state_id = Record::STATE_ABSENT;
                $this->save();
            }
        }

        return $this;
    }

    public function getAttendanceState()
    {
        $state_id = self::STATE_ABSENT;
        
        
        // / if current day is joining day than present
        if (strtotime($this->day) == strtotime($this->user->profile->joining_date)) {
            $state_id = self::STATE_PRESENT;
            return $state_id;
        }
        
        $holiday = Holiday::find()->where([
            'day' => $this->day
        ])->one();

        if ($holiday) {
            if ($holiday->is_working == Holiday::IS_NOT_WORKING) {

                $state_id = Record::STATE_OFFICIAL_OFF;
                // // Attendance if is holiday and record is there
            }
        }

        $dayname = date('l', strtotime($this->day));

        if ($dayname == 'Sunday' || $dayname == 'Saturday') {
            $state_id = Record::STATE_WEEKLY_OFF;
        }

        $leave = LeaveRequest::find()->where([
            'created_by_id' => $this->user_id,
            'state_id' => LeaveRequest::STATE_APPROVED
        ])
            ->andWhere(new \yii\db\Expression('FIND_IN_SET(:date,start_date)'))
            ->addParams([
            ':date' => $this->day
        ])
            ->one();

        // // mark short leave in moring hour are less than 7:30 hours
        if ((int) $this->total_time >= 18900 && (int) $this->total_time < 27000) {
            if ($leave) {
                $state_id = self::STATE_HALFDAY;
            } else {
                $state_id = self::STATE_UNAPPROVED_HD;
            }
            return $state_id;
        }
        if ($leave) {
            $state_id = $leave->is_halfday ? self::STATE_HALFDAY : self::STATE_LEAVE;
            return $state_id;
        }
        // /// if working hours are greater than 7:30 than and less than 9:30 than short leave
        if ((int) $this->total_time >= 27000 && (int) $this->total_time < 34200 && (int) $this->getAverageTime(true) < 34200) {
            $state_id = self::STATE_SHORTLEAVE;
        }
        // / if total time is equal or greater than 9:30 hours
        if ((int) $this->total_time >= 34200) {
            $state_id = self::STATE_PRESENT;
        }

        // / mark absent in moring hour are less than 5:15 hours
        if ((int) $this->total_time < 18900) {
            $state_id = self::STATE_ABSENT;
        }

        return $state_id;
    }

    public function getSaturdayAttendanceState()
    {
        // check weekly attendance of user if having 2 absent or leave and also absent on saturday then marked absent
        if ($this->getWeekLeaves() >= 2 && in_array($this->state_id, [
            self::STATE_ABSENT,
            self::STATE_WEEKLY_OFF,
            self::STATE_OFFICIAL_OFF
        ])) {
            return self::STATE_ABSENT;
        }
        // / mark short official off if hour are less than 5:15 hours
        if ((int) $this->total_time < 18900) {
            return self::STATE_OFFICIAL_OFF;
        }
        // // mark half day Ep in hour are less than 7:30 hours
        if ((int) $this->total_time >= 18900 && (int) $this->total_time < 27000) {
            return self::STATE_EPH;
        }
        // /// if working hours are greater than 7:30 than and less than 9:30 than EP short leave
        if ((int) $this->total_time >= 27000 && (int) $this->total_time < 34200 && (int) $this->getAverageTime(true) < 34200) {
            return self::STATE_EPSL;
        }

        // / if working hour are greater than 9:30
        if ((int) $this->total_time > 34200) {
            return self::STATE_EXTRA_PAYABLE;
        }
        // // checking current day is joining day or not
        if (strtotime($this->day) == strtotime($this->user->profile->joining_date)) {
            return self::STATE_EXTRA_PAYABLE;
        }
        return self::STATE_EXTRA_PAYABLE;
        // /// if working hours are 9:30 than Present
    }

    public function getAverageTime($time = false)
    {
        $query = Record::find()->where([
            'user_id' => $this->user_id
        ])
            ->andWhere([
            'in',
            'state_id',
            [
                Record::STATE_PRESENT
                // Record::STATE_SHORTLEAVE
            ]
        ])
            ->andWhere([
            '>',
            'day',
            date('Y-m-d', strtotime('-1 month'))
        ])
            ->andWhere([
            '!=',
            'DAYNAME(day)',
            'Saturday'
        ])
            ->andWhere([
            '!=',
            'day',
            date('Y-m-d')
        ]);

        $total = 0;
        foreach ($query->each() as $record) {
            $total += (int) $record->total_time;
        }

        if ($query->count() > 0) {
            if ($time) {
                return $total / $query->count();
            }
            return \Yii::$app->formatter->asDuration($total / $query->count());
        }
    }

    public function getUserLeaves()
    {
        $query = Record::find()->where([
            'user_id' => $this->user_id
        ])
            ->andWhere([
            'in',
            'state_id',
            [
                Record::STATE_ABSENT,
                Record::STATE_LEAVE
            ]
        ])
            ->andWhere([
            '>',
            'day',
            date('Y-m-d', strtotime('-1 month'))
        ]);
        return $query->count();
    }

    public function getProjectStatus()
    {
        return ProjectStatus::find()->where([
            'created_by_id' => $this->user_id
        ])->andWhere([
            'date' => $this->day
        ]);
    }

    public function getUserStatus()
    {
        return UserStatus::find()->where([
            'created_by_id' => $this->user_id
        ])->andWhere([
            'date' => $this->day
        ]);
    }

    public function getUserStatusTime()
    {
        $query = UserStatus::find()->where([
            'created_by_id' => $this->user_id
        ])->andWhere([
            '>',
            'date',
            date('Y-m-d', strtotime('-1 month'))
        ]);
        return gmdate('H:i', $query->average('work_time'));
    }

    public function getWeekLeaves()
    {
        $query = self::find()->where([
            'user_id' => $this->user_id
        ])
            ->andWhere([
            'in',
            'state_id',
            [
                self::STATE_ABSENT,
                self::STATE_LEAVE
            ]
        ])
            ->andWhere([
            '>=',
            'day',
            date('Y-m-d', strtotime('-5 days' . $this->day))
        ]);

        return $query->count();
    }

    public function getRecordInTimeOptions()
    {
        $inTime = 0;
        $event = $this->getEvents(Event::TYPE_IN)
            ->orderBy('created_on ASC')
            ->one();
        if ($event != null) {

            $inTime = strtotime($event->date . " " . $event->time);
        }

        return $inTime;
    }

    public function getMonthPresentSaturday()
    {
        $query = Record::find()->where([
            'user_id' => $this->user_id
        ])
            ->andWhere([
            'DAYNAME(day)' => 'Saturday'
        ])
            ->andWhere([
            'like',
            'day',
            date('Y-m-', strtotime($this->day))
        ])
            ->andWhere([
            'in',
            'state_id',
            [
                self::STATE_PRESENT,
                self::STATE_ABSENT
            ]
        ]);
        return $query->count();
    }

    public function updateHistory($comment)
    {
        $this->type_id = self::TYPE_MANUAL;
        $this->updateAttributes([
            'type_id'
        ]);

        return parent::updateHistory($comment);
    }

    public function deleteIfDuplicate()
    {
        self::log('deleteIfDuplicate for : ' . $this->id);
        $query = self::find()->where([
            'user_id' => $this->user_id,
            'day' => $this->day
        ]);

        $query->andWhere([
            'not in',
            'id',
            [
                $this->id
            ]
        ]);

        foreach ($query->each() as $model) {
            self::log('Duplicate Found ' . $model->id);
            $model->delete();
        }
    }
}
