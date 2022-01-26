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
namespace app\modules\overtime\models;

use app\models\EmailQueue;
use app\models\Feed;
use app\models\User;
use app\modules\attendance\models\Record as AttendanceRecord;
use app\modules\pms\models\Task;
use Yii;
use yii\helpers\Html;
use yii\web\HttpException;

/**
 * This is the model class for table "tbl_overtime_employee".
 *
 * @property integer $id
 * @property integer $record_id
 * @property integer $user_id
 * @property integer $is_payable
 * @property string $in_time
 * @property string $out_time
 * @property integer $duration_type
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property Record $record
 * @property User $user
 */
class Employee extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return isset($this->user) ? (string) $this->user->full_name : (string) $this->record_id;
    }

    public static function getRecordOptions()
    {
        return self::listData(Record::findActive(Record::STATE_NEW)->all());
    }

    public static function getUserOptions()
    {
        return self::listData(User::findActive()->all());
    }

    const STATE_INVITED = 0;

    const STATE_CONFIRMED = 1;

    const STATE_REJECTED = 2;

    const STATE_CANCELLED = 3;

    const STATE_REQUESTED = 4;

    const DURATION_HALF_DAY = 0;

    const DURATION_FULL_DAY = 1;

    const DURATION_SHORT_LEAVE = 2;

    const TYPE_ADDED = 0;

    const TYPE_REQUESTED = 1;

    public static function getStateOptions()
    {
        return [
            self::STATE_INVITED => "Invited",
            self::STATE_CONFIRMED => "Confirmed",
            self::STATE_REJECTED => "Rejected",
            self::STATE_CANCELLED => "Cancelled",
            self::STATE_REQUESTED => "Requested"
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
            self::STATE_INVITED => "secondary",
            self::STATE_CONFIRMED => "success",
            self::STATE_REJECTED => "danger",
            self::STATE_CANCELLED => "secondary",
            self::STATE_REQUESTED => "secondary"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge badge-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_INVITED => "Invited",
            self::STATE_CONFIRMED => "Confirmed",
            self::STATE_REJECTED => "Rejected",
            self::STATE_CANCELLED => "Cancelled",
            self::STATE_REQUESTED => "Requested"
        ];
    }

    public static function getDurationTypeOptions()
    {
        return [
            self::DURATION_FULL_DAY => "Full-day",
            self::DURATION_HALF_DAY => "Half-day",
            self::DURATION_SHORT_LEAVE => "Short-leave"
        ];
    }

    public function getDurationType()
    {
        $list = self::getDurationTypeOptions();
        return isset($list[$this->duration_type]) ? $list[$this->duration_type] : 'Not Defined';
    }

    public static function getTypeOptions()
    {
        return [
            self::TYPE_ADDED => "Added",
            self::TYPE_REQUESTED => "Requested"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->user_id)) {
                $this->user_id = self::getCurrentUser();
            }
            if (empty($this->created_on)) {
                $this->created_on = \date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
        } else {}
        return parent::beforeValidate();
    }

    public function afterSave($insert, $changedAttributes)
    {
        if ($insert) {
            if ($this->type_id == self::TYPE_ADDED) {
                $this->sendInvitationMailtoEmployee();
            }
        }
        if ($this->state_id == self::STATE_CONFIRMED && $this->type_id == self::TYPE_REQUESTED) {
            $msg = 'Your request for extra-working day for ' . $this->record . ' has been approved.';
            $this->sendInvitationMailtoEmployee($msg, false);
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function sendInvitationMailtoEmployee($msg = null, $showButtons = false)
    {
        if (is_null($msg)) {
            $msg = 'You have been invited for ' . $this->record . ' as extra-working day.';
        }
        if ($showButtons) {
            $buttons = $this->getActions();
        } else {
            $buttons = null;
        }

        $sub = $this->record->id . "-" . $this->record;
        $message = \yii::$app->view->renderFile('@app/modules/overtime/mail/invitation.php', [
            'model' => $this->record,
            'employee' => $this,
            'buttons' => $buttons,
            'msg' => $msg
        ]);

        EmailQueue::add([
            'to' => $this->user->email,
            'subject' => $sub,
            'html' => $message
        ], true);
    }

    public function getActions()
    {
        $confirmLink = $this->getAbsoluteUrl('accept');

        $rejectLink = $this->getAbsoluteUrl('reject');

        $out = "<h4> Please make your attendance for the overtime day : </h4>";
        $out .= '<p style="padding:20px">' . Html::a('Will Come', $confirmLink, [
            'class' => 'btn btn-default mr-2'
        ]);
        $out .= Html::a('Will Not Come', $rejectLink, [
            'class' => 'btn btn-default'
        ]) . '</p>';

        return $out;
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%overtime_employee}}';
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
                    'record_id',
                    'user_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'record_id',
                    'user_id',
                    'state_id',
                    'type_id',
                    'duration_type',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'in_time',
                    'out_time',
                    'created_on',
                    'is_payable'
                ],
                'safe'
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
                    'record_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Record::className(),
                'targetAttribute' => [
                    'record_id' => 'id'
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
                    'user_id'
                ],
                'unique',
                'targetAttribute' => [
                    'record_id',
                    'user_id'
                ]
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

    /**
     *
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'record_id' => Yii::t('app', 'Record'),
            'user_id' => Yii::t('app', 'User'),
            'is_payable' => Yii::t('app', 'Is Payable'),
            'in_time' => Yii::t('app', 'In Time'),
            'out_time' => Yii::t('app', 'Out Time'),
            'duration_type' => Yii::t('app', 'Duration'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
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
    public function getRecord()
    {
        return $this->hasOne(Record::className(), [
            'id' => 'record_id'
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
        $relations['record_id'] = [
            'record',
            'Record',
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

        return true;
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {

            if (! $this->record->isActive()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            switch ($this->state_id) {
                case self::STATE_INVITED:
                    if (! User::hasRankGreaterThan(5000)) {
                        return false;
                    }
                    break;
                case self::STATE_CONFIRMED:
                    if ($this->type_id == self::TYPE_REQUESTED && ! User::hasRankGreaterThan(5000)) {
                        return false;
                    }
                    break;
                case self::STATE_REJECTED:
                    if ($this->type_id == self::TYPE_REQUESTED && ! User::hasRankGreaterThan(5000)) {
                        return false;
                    }
                    break;
                case self::STATE_CANCELLED:
                    if ($this->type_id == self::TYPE_ADDED && ! User::hasRankGreaterThan(5000)) {
                        return false;
                    }
                    break;
                case self::STATE_REQUESTED:
                    break;
            }
        }

        return true;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['record_id'] = $this->record_id;
        $json['user_id'] = $this->user_id;
        $json['is_payable'] = $this->is_payable;
        $json['in_time'] = $this->in_time;
        $json['out_time'] = $this->out_time;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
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
            // record
            $list = $this->record;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['record'] = $relationData;
            } else {
                $json['record'] = $list;
            }
            // user
            $list = $this->user;

            if (is_array($list)) {
                $relationData = array_map(function ($item) {
                    return $item->asJson();
                }, $list);

                $json['user'] = $relationData;
            } else {
                $json['user'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/overtime/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->record_id = 1;
            $model->user_id = 1;
            $model->is_payable = $faker->text(10);
            $model->in_time = \date('Y-m-d H:i:s');
            $model->out_time = \date('Y-m-d H:i:s');
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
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

            $model->record_id = isset($item['record_id']) ? $item['record_id'] : 1;

            $model->user_id = isset($item['user_id']) ? $item['user_id'] : 1;

            $model->is_payable = isset($item['is_payable']) ? $item['is_payable'] : $faker->text(10);

            $model->in_time = isset($item['in_time']) ? $item['in_time'] : \date('Y-m-d H:i:s');

            $model->out_time = isset($item['out_time']) ? $item['out_time'] : \date('Y-m-d H:i:s');
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;

        if ($this->hasAttribute('user_id') && $this->user_id == Yii::$app->user->id) {
            return true;
        }
        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }
        if (User::hasRankGreaterThan(5000)) {
            return true;
        }
        return false;
    }

    /**
     * Returns the count of pending tasks for user
     *
     * @param integer $user_id
     * @return number
     */
    public static function getPendingTaskCount($user_id)
    {
        $data = Task::getMy($user_id);
        $data->andWhere([
            '<=',
            'DATE(planned_start_date)',
            date('Y-m-d')
        ]);
        return $data->count();
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_INVITED => [
                self::STATE_CONFIRMED,
                self::STATE_REJECTED,
                self::STATE_CANCELLED
            ],
            self::STATE_CONFIRMED => [
                self::STATE_REJECTED,
                self::STATE_CANCELLED
            ],
            self::STATE_REJECTED => [
                self::STATE_CONFIRMED,
                self::STATE_CANCELLED
            ],
            self::STATE_CANCELLED => [
                self::STATE_INVITED,
                self::STATE_REQUESTED,
                self::STATE_CONFIRMED,
                self::STATE_REJECTED
            ],
            self::STATE_REQUESTED => [
                self::STATE_CONFIRMED,
                self::STATE_REJECTED,
                self::STATE_CANCELLED
            ]
        ];
    }

    /**
     * returns the name of user who confirmed the requests
     */
    public function getConfirmedBy()
    {
        if ($this->type_id == self::TYPE_ADDED) {
            return $this->createdBy;
        }
        $feed = Feed::find()->where([
            'model_id' => $this->id
        ])
            ->andWhere([
            'model_type' => self::className()
        ])
            ->andWhere([
            'like',
            'content',
            '==>Confirmed'
        ])
            ->orderBy('id DESC')
            ->one();
        if ($feed) {
            return $feed->createdBy;
        }
    }

    /**
     * returns query for users of same department
     */
    public function getTeamUsers()
    {
        $department_id = $this->user->department->id;
        $query = self::find()->alias('e')
            ->joinWith('user.department as ud')
            ->andWhere([
            'in',
            'ud.id',
            $department_id
        ])
            ->andWhere([
            'not in',
            'e.user_id',
            $this->user_id
        ])
            ->andWhere([
            'e.record_id' => $this->record_id
        ]);
        return $query;
    }

    /**
     * returns query for previous overtime records
     */
    public function getPreviousRecords()
    {
        return Record::find()->alias('r')
            ->joinWith('employees as e')
            ->andWhere([
            'in',
            'e.user_id',
            $this->user_id
        ])
            ->andWhere([
            'not in',
            'r.id',
            $this->record_id
        ]);
    }

    /**
     * returns last 4 saturdays dates
     */
    public function getLastSaturdayDates()
    {
        $date = date('Y-m-d', strtotime($this->record->date));

        $start = new \DateTime($date);
        $end = new \DateTime($date);
        $end = $end->add(new \DateInterval('P30D'));

        $satPeriod = new \DatePeriod($start, \DateInterval::createFromDateString('last saturday'), $end);

        $i = 1;
        $dateArr = [];
        foreach ($satPeriod as $key => $saturday) {
            if ($key == 0) {
                continue;
            }
            $dateArr[] = $saturday->format("Y-m-d");
            if ($i == 6) {
                break;
            }
            $i ++;
        }
        return $dateArr;
    }

    /**
     * returns query for last working saturdays
     */
    public function getWorkingSaturdaysRecords()
    {
        $lastSaturdays = $this->getLastSaturdayDates();
        return AttendanceRecord::find()->andWhere([
            'user_id' => $this->user_id
        ])
            ->andWhere([
            'in',
            'state_id',
            [
                AttendanceRecord::STATE_EXTRA_PAYABLE,
                AttendanceRecord::STATE_PRESENT
            ]
        ])
            ->andWhere([
            'in',
            'day',
            $lastSaturdays
        ])
            ->orderBy('day DESC');
    }

    public static function getInvitedEmployees($type = null)
    {
        $record = Record::find()->where([
            'in',
            'state_id',
            [
                Record::STATE_ACTIVE,
                Record::STATE_NEW
            ]
        ])
            ->orderBy('id DESC')
            ->one();
        if ($record) {
            $query = Employee::find()->where([
                'record_id' => $record->id
            ]);
            if ($type) {
                $query->andWhere([
                    'type_id' => $type
                ]);
            } else {
                $query->andWhere([
                    'type_id' => Employee::TYPE_ADDED
                ]);
            }
            return $query;
        }
        return null;
    }

    public static function getEmployeesData()
    {
        $data = [];
        $record = Record::find()->where([
            'in',
            'state_id',
            [
                Record::STATE_ACTIVE,
                Record::STATE_NEW
            ]
        ])
            ->orderBy('id DESC')
            ->one();
        if ($record) {
            $query = Employee::find()->where([
                'record_id' => $record->id
            ]);
            $query_new = clone $query;
            $data['added'] = (int) $query->andWhere([
                'type_id' => Employee::TYPE_ADDED
            ])->count();
            $data['requested'] = (int) $query_new->andWhere([
                'type_id' => Employee::TYPE_REQUESTED
            ])->count();
        } else {
            $data['added'] = 0;
            $data['requested'] = 0;
        }
        return $data;
    }
}
