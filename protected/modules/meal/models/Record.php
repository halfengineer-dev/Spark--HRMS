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
namespace app\modules\meal\models;

use Yii;
use app\models\Feed;
use app\models\User;
use app\models\EmailQueue;
use app\modules\attendance\models\Record as AttendanceRecord;
use app\components\helpers\TEmailTemplateHelper;

/**
 * This is the model class for table "tbl_meal_record".
 *
 * @property integer $id
 * @property string $day
 * @property string $employees_present
 * @property string $consumed
 * @property integer $type_id
 * @property integer $state_id
 * @property string $start_time
 * @property string $end_time
 * @property string $description
 * @property string $created_on
 * @property integer $created_by_id
 * @property User $createdBy
 * @property Consumer[] $consumers
 */
class Record extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->day . '-' . $this->type;
    }

    public static function getTypeOptions()
    {
        return [
            "Lunch",
            "BreakFast",
            "Dinner"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const STATE_INACTIVE = 0;

    const STATE_ACTIVE = 1;

    const STATE_COMPLETED = 2;

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "Draft",
            self::STATE_ACTIVE => "Active/In-progress",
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
            self::STATE_INACTIVE => "info",
            self::STATE_ACTIVE => "success",
            self::STATE_COMPLETED => "danger"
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

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->created_on)) {
                $this->created_on = \date('Y-m-d H:i:s');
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
        return '{{%meal_record}}';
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
                    'day',
                    'start_time',
                    'end_time',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'type_id',
                    'state_id',
                    'employees_present',
                    'consumed',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'description'
                ],
                'string'
            ],
            [
                [
                    'day'
                ],
                'unique',
                'targetAttribute' => [
                    'day',
                    'type_id'
                ]
            ],
            [
                [
                    'created_on'
                ],
                'required'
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
            'employees_present' => Yii::t('app', 'Employees Present'),
            'consumed' => Yii::t('app', 'Consumed'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'start_time' => Yii::t('app', 'Start Time'),
            'end_time' => Yii::t('app', 'End Time'),
            'description' => Yii::t('app', 'Description'),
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
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getConsumers()
    {
        return $this->hasMany(Consumer::class, [
            'record_id' => 'id'
        ])->cache(100);
    }

    public function getFeedbacks()
    {
        return $this->hasMany(Feedback::class, [
            'record_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNonConsumersCount()
    {
        $present_users = AttendanceRecord::getPresentInOffice()->count();
        $consumers = Consumer::find()->where([
            'record_id' => $this->id
        ])->count();
        return ($present_users - $consumers);
    }

    public static function getHasManyRelations()
    {
        $relations = [];
        $relations['consumers'] = [
            'consumers',
            'Consumer',
            'id'
        ];
        $relations['feeds'] = [
            'feeds',
            'Feed',
            'model_id'
        ];
        $relations['record_id'] = [
            'feedback',
            'Feedback',
            'id'
        ];
        return $relations;
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_ACTIVE => [
                self::STATE_INACTIVE,
                self::STATE_COMPLETED
            ],
            self::STATE_COMPLETED => [
                self::STATE_INACTIVE
            ],
            self::STATE_INACTIVE => [
                self::STATE_ACTIVE,
                self::STATE_COMPLETED
            ]
        ];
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

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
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
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['start_time'] = $this->start_time;
        $json['end_time'] = $this->end_time;
        $json['description'] = $this->description;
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
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/meal/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->loadDefaultValues();
            $model->day = \date('Y-m-d');
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->start_time = \date('Y-m-d H:i:s');
            $model->end_time = \date('Y-m-d H:i:s');
            $model->description = $faker->text;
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

            $model->day = isset($item['day']) ? $item['day'] : \date('Y-m-d');

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->start_time = isset($item['start_time']) ? $item['start_time'] : \date('Y-m-d H:i:s');

            $model->end_time = isset($item['end_time']) ? $item['end_time'] : \date('Y-m-d H:i:s');

            $model->description = isset($item['description']) ? $item['description'] : $faker->text;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;
        if ($this->hasAttribute('created_by_id') && $this->created_by_id == Yii::$app->user->id) {
            return true;
        }

        return User::isUser();
    }

    public function beforeSave($insert)
    {
        if (! parent::beforeSave($insert)) {
            return false;
        }

        if (\Yii::$app instanceof yii\console\Application)
            return true;

        switch ($this->state_id) {
            case self::STATE_ACTIVE:
                break;
            case self::STATE_COMPLETED:
                $this->consumed = Consumer::getInStateCount();
                break;
            case self::STATE_INACTIVE:
                $this->employees_present = AttendanceRecord::getPresentInOffice()->count();
                break;
        }
        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        switch ($this->state_id) {
            case self::STATE_ACTIVE:
                // $this->recordMail();
                break;
            case self::STATE_COMPLETED:
                break;
            case self::STATE_INACTIVE:
                break;
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function recordMail()
    {
        $users = User::findActive();
        foreach ($users->each() as $user) {
            if (! empty($user)) {
                $to_mail = $user->email;
                $msg = 'Lunch is Ready.';
                $message = TEmailTemplateHelper::renderFile('@app/modules/meal/template/meal.php', [
                    'model' => $this,
                    'content' => $msg
                ]);
                EmailQueue::add([
                    'to' => $to_mail,
                    'subject' => $msg,
                    'html' => $message
                ], true);
            }
        }
    }

    public static function getCurrent()
    {
        return Record::find()->where([
            'state_id' => Record::STATE_ACTIVE,
            'day' => date('Y-m-d')
        ])
            ->cache()
            ->one();
    }

    /**
     * returns Record's start time in seconds
     *
     * @return number
     */
    public function getStartTime()
    {
        $seconds = 0;
        if (strtotime($this->start_time) > strtotime(date('H:i:s'))) {
            $d_start = new \DateTime(date('H:i:s'));
            $d_end = new \DateTime(date('H:i:s', strtotime($this->start_time)));
            $diff = date_diff($d_end, $d_start);
            $seconds = ($diff->h * 60 * 60) + ($diff->i * 60) + ($diff->s);
        }
        return $seconds;
    }

    public function FeedbackData()
    {
        $data = [];
        $query = Feedback::find()->where([
            'record_id' => $this->id
        ]);
        $data['total'] = $query->count() ? (int) $query->count() : 0;
        $data['positive'] = $this->reviewCalculate('positive') ? (int) $this->reviewCalculate('positive') : 0;
        $data['negative'] = $this->reviewCalculate('negative') ? (int) $this->reviewCalculate('negative') : 0;
        $data['meadium'] = $this->reviewCalculate('average') ? (int) $this->reviewCalculate('average') : 0;
        $data['average'] = $data['total'] ? (int) $query->sum('overall') / $data['total'] : 0;
        return $data;
    }

    public function reviewCalculate($param)
    {
        $query = Feedback::find()->where([
            'record_id' => $this->id
        ]);
        if ($param == 'positive') {
            $query = $query->andWhere([
                '>',
                'overall',
                6
            ]);
        } else if ($param == 'negative') {
            $query = $query->andWhere([
                '<=',
                'overall',
                3
            ]);
        } else if ($param == 'average') {
            $query = $query->andWhere([
                'between',
                'overall',
                3,
                6
            ]);
        }
        return $query->count();
    }

    public function getRatings($rating = 0)
    {
        if ($rating > 6) {
            return 'Excellent';
        } else if ($rating > 3 && $rating < 7) {
            return 'Average';
        } else {
            return 'Poor';
        }
    }
}
