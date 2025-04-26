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
namespace app\modules\pms\models;

use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use Yii;

/**
 * This is the model class for table "tbl_pms_meeting".
 *
 * @property integer $id
 * @property string $title
 * @property string $description
 * @property integer $project_id
 * @property string $date
 * @property integer $room_id
 * @property integer $priority_id
 * @property integer $client_id
 * @property string $start_date
 * @property string $end_date
 * @property integer $state_id
 * @property integer $type_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property User $createdBy
 * @property Project $project
 */
class Meeting extends \app\components\TActiveRecord
{

    const PRIORITY_MEDIUM = 0;

    const PRIORITY_LOW = 1;

    const PRIORITY_HIGH = 2;

    const PRIORITY_CRITICAL = 3;

    const MEETING_CLIENT = 1;

    const MEETING_INTERNAL = 2;

    public function __toString()
    {
        return (string) 'Meeting: ' . $this->title . ' for : ' . $this->project;
    }

    public static function getProjectOptions()
    {
        if (User::hasRankGreaterThan(9000)) {
            return self::listData(Project::findActive()->all());
        }
        return self::listData(Project::getMy()->all());
    }

    public static function getRoomOptions()
    {
        return [
            "ConferenceRoom",
            "MeetingRoom1",
            "MeetingRoom2",
            "MeetingRoom3"
        ];
    }

    public function getRoom()
    {
        $list = self::getRoomOptions();
        return isset($list[$this->room_id]) ? $list[$this->room_id] : 'Not Defined';
    }

    public static function getPriorityOptions()
    {
        return [
            self::PRIORITY_MEDIUM => "Medium",
            self::PRIORITY_LOW => "Low",
            self::PRIORITY_HIGH => "High",
            self::PRIORITY_CRITICAL => "Critical"
        ];
    }

    public function getPriority()
    {
        $list = self::getPriorityOptions();
        return isset($list[$this->priority_id]) ? $list[$this->priority_id] : 'Not Defined';
    }

    public static function getMeetingOptions()
    {
        return [
            self::MEETING_CLIENT => "Client",
            self::MEETING_INTERNAL => "Internal"
        ];
    }

    public function getMeeting()
    {
        $list = self::getMeetingOptions();
        return isset($list[$this->client_id]) ? $list[$this->client_id] : 'Not Defined';
    }

    const STATE_NEW = 0;

    const STATE_SCHEDULED = 1;

    const STATE_COMPLETED = 2;

    const STATE_CANCELLED = 3;

    const STATE_ESCALATED = 4;

    const STATE_INPROGRESS = 5;

    const TYPE_REVIEW = 0;

    const TYPE_PLANNING = 1;

    const TYPE_CLIENT_UPDATES = 2;

