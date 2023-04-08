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
namespace app\modules\helpdesk\models;

use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;
use app\modules\notification\models\Notification;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\Html;

/**
 * This is the model class for table "tbl_helpdesk_permission".
 *
 * @property integer $id
 * @property string $title
 * @property string $description
 * @property integer $helpdesk_id
 * @property integer $type_id
 * @property integer $state_id
 * @property string $conclusion
 * @property integer $priority_id
 * @property string $planned_start_date
 * @property string $planned_end_date
 * @property string $start_date
 * @property string $end_date
 * @property string $expired_date
 * @property string $created_on
 * @property integer $assign_to_id
 * @property integer $created_by_id === Related data ===
 * @property User $assignTo
 * @property User $createdBy
 * @property Type $helpdesk
 * @property TicketType $type
 */
class Permission extends \app\components\TActiveRecord
{

    public function __toString()
    {
        $str = (string) 'Permission-' . $this->id . ':' . $this->title . ' [' . $this->getPriority() . '] ';
        if ($this->planned_end_date) {
            $str .= '  [' . date('Y-m-d', strtotime($this->planned_end_date)) . '] ';
        }
        return $str;
    }

    public static function getHelpdeskOptions()
    {
        return self::listData(Type::findActive()->all());
    }

    public static function getTypeOptions()
    {
        return self::listData(TicketType::findActive()->all());
    }

    const STATE_NEW = 0;

    const STATE_ASSIGNED = 1;

    const STATE_INPROGRESS = 2;

    const STATE_UNDERREVIEW = 3;

    const STATE_HOLD = 4;

    const STATE_FIXED = 5;

    const STATE_REJECTED = 6;

    public static function getStateOptions()
    {
        return [
            self::STATE_NEW => "New",
            self::STATE_ASSIGNED => "Assigned",
            self::STATE_INPROGRESS => "InProgress",
            self::STATE_UNDERREVIEW => "In-review",
            self::STATE_HOLD => "Hold",
            self::STATE_FIXED => "Closed",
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
            self::STATE_NEW => "secondary",
            self::STATE_ASSIGNED => "success",
            self::STATE_INPROGRESS => "primary",
            self::STATE_UNDERREVIEW => "secondary",
            self::STATE_HOLD => "warning",
            self::STATE_FIXED => "success",
            self::STATE_REJECTED => "danger"
        ];
        return isset($list[$this->state_id]) ? \yii\helpers\Html::tag('span', $this->getState(), [
            'class' => 'badge badge-' . $list[$this->state_id]
        ]) : 'Not Defined';
    }

