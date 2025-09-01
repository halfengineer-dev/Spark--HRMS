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
use Yii;

/**
 * This is the model class for table "tbl_review_feedback".
 *
 * @property integer $id
 * @property string $month_year
 * @property string $comment
 * @property integer $performance
 * @property integer $skill
 * @property integer $hardwork
 * @property integer $workload
 * @property integer $training_ability
 * @property integer $attitude
 * @property integer $communication
 * @property integer $punctuality
 * @property integer $manegerial_ability
 * @property string $others
 * @property string $training_required
 * @property string $data
 * @property integer $type_id
 * @property integer $state_id
 * @property integer $goal_id
 * @property integer $manager_id
 * @property integer $department_id
 * @property integer $rating
 * @property integer $created_by_id
 * @property string $created_on === Related data ===
 * @property string $updated_on
 * @property User $createdBy
 * @property Goal $goal
 */
class Feedback extends \app\components\TActiveRecord
{

    const TYPE_MONTHLY = 0;

    const TYPE_QUARTERLY = 1;

    const TYPE_HALFYEARLY = 2;

    const TYPE_YEARLY = 3;

    const TYPE_WEEKLY = 4;

    const RATING_VALUE = 3;

    public function __toString()
    {
        return (string) $this->month_year . ':' . $this->goal;
    }

    public function isAllowed()
    {
        if (User::hasDepartment('HR') && User::hasRankGreaterThan(1000)) {
            return true;
        }
        if (User::hasRole('GeneralManager')) {
            return true;
        }
        if (User::hasRankGreaterThan(100)) {
            return true;
        }

        if (User::hasRankGreaterThan(1000)) {
            return ($this->goal->user->type_id == Yii::$app->user->identity->type_id);
        }

        return parent::isAllowed();
    }

    public static function getTypeOptions()
    {
        return [
            self::TYPE_MONTHLY => "Monthly",
            self::TYPE_QUARTERLY => "Quartely",
            self::TYPE_HALFYEARLY => "Half Yearly",
            self::TYPE_YEARLY => "Yearly",
            self::TYPE_WEEKLY => "Weekly"
        ];
    }

    public function getProjectStatuses()
    {
        $new = $this->goal->user->getPmsProjectStatuses();
        $query = $new->andwhere([
            'like',
            'date',
            date('Y-m', strtotime($this->month_year))
        ]);
        return $query;
    }

    public function getUserStatuses()
    {
        $new = $this->goal->user->getUserStatuses();
        $query = $new->andwhere([
            'like',
            'date',
            date('Y-m', strtotime($this->month_year))
        ]);
        return $query;
    }

