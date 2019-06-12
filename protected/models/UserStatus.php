<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 */

/**
 * This is the model class for table "tbl_user_status".
 *
 * @property integer $id
 * @property string $date
 * @property string $work_done
 * @property string $work_pending
 * @property integer $work_time
 * @property string $extra_work
 * @property integer $extra_time
 * @property integer $final_time
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 */
namespace app\models;

use app\modules\pms\models\Project;
use app\modules\pms\models\Task;
use Yii;
use app\modules\pms\models\Timer;

class UserStatus extends \app\components\TActiveRecord
{

    public function __toString()
    {
        return (string) $this->date;
    }

    const STATE_DRAFT = 0;

    const STATE_SUBMITTED = 1;

    const STATE_APPROVED = 2;

    const STATE_REJECTED = 3;

    public static function getStateOptions()
    {
        return [
            self::STATE_DRAFT => "Draft",
            self::STATE_SUBMITTED => "Submitted",
            self::STATE_APPROVED => "Approved",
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
            self::STATE_DRAFT => "default",
            self::STATE_SUBMITTED => "success",
            self::STATE_APPROVED => "primary",
            self::STATE_REJECTED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'label label-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getActionOptions()
    {
        return [
            self::STATE_DRAFT => "Draft",
            self::STATE_SUBMITTED => "Submitted",
            self::STATE_APPROVED => "Approved",
            self::STATE_REJECTED => "Rejected"
        ];
    }

    public static function getTypeOptions()
    {
        return [
            "TYPE1",
            "TYPE2",
            "TYPE3"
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
        return '{{%user_status}}';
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
                    'date',
                    'work_done',
                    'created_by_id',
                    'work_time',
                ],
                'required'
            ],
            [
                [
                    'date',
                    'created_on',
                    'final_time'
                ],
                'safe'
            ],
            [
                [

                    'work_done',
                    'work_pending',
                    'extra_work'
                ],
                'string'
            ],
            [
                [

                    'state_id',
                    'type_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'final_time'
                ],
                'validateExtraWork'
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
            'date' => Yii::t('app', 'Date'),
            'work_done' => Yii::t('app', 'Work Done'),
            'work_pending' => Yii::t('app', 'Work Pending'),
            'work_time' => Yii::t('app', 'Work Time'),
            'extra_work' => Yii::t('app', 'Extra Work'),
            'extra_time' => Yii::t('app', 'Extra Time'),
            'final_time' => Yii::t('app', 'Final Time'),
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

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
            return false;
        }
        // TODO : start here
        return parent::beforeDelete();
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
        $json['date'] = $this->date;
        $json['work_done'] = $this->work_done;
        $json['work_pending'] = $this->work_pending;
        $json['work_time'] = $this->work_time;
        $json['extra_work'] = $this->extra_work;
        $json['extra_time'] = $this->extra_time;
        $json['final_time'] = $this->final_time;
        $json['state_id'] = $this->state_id;
        $json['type_id'] = $this->type_id;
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
                $json['createdBy'] = $list;
            }
        }
        return $json;
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->date = $faker->date($format = 'Y-m-d', $max = 'now');
            $model->work_done = $faker->text;
            $model->work_pending = $faker->text;
            $model->work_time = $faker->text(10);
            $model->extra_work = $faker->text;
            $model->extra_time = $faker->text(10);
            $model->final_time = $faker->text(10);
            $model->state_id = $states[rand(0, count($states))];
            $model->type_id = 0;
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

            $model->date = isset($item['date']) ? $item['date'] : $faker->date($format = 'Y-m-d', $max = 'now');

            $model->work_done = isset($item['work_done']) ? $item['work_done'] : $faker->text;

            $model->work_pending = isset($item['work_pending']) ? $item['work_pending'] : $faker->text;

            $model->work_time = isset($item['work_time']) ? $item['work_time'] : $faker->text(10);

            $model->extra_work = isset($item['extra_work']) ? $item['extra_work'] : $faker->text;

