<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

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
namespace app\modules\review\models;

use app\models\User;
use app\models\UserRole;
use app\modules\attendance\models\Record;
use app\modules\pms\models\Task;
use app\modules\qa\models\Request;
use app\modules\support\models\Ticket;
use Yii;
use yii\db\Query;
use yii\helpers\ArrayHelper;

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

    public static function getStateOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_DEFINED => "Definied",
            self::STATE_INREVIEW => "In-Review",
            self::STATE_COMPLETED => "Completed",
            self::STATE_DELETED => "Deleted"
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
            self::STATE_INACTIVE => "default",
            self::STATE_DEFINED => "primary",
            self::STATE_INREVIEW => "info",
            self::STATE_COMPLETED => "success",
            self::STATE_DELETED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_INACTIVE => "New",
            self::STATE_DEFINED => "Definied",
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
        return ArrayHelper::Map(User::findActive()->where([
            'role_id' => UserRole::findByTitle('Manager')
        ])->all(), 'id', 'full_name');
    }

    public static function getUserOptions()
    {
        return ArrayHelper::Map(User::findActive()->all(), 'id', 'full_name');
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
        } else {}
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
                    'primary_targets',
                    'secondary_targets',
                    'manager_id',
                    'user_id',
                    'created_on'
                ],
                'required'
            ],
            [
                [
                    'start_date',
                    'end_date',
                    'created_on'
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
                    'manager_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::className(),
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
                'targetClass' => User::className(),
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
        return $this->hasMany(Feedback::className(), [
            'goal_id' => 'id'
        ]);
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
    public function getManager()
    {
        return $this->hasOne(User::className(), [
            'id' => 'manager_id'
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

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMies()
    {
        return $this->hasMany(My::className(), [
            'goal_id' => 'id'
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
        // Feedback::deleteRelatedAll(['goal_id'=>$this->id]);
        // My::deleteRelatedAll(['goal_id'=>$this->id]);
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

    public function getEndDate()
    {
        if ($this->start_date != null && $this->type_id != null) {
            
            if ($this->type_id == self::TYPE_MONTHLY) {
                $this->end_date = date('Y-m-d', strtotime("+1 month" . $this->start_date));
            } elseif ($this->type_id == self::TYPE_QUARTERLY) {
                $this->end_date = date('Y-m-d', strtotime("+3 months" . $this->start_date));
            } elseif ($this->type_id == self::TYPE_HALFYEARLY) {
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
        }
        return json_encode($data);
    }

    public function getLeaveDays($month, $year, $range = false)
    {
        $leaves_count = 0;
        $query = Record::find()->andFilterCompare('user_id', $this->user_id)->andWhere([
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
        return $leaves_count;
    }

    public function getAbsentDays($month, $year, $range = false)
    {
        $absent_count = 0;
        $query = Record::find()->andFilterCompare('user_id', $this->user_id)->andWhere([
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
            $query->andFilterCompare('MONTH(`day`)', $month)->andFilterCompare('YEAR(`day`)', $year);
        }
        $absentees = $query->each();
        foreach ($absentees as $absent) {
            if ($absent->state_id == Record::STATE_ABSENT) {
                $absent_count += 1;
            } else {
                $absent_count += 0.5;
            }
        }
        return $absent_count;
    }

    public function getCompletedTasks($start_date, $end_date, $model_type)
    {
        $query = new Query();
        
        if ($model_type == 'Task') {
            $query = Task::find()->andWhere([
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
            ])
                ->andFilterCompare('assign_to_id', $this->user_id);
        }
        
        if ($model_type == 'Request') {
            $query = Request::find()->andWhere([
                'state_id' => [
                    Request::STATE_CLOSED
                ]
            
            ])
                ->andFilterWhere([
                'between',
                'end_date',
                $start_date,
                $end_date
            ])
                ->andFilterCompare('assign_to_id', $this->user_id);
        }
        
        if ($model_type == 'Ticket') {
            $query = Ticket::find()->andWhere([
                'state_id' => [
                    Ticket::STATE_CLOSED
                ]
            ])->andFilterCompare('user_id', $this->user_id);
        }
        return $query->count();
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
        for ($i = 0; $i < $count; $i ++) {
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
}