    public function getAttendanceRecordsUser()
    {
        $new = $this->goal->user->getAttendanceRecordsUser();
        $query = $new->andwhere([
            'like',
            'day',
            date('Y-m', strtotime($this->month_year))
        ]);
        return $query;
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    const STATE_PENDING = 0;

    const STATE_COMPLETED = 1;

    const STATE_DELETED = 2;

    const STATE_PENDING_HR_REVIEW = 3;

    public static function getStateOptions()
    {
        return [
            self::STATE_PENDING => "Pending",
            self::STATE_COMPLETED => "Completed",
            self::STATE_DELETED => "Deleted",
            self::STATE_PENDING_HR_REVIEW => "Pending HR Review"
        ];
    }

    public function getState()
    {
        $list = self::getStateOptions();
        return isset($list[$this->state_id]) ? $list[$this->state_id] : 'Not Defined';
    }

    public static function getPerformanceOptions()
    {
        return [
            0 => "Not Acceptable",
            3 => "Very Poor",
            4 => "Poor",
            5 => "Average",
            7 => "Good",
            10 => "Excellent"
        ];
    }

    public static function getWorkLoadOptions()
    {
        return [
            0 => "No Work  (0 hours)",
            3 => "less work (< 4 hours)",
            5 => "Average (< 6 hours)",
            7 => "Good  (< 8 hours)",
            7 => "Oveloaded  (> 8 hours)"
        ];
    }

    public function getPerformance()
    {
        $list = self::getPerformanceOptions();
        return isset($list[$this->performance]) ? $list[$this->performance] : 'Not Defined';
    }

    public static function getSkillOptions()
    {
        return [
            0 => "Unsatisfactory",
            3 => "Needs Improvement",
            5 => "Satisfactory",
            7 => "Commendable",
            10 => "Outstanding"
        ];
    }

    public function getSkills()
    {
        $list = self::getSkillOptions();
        return isset($list[$this->skill]) ? $list[$this->skill] : 'Not Defined';
    }

    public static function getHardWorkOptions()
    {
        return [
            0 => "Unsatisfactory",
            3 => "Needs Improvement",
            5 => "Satisfactory",
            7 => "Commendable",
            10 => "Outstanding"
        ];
    }

    public function getHardwork()
    {
        $list = self::getHardWorkOptions();
        return isset($list[$this->hardwork]) ? $list[$this->hardwork] : 'Not Defined';
    }

    public static function getCommunicationOptions()
    {
        return [
            0 => "Unsatisfactory",
            3 => "Needs Improvement",
            5 => "Satisfactory",
            7 => "Commendable",
            10 => "Outstanding"
        ];
    }

    public function getCommunication()
    {
        $list = self::getCommunicationOptions();
        return isset($list[$this->communication]) ? $list[$this->communication] : 'Not Defined';
    }

    public static function getPunctualityOptions()
    {
        return [
            0 => "Unsatisfactory",
            3 => "Needs Improvement",
            5 => "Satisfactory",
            7 => "Commendable",
            10 => "Outstanding"
        ];
    }

    public function getPunctuality()
    {
        $list = self::getPunctualityOptions();
        return isset($list[$this->punctuality]) ? $list[$this->punctuality] : 'Not Defined';
    }

    public static function getManegerialAbilityOptions()
    {
        return [
            0 => "Cannot Learn New Things",
            1 => "Doesn't want to Learn",
            2 => "Learn Less",
            3 => "Sometime",
            4 => "below Average",
            5 => "Average",
            6 => "Above Average",
            8 => "Good Learner",
            9 => "Fast Learner",
            10 => "Best Learner"
        ];
    }

    public function getManegerialAbility()
    {
        $list = self::getManegerialAbilityOptions();
        return isset($list[$this->manegerial_ability]) ? $list[$this->manegerial_ability] : 'Not Defined';
    }

    public static function getAttitudeOptions()
    {
        return [
            0 => "Unsatisfactory",
            3 => "Needs Improvement",
            5 => "Satisfactory",
            7 => "Commendable",
            10 => "Outstanding"
        ];
    }

    public function getAttitude()
    {
        $list = self::getAttitudeOptions();
        return isset($list[$this->attitude]) ? $list[$this->attitude] : 'Not Defined';
    }


    public static function getStateBadgeClassList()
    {
        return [
            self::STATE_PENDING => "secondary",
            self::STATE_COMPLETED => "success",
            self::STATE_DELETED => "danger",
            self::STATE_PENDING_HR_REVIEW => "secondary"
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
            self::STATE_PENDING => "Pending",
            self::STATE_COMPLETED => "Completed",
            self::STATE_DELETED => "Delete",
            self::STATE_PENDING_HR_REVIEW => "Pending HR Review"
        ];
    }

    public static function getGoalOptions()
    {
        return self::listData(Goal::find()->all());
    }

    public static function getManagerOptions()
    {
        return self::listData(User::hasRankGreaterThan(1000))->cache()->all();
    }

    public static function getDepartmentOptions()
    {
        return self::listData(Department::findActive()->all());
    }

    public function getDepartment()
    {
        return $this->hasOne(Department::class, [
            'id' => 'department_id'
        ]);
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->manager_id)) {
                $this->manager_id = self::getCurrentUser();
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
        } else {
            $this->updated_on = date('Y-m-d H:i:s');
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%review_feedback}}';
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
                    'month_year',
                    'goal_id',
                    'created_by_id',
                    'created_on',
                    'comment',
                    'skill',
                    'hardwork',
                    'attitude',
                    'communication',
                    'punctuality',
                    'performance'
                ],
                'required'
            ],
            [
                [
                    'month_year',
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'comment',
                    'others',
                    'training_required',
                    'data'
                ],
                'string'
            ],
            [
                [
                    'performance',
                    'skill',
                    'hardwork',
                    'workload',
                    'training_ability',
                    'attitude',
                    'communication',
                    'punctuality',
                    'manegerial_ability',
                    'type_id',
                    'state_id',
                    // 'goal_id',
                    'manager_id',
                    'department_id',
                    'rating',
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
            'month_year' => Yii::t('app', 'Month Year'),
            'comment' => Yii::t('app', 'Comment'),
            'performance' => Yii::t('app', 'Performance'),
            'skill' => Yii::t('app', 'Skill'),
            'hardwork' => Yii::t('app', 'Hardwork'),
            'workload' => Yii::t('app', 'Workload'),
            'training_ability' => Yii::t('app', 'Training Ability'),
            'attitude' => Yii::t('app', 'Attitude'),
            'communication' => Yii::t('app', 'Communication'),
            'punctuality' => Yii::t('app', 'Punctuality'),
            'manegerial_ability' => Yii::t('app', 'Learning Ability'),
            'others' => Yii::t('app', 'Others'),
            'training_required' => Yii::t('app', 'Training Required'),
            'data' => Yii::t('app', 'Data'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'goal_id' => Yii::t('app', 'Goal'),
            'manager_id' => Yii::t('app', 'Manager'),
            'department_id' => Yii::t('app', 'Department'),
            'rating' => Yii::t('app', 'Rating'),
            'created_by_id' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On')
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
    public function getGoal()
    {
        return $this->hasOne(Goal::class, [
            'id' => 'goal_id'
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
        $relations['manager_id'] = [
            'manager',
            'User',
            'id'
        ];
        $relations['goal_id'] = [
            'goal',
            'Goal',
            'id'
        ];
        $relations['department_id'] = [
            'department',
            'Department',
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
        // TODO : start here

        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        // updates the rating attribute after saving feedback
        if ($this->state_id != self::STATE_DELETED) {
            $this->rating = $this->getOverallRate();
            $this->updateAttributes([
                'rating'
            ]);
        }
        if ($this->state_id == self::STATE_COMPLETED) {
            $this->sendFeedbackMailToUser();
        }
    }

    /**
     * Sends feedback added mail to user
     */
    public function sendFeedbackMailToUser()
    {
        $sub = '[Review]' . ' :Feedback added for ' . $this->goal;
        $html = TEmailTemplateHelper::renderFile('@app/modules/review/template/feedback_added.php', [
            'model' => $this
        ]);
        EmailQueue::add([
            'model' => $this,
            'to' => $this->goal->user->email,
            'subject' => $sub,
            'html' => $html
        ], true);
    }

    public function getOverallRate()
    {
        $total = ($this->skill + $this->hardwork + $this->performance + $this->attitude + $this->communication + $this->punctuality);
        $overall = round($total / 6);
        return $overall;
    }

    public function getMonthYear()
    {
        return date('F Y', strtotime($this->month_year));
    }

    public function getFormattedContent()
    {
        if ($this->data != null) {
            $arr = json_decode($this->data, true);
            $html = "";
            if ($arr && is_array($arr)) {
                $html .= self::_arrayToHtmlTableRecursive($arr);
            }
            return $html;
        } else {
            return null;
        }
    }

    public static function _arrayToHtmlTableRecursive($arr)
    {
        $str = "<table class='table table-bordered'><tbody>";
        foreach ($arr as $key => $val) {
            $str .= "<tr >";
            $str .= "<td>" . str_replace('_', ' ', ucfirst($key)) . "</td>";
            $str .= "<td>";
            if (is_array($val)) {
                if (! empty($val)) {
                    $str .= self::_arrayToHtmlTableRecursive($val);
                }
            } else {
                $str .= "<strong>$val</strong>";
            }
            $str .= "</td></tr>";
        }
        $str .= "</tbody></table>";

        return $str;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['month_year'] = $this->month_year;
        $json['comment'] = $this->comment;
        $json['performance'] = $this->performance;
        $json['skill'] = $this->skill;
        $json['hardwork'] = $this->hardwork;
        $json['workload'] = $this->workload;
        $json['training_ability'] = $this->training_ability;
        $json['attitude'] = $this->attitude;
        $json['communication'] = $this->communication;
        $json['punctuality'] = $this->punctuality;
        $json['manegerial_ability'] = $this->manegerial_ability;
        $json['others'] = $this->others;
        $json['training_required'] = $this->training_required;
        $json['data'] = $this->data;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['goal_id'] = $this->goal_id;
        $json['manager_id'] = $this->manager_id;
        $json['department_id'] = $this->department_id;
        $json['rating'] = $this->rating;
        $json['created_by_id'] = $this->created_by_id;
        $json['created_on'] = $this->created_on;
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
                $json['createdBy'] = $list;
            }
            // goal
            $list = $this->goal;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['goal'] = $relationData;
            } else {
                $json['goal'] = $list;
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

            $model->month_year = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->comment = $faker->text;
            $model->performance = 5;
            $model->skill = 5;
            $model->hardwork = 5;
            $model->workload = 5;
            $model->training_ability = 5;
            $model->attitude = 5;
            $model->communication = 5;
            $model->punctuality = 5;
            $model->manegerial_ability = 5;
            $model->others = $faker->text;
            $model->training_required = $faker->text;
            $model->data = $faker->text;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->goal_id = 1;
            $model->manager_id = 1;
            $model->department_id = 1;
            $model->rating = 5;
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

            $model->month_year = isset($item['month_year']) ? $item['month_year'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->comment = isset($item['comment']) ? $item['comment'] : $faker->text;

            $model->performance = isset($item['performance']) ? $item['performance'] : 5;

            $model->skill = isset($item['skill']) ? $item['skill'] : 5;

            $model->hardwork = isset($item['hardwork']) ? $item['hardwork'] : 5;

            $model->workload = isset($item['workload']) ? $item['workload'] : 5;

            $model->training_ability = isset($item['training_ability']) ? $item['training_ability'] : 5;

            $model->attitude = isset($item['attitude']) ? $item['attitude'] : 5;

            $model->communication = isset($item['communication']) ? $item['communication'] : 5;

            $model->punctuality = isset($item['punctuality']) ? $item['punctuality'] : 5;

            $model->manegerial_ability = isset($item['manegerial_ability']) ? $item['manegerial_ability'] : 5;

            $model->others = isset($item['others']) ? $item['others'] : $faker->text;

            $model->training_required = isset($item['training_required']) ? $item['training_required'] : $faker->text;

            $model->data = isset($item['data']) ? $item['data'] : $faker->text;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->goal_id = isset($item['goal_id']) ? $item['goal_id'] : 1;

            $model->manager_id = isset($item['manager_id']) ? $item['manager_id'] : 1;

            $model->department_id = isset($item['department_id']) ? $item['department_id'] : 1;

            $model->rating = isset($item['rating']) ? $item['rating'] : 5;
            $model->save();
        }
    }

    /**
     * returns all previous feedbacks
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPreviousAll()
    {
        return self::find()->alias('f')
            ->joinWith('goal as g')
            ->where([
                'g.user_id' => $this->goal->user_id
            ])
            ->andWhere([
                'not in',
                'f.id',
                [
                    $this->id
                ]
            ]);
    }

    public function getProgressContext($per)
    {
        if ($per > 7 && $per <= 10) {
            $context = 'progress-bar-success';
        } elseif ($per > 5 && $per <= 7) {
            $context = 'progress-bar-warning';
        } elseif ($per > 7 && $per <= 3) {
            $context = 'progress-bar-danger';
        } else {
            $context = 'progress-bar-danger';
        }
        $this->loadDefaultValues();

        return $context;
    }

    public function loadDefaultValues($skipIfSet = true)
    {
        parent::loadDefaultValues($skipIfSet);
        $this->performance = 5;
        $this->skill = 5;
        $this->hardwork = 5;
        $this->workload = 5;
        $this->training_ability = 5;
        $this->attitude = 5;
        $this->communication = 5;
        $this->punctuality = 5;
        $this->manegerial_ability = 5;
    }

    public function updateOthersData()
    {
        $start_date = date('Y-m-d', strtotime('-1 month'));
        $end_date = date('Y-m-d');
        $absent = $this->goal->getAbsentDays($start_date, $end_date, true);
        $absent = (int) ceil($absent);
        $this->others = 'Approved Leaves : ' . $this->goal->getLeaveDays($start_date, $end_date, true) . PHP_EOL;
        $this->others .= 'Unapproved Leaves : ' . $absent . PHP_EOL;
        $this->others .= 'Completed Tasks : ' . $this->goal->getCompletedTasks($start_date, $end_date, 'Task') . PHP_EOL;
        $this->others .= 'Completed Test Requests : ' . $this->goal->getCompletedTasks($start_date, $end_date, 'Request') . PHP_EOL;
        $this->others .= 'Completed Tickets: ' . $this->goal->getCompletedTasks($start_date, $end_date, 'Ticket') . PHP_EOL;
        $this->others .= 'Completed Projects : ' . $this->goal->getCompletedProjects($start_date, $end_date) . PHP_EOL;
        $this->others .= 'Not Sent Status : ' . $this->goal->getUserStatusNotSent($this->goal->user_id, $start_date, $end_date) . PHP_EOL;
        $this->others .= 'Attendance : ' . $this->goal->getUserReviewAttendances($this->goal->user_id, $start_date, $end_date, true) . PHP_EOL;
        $this->others .= 'Working Hour : ' . $this->goal->getReviewWorkingHours($this->goal->user_id, $start_date, $end_date) . PHP_EOL;
        $this->punctuality = (10 - $absent);

        if ($this->punctuality < 0) {
            $this->punctuality = 0;
        } elseif ($this->punctuality < 4) {
            $this->punctuality = 3;
        }
    }

    public function getCreatedDate()
    {
        if (! empty($this->updated_on)) {
            return $this->updated_on;
        }
        return $this->created_on;
    }
}