            $model->extra_time = isset($item['extra_time']) ? $item['extra_time'] : $faker->text(10);

            $model->final_time = isset($item['final_time']) ? $item['final_time'] : $faker->text(10);
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->save();
        }
    }

    public function getMinutes($times)
    {
        return (strtotime($times) - strtotime('TODAY'));
    }

    public function getWorkTime()
    {
        return gmdate("H:i:s", $this->work_time);
    }

    public function getExtraTime()
    {
        return gmdate("H:i:s", $this->extra_time);
    }

    public function getFinalTime()
    {
        return gmdate("H:i:s", $this->final_time);
    }

    public function validateExtraWork($attribute)
    {
        // TODO:start here
        $max_time = strtotime("08:30:00") - strtotime("TODAY");
        $work_time = $this->work_time;

        /*
         * if ($this->extra_time != null) {
         * $this->addError('extra_time', 'You have already completed your working hours. So, you cannot add extra time.');
         * }
         */

        if ($this->extra_work != null) {
            $this->addError('extra_work', 'You have already completed your working hours. So, you cannot add extra work.');
        } else {

            /*
             * if ($this->final_time == 0) {
             * $this->addError('final_time', 'Working hours ( Work Time + Extra Time ) should not be 0:00');
             * }
             */

            if ($this->final_time > $max_time) {
                $this->addError('final_time', ('Working hours ( Work Time + Extra Time ) should not be greater than ' . gmdate("H:i", $max_time)));
            } else {

                if (($this->extra_time != null && $this->extra_time != 0) && $this->extra_work == null) {
                    $this->addError('extra_work', 'Please mention extra work done for ' . $this->getMinutes($this->extra_time));
                }

                if (($this->extra_time == null || $this->extra_time == 0) && $this->extra_work != null) {
                    $this->addError('extra_time', 'Extra time cannot be 0:00 for extra work done');
                }
            }
        }
    }

    public function getTasks()
    {
        $tasks = [];
        $ids = [];
        $projects = Project::find()->andWhere([
            'client_id' => '1'
        ]);
        $projects->andWhere([
            'in',
            'state_id',
            Project::STATE_DEV,
            Project::STATE_MAINTANCE
        ]);
       
        if ($projects->count() > 0 ) {
            foreach ($projects->each() as $project) {
                $ids[] = $project->id;
            }
        }
      
        $query = Task::find();
        $query->andWhere([
            'assign_to_id' => $this->created_by_id
        ]);
        $query->andWhere([
            'in',
            'project_id',
            $ids
        ]);
        $query->andWhere([
            'in',
            'state_id',
            Task::STATE_ASSIGNED,
            Task::STATE_INPROGRESS
        ]);
   
        $tasks = $query;
        $html = '';
        if ($tasks->count() > 0) {
            $html .= '<h4> Tasks </h4>';
            $html .= '<ul>';
            foreach ($tasks->each() as $task) {
                $end_date = strtotime($task->end_date);
                $badge = "Running";
                $badge = $task->getTimerStatus();
                if ($task->hasAttribute('project_id')) {
                    if ($end_date <= time()) {
                        $html .= '<li>' . "&nbsp;<span class='label label-danger'> Delayed </span>" . $task->linkify() . ' [' . $task->type  . '] ' . ' - ' . $task->project->title . ' ' . $badge . '</li>';
                    } else {
                        $html .= '<li>' . $task->linkify() . ' [' . $task->type . '] ' . ' - ' . $task->project->title. ' ' . $badge . '</li>';
                    }
                    
                } else {
                    if ($end_date <= time()) {
                        $html .= '<li>' . $task->linkify() . ' ' . $badge . "&nbsp;<span class='label label-danger'> Delayed </span>" . '</li>';
                    } else {
                        $html .= '<li>' . $task->linkify() . ' ' . $badge . '</li>';
                    }
                   
                }
            }
            $html .= '</ul>';
        }

        return $html;
    }
}