    public static function getStateOptions()
    {
        return [
            self::STATE_NEW => "New",
            self::STATE_SCHEDULED => "Scheduled",
            self::STATE_INPROGRESS => "In-Progress",
            self::STATE_COMPLETED => "Completed",
            self::STATE_CANCELLED => "Cancelled",
            self::STATE_ESCALATED => "Escalated"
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
            self::STATE_NEW => "secondary",
            self::STATE_SCHEDULED => "success",
            self::STATE_INPROGRESS => "primary",
            self::STATE_COMPLETED => "info",
            self::STATE_CANCELLED => "danger",
            self::STATE_ESCALATED => "danger"
        ];
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_NEW => [
                self::STATE_INPROGRESS,
                self::STATE_SCHEDULED,
                self::STATE_CANCELLED,
                self::STATE_ESCALATED
            ],
            self::STATE_INPROGRESS => [
                self::STATE_SCHEDULED,
                self::STATE_CANCELLED,
                self::STATE_ESCALATED,
                self::STATE_COMPLETED
            ],
            self::STATE_SCHEDULED => [
                self::STATE_CANCELLED,
                self::STATE_ESCALATED,
                self::STATE_COMPLETED
            ],
            self::STATE_COMPLETED => [
                self::STATE_CANCELLED,
                self::STATE_ESCALATED,
                self::STATE_NEW
            ],
            self::STATE_CANCELLED => [
                self::STATE_ESCALATED,
                self::STATE_NEW
            ],
            self::STATE_ESCALATED => [
                self::STATE_CANCELLED,
                self::STATE_NEW
            ]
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

    public static function getTypeOptions()
    {
        return [
            "Review",
            "Planning",
            "Client Updates"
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
        return '{{%pms_meeting}}';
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
                    'description',
                    'project_id',
                    'date',
                    'room_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'description'
                ],
                'string'
            ],
            [
                [
                    'project_id',
                    'room_id',
                    'priority_id',
                    'state_id',
                    'type_id',
                    'created_by_id',
                    'client_id'
                ],
                'integer'
            ],
            [
                [
                    'date',
                    'start_date',
                    'end_date',
                    'created_on',
                    'client_id'
                ],
                'safe'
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
                'targetClass' => User::class,
                'targetAttribute' => [
                    'created_by_id' => 'id'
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
            'description' => Yii::t('app', 'Description'),
            'project_id' => Yii::t('app', 'Project'),
            'date' => Yii::t('app', 'Date'),
            'room_id' => Yii::t('app', 'Room'),
            'priority_id' => Yii::t('app', 'Priority'),
            'client_id' => Yii::t('app', 'Client'),
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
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
        return $this->hasOne(User::class, [
            'id' => 'created_by_id'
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
        $relations['project_id'] = [
            'project',
            'Project',
            'id'
        ];
        return $relations;
    }

    public function getActualTime()
    {
        if ($this->state_id == self::STATE_COMPLETED) {
            $meeting_time = abs(strtotime($this->end_date) - strtotime($this->start_date));
            return Yii::$app->formatter->asHours($meeting_time);
        }
        return null;
    }

    public function beforeDelete()
    {
        if (! parent::beforeDelete()) {
            return false;
        }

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

        if (! $this->project->isAllowed()) {
            return false;
        }
        if (! $this->project->isNotClosed()) {
            return false;
        }

        $old_state = isset($this->oldAttributes['state_id']) ? $this->oldAttributes['state_id'] : $this->state_id;
        if ($old_state != $this->state_id) {

            switch ($this->state_id) {
                case self::STATE_INPROGRESS:
                    $this->start_date = date("Y-m-d H:i:s");
                    break;
                case self::STATE_COMPLETED:
                    $this->end_date = date("Y-m-d H:i:s");
                    break;
            }
        }

        return true;
    }

    public function getBodyContent($old_state)
    {
        $msg = ' State Changed from : ' . $this->getStateOptions()[$old_state] . ' to : ' . $this->getStateOptions()[$this->state_id];
        if ($this->state_id == Task::STATE_NEW) {
            $msg = 'New Meeting Created : ' . $this->id . ': ' . $this->title;
        }
        $msg .= $this->linkify(null, true);
        $html = TEmailTemplateHelper::renderFile('@app/modules/pms/template/meeting.php', [
            'model' => $this,
            'content' => $msg
        ]);

        return $html;
    }

    public function getSubject()
    {
        $subject = 'Meeting:' . $this;
        return $subject;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

        if (! defined('MIGRATION_IN_PROGRESS') && ($insert || $old_state != $this->state_id)) {
            $sub = $this->getSubject();
            $content = $this->getBodyContent($old_state);

            foreach ($this->project->getTeamListQuery()->each() as $user) {
                EmailQueue::add([
                    'model' => $this,
                    'to' => $user->email,
                    'subject' => $sub,
                    'html' => $content
                ], true);
            }
            // $this->updateHistory($sub);
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['description'] = $this->description;
        $json['project_id'] = $this->project_id;
        $json['date'] = $this->date;
        $json['room_id'] = $this->room_id;
        $json['priority_id'] = $this->priority_id;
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
            // project
            $list = $this->project;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['project'] = $relationData;
            } else {
                $json['project'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/pms/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->description = $faker->text;
            $model->project_id = 1;
            $model->date = $faker->dateTime($max = 'now', $timezone = null);
            $model->room_id = 1;
            $model->priority_id = 1;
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

            $model->title = isset($item['title']) ? $item['title'] : $faker->text(10);

            $model->description = isset($item['description']) ? $item['description'] : $faker->text;

            $model->project_id = isset($item['project_id']) ? $item['project_id'] : 1;

            $model->date = isset($item['date']) ? $item['date'] : $faker->dateTime($max = 'now', $timezone = null);

            $model->room_id = isset($item['room_id']) ? $item['room_id'] : 1;

            $model->priority_id = isset($item['priority_id']) ? $item['priority_id'] : 1;
            $model->state_id = self::STATE_ACTIVE;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->save();
        }
    }

    public function isAllowed()
    {
        if (User::hasRankGreaterThan(9000))
            return true;

        if (User::hasRankGreaterThan(1000) && $this->createdBy->type_id == Yii::$app->user->identity->type_id)
            return true;

        if ($this->project->manager_id == Yii::$app->user->identity->id)
            return true;

        if ($this->hasAttribute('created_by_id')) {
            return ($this->created_by_id == Yii::$app->user->id);
        }
        return false;
    }

    public function sendReminderToManager()
    {
        $sub = 'Reminder : ' . $this;
        $content = TEmailTemplateHelper::renderFile('@app/modules/pms/template/meeting-reminder.php', [
            'model' => $this,
            'user' => $this->project->manager->full_name
        ]);
        EmailQueue::add([
            'to' => $this->project->manager->email,
            'subject' => $sub,
            'html' => $content
        ], true);
    }

    public function sendReminderToTeam()
    {
        $sub = 'Reminder : ' . $this;
        $content = TEmailTemplateHelper::renderFile('@app/modules/pms/template/meeting-reminder.php', [
            'model' => $this,
            'user' => 'Team'
        ]);

        foreach ($this->project->getTeamListQuery()->each() as $user) {
            EmailQueue::add([
                'to' => $user->email,
                'subject' => $sub,
                'html' => $content
            ], true);
        }
    }
}