    public static function getStateWorkflow()
    {
        return [
            self::STATE_NEW => [
                self::STATE_ASSIGNED,
                self::STATE_REJECTED
            ],
            self::STATE_ASSIGNED => [
                self::STATE_INPROGRESS,
                self::STATE_HOLD,
                self::STATE_REJECTED
            ],
            self::STATE_INPROGRESS => [
                self::STATE_UNDERREVIEW,
                self::STATE_HOLD,
                self::STATE_REJECTED
            ],
            self::STATE_UNDERREVIEW => [
                self::STATE_FIXED,
                self::STATE_ASSIGNED,
                self::STATE_REJECTED
            ],
            self::STATE_FIXED => [
                self::STATE_ASSIGNED,
                self::STATE_REJECTED
            ],
            self::STATE_HOLD => [
                self::STATE_ASSIGNED,
                self::STATE_REJECTED
            ],
            self::STATE_REJECTED => [
                self::STATE_ASSIGNED,
                self::STATE_REJECTED
            ]
        ];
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

    public static function getPriorityOptions()
    {
        return [
            "Medium",
            "Low",
            "High",
            "Critical"
        ];
    }

    public function getPriority()
    {
        $list = self::getPriorityOptions();
        return isset($list[$this->priority_id]) ? $list[$this->priority_id] : 'Not Defined';
    }

    public function getAssignToOptions()
    {
        return self::listData($this->helpdesk->type->users);
    }

    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            if (empty($this->planned_start_date)) {
                $this->planned_start_date = date('Y-m-d');
            }
            if (empty($this->planned_end_date)) {
                $this->planned_end_date = date('Y-m-d');
            }
            if (empty($this->expired_date)) {
                $this->expired_date = date('Y-m-d');
            }
            if (empty($this->created_on)) {
                $this->created_on = date('Y-m-d H:i:s');
            }
            if (empty($this->actual_time)) {
                $this->actual_time = 0;
            }
            if (empty($this->created_by_id)) {
                $this->created_by_id = self::getCurrentUser();
            }
        } else {
            if (empty($this->planned_start_date)) {
                $this->planned_start_date = date('Y-m-d', strtotime($this->start_date));
            }
            if (empty($this->planned_end_date)) {
                $this->planned_end_date = date('Y-m-d', strtotime($this->end_date));
            }
        }
        if (empty($this->assign_to_id)) {
            $this->assign_to_id = $this->getManagerId();
        }
        return parent::beforeValidate();
    }

    public function getManagerId()
    {
        if (! $this->helpdesk->manager->isActive()) {
            $this->helpdesk->manager_id = self::getCurrentUser();
            $this->helpdesk->save();
        }
        return $this->helpdesk->manager_id;
    }

    /**
     *
     * @inheritdoc
     */
    public static function tableName()
    {
        return '{{%helpdesk_permission}}';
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
                    'helpdesk_id',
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
                    'helpdesk_id',
                    'type_id',
                    'state_id',
                    'priority_id',
                    // 'assign_to_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'title'
                ],
                'unique',
                'targetAttribute' => [
                    'title',
                    'created_by_id'
                ]
            ],
            [
                [
                    'planned_start_date',
                    'planned_end_date',
                    'start_date',
                    'end_date',
                    'expired_date',
                    'created_on',
                    'assign_to_id'
                ],
                'safe'
            ],
            [
                [
                    'title',
                    'conclusion'
                ],
                'string',
                'max' => 256
            ],
            [
                'conclusion',
                'app\components\validators\TKeywordValidator'
            ],
            [
                [
                    'conclusion'
                ],
                'required',
                'on' => "conclusion"
            ],
            [
                [
                    'assign_to_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::className(),
                'targetAttribute' => [
                    'assign_to_id' => 'id'
                ]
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
                    'helpdesk_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Type::className(),
                'targetAttribute' => [
                    'helpdesk_id' => 'id'
                ]
            ],
            [
                [
                    'type_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => TicketType::className(),
                'targetAttribute' => [
                    'type_id' => 'id'
                ]
            ],
            [
                [
                    'title',
                    'conclusion'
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
            'description' => Yii::t('app', 'Description'),
            'helpdesk_id' => Yii::t('app', 'Helpdesk'),
            'type_id' => Yii::t('app', 'Type'),
            'state_id' => Yii::t('app', 'State'),
            'conclusion' => Yii::t('app', 'Conclusion'),
            'priority_id' => Yii::t('app', 'Priority'),
            'planned_start_date' => Yii::t('app', 'Planned Start Date'),
            'planned_end_date' => Yii::t('app', 'Planned End Date'),
            'start_date' => Yii::t('app', 'Start Date'),
            'end_date' => Yii::t('app', 'End Date'),
            'expired_date' => Yii::t('app', 'Expiring On'),
            'created_on' => Yii::t('app', 'Created On'),
            'assign_to_id' => Yii::t('app', 'Assign To'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssignTo()
    {
        return $this->hasOne(User::className(), [
            'id' => 'assign_to_id'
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
    public function getHelpdesk()
    {
        return $this->hasOne(Type::className(), [
            'id' => 'helpdesk_id'
        ]);
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getType()
    {
        return $this->hasOne(TicketType::className(), [
            'id' => 'type_id'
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
        $relations['assign_to_id'] = [
            'assignTo',
            'User',
            'id'
        ];
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        $relations['helpdesk_id'] = [
            'helpdesk',
            'Type',
            'id'
        ];
        $relations['type_id'] = [
            'type',
            'TicketType',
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
            switch ($this->state_id) {
                case self::STATE_FIXED:
                    if (! (User::isAdmin() || $this->createdBy->isSelf() || $this->helpdesk->manager->isSelf())) {
                        return false;
                    }
                    break;
                case self::STATE_NEW:
                    return false;
                    break;
                case self::STATE_ASSIGNED:
                    if ($this->createdBy->isSelf()) {
                        return false;
                    }
                    break;
                case self::STATE_INPROGRESS:
                    if (! $this->assignTo->isSelf()) {
                        return false;
                    }
                    break;
                case self::STATE_UNDERREVIEW:
                    if (empty($this->conclusion)) {
                        Yii::$app->response->redirect($this->getUrl('conclusion'))
                            ->send();
                        return false;
                    }
                    break;
                case self::STATE_HOLD:
                    break;
                case self::STATE_REJECTED:
                    break;
            }
        }
        // TODO : start here

        return true;
    }

    public function getSubject()
    {
        $subject = $this . ' :State Changed to ' . $this->getState();
        return $subject;
    }

    public function getBodyContent($old_state)
    {
        $msg = '  State Changed : from ' . $this->getStateOptions()[$old_state] . ' to ' . $this->getStateOptions()[$this->state_id];
        $msg .= $this->linkify();
        return $msg;
    }

    public function afterSave($insert, $changedAttributes)
    {
        $old_state = isset($changedAttributes['state_id']) ? $changedAttributes['state_id'] : $this->state_id;

        if ($insert || $old_state != $this->state_id) {
            $sub = $this->getSubject();
            $content = $this->getBodyContent($old_state);

            switch ($this->state_id) {
                case self::STATE_NEW:
                    $this->mailSendToAssignedUser($sub, $content);
                    $this->mailSendToAssignUser($sub, $content);
                    break;
                case self::STATE_ASSIGNED:
                    $this->userMail($sub);
                    break;
                case self::STATE_INPROGRESS:
                    break;
                case self::STATE_UNDERREVIEW:
                    break;
                case self::STATE_HOLD:
                    break;
                case self::STATE_FIXED:
                    break;
                case self::STATE_REJECTED:
                    $this->rejectedPermissionMailToUser($sub, $content);
                    break;
            }
            // $this->updateHistory($sub);
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function mailSendToAssignedUser($sub, $content)
    {
        $message = TEmailTemplateHelper::renderFile('@app/modules/helpdesk/template/user.php', [
            'model' => $this
        ]);
        if (! empty($message)) {
            $email = User::find()->where([
                'id' => $this->assign_to_id
            ])->one();

            $to_mail = $email->email;
            EmailQueue::add([
                'from' => yii::$app->user->identity->email,
                'to' => $to_mail,
                'subject' => $sub,
                'html' => $message
            ], true);
        }
    }

    public function rejectedPermissionMailToUser($sub, $content)
    {
        $message = TEmailTemplateHelper::renderFile('@app/modules/helpdesk/template/rejected.php', [
            'model' => $this
        ]);
        if (! empty($message)) {
            $email = User::find()->where([
                'id' => $this->created_by_id
            ])->one();

            $to_mail = $email->email;
            EmailQueue::add([
                'from' => yii::$app->user->identity->email,
                'to' => $to_mail,
                'subject' => $sub,
                'html' => $message
            ], true);
        }
    }

    public function userMail($sub)
    {
        // $sub = 'Permission Based Ticket is Created';
        $message = TEmailTemplateHelper::renderFile('@app/modules/helpdesk/template/ticket.php', [
            'model' => $this
        ]);

        Notification::create([
            'to_user_id' => $this->assignTo->id,
            'created_by_id' => yii::$app->user->id,
            'model' => $this,
            'title' => $sub,
            'html' => $message
        ], true);
    }

    public function mailSendToAssignUser($sub, $content)
    {
        $message = TEmailTemplateHelper::renderFile('@app/modules/helpdesk/template/ticket.php', [
            'model' => $this
        ]);

        $email = User::find()->where([
            'id' => $this->created_by_id
        ])->one();

        $to_mail = $email->email;
        EmailQueue::add([
            'from' => yii::$app->user->identity->email,
            'to' => $to_mail,
            'subject' => $sub,
            'html' => $message
        ], true);
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['title'] = $this->title;
        $json['description'] = $this->description;
        $json['helpdesk_id'] = $this->helpdesk_id;
        $json['type_id'] = $this->type_id;
        $json['state_id'] = $this->state_id;
        $json['conclusion'] = $this->conclusion;
        $json['priority_id'] = $this->priority_id;
        $json['start_date'] = $this->start_date;
        $json['end_date'] = $this->end_date;
        $json['expired_date'] = $this->expired_date;
        $json['created_on'] = $this->created_on;
        $json['assign_to_id'] = $this->assign_to_id;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
            // assignTo
            $list = $this->assignTo;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['assignTo'] = $relationData;
            } else {
                $json['assignTo'] = $list;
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
            // helpdesk
            $list = $this->helpdesk;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['helpdesk'] = $relationData;
            } else {
                $json['helpdesk'] = $list;
            }
            // type
            $list = $this->type;

            if (is_array($list)) {
                $relationData = [];
                foreach ($list as $item) {
                    $relationData[] = $item->asJson();
                }
                $json['type'] = $relationData;
            } else {
                $json['type'] = $list;
            }
        }
        return $json;
    }

    public function getControllerID()
    {
        return '/helpdesk/' . parent::getControllerID();
    }

    public static function addTestData($count = 1)
    {
        $faker = \Faker\Factory::create();
        $states = array_keys(self::getStateOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();

            $model->title = $faker->text(10);
            $model->description = $faker->text;
            $model->helpdesk_id = 1;
            $model->type_id = 0;
            $model->state_id = $states[rand(0, count($states))];
            $model->conclusion = $faker->text(10);
            $model->priority_id = 1;
            $model->start_date = $faker->dateTime($max = 'now', $timezone = null);
            $model->end_date = $faker->dateTime($max = 'now', $timezone = null);
            $model->expired_date = $faker->dateTime($max = 'now', $timezone = null);
            $model->assign_to_id = 1;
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

            $model->helpdesk_id = isset($item['helpdesk_id']) ? $item['helpdesk_id'] : 1;

            $model->type_id = isset($item['type_id']) ? $item['type_id'] : 0;
            $model->state_id = self::STATE_ACTIVE;

            $model->conclusion = isset($item['conclusion']) ? $item['conclusion'] : $faker->text(10);

            $model->priority_id = isset($item['priority_id']) ? $item['priority_id'] : 1;

            $model->start_date = isset($item['start_date']) ? $item['start_date'] : $faker->dateTime($max = 'now', $timezone = null);

            $model->end_date = isset($item['end_date']) ? $item['end_date'] : $faker->dateTime($max = 'now', $timezone = null);

            $model->expired_date = isset($item['expired_date']) ? $item['expired_date'] : $faker->dateTime($max = 'now', $timezone = null);

            $model->assign_to_id = isset($item['assign_to_id']) ? $item['assign_to_id'] : 1;
            if (! $model->save()) {
                self::log($model->getErrorsString());
            }
        }
    }

    public function isAllowed($manager = false)
    {
        if (User::hasRankGreaterThan(10000)) {
            return true;
        }
        if ($this->created_by_id == Yii::$app->user->id) {
            return true;
        }

        if ($this->assign_to_id == Yii::$app->user->id) {
            return true;
        }
        if ($this->helpdesk->manager_id == Yii::$app->user->id) {
            return true;
        }

        if (User::hasRankGreaterThan(5000) && Yii::$app->user->identity->isManagedUser($this->created_by_id)) {
            return true;
        }
        if (User::hasDepartment($this->helpdesk->title)) {
            return true;
        }

        if ($this->isWorkflowAllowed()) {
            return true;
        }
        return false;
    }

    public static function getMy($user_id = null)
    {
        if ($user_id == null) {
            $user_id = \Yii::$app->user->id;
        }
        $query = self::find();
        $query->andWhere([
            'assign_to_id' => $user_id
        ]);

        return $query;
    }

    public static function getMyProvider()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => self::getMy()
        ]);
        return $dataProvider;
    }

    public function getTimerStatus()
    {
        $timer = Timer::find()->where([
            'helpdesk_id' => $this->id,
            'state_id' => Timer::STATE_START
        ])->one();
        if ($timer != null) {
            return Html::tag('span', 'Running', [
                'class' => 'badge badge-warning'
            ]);
        }
        return false;
    }

    public function isDelayed()
    {
        $now = strtotime(date('Y-m-d H:i:s'));
        $end = strtotime('+1 hour', strtotime($this->created_on));
        if ($now > $end && ! (in_array($this->state_id, [
            self::STATE_FIXED,
            self::STATE_UNDERREVIEW
        ]))) {
            return true;
        }
        return false;
    }

    public static function getTodoPermission($user_id, $absolute)
    {
        $data = self::getMy($user_id);
        $data->andWhere([
            'in',
            'state_id',
            [
                Permission::STATE_ASSIGNED,
                Permission::STATE_NEW,
                Permission::STATE_INPROGRESS
            ]
        ]);
        $data->andWhere([
            '<=',
            'planned_start_date',
            date('Y-m-d')
        ]);
        $html = '';
        if ($data->count()) {
            $html .= '<h4> Permission </h4>';
            $html .= '<ul>';
            foreach ($data->each() as $permission) {
                $badge = $permission->getTimerStatus();
                $html .= '<li  title="' . $permission->title . '">';
                $date = date('Y-m-d', strtotime($permission->planned_end_date));
                if ($permission->isDelayed()) {
                    $html .= "<span class='badge badge-danger'> Delayed </span> &nbsp;";
                }
                $html .= $permission->linkify('Permission -' . $permission->id, $absolute) . ' [' . $permission->type . '] ' . ' - ' . $permission->title . ' [ ' . $permission->getPriority() . '] ' . ' [' . $date . '] ' . ' ] ' . $badge . $permission->getStateBadge();
            }

            $html .= '<li>';
            $html .= '</ul>';
        }

        return $html;
    }

    public function getPermissions()
    {
        $query = self::find()->alias('l')->where([
            'created_by_id' => $this->created_by_id,
            'helpdesk_id' => $this->helpdesk_id
        ]);
        return $query;
    }

    public function getSimilarPermissions()
    {
        $query = self::find()->where([
            'like',
            'title',
            $this->title
        ])->andWhere([
            'not in',
            'id',
            [
                $this->id
            ]
        ]);
        return $query;
    }

    protected function processFeed($insert, $changedAttributes)
    {
        if ($insert)
            $msg = 'Create new ' . $this->label();
        else {
            $msg = 'Modified ' . $this->label();

            foreach ($changedAttributes as $key => $change) {
                if (! empty($change)) {
                    if ($key == 'state_id') {
                        $change = $this->getState();
                    }
                    if ($key == 'type_id') {
                        $change = $this->type;
                    }
                    $list = self::attributeLabels();
                    $msg .= " " . $list[$key] . " : $change ,";
                }
            }
        }

        if ($this->hasAttribute('id')) {
            $this->updateFeeds($msg);
        }
    }
}
