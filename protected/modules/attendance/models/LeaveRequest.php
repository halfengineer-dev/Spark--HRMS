<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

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
namespace app\modules\attendance\models;

use app\models\User;
use Yii;
use yii\data\ActiveDataProvider;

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

    public function __toString()
    {
        return (string) $this->start_date;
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

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_DELETED = 2;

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

    public function getStateBadge()
    {
        $list = [
            self::STATE_PENDING => "default",
            self::STATE_APPROVED => "success",
            self::STATE_CANCELLED => "danger",
            self::STATE_REJECTED => "info"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_PENDING => "Pending",
            self::STATE_APPROVED => "Approve",
            self::STATE_CANCELLED => "Cancel",
            self::STATE_REJECTED => "Reject"
        ];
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
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = Yii::$app->user->id;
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
                    'start_date',
                    'description'
                ],
                'string'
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
                    'is_shortleave',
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
                'targetClass' => User::className(),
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
        return $this->hasOne(User::className(), [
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
        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : '0';
        
        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                
                case self::STATE_CANCELLED:
                   return true;
                    break;
                case self::STATE_REJECTED:
                    return true;
                    break;
                case self::STATE_PENDING:
                    if ($old_state != self::STATE_PENDING) {
                        $this->addError('state_id', 'You are not allowed to perform this operation.');
                        return false;
                    }
                    break;
            }
        }
        
        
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
            'state_id' => LeaveRequest::STATE_APPROVED
        ])
            ->andWhere([
            'start_date' => $date,
            'created_by_id' => $user_id
        ])
            ->one();

        if ($leave != null) {
            return $leave;
        }
        return null;
    }
    
    public static function getMy()
    {
        $data = "";
        $now = strtotime(date('Y-m', strtotime('last month')));
        $month_end = date('Y-m-t', strtotime('+ 1 month'));
        $month_start = date('Y-m-d', $now);
        $leave = self::find()->where([
            'created_by_id'=>\Yii::$app->user->id,
        ]);
        $leave->andWhere([
            'not in',
            'state_id',
            LeaveRequest::STATE_CANCELLED
        ]);
        $leave->andWhere([
            'between',
            'start_date',
            $month_start,
            $month_end
        ]); 
        if($leave->count() > 0){
            return $leave->one();
        }
        
        return $data;
     
    }
    
}
