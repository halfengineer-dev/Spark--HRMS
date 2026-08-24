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

use app\components\helpers\TEmailTemplateHelper;
use app\models\Department;
use app\models\EmailQueue;
use app\models\User;
use app\models\UserStatus;
use app\modules\company\models\Company;
use app\modules\employee\models\Roaster;
use app\modules\pms\models\ProjectStatus;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\web\Application;
use app\modules\payroll\models\Attendance;

/**
 * This is the model class for table "tbl_attendance_record".
 *
 * @property integer $id
 * @property string $day
 * @property integer $user_id
 * @property integer $work_type_id
 * @property integer $type_id
 * @property integer $state_id
 * @property string $in_time
 * @property string $out_time
 * @property integer $total_time
 * @property integer $actual_time
 * @property integer $roaster_id
 * @property integer $is_verified
 * @property integer $shift_type_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property User $user
 */
class Record extends \app\components\TActiveRecord
{

    public $events;

    public $company_id;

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

    const IS_NOT_VERIFED = 0;

    const IS_VERIFIED = 1;

    const TYPE_WFO = 0;

    const TYPE_WFH = 1;

    const TYPE_WFS = 2;

    const IS_SICK = 1;

    const IS_NOT_SICK = 0;

    public function __toString()
    {
        $title = (string) $this->user . " " . $this->day;
        if ($this->day) {
            $title .= " [ " . date('l', strtotime($this->day)) . " ] :" . $this->getShiftType();
        }
        $title .= " [ " . $this->getState() . " ]";
        return $title;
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

    public static function getSickOptions()
    {
        return [
            self::IS_SICK => "Sick",
            self::IS_NOT_SICK => "Not Sick"
        ];
    }

    public function getIsSick()
    {
        $list = self::getSickOptions();
        return isset($list[$this->is_sick]) ? $list[$this->is_sick] : 'Not Defined';
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getWorkTypeOptions()
    {
        return [
            self::TYPE_WFO => "WorkFromOffice",
            self::TYPE_WFH => "WorkFromHome",
            self::TYPE_WFS => "WorkFromClientSite"
        ];
    }

    public function getWorkType()
    {
        $list = self::getWorkTypeOptions();
        return isset($list[$this->work_type_id]) ? $list[$this->work_type_id] : 'Not Defined';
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
            self::STATE_EPSL => "Extra Payable Short Leave"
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

    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_ABSENT => "danger",
            self::STATE_PRESENT => "success",
            self::STATE_OFFICIAL_OFF => "danger",
            self::STATE_LEAVE => "warning",
            self::STATE_HALFDAY => "warning",
            self::STATE_SHORTLEAVE => "success",
            self::STATE_REVIEW => "danger",
            self::STATE_WEEKLY_OFF => "danger",
            self::STATE_EXTRA_PAYABLE => "success",
            self::STATE_EPH => "success",
            self::STATE_UNAPPROVED_HD => "warning",
            self::STATE_EPSL => "success"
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
            self::STATE_EPSL => "Extra Payable Short Leave"
        ];
    }

    const SHIFT_TYPE_DAY = 0;

    const SHIFT_TYPE_EVENING = 1;

    const SHIFT_TYPE_NIGHT = 2;

    public static function getShiftTypeOptions()
    {
        return [
            self::SHIFT_TYPE_DAY => "DayShift",
            self::SHIFT_TYPE_EVENING => "Evening",
            self::SHIFT_TYPE_NIGHT => "Night"
        ];
    }

    public function getShiftType()
    {
        $list = self::getShiftTypeOptions();
        return isset($list[$this->shift_type_id]) ? $list[$this->shift_type_id] : 'Not Defined';
    }

    public function getCompanyDropdown()
    {
        return ArrayHelper::map(Company::findActive()->all(), 'id', 'title');
    }

    public function getUserWorkingHours()
    {
        $roaster = $this->userRoaster;
        if ($roaster) {
            return $roaster->linkify();
        }
        return false;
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
            if (empty($this->actual_time)) {
                $this->actual_time = 0;
            }
        }

        if (empty($this->roaster_id)) {

            if ($this->user->profile->getCurrentRoaster()) {
                $this->roaster_id = $this->user->profile->getCurrentRoaster()->id;
            }
        }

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
                    'work_type_id',
                    'state_id',
                    'total_time',
                    'actual_time',
                    'is_verified',
                    'shift_type_id',
                    'created_by_id',
                    'in_count',
                    'out_count',
                    'roaster_id'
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
                'targetClass' => User::class,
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
                'targetClass' => User::class,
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
            'work_type_id' => Yii::t('app', 'Work Type'),
            'state_id' => Yii::t('app', 'State'),
            'in_time' => Yii::t('app', 'In Time'),
            'in_count' => Yii::t('app', 'In Count'),
            'out_time' => Yii::t('app', 'Out Time'),
            'out_count' => Yii::t('app', 'Out Count'),
            'total_time' => Yii::t('app', 'Total Time'),
            'actual_time' => Yii::t('app', 'Actual Time'),
            'roaster_id' => Yii::t('app', 'Roaster'),
            'is_verified' => Yii::t('app', 'Is Verified'),
            'shift_type_id' => Yii::t('app', 'Shift Type'),
            'is_sick' => Yii::t('app', 'Is Sick'),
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
        ])->cache();
    }

    public function getUserRoaster()
    {
        return $this->hasOne(Roaster::class, [
            'id' => 'roaster_id'
        ])->cache();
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

    public function getEmailsIn()
    {
        return EmailQueue::find()->where([
            'like',
            'from',
            $this->user->profile->private_email
        ])->andWhere([
            '=',
            'DATE(created_on)',
            $this->day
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
        if (\Yii::$app instanceof Application) {
            if ($insert) {
                $this->type_id = self::TYPE_AUTO;
            }
            if ($this->type_id != self::TYPE_AUTO) {
                return false;
            }
            return true;
        }
        $this->in_count = $this->getRecordEvents(Event::TYPE_IN)->count() ?? 0;
        $this->out_count = $this->getRecordEvents(Event::TYPE_OUT)->count() ?? 0;
        if (!$this->isEditAllowed() && ! User::isAdmin()) {
            //Only admins allowed to edit records
            return false;
        }
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;

       /* if (!$insert && $old_state != $this->state_id) {

            if (! User::hasAccess(5000, 'HR')) {
                return false;
            }
        }*/
        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['day'] = $this->day;
        $json['user_id'] = $this->user_id;
        $json['work_type_id'] = $this->work_type_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['in_time'] = $this->in_time;
        $json['in_count'] = $this->in_count;
        $json['out_time'] = $this->out_time;
        $json['out_count'] = $this->out_count;
        $json['total_time'] = $this->total_time;
        $json['actual_time'] = $this->actual_time;
        $json['roaster_id'] = $this->roaster_id;
        $json['is_verified'] = $this->is_verified;
        $json['shift_type_id'] = $this->shift_type_id;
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

            $model->day = date("Y-m-d 08:30:00");
            $model->user_id = 1;
            $model->work_type_id = 0;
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
        // $start_date = date("Y-m-d 06:00:00", strtotime($this->day));
        // $end_date = date("Y-m-d 06:00:00", strtotime(' +1 day', strtotime($this->day)));
        if ($this->shift_type_id == self::SHIFT_TYPE_NIGHT) {
            // Night Shift: IN ~7-8 PM, OUT ~6-8:30 AM next day
            $start_date = date('Y-m-d 08:30:00', strtotime($this->day));
            $end_date = date('Y-m-d 08:30:00', strtotime('+1 day', strtotime($this->day)));
        } else {
            // Day/Evening Shift: IN ~7-9 AM, OUT ~5-7 PM same day
            $start_date = date("Y-m-d 06:00:00", strtotime($this->day));
            $end_date = date("Y-m-d 06:00:00", strtotime(' +1 day', strtotime($this->day)));
        }
        $query = Event::find()->active()
            ->andWhere([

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

    public function updateShiftType()
    {
        $roaster = $this->getRoaster();

        $in_time = strtotime($roaster->start_time);

        Yii::debug('Roaster timings: in_time: ' . $in_time);

        $hin = date('G', $in_time);

        if ($hin >= 18 && $hin < 21 || $roaster->working_in_night_shift) {
            $this->shift_type_id = self::SHIFT_TYPE_NIGHT;
        } else if ($hin >= 12 && $hin < 16) {
            $this->shift_type_id = self::SHIFT_TYPE_EVENING;
        }

        return $this->shift_type_id;
    }

    public function getInTimeOptions()
    {
        $event = $this->getEvents(Event::TYPE_IN)
            ->orderBy('created_on ASC')
            ->one();
        if ($event != null) {
            $this->in_time = strtotime($event->created_on);
        }

        return $this->in_time;
    }

    public function getOutTimeOptions($date = null)
    {
        $event = $this->getEvents(Event::TYPE_OUT)
            ->orderBy('created_on DESC')
            ->one();
        if ($event != null) {
            $this->out_time = strtotime($event->created_on);
        }
        return $this->out_time;
    }

    public function getTotalWorkHours()
    {
        $total_time = $this->getTotalTime();
        return Yii::$app->formatter->asHours($total_time);
    }

    public function getTotalTime()
    {
        if ($this->type_id == Record::TYPE_AUTO) {
            $in_time = $this->in_time;
            $out_time = $this->out_time;

            if ($out_time > $in_time) {
                $this->total_time = (int) $out_time - (int) $in_time;
            }
            $status = $this->userStatus;
            if ($this->total_time == 0 && $status && $status->state_id == UserStatus::STATE_APPROVED) {

                $this->total_time = $status->work_time;
            }
        }

        return $this->total_time;
    }

    public function getActualWorkingHours()
    {
        return isset($this->actual_time) ? Yii::$app->formatter->asHours($this->actual_time) : '';
    }

    /**
     * returns the actual working hours of user
     *
     * @return string
     */
    public function getActualTime()
    {
        $time = 0;
        // All events of user for that day
        $allEvent = $this->getEvents();

        $in_events = [];
        $out_events = [];

        $last_time_out = $this->getEvents(Event::TYPE_OUT)
            ->orderBy('created_on DESC')
            ->select('id')
            ->scalar();

        $last_id = Event::TYPE_IN;
        foreach ($allEvent->each() as $event) {

            // if two continuous IN/OUT events occur
            if ($last_id != $event->type_id) {

                // skips the first occurence and consider the second one
                if ($event->type_id == Event::TYPE_IN) {
                    array_pop($in_events);
                    $in_events[] = [
                        'id' => $event->id,
                        'time' => $event->time,
                        'date' => $event->date
                    ];
                } else {
                    array_pop($out_events);
                    $out_events[] = [
                        'id' => $event->id,
                        'time' => $event->time,
                        'date' => $event->date
                    ];
                }
                continue;
            }
            // creates in and out events array based on event type
            if ($event->type_id == Event::TYPE_IN) {
                $in_events[] = [
                    'id' => $event->id,
                    'time' => $event->time,
                    'date' => $event->date
                ];
                $last_id = Event::TYPE_OUT;
            } else {
                $out_events[] = [
                    'id' => $event->id,
                    'time' => $event->time,
                    'date' => $event->date
                ];
                $last_id = Event::TYPE_IN;

                // if the out event is the last out event of the day than stops
                if ($last_time_out == $event->id) {
                    break;
                }
            }
        }
        if (count($in_events) == count($out_events)) {
            for ($i = 0; $i < count($in_events); $i ++) {
                $time += strtotime($out_events[$i]['date'] . " " . $out_events[$i]['time']) - strtotime($in_events[$i]['date'] . " " . $in_events[$i]['time']);
            }
        }
        $this->actual_time = $time;
        return $this->actual_time;
    }

    public static function getPresentInOffice($state_id = Record::STATE_PRESENT)
    {
        $query = Record::getPresent($state_id);
        $query->andWhere([
            'work_type_id' => self::TYPE_WFO
        ]);

        return $query;
    }

    public static function getPresent($state_id = Record::STATE_PRESENT)
    {
        $query = Record::find()->andWhere([
            'day' => date('Y-m-d')
        ]);

        $query->andFilterWhere([
            'state_id' => $state_id
        ]);

        return $query;
    }

    public static function markFromFeeds($date, $user)
    {
        $attendance = Record::find()->cache()
            ->andWhere([
            'user_id' => $user->id,
            'day' => $date
        ])
            ->one();

        if ($attendance == null) {
            $attendance = new Record();
            $attendance->user_id = $user->id;

            $attendance->is_verified = 0;
            $attendance->day = $date;
            $attendance->total_time = 0;

            $attendance->state_id = self::STATE_PRESENT;
            $attendance->work_type_id = self::TYPE_WFO;
            $attendance->save();
        }
        if ($attendance->state_id == Record::STATE_ABSENT) {
            $attendance->state_id = Record::STATE_PRESENT; // temporary show
            $attendance->work_type_id = self::TYPE_WFO;
            $attendance->save();
        }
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
                $attendance = new Record();
                $attendance->user_id = $user->id;

                $attendance->is_verified = 0;
                $attendance->day = $date;
                $attendance->total_time = 0;

                $attendance->state_id = $attendance->updateAttendanceState();

                $attendance->save();
            } else {

                $attendance->syncUserAttendance();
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
        if ($time < 33480 && $this->state_id == self::STATE_PRESENT) {
            return true;
        }
    }

    /**
     *
     * @return string
     */
    public function getStatus()
    {
        $status = $this->userStatus;

        if ($status != null) {
            return $status->getStateBadge();
        } else {
            return "Not Sent";
        }
    }

    public function isAllowed()
    {
        if (User::isUser()) {
            return true;
        }
        if (User::hasDepartment('HR')) {
            return true;
        }
        return false;
    }

    public function isEditAllowed()
    {
        if (User::isAdmin()) {
            return true;
        }

        if ($this->is_verified) {
            self::log('verified edit not allowed');
            return false;
        }
        if ($this->user_id == Yii::$app->user->id) {
            self::log('Self edit not allowed');
            return false;
        }
        if ($this->user->type_id == Yii::$app->user->identity->type_id) {
            self::log('Self department edit not allowed');
            return false;
        }
        if ( User::hasAccess(5000,'HR')) {
			self::log('HR edit allowed');
			return true;
		}
        return false;
    }

    public function getRoaster()
    {
        $roaster = $this->userRoaster;
        if ($roaster == null) {
            $roaster = $this->user->profile->getCurrentRoaster();
            if (empty($roaster) && $this->user->isActive()) {

                $roaster = Roaster::add($this->user);
            }
        }
        $rating = $this->user->getLatestRating();

        if ($rating >= 0 && $rating <= 3) {
            $roaster->no_saturday_working = 4;
            $roaster->is_payable = false;
            self::log(':roster changed due to ratings:' . $roaster->is_payable);
        }
        return $roaster;
    }

    public function getPrevious($days = 1)
    {
        $previousDate = date('Y-m-d', strtotime('-' . $days . ' days', strtotime($this->day)));
        return Record::findOne([
            'day' => $previousDate,
            'user_id' => $this->user_id
        ]);
    }

    public function getNext($days = 1)
    {
        $nextDate = date('Y-m-d', strtotime('+' . $days . ' days', strtotime($this->day)));
        return Record::findOne([
            'day' => $nextDate,
            'user_id' => $this->user_id
        ]);
    }

    public function isHoliday()
    {
        $is_holiday = Holiday::find()->cache()
            ->active()
            ->andWhere([
            'day' => $this->day
        ])
            ->one();
        return $is_holiday ? $is_holiday->is_working == Holiday::IS_NOT_WORKING : false;
    }

    public function dayName()
    {
        return \Yii::$app->cache->getOrSet('dayname' . $this->day, function () {
            return date('l', strtotime($this->day));
        });
    }

    public function isWeekendSaturday()
    {
        $dayname = $this->dayName();
        return ($dayname == 'Saturday');
    }

    public function isDayEnded()
    {
        $dayend = strtotime($this->day . ' 18:30:00');
        $dayend = $dayend < time();
        self::log('  == dayend ==' . $dayend);
        return $dayend;
    }

    public function isWeekendSunday()
    {
        $dayname = $this->dayName();
        return ($dayname == 'Sunday');
    }

    public function isToday()
    {
        if ($this->day == date('Y-m-d')) {
            return true;
        }
        return false;
    }

    public function isWeekend()
    {
        $dayname = $this->dayName();
        return ($dayname == 'Sunday') or ($dayname == 'Saturday');
    }

    public static function sync($date, $force = false)
    {
        self::log(__FUNCTION__ . ' Syncing Attendance :' . $date . ' and  force:' . $force);

        $active_users = User::find()->alias('u')->joinWith('profile as p');
        $active_users->andWhere([
            '!=',
            'u.role_id',
            User::ROLE_ADMIN
        ]);
        $active_users->andWhere([
            'not in',
            'u.state_id',
            [
                User::STATE_DELETED
            ]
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
        foreach ($active_users->each() as $active_user) {
            self::syncUser($active_user, $date, $force);
        }
    }

    public static function syncUser($active_user, $date, $force = false)
    {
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

            $attendence->state_id = $attendence->updateAttendanceState($force);
            $attendence->updateShiftType();
            $attendence->save();
        } else {

            $attendence->syncUserAttendance($force);
        }
        $attendence->deleteIfDuplicate();
        self::log($attendence . ": Checking Attandance state: " . $attendence->getState());
    }

    public function syncUserAttendance($force = false)
    {
        self::log(__FUNCTION__ . ' ==>  force:' . $force);

        $result = 'Nothing';

        if (! $force && $this->type_id == self::TYPE_MANUAL || $this->is_verified) {
            self::log('MANUAL or Verified so skipping  Attandance date: ' . $this);
            $result = 'Skipping MANUAL or Verified :' . $this->is_verified;
            $this->updateShiftType();
        } else {
            $this->type_id == self::TYPE_AUTO;
            $result = 'Attendance synced sussessfully';
            $this->getInTimeOptions();
            $this->getOutTimeOptions();
            $this->getTotalTime();
            $this->getActualTime();
            $this->updateShiftType();
            $this->state_id = $this->updateAttendanceState();

            // Lets mark weekend absent
            if ($this->state_id == Record::STATE_ABSENT && $this->dayName() == 'Monday') {
                self::log(" :Mark Weekend   : " . $this->getState());
                $sunday = $this->getPrevious(1); // 'Sunday'
                if ($sunday != null) {

                    self::log($sunday . " :Sunday Attandance : " . $sunday->getState());

                    if ($sunday->state_id == Record::STATE_WEEKLY_OFF) {
                        // update
                        $sunday->state_id = Record::STATE_ABSENT;
                        $sunday->save();
                    }
                }
                $saturday = $this->getPrevious(2); // 'Saturday'
                if ($saturday != null) {

                    self::log($saturday . " :Saturday Attandance : " . $saturday->getState());

                    if ($saturday->state_id == Record::STATE_WEEKLY_OFF) {
                        // update
                        $saturday->state_id = Record::STATE_ABSENT;
                        $saturday->save();
                    }
                }
            }
        }
        $this->save();
        return $result;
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

    public static function getSickRecordCount($userId, $date)
    {
        $records = Record::find()->where([
            'user_id' => $userId
        ])->andWhere([
            'is_sick' => self::IS_SICK
        ]);
        if ($date) {
            $records->andWhere([
                '>=',
                'day',
                $date
            ]);
        }
        return $records->count();
    }

    /**
     * get attendance record count
     *
     * @param integer $userId
     * @param integer $date
     * @return number
     */
    public static function getAbsentRecordCount($userId, $date, $state, $is_sick = false)
    {
        $dur = (\Yii::$app->request->get('duration')) ? \Yii::$app->request->get('duration') : '';
        $records = Record::find()->where([
            'user_id' => $userId
        ]);

        if (is_numeric($state)) {
            $records->andWhere([
                'state_id' => $state
            ]);
        }

        if ($is_sick) {
            $records->andWhere([
                'is_sick' => self::IS_SICK
            ]);
        }

        if ($dur > 1) {
            $records->andWhere([
                '>=',
                'day',
                $date
            ]);
        } else {
            $records->andWhere([
                'day' => date('Y-m-d')
            ]);
        }

        return $records->count();
    }

    /**
     * returns the count of total days present
     *
     * @param integer $userId
     * @param integer $date
     * @param bool $half
     * @return number
     */
    public static function getTotalPresentDays($userId, $date, $half = false)
    {
        $records = Record::find()->where([
            'user_id' => $userId
        ])->andWhere([
            '>',
            'day',
            $date
        ]);
        if ($half) {
            $records = $records->andWhere([
                'in',
                'state_id',
                [
                    self::STATE_EPH,
                    self::STATE_HALFDAY,
                    self::STATE_UNAPPROVED_HD
                ]
            ]);
        } else {
            $records = $records->andWhere([
                'not in',
                'state_id',
                [
                    self::STATE_ABSENT,
                    self::STATE_LEAVE,
                    self::STATE_EPH,
                    self::STATE_HALFDAY,
                    self::STATE_UNAPPROVED_HD
                ]
            ]);
        }
        return $records->count();
    }

    public static function statusAttendance($status)
    {
        $total_time = 0;
        if ($status->state_id != UserStatus::STATE_APPROVED) {
            return;
        }

        $total_time = $status->final_time;

        if ($status->date == date('Y-m-d')) {
            // skip for current day
            return null;
        }

        $record = Record::find()->where([
            'user_id' => $status->created_by_id,
            'day' => $status->date
        ])->one();

        if (! empty($record)) {

            $record->total_time = $total_time;
            $state = $record->updateAttendanceState();
            if ($record->state_id != $state) {
                $record->state_id = $state;
                self::log($record . ' Updated  User  Attendance : ' . $record->getState());
                $record->save();
            }
            return $record;
        }

        $model = new Record();
        $model->day = $status->date;
        $model->user_id = $status->created_by_id;
        $model->total_time = $total_time;
        $model->is_verified = self::IS_NOT_VERIFED;
        $model->type_id = self::TYPE_MANUAL;

        $model->state_id = $model->updateAttendanceState();
        $model->save();
        self::log($model . ' New User  Attendance : ' . $model->getState());
        return $model;
    }

    public static function updateAttendance($event)
    {
        if ($event->type_id == Event::TYPE_IN) {
            self::log('Event Id : ' . $event->id);
            $query = Event::find()->andWhere([
                'user_id' => $event->user_id,
                'date' => date('Y-m-d')
            ]);

            $firstEvent = $query->count() <= 1 ? true : false;

            $query->andWhere([
                'type_id' => Event::TYPE_OUT
            ]);

            $query->andWhere([
                '>=',
                'created_on',
                date("Y-m-d H:i:s", strtotime('-45 minutes'))
            ]);

            \Yii::warning('First Event : ' . $firstEvent);
            \Yii::warning('Query Count : ' . $query->count());
            if (! $firstEvent && $query->count() == 0) {
                self::log('In : ' . $query->count());
                // out for longer time than 45 minutes
                $to = $event->user->email;
                $sub = 'Warning: [Attendance]' . "Longer break - " . $event->user;
                $oldEvents = $event->getPreviousEvents()->all();
                $message = TEmailTemplateHelper::renderFile('@app/modules/attendance/template/break-over.php', [
                    'events' => array_merge($oldEvents, [
                        $event
                    ])
                ]);
                EmailQueue::add([
                    'to' => $to,
                    'subject' => $sub,
                    'html' => $message
                ]);
                EmailQueue::add([
                    'to' => Department::findByTitle('HR')->email,
                    'subject' => $sub,
                    'html' => $message
                ]);
            }
        }

        // stop all user timers if he open or close gate
        $event->user->stopAllTimers();

        $record = Record::find()->where([
            'user_id' => $event->user_id,
            'day' => $event->date
        ])->one();
        if (! empty($record)) {

            if ($record->state_id != self::STATE_PRESENT) {
                $record->state_id = self::STATE_PRESENT;
                $record->work_type_id = self::TYPE_WFO;
                $record->in_time = strtotime($event->created_on);
                $record->save();
            }
            return $record;
        }

        $model = new Record();
        $model->day = $event->date;
        $model->user_id = $event->user_id;
        $model->state_id = self::STATE_PRESENT;
        $model->in_time = strtotime($event->created_on);
        $model->is_verified = self::IS_VERIFIED;
        $model->type_id = self::TYPE_AUTO;
        $model->work_type_id = self::TYPE_WFO;
        $model->save();

        return $model;
    }

    public function updateAttendanceState()
    {
        $settings = new SettingsForm();

        if (! $settings->enable) {
            self::log("Not enabled");
            return 0;
        }

        $state_id = self::STATE_ABSENT;

        if ($this->isToday() && $this->user->getCurrentlyStatus(true)) {
            $state_id = self::STATE_PRESENT;
            self::log(' getCurrentlyStatus == IN :' . $state_id);
            return $state_id;
        }

        $is_holiday = Holiday::find()->cache()
            ->active()
            ->andWhere([
            'day' => $this->day
        ])
            ->one();
        if ($is_holiday && $is_holiday->is_working == Holiday::IS_NOT_WORKING) {
            $state_id = Record::STATE_OFFICIAL_OFF;
            // Attendance if is holiday and record is there
        }
        $roaster = $this->getRoaster();

        $leavesinWeek = $this->getWeekLeaves();
        $offinWeek = $this->getWeekAbsent();

        $offinWeekMore = false;

        if (($offinWeek + $leavesinWeek) >= 2) {
            $offinWeekMore = true;
        }

        if ($is_holiday == null && $this->isWeekendSunday() && ! $offinWeekMore) {
            $state_id = Record::STATE_WEEKLY_OFF;
            self::log('Only if sunday off allowed STATE_WEEKLY_OFF');
        }
        if ($is_holiday == null && $this->isWeekendSaturday()) {
            $state_id = Record::STATE_WEEKLY_OFF;
            if ($roaster->no_saturday_working > 0) {
                $workedSaturdays = $this->getMonthPresentSaturday();
                if ($roaster->no_saturday_working == 2 && $workedSaturdays < $roaster->no_saturday_working) {
                    // alternate saturday case
                    $lastStaturday = $this->getPrevious(7);
                    if ($lastStaturday && ($lastStaturday->state_id == Record::STATE_WEEKLY_OFF || $lastStaturday->state_id == Record::STATE_OFFICIAL_OFF)) {
                        // Only if saturday off allowed
                        $state_id = self::STATE_ABSENT;
                        self::log('Only if saturday off allowed Absent');
                    }
                }
            }
            $p = $this->getPrevious(1);
            if ($p == null || $p->state_id == self::STATE_ABSENT) {
                self::log('Friday Absent');
                $state_id = self::STATE_ABSENT;
            }
            $state_id = $offinWeekMore ? self::STATE_ABSENT : $state_id;
        }

        if (! $roaster->is_attendance_required) {
            if ($state_id == self::STATE_ABSENT) {
                $state_id = self::STATE_PRESENT;
            }
            self::log(' is_attendance_required == case :' . $state_id);
            return $state_id;
        }

        $leave = LeaveRequest::find()->cache()
            ->where([
            'created_by_id' => $this->user_id,
            'state_id' => LeaveRequest::STATE_APPROVED
        ])
            ->andWhere(new \yii\db\Expression('FIND_IN_SET(:date,start_date)'))
            ->addParams([
            ':date' => $this->day
        ])
            ->one();

        $total_time = (int) $this->total_time;

        if ($settings->useUserStatustimeForAttendace && $this->user->hasRank(10)) {
            $lastUserStatus = $this->getUserStatus()->one();

            if ($lastUserStatus != null) {
                // lets use work time for attendance
                self::log(' lastUserStatus -> final_time :' . $lastUserStatus->final_time);
                $total_time = (int) $lastUserStatus->final_time;
            }
        }

        if ($leave && $total_time == 0) {
            $state_id = $leave->is_halfday ? self::STATE_HALFDAY : self::STATE_LEAVE;
        }

        if ($total_time == 0) {
            self::log(' total_time:' . $total_time);
            if (! empty($this->in_time) && ! $this->isDayEnded()) {
                // day is still pending and user marked intime.
                $state_id = self::STATE_PRESENT;
                self::log(' isDayEnded == false :' . $state_id);
            }
            self::log(' state_id :' . $state_id);
            return $state_id;
        }

        $extra_payable = false;

        self::log($state_id . '  :roaster->is_payable=:' . $roaster->is_payable);

        if (in_array($state_id, [
            Record::STATE_WEEKLY_OFF,
            Record::STATE_OFFICIAL_OFF
        ]) && $roaster->is_payable) {
            // when weekend off or official off
            $extra_payable = true;
            self::log($state_id . '  :when weekend off or official off=:' . $extra_payable);
        }

        self::log($state_id . '  :extra_payable=:' . $extra_payable);

        // / if current day is joining day than present
        if (strtotime($this->day) == strtotime($this->user->profile->joining_date)) {
            $state_id = self::STATE_PRESENT;
            self::log(' joining_date == case :' . $state_id);
            return $state_id;
        }

        // It means total_time > 0
        // mark half day if working hours are less than 5:30 hours
        if ($total_time >= 18900 && $total_time < 27000) {
            if ($leave) {
                $state_id = self::STATE_HALFDAY;
            } else {
                $state_id = $extra_payable ? self::STATE_EPH : self::STATE_UNAPPROVED_HD;
            }
        } // /// if working hours are greater than 7:30 than and less than 9:30 than short leave
        elseif ($total_time >= 27000 && $total_time < 34200) {

            $state_id = $extra_payable ? self::STATE_EPSL : self::STATE_SHORTLEAVE;
            if ($this->getAverageTime(true) > 34200) {
                $total_time = 34200;
            }
        } // / if total time is equal or greater than 9:30 hours
        elseif ($total_time >= 34200) {
            $state_id = $extra_payable ? self::STATE_EXTRA_PAYABLE : self::STATE_PRESENT;
        }

        // / mark absent in morning hour are less than 5:15 hours
        if ($total_time < 18900 && $extra_payable == false) {
            $state_id = self::STATE_ABSENT;
            self::log(' mark absent in morning hour are less than 5:15 hours:' . $state_id);
        }

        if ($settings->markAbsentifProjectStatusRejected) {
            // / mark absent if project status rejected
            $rejectedProjectStatus = $this->getProjectStatus()->andWhere([
                'state_id' => ProjectStatus::STATE_REJECTED
            ]);
            if ($rejectedProjectStatus->count() > 0) {
                $state_id = self::STATE_ABSENT;
                self::log(' mark absent if project status rejected :' . $state_id);
            }
        }
        self::log(' final:' . $state_id);
        return $state_id;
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

        $total = $query->sum('total_time');

        if ($query->count() > 0) {
            $out = $total / $query->count();
            if ($time) {
                return $out;
            }
            return \Yii::$app->formatter->asDuration(round($out));
        }
        return 0;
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
            'created_by_id' => $this->user_id,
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
        $work_time = $query->average('work_time') ? $query->average('work_time') : 0;
        $seconds = round($work_time);
        return gmdate('H:i', $seconds);
    }

    public function getWeekLeaves()
    {
        $dateFrom = date('Y-m-d', strtotime('-5 days' . $this->day));
        $dateTo = date('Y-m-d', strtotime('-1 days' . $this->day));
        $query = self::find()->where([
            'user_id' => $this->user_id
        ])
            ->andWhere([
            'in',
            'state_id',
            [
                self::STATE_LEAVE
            ]
        ])
            ->andWhere([
            'between',
            'day',
            $dateFrom,
            $dateTo
        ]);

        $queryHD = self::find()->where([
            'user_id' => $this->user_id
        ])
            ->andWhere([
            'in',
            'state_id',
            [
                self::STATE_HALFDAY
            ]
        ])
            ->andWhere([
            'between',
            'day',
            $dateFrom,
            $this->day
        ]);
        $offdays = $query->count() + $queryHD->count() / 2;
        self::log($dateFrom . 'getWeekLeaves = ' . $offdays);
        return $offdays;
    }

    public function getWeekAbsent()
    {
        $dateFrom = date('Y-m-d', strtotime('-5 days' . $this->day));
        $dateTo = date('Y-m-d', strtotime('-1 days' . $this->day));
        $query = self::find()->where([
            'user_id' => $this->user_id
        ])
            ->andWhere([
            'in',
            'state_id',
            [
                self::STATE_ABSENT
            ]
        ])
            ->andWhere([
            'between',
            'day',
            $dateFrom,
            $dateTo
        ]);

        $queryHD = self::find()->where([
            'user_id' => $this->user_id
        ])
            ->andWhere([
            'in',
            'state_id',
            [
                self::STATE_UNAPPROVED_HD
            ]
        ])
            ->andWhere([
            'between',
            'day',
            $dateFrom,
            $this->day
        ]);
        $offdays = $query->count() + $queryHD->count() / 2;
        self::log($dateFrom . 'getWeekAbsent = ' . $offdays);
        return $offdays;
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
        $roaster = $this->user->profile->getCurrentRoaster();
        $start_date = strtotime($this->day . $roaster->start_time);

        if ($inTime < $start_date) {
            $inTime = $start_date;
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
            'between',
            'day',
            date('Y-m', strtotime($this->day)) . '-01',
            date('Y-m-d', strtotime('-1 day ', strtotime($this->day)))
        ])
            ->andWhere([
            'in',
            'state_id',
            [
                self::STATE_PRESENT,
                self::STATE_ABSENT
            ]
        ]);
        // self::logQuery($query);
        return (int) $query->count();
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

    public static function getAttandanceStateLetter($date, $profile)
    {
        $month_year = date('Y-m', strtotime($date));
        if ($profile != null) {

            if ($profile->joining_date != null) {
                $join_month_year = date('Y-m', strtotime($profile->joining_date));
                if ($join_month_year == $month_year && $date < $profile->joining_date)
                    return "J";
            }

            if ($profile->exit_date != null && $profile->exit_date != "0000-00-00") {
                $exit_month_year = date('Y-m', strtotime($profile->exit_date));
                if ($exit_month_year == $month_year && $date > $profile->exit_date)
                    return "E";
            }
        }

        $attendance = $profile->user->getAttendanceRecord($date);

        if ($attendance != null) {
            $acronym = '';
            $state = $attendance->getState();
            $words = explode(' ', $state);
            foreach ($words as $word) {
                $acronym .= $word[0];
            }
            if ($attendance->state_id == self::STATE_PRESENT && $attendance->isDelayed()) {

                $mark = $attendance->getTotalWorkHours();
                $acronym = $acronym . '[' . $mark . ']';
            }

            return $acronym;
        } else {
            return null;
        }
    }

    public static function lockUnlockMonth($ym, $verified, $user_id = null)
    {
        $records = Record::find()->where([
            'is_verified' => $verified ? Record::IS_NOT_VERIFED : Record::IS_VERIFIED
        ])
            ->andWhere([
            'like',
            'day',
            $ym
        ])
            ->andFilterWhere([
            'user_id' => $user_id
        ]);

        self::log('updating Record for user ' . $records->count());

        foreach ($records->each() as $record) {

            self::log($record . 'updating Record: is_verified = ' . $record->is_verified . " ==> " . $verified);
            $record->is_verified = $verified ? Record::IS_VERIFIED : Record::IS_NOT_VERIFED;
            $record->updateAttributes([
                'is_verified'
            ]);
        }
    }

    /**
     * Returns Previous Attendance Records
     *
     * @return
     */
    public function getPreviousRecords()
    {
        $query = self::find()->where([
            'user_id' => $this->user_id
        ])->andWhere([
            'not in',
            'id',
            [
                $this->id
            ]
        ]);
        return $query;
    }

    public function getRecordEvents($type_id = null)
    {
        if ($this->shift_type_id == self::SHIFT_TYPE_NIGHT) {
            // Night Shift: IN ~7-8 PM, OUT ~6-8:30 AM next day
            $start_date = date('Y-m-d 08:30:00', strtotime($this->day));
            $end_date = date('Y-m-d 08:30:00', strtotime('+1 day', strtotime($this->day)));
        } else {
            // Day/Evening Shift: IN ~7-9 AM, OUT ~5-7 PM same day
            $start_date = date("Y-m-d 06:00:00", strtotime($this->day));
            $end_date = date("Y-m-d 06:00:00", strtotime(' +1 day', strtotime($this->day)));
        }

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

        if (isset($type_id)) {
            $query->andWhere([

                'type_id' => $type_id
            ]);
        }
        return $query;
    }

    /**
     * Returns the time of first IN event
     *
     * @return NULL
     */
    public function getFirstIn()
    {
        $event = $this->getEvents(Event::TYPE_IN)
            ->orderBy('created_on ASC')
            ->one();
        return ($event) ? $event->time : $this->in_time;
    }

    public static function syncFromLast($date, $previousDay = null)
    {
        $attendenceQuery = self::find()->where([
            'day' => $date
        ]);

        foreach ($attendenceQuery->each() as $record) {
            self::log($record . '  Attendance original:' . $record->total_time);
            $last = $record->getPrevious();
            if ($last && $last->state_id != self::STATE_PRESENT) {
                $last = $last->getPrevious();
            }

            if ($last) {
                self::log($record . '  Attendance Last:' . $last->total_time);
                $record->total_time = $last->total_time;
                $record->type_id = Record::TYPE_MANUAL;
                $record->state_id = $record->updateAttendanceState();
                $record->updateAttributes([
                    'total_time',
                    'state_id',
                    'type_id'
                ]);
                self::log($record . '  Attendance final:' . $record->total_time);
            }
        }
    }

    public static function isWorking($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d H:i:s');
        }

        $is_holiday = Holiday::find()->cache()
            ->active()
            ->andWhere([
            'day' => date('Y-m-d', strtotime($date))
        ])
            ->one();

        if ($is_holiday) {
            self::log(__FUNCTION__ . ' holiday record found: ' . $is_holiday);
            return $is_holiday->is_working == Holiday::IS_WORKING;
        }

        $dayname = date('l', strtotime($date));
        $hr = date('G', strtotime($date));
        self::log($date . '  =>DayName : ' . $dayname . '  Time : ' . $hr);
        if ($hr == 0 || ($hr > 8 && $hr < 20)) {
            if (($dayname == 'Sunday') || ($dayname == 'Saturday')) {
                return false;
            }
            return true;
        }
        return false;
    }

    public static function getMonthSummary($id, $state = null)
    {
        $date = (\Yii::$app->request->get('y')) ? \Yii::$app->request->get('y') : date('Y-m');
        if ($id) {
            $exp = explode('-', $date);
            $year = $exp[0];
            $month = $exp[1];
            return Record::find()->where([
                'user_id' => $id
            ])
                ->andWhere([
                'in',
                'state_id',
                $state
            ])
                ->andWhere([
                '=',
                'year(day)',
                $year
            ])
                ->andWhere([
                '=',
                'month(day)',
                $month
            ])
                ->count();
        }
    }

    public static function getMonthSickData($id)
    {
        $date = (\Yii::$app->request->get('y')) ? \Yii::$app->request->get('y') : date('Y-m');
        if ($id) {
            $exp = explode('-', $date);
            $year = $exp[0];
            $month = $exp[1];
            return Record::find()->where([
                'user_id' => $id
            ])
                ->andWhere([
                'is_sick' => self::IS_SICK
            ])
                ->andWhere([
                '=',
                'year(day)',
                $year
            ])
                ->andWhere([
                '=',
                'month(day)',
                $month
            ])
                ->count();
        }
    }

    /**
     * get Total present days of month
     *
     * @param integer $userId
     * @param string $date
     * @param boolean $half
     * @return number
     */
    public static function getTotalPresentMonthDays($userId, $date, $half = false)
    {
        $exp = explode('-', $date); // 2022-02
        $year = $exp[0];
        $month = $exp[1];
        $records = Record::find()->where([
            'user_id' => $userId
        ])
            ->andWhere([
            '=',
            'year(day)',
            $year
        ])
            ->andWhere([
            '=',
            'month(day)',
            $month
        ]);
        if ($half) {
            $records = $records->andWhere([
                'in',
                'state_id',
                [
                    // self::STATE_EPH,
                    self::STATE_HALFDAY,
                    self::STATE_UNAPPROVED_HD
                ]
            ]);
        } else {
            $records = $records->andWhere([
                'not in',
                'state_id',
                [
                    self::STATE_ABSENT,
                    self::STATE_LEAVE,
                    // self::STATE_EPH,
                    self::STATE_HALFDAY,
                    self::STATE_UNAPPROVED_HD
                ]
            ]);
        }
        return $records->count();
    }

    /**
     * Custom function to handle leave balance logic without changing the core function
     */
    public static function getLiveCalculatedBalance($user_id = null)
    {
        $lastMonthRecord = Attendance::find()->where([
            'employee_id' => $user_id
        ])
            ->andWhere([
            '<',
            'month',
            Yii::$app->request->get('y')
        ])
            ->orderBy([
            'month' => SORT_DESC
        ])
            ->one();
        $finalBalance = 1; // currenct month addition

        if ($lastMonthRecord) {
            $finalBalance += $lastMonthRecord->leave_balance; // pending from last leave balance
        }

        return ($finalBalance > 0) ? $finalBalance : 0;
    }
}
