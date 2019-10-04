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
 * @property string $total_working_hours
 * @property integer $is_verified
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property User $user
 */
namespace app\modules\attendance\models;

use app\models\Feed;
use app\models\User;
use Yii;
use yii\helpers\ArrayHelper;
use yii\data\ActiveDataProvider;
use yii\helpers\VarDumper;
use app\models\UserStatus;
use app\modules\company\models\Company;
use app\modules\employee\models\Profile;


class Record extends \app\components\TActiveRecord
{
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
    
    const STATE_NOT_EXTRA_PAYABLE = 12;
    
    public function __toString()
    {
        return (string) $this->day;
    }
    
    public static function getUserOptions()
    {
        return ArrayHelper::Map(User::findActive()->all(), 'id', 'full_name');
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
    
    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }
    
    public function getStateBadge()
    {
        $list = [
            self::STATE_ABSENT => "default",
            self::STATE_PRESENT => "success",
            self::STATE_OFFICIAL_OFF => "primary",
            self::STATE_LEAVE => "info",
            self::STATE_HALFDAY => "info",
            self::STATE_SHORTLEAVE => "success",
            self::STATE_REVIEW => "danger",
            self::STATE_WEEKLY_OFF => "default",
            self::STATE_EXTRA_PAYABLE => "primary",
            self::STATE_EPH => "danger",
            self::STATE_UNAPPROVED_HD => "primary",
            self::STATE_EPSL => "success",
            self::STATE_NOT_EXTRA_PAYABLE => "primary"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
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
                $this->user_id = Yii::$app->user->id;
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = Yii::$app->user->id;
            }
            if (empty($this->total_working_hours)) {
                $this->total_working_hours = 0;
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
                    
                    'total_working_hours',
                    'in_time',
                    'out_time',
                    'created_on',
                    'company_id'
                ],
                'safe'
            ],
            [
                [
                    //'user_id',
                    'type_id',
                    'state_id',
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
                [
                    'in_time',
                    'out_time'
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
            'total_working_hours' => Yii::t('app', 'Total Working Hours'),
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
        // TODO : start here
        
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
        $json['total_working_hours'] = $this->total_working_hours;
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
    
    public function getUrl($action = 'view', $id = null)
    {
        $params = [
            '/attendance/' . $this->getControllerID() . '/' . $action
        ];
        if ($id != null)
            $params['id'] = $id;
            else
                $params['id'] = $this->id;
                // add the title parameter to the URL
                if ($this->hasAttribute('title'))
                    $params['title'] = $this->title;
                    else
                        $params['title'] = (string) $this;
                        return Yii::$app->getUrlManager()->createAbsoluteUrl($params, true);
    }
    
    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            
            $model->day = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->user_id = 1;
            $model->type_id = 0;
            $model->state_id = 0;
            $model->in_time = $faker->text(10);
            $model->out_time = $faker->text(10);
            $model->total_working_hours = $faker->time($format = 'H:i:s', $max = 'now');
            $model->is_verified = $faker->text(10);
            $model->save();
        }
    }
    
    public function getInTimeOptions()
    {
        $event = Event::find()->where([
            'user_id' => $this->user_id
        ])
        ->andWhere([
            'type_id' => Event::TYPE_IN,
            'date' => $this->day
        ])
        ->andWhere([
            '>=',
            'time',
            "08:00:00"
        ])
        ->orderBy('time ASC')
        ->one();
        
        if ($event != null) {
            return date('h:i a', strtotime($event->time));
        } else {
            return $this->in_time;
        }
    }
    
    public function getTotalTime()
    {
        $in_time = $this->getInTimeOptions();
        $out_time = $this->getOutTimeOptions();

        $work_time = strtotime($out_time) - strtotime($in_time);
 
        return date("H:i", $work_time);
    }
    
    public static function getPresentEmployees()
    {
        $present = Record::find()->andWhere([
            'day' => date('Y-m-d'),
            'state_id' => Record::STATE_PRESENT
        ])->all();
        
        return $present;
    }
    
    public function getTotalWorkHours()
    {
        $in_time = null;
        $out_time = null;
        $in_min_start = 0;
        $in_min_end = 0;
        $in_min_total = 0;
        $totaltime = '00:00:00';
        
        $events = Event::find()->where([
            'date' => $this->day,
            'user_id' => $this->user_id
        ])->orderBy('time ASC');
        
        foreach ($events->each() as $event) {
            
            if ($event->type_id == Event::TYPE_IN) {
                if ($in_time == null)
                    $in_time = $event->time;
                    
                    if ($in_min_end != 0) {
                        $in_min_total += $in_min_end - strtotime($event->time);
                    } else {
                        $in_min_start = strtotime($event->time);
                    }
            }
            if ($event->type_id == Event::TYPE_OUT) {
                $out_time = $event->time;
                
                if ($in_min_start != 0) {
                    $in_min_total += strtotime($event->time) - $in_min_start;
                } else {
                    $in_min_end = strtotime($event->time);
                }
            }
        }
        return gmdate("H:i", $in_min_total);
    }
    public function getOutTimeOptions()
    {
        $start_date = $this->day;
        $end_date = date("Y-m-d", strtotime($start_date . ' +1 day'));
        
        $event = Event::find()->where([
            'state_id' => Event::TYPE_OUT,
            'user_id' => $this->user_id
        ])
        ->andWhere([
            'and',
            [
                'date' => $start_date
            ],
            [
                '>=',
                'time',
                "08:00:00"
            ]
        ])
        ->orWhere([
            'and',
            [
                'date' => $end_date
            ],
            [
                '<=',
                'time',
                "08:00:00"
            ]
        ])
        ->orderBy('date DESC,time DESC')->one();
        
        if ($event != null) {
            return date('h:i a', strtotime($event->time));
        } else {
            return $this->out_time;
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
                $user_model->total_working_hours = 0;
                
                $dates = Holiday::find()->all();
                
                foreach ($dates as $d) {
                    if ($date == $d->day) {
                        $user_model->state_id = Record::STATE_OFFICIAL_OFF;
                        $user_model->is_verified = 1;
                    }
                }
                
                $result = LeaveRequest::find()->andWhere([
                    'created_by_id' => $user->id,
                    'start_date' => $date
                ])->one();
                
                if ($result) {
                    
                    if ($result->state_id == LeaveRequest::STATE_APPROVED) {
                        if ($result->is_halfday == 1) {
                            $user_model->state_id = Record::STATE_HALFDAY;
                        } elseif ($result->is_shortleave == 1) {
                            $user_model->state_id = Record::STATE_SHORTLEAVE;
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
    
    public static function syncAttendence($date = null)
    {
        $arr = [];
        $data=[];
        $presentUser = [];
        $activeUsers=[];

            
            if ($date != null) {
                $date = date('Y-m-d', $date);
                $attendance_events = Event::find()->where([
                    'date'=>$date
                ])->all();
            } else {
                $date = date('Y-m-d');
                $attendance_events = Event::find()->where([
                    'date'=>$date
                ])->all();
            }
            
            if(count($attendance_events) > 0 ){
                
                foreach ($attendance_events as $attendance_event) {
                    $user = AccessCard::find()->where([
                        'user_id' => $attendance_event->user_id,
                        'state_id' => AccessCard::STATE_ACTIVE
                    ])->one();
                    
                    if ($user) {
                        
                        $model = Event::find()->andWhere([
                            'date' => $attendance_event->date,
                            'user_id' => $user->user_id
                        ])->one();
                        
                        if ($model != null){
                            $attend = Record::find()->where([
                                'user_id' => $model->user_id,
                                'day' => $model->date
                            ])->one();
                        }
                        
                        if ($attend == null) {
                            $attendence = new Record();
                            $attendence->user_id = $model->user_id;
                            $attendence->type_id = Record::TYPE_AUTO;
                            $dayname = date('l', strtotime($date));
                            $attendence->state_id = ($dayname != "Saturday") ? Record::STATE_PRESENT : Record::STATE_EXTRA_PAYABLE;
                            
                            $attendence->day = $date;
                            $attendence->in_time=$model->time;
                            $attendence->out_time="0";
                            $attendence->total_working_hours="0";
                            $attendence->created_by_id = $model->user_id;
                            if($attendence->save()){
                                $data[] = $attendence;
                            }
                        }
                        
                        $presentUser[] = $model->user_id;
                    }
                    
                    
                }
                
            }
            
            $dayname = date('l', strtotime($date));
            if ($dayname != "Saturday" && $dayname != "Sunday") {
                $active_users = User::findActive();
                
                if(!empty($active_users))
                {
                    foreach($active_users->each() as $active_user)
                    {
                        
                        $result = LeaveRequest::find()->andWhere([
                            'created_by_id' => $active_user->id,
                            'start_date' => $date
                        ])->one();
                        
                        if($result == null){
                            $activeUsers[]=$active_user->id;
                        }
                    }
                }
                
                $leftUsers = array_diff($activeUsers,$presentUser);
                foreach ($leftUsers as $leftUser){
                    $attendence = new Record();
                    $attendence->user_id = $leftUser;
                    $attendence->type_id = Record::TYPE_AUTO;
                    $dayname = date('l', strtotime($date));
                    $attendence->state_id = Record::STATE_ABSENT;
                    $attendence->created_by_id = $leftUser;
                    $attendence->day = $date;
                    $attendence->total_working_hours="0";
                    $attendence->save();
                    
                }
            }          if (! empty($data)) {
                foreach ($data as $attend_model) {
                    $total_time = $attend_model->getTotalWorkHours();
                    $attend_model->total_working_hours= $total_time;
                    $attend_model->save();
                }
            }       
    }
    public function isDelayed()
    {
        $time = $this->getTotalTime();
        if (strtotime($time) < strtotime("09:30") && $this->state_id == self::STATE_PRESENT) {
            return true;
        } elseif (strtotime($time) >= strtotime("09:30")) {
            return false;
        }
    }
    public function getStatus()
    {
        $status = UserStatus::find()->where([
            'date' =>  $this->day,
            'created_by_id' => $this->user_id
        ])->one();
        
        if ($status != null) {
            return "Sent";
        } else {
            return "Not Sent";
        }
    }
    
    
    public function searchAttendance($company_id = 0)
    {
        $query = Record::find()->alias('a')
        ->joinWith('user as u')
        ->joinWith('createdBy as cb');
        
       
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        
        $company = Company::findOne($company_id);
        $user_ids =[];
        
        if ($company != null) {
            $users = Profile::findActive()->andWhere([
                'company_id' => $company_id
            ]);
            
            if(!empty($users)){
                foreach($users->each() as $user){
                    $user_ids[] = $user->resume_id;
                }
            }
            
            $query->andWhere([
                'in',
                'a.user_id',
                $user_ids
            ]);      
        }
       
        $query->andFilterWhere([
            'a.type_id' => $this->type_id,
            'a.state_id' => $this->state_id,
            'a.total_working_hours' => $this->total_working_hours,
            'a.is_verified' => $this->is_verified
        ]);
        
        $query->andFilterWhere([
            'like',
            'a.id',
            $this->id
        ])
        ->andFilterWhere([
            'like',
            'a.day',
            $this->day
        ])
        ->andFilterWhere([
            'like',
            'a.in_time',
            $this->in_time
        ])
        ->andFilterWhere([
            'like',
            'a.out_time',
            $this->out_time
        ])
        ->andFilterWhere([
            'like',
            'cb.full_name',
            $this->created_by_id
        ]);
        if (is_numeric($this->user_id)) {
            $query->andFilterWhere([
                'u.id' => $this->user_id
            ]);
        } else {
            $query->andFilterWhere([
                'like',
                'u.full_name',
                $this->user_id
            ]);
        }
        
        return $dataProvider;
    }
    
}
