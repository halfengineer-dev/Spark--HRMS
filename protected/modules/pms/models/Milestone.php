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
namespace app\modules\pms\models;

use app\models\EmailQueue;
use app\models\User;
use app\modules\finance\models\Currency;
use Yii;

/**
 * This is the model class for table "tbl_pms_milestone".
 *
 * @property integer $id
 * @property string $title
 * @property integer $project_id
 * @property string $description
 * @property string $planned_start_date
 * @property string $planned_end_date
 * @property string $actual_start_date
 * @property string $actual_end_date
 * @property integer $state_id
 * @property integer $type_id
 * @property integer $estimated_time
 * @property integer $actual_time
 * @property integer $currency_type_id
 * @property integer $amount
 * @property integer $is_extended
 * @property integer $is_funded
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Project $project
 */
class Milestone extends \app\components\TActiveRecord
{

    const STATE_NSY = 0;

    const STATE_COMPLETED = 1;

    const STATE_INCOMPLETE = 2;

    const STATE_ONGOING = 3;

    const STATE_CANCELLED = 4;

    public $sum;

    public function __toString()
    {
        return 'M-' . $this->code . ':' . $this->title . '[' . $this->is_funded .']';
    }

    public static function getStateOptions()
    {
        return [
            self::STATE_NSY => "NotStartedYet",
            self::STATE_ONGOING => "OnGoing",
            self::STATE_COMPLETED => "Completed",
            self::STATE_INCOMPLETE => "Failed",
            self::STATE_CANCELLED => "Cancelled"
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
            self::STATE_NSY => "primary",
            self::STATE_COMPLETED => "success",
            self::STATE_INCOMPLETE => "danger",
            self::STATE_ONGOING => "info",
            self::STATE_CANCELLED => "danger"
        ];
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
            self::STATE_NSY => [
                self::STATE_ONGOING,
                self::STATE_COMPLETED,
                self::STATE_INCOMPLETE,
                self::STATE_CANCELLED
            ],
            self::STATE_ONGOING => [
                self::STATE_NSY,
                self::STATE_COMPLETED,
                self::STATE_INCOMPLETE,
                self::STATE_CANCELLED
            ],
            self::STATE_COMPLETED => [
                self::STATE_INCOMPLETE,
                self::STATE_CANCELLED
            ],
            self::STATE_INCOMPLETE => [
                self::STATE_NSY,
                self::STATE_ONGOING,
                self::STATE_COMPLETED,
                self::STATE_CANCELLED
            ],
            self::STATE_CANCELLED => [
                self::STATE_NSY,
                self::STATE_ONGOING
            ],
        ];
    }
    
    public function beforeValidate()
    {
        if ($this->isNewRecord) {

            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = User::getCurrentUser();
            }
        } else {}

        // special case where milestone is created before project
        if (strtotime($this->created_on) < strtotime($this->project->created_on)) {
            $this->created_on = $this->project->created_on;
        }
        return parent::beforeValidate();
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%pms_milestone}}';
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
                    'project_id',
                    'created_by_id',
                    'description',
                    'code'
                ],
                'required'
            ],
            [
                [
                    'project_id',
                    'state_id',
                    'type_id',
                    'currency_type_id',
                    'amount',
                    'created_by_id',
                    'is_extended',
                    'is_funded',
                    'estimated_time',
                    'actual_time',
                    'code'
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
                    'planned_start_date',
                    'planned_end_date',
                    'actual_start_date',
                    'actual_end_date',
                    'created_on',
                    'sum'
                ],
                'safe'
            ],
            [
                [
                    'planned_start_date',
                    'planned_end_date'
                ],
                'date'
            ],
            [
                [
                    'planned_start_date'
                ],
                function ($attribute, $params, $validator) {
                    if ($this->isNewRecord && $this->$attribute < date('Y-m-d')) {
                        $this->addError($attribute, 'Planned start date should not be less than from current date');
                    }
                }
            ],

            [
                [
                    'planned_end_date'
                ],
                'compare',
                'compareAttribute' => 'planned_start_date',
                'operator' => '>='
            ],
            [
                [
                    'title'
                ],
                'string',
                'max' => 128
            ],

            [
                [
                    'estimated_time'
                ],
                'integer',
                'max' => 1000,
                'min' => 10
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
                    'currency_type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Currency::class,
                'targetAttribute' => [
                    'currency_type_id' => 'id'
                ]
            ],
            [
                [
                    'project_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Project::class,
                'targetAttribute' => [
                    'project_id' => 'id'
                ]
            ],
            [
                [
                    'title'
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
            'title' => Yii::t('app', 'Title'),
            'project_id' => Yii::t('app', 'Project'),
            'description' => Yii::t('app', 'Description'),
            'planned_start_date' => Yii::t('app', 'Planned Start Date'),
            'planned_end_date' => Yii::t('app', 'Planned End Date'),
            'actual_start_date' => Yii::t('app', 'Actual Start Date'),
            'actual_end_date' => Yii::t('app', 'Actual End Date'),
            'state_id' => Yii::t('app', 'State'),
            'type_id' => Yii::t('app', 'Type'),
            'estimated_time' => Yii::t('app', 'Estimated Time'),
            'actual_time' => Yii::t('app', 'Actual Time'),
            'currency_type_id' => Yii::t('app', 'Currency Type'),
            'amount' => Yii::t('app', 'Amount'),
            'code' => Yii::t('app', 'Code'),
            'is_extended' => Yii::t('app', 'Extended'),
            'is_funded' => Yii::t('app', 'Funded'),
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

    public static function getCurrencyOptions()
    {
        return self::listData(Currency::findActive()->cache()->all());
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCurrency()
    {
        return $this->hasOne(Currency::class, [
            'id' => 'currency_type_id'
        ])->cache();
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTasks()
    {
        return $this->hasMany(Task::class, [
            'milestone_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getInvoices()
    {
        return $this->hasMany(Invoice::class, [
            'milestone_id' => 'id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::class, [
            'id' => 'project_id'
        ])->cache(60);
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

    public static function getTypeOptions()
    {
        return [
            "Fix",
            "Hourly"
        ];
    }

    public function getType()
    {
        $list = self::getTypeOptions();
        return isset($list[$this->type_id]) ? $list[$this->type_id] : 'Not Defined';
    }

    public static function getIsFundedOptions()
    {
        return [
            "No",
            "Yes"
        ];
    }

    public function getFunded()
    {
        $list = self::getIsFundedOptions();
        return isset($list[$this->is_funded]) ? $list[$this->is_funded] : 'Not Defined';
    }

    public static function getProjectOptions()
    {
        return self::listData(Project::findActive()->all());
    }

    public function getPendingTasks()
    {
        return $this->getTasks()->andWhere([
            'in',
            'state_id',
            [
                Task::STATE_INPROGRESS,
                Task::STATE_ASSIGNED,
                Task::STATE_NEW
            ]
        ]);
    }

    public static function getHasOneRelations()
    {
        $relations = [];
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['currency_type_id'] = [
            'currency',
            'Currency',
            'id'
        ];
        $relations['project_id'] = [
            'project',
            'Project',
            'id'
        ];
        return $relations;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['project_id'] = $this->project_id;
        $json['description'] = $this->description;
        $json['planned_start_date'] = $this->planned_start_date;
        $json['planned_end_date'] = $this->planned_end_date;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
        $json['estimated_time'] = $this->estimated_time;
        $json['currency_type_id'] = $this->currency_type_id;
        $json['amount'] = $this->amount;
        $json['is_extended'] = $this->is_extended;
        $json['is_funded'] = $this->is_funded;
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
            // currency
            $list = $this->currency;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['currency'] = $relationData;
            } else {
                $json['Currency'] = $list;
            }
            // project
            $list = $this->project;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['project'] = $relationData;
            } else {
                $json['Project'] = $list;
            }
        }
        return $json;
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
        if (! $this->project->isAllowed()) {
            return false;
        }
        if (! User::isAdmin() && ! $this->project->isActive()) {
            return false;
        }

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            switch ($this->state_id) {
                case self::STATE_NSY:
                    if (! User::isAdmin())
                        return false;
                    break;
                case self::STATE_COMPLETED:
                    if (User::hasRankGreaterThan(9000) && $this->getNextActive()->count() > 0) {
                        $next = $this->getNextActive()->one();
                        $this->moveActiveTasks($next);
                    }
                    $tasksCount = $this->getPendingTasks()->count();
                    if ($tasksCount > 0) {

                        $this->addError('title', 'You cannot mark the milestone completed as there is Assigned/In-progress tasks there');
                        return false;
                    }
                    if (! User::isAdmin() && $this->getInvoices()->count() == 0) {
                        $this->addError('title', 'You cannot mark the milestone completed unless payment is made.');

                        return false;
                    }
                case self::STATE_INCOMPLETE:
                    $this->actual_end_date = date('Y-m-d H:i:s');
                    if (! $this->isAllowed())
                        return false;
                    break;
                case self::STATE_ONGOING:
                    $this->actual_start_date = date('Y-m-d H:i:s');
                    break;
            }
        }

        if (empty($this->state_id) && $this->isNewRecord) {
            $this->state_id = self::STATE_NSY;
        }
        if (! User::hasRankGreaterThan(9000) && $this->project->state_id != Project::STATE_PLAN) {
            return false;
        }
        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {
            $subject = $this->getSubject();
            $content = $this->getBodyContent($old_state);
            switch ($this->state_id) {
                case self::STATE_NSY:
                    $subject = 'New Milestone : ' . $this->id . $this->title;
                    $content = 'A New Milestone[' . $this->id . ']' . $this->title . ' has been created ';
                    $this->project->sendMailToTeam($subject, $content);
                    break;
                case self::STATE_COMPLETED:
                    $this->project->sendMailToTeam($subject, $content);
                    break;
                case self::STATE_INCOMPLETE:
                    $this->project->sendMailToTeam($subject, $content);
                    break;
                case self::STATE_ONGOING:
                    $this->project->sendMailToTeam($subject, $content);
                    break;
                case self::STATE_CANCELLED:
                    $this->cancelTask();
                    break;
            }
        }
        $type = 'Created: ';
        $html = $this->linkify(null, true);
        if (! $insert) {
            $type = 'Modified: ';
            $html = $this->getChangedContent($changedAttributes) . '<br>' . $html;
        }
        EmailQueue::sendEmailToAdmins([
            'subject' => $type . $this,
            'html' => $this->getChangedContent($changedAttributes) . '<br>' . $this->linkify(null, true)
        ]);
    }

    public function getSubject()
    {
        return $this . ' :State Changed to :' . $this->getState();
    }

    public function getBodyContent($old_state)
    {
        $msg = 'Milestone: [' . $this->id . ']' . ' State Changed : from ' . $this->getStateOptions()[$old_state] . ' to ' . $this->getStateOptions()[$this->state_id];
        $msg .= $this->linkify(null, true);
        return $msg;
    }

    public function getOpenTasks()
    {
        $query = $this->getTasks()->andWhere([
            'in',
            'state_id',
            [
                Task::STATE_NEW,
                Task::STATE_INPROGRESS,
                Task::STATE_ASSIGNED
            ]
        ]);

        return $query;
    }

    public function cancelTask()
    {
        $query = $this->getOpenTasks();
        foreach ($query->each() as $model) {
            $model->state_id = Task::STATE_CLOSED;
            $model->updateAttributes([
                'state_id'
            ]);
        }
    }

    public function getControllerID()
    {
        return '/pms/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        $projects = array_keys(self::getProjectOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->code = 1;
            $model->project_id = $projects[rand(0, count($projects) - 1)];
            $model->description = $faker->text;
            $model->planned_start_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->planned_end_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->state_id = $states[rand(0, count($states) - 1)];
            $model->type_id = 0;
            $model->currency_type_id = 1;
            $model->estimated_time = 1;
            $model->amount = $faker->randomDigit;
            $model->is_extended = 1;
            $model->created_by_id = User::getCurrentUser();
            $model->save();
        }
    }

    public static function addData($count = 1)
    {
        $faker = \Faker\Factory::create();
        if (self::find()->count() != 0)
            return;
        foreach ($data as $item) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->code = 1;
            $model->project_id = 1;
            $model->description = $faker->text;
            $model->planned_start_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->planned_end_date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->state_id = self::STATE_ACTIVE;
            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->currency_type_id = $faker->text(10);
            $model->amount = $faker->text(10);
            $model->is_extended = 1;
            $model->save();
        }
    }

    public static function totalAmount($id)
    {
        $query = Milestone::find()->where([
            'project_id' => $id
        ])->cache();
        $query->where([
            'not in',
            'state_id',
            [
                self::STATE_INCOMPLETE
            ]
        ]);
        return self::getTotalAmount($query);
    }

    public static function totalEstimatedTime($id)
    {
        $query = Milestone::find()->where([
            'project_id' => $id
        ])->cache();
        return self::getTotalEstimatedTime($query);
    }

    public static function getProjectedTotal($company_id = null, $manager_id = null)
    {
        $query = self::find()->alias('t')->cache();
        $query->joinWith('project as p')->where([
            'in',
            't.state_id',
            [
                self::STATE_ONGOING,
                self::STATE_NSY
            ]
        ]);
        if ($company_id != null) {
            $query->andFilterWhere([
                'p.company_id' => $company_id
            ]);
        }
        if ($manager_id) {
            $query->andWhere([
                'p.manager_id' => $manager_id
            ]);
        }

        return self::getTotalAmount($query);
    }

    public static function getTotalAmount($query)
    {
        $total = 0;
        foreach ($query->each() as $result) {

            $total += $result->currency->getExchanged($result->amount);
        }
        return $total;
    }

    public function getTotalActualTime()
    {
        return round($this->getTasks()->sum('actual_time') / 3600);
    }

    public function getTotalPendingInProgressTime()
    {
        return round($this->getPendingTasks()->sum('actual_time') / 3600);
    }

    public function getTotalPendingTime()
    {
        return round($this->getPendingTasks()->sum('estimated_time') / 3600);
    }

    public function getActualPendingTime()
    {
        return $this->getTotalPendingTime() - $this->getTotalPendingInProgressTime();
    }

    public static function getNewMilestones($dates, $company_id = null, $is_extended = null)
    {
        $query = self::find()->alias('m')->cache();

        if (is_array($dates)) {
            $query->andWhere([
                'in',
                'DATE(m.created_on)',
                $dates
            ]);
        } else {
            $query->andWhere([
                'like',
                'DATE(m.created_on)',
                $dates
            ]);
        }
        $query->andWhere([
            'not in',
            '`m`.`state_id`',
            self::STATE_CANCELLED
        ]);
        if (isset($is_extended)) {
            $query->andWhere([
                'is_extended' => $is_extended
            ]);
        }

        if ($company_id != null) {
            $query->joinWith('project as p');
            $query->andFilterWhere([
                'p.company_id' => $company_id
            ]);
        } else {

            $query->joinWith('project as p');
            $query->andFilterWhere([
                'like',
                'p.company_id',
                \Yii::$app->user->company
            ]);
        }

        // self::logQuery($query);
        return self::getTotalAmount($query);
    }

    public static function getMilestoneAmountByState($state, $date, $company_id = null)
    {
        $query = self::find()->alias('m')->cache();
        $query->andWhere([
            'DATE(`m`.`actual_end_date`)' => $date
        ]);
        $query->andWhere([
            '`m`.`state_id`' => $state
        ]);
        $query->sum('amount');
        if ($company_id != null) {
            $query->joinWith('project as p');
            $query->andFilterWhere([
                'p.company_id' => $company_id
            ]);
        }

        return self::getTotalAmount($query);
    }

    public static function getCompletedMilestoneAmount($date, $company_id = null)
    {
        return self::getMilestoneAmountByState(self::STATE_COMPLETED, $date, $company_id);
    }

    public static function getFailedMilestoneAmount($date, $company_id = null)
    {
        return self::getMilestoneAmountByState(self::STATE_INCOMPLETE, $date, $company_id);
    }

    public function getAmountCurrency()
    {
        return Yii::$app->formatter->asCurrency($this->amount, $this->currency->name);
        // return $this->amount . ' [' . $this->currency->name . ']';
    }

    public function isAllowed()
    {
        if (User::isAdmin())
            return true;

        if ($this->project->isInTeam()) {
            return true;
        }

        if (User::hasRankGreaterThan(1000)) {
            return true;
        }
        return false;
    }

    public function getReleases()
    {
        return ReleaseSheetItem::find()->where([
            'milestone_id' => $this->id
        ])->orderBy('release_date DESC');
    }

    public function getEstimatedTime()
    {
        return Yii::$app->formatter->asHours($this->estimated_time);
    }

    public function getMilestones()
    {
        return $this->hasMany(self::class, [
            'project_id' => 'project_id'
        ]);
    }

    public function getNextActive()
    {
        return $this->getMilestones()
            ->andWhere([
            'in',
            'state_id',
            [
                self::STATE_ONGOING
            ]
        ])
            ->andWhere([
            '>',
            'code',
            $this->code
        ])
            ->orderBy('code DESC');
    }

    protected function processFeed($insert, $changedAttributes)
    {
        if ($insert)
            $msg = 'Create new ' . $this->label();
        else {
            $msg = 'Modified ' . $this->label();

            $msg .= ' ' . $this->getChangedContent($changedAttributes);
        }

        if ($this->hasAttribute('id')) {
            $this->updateFeeds($msg);
        }
    }

    public function getActualTime()
    {
        return round($this->getTasks()->sum('actual_time') / 3600);
    }

    /**
     * Returns whether the milestone is delayed or not
     *
     * @return boolean
     */
    public function isDelayed()
    {
        if (! empty($this->estimated_time)) {
            if ($this->getActualTime() > $this->estimated_time) {
                return true;
            }
        }
        return false;
    }

    public function isActive()
    {
        return in_array($this->state_id, [
            self::STATE_NSY,
            self::STATE_ONGOING
        ]);
    }

    public function updateActualTime()
    {
        $this->actual_time = (int) $this->getTasks()->sum('actual_time');
        self::log($this . ': time: ' . $this->actual_time);
        $this->updateAttributes([
            'actual_time'
        ]);
    }

    public function getInvoiceStatus()
    {
        $queryTotal = $this->getInvoices()->andWhere([
            'not in',
            'state_id',
            [
                Invoice::STATE_CANCELLED
            ]
        ]);

        $total = Invoice::getTotalAmount($queryTotal);

        $queryPaid = $this->getInvoices()->andWhere([
            'in',
            'state_id',
            [
                Invoice::STATE_PAID
            ]
        ]);

        $paid = Invoice::getTotalAmount($queryPaid);

        return 'Invoices => Total:' . $total . ' => Paid:' . $paid;
    }

    public function moveActiveTasks($next)
    {
        foreach ($this->getPendingTasks()->each() as $task) {
            $task->milestone_id = $next->id;
            $task->updateAttributes([
                'milestone_id'
            ]);
        }
    }

    public function markInProgress()
    {
        $this->updateActualTime();
        if ($this->state_id == Milestone::STATE_NSY) {
            $this->state_id = Milestone::STATE_ONGOING;
            $this->save();
        }
    }
}
