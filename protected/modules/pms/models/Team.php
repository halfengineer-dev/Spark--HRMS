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

use app\components\helpers\TEmailTemplateHelper;
use app\models\Department;
use app\models\EmailQueue;
use app\models\User;
use app\modules\gitlab\models\Node;
use Yii;

/**
 * This is the model class for table "tbl_pms_team".
 *
 * @property integer $id
 * @property integer $project_id
 * @property integer $user_id
 * @property integer $role_id
 * @property string $created_on
 * @property integer $created_by_id === Related data ===
 * @property Project $project
 * @property User $user
 */
class Team extends \app\components\TActiveRecord
{

    public $department_id, $userId;

    public function __toString()
    {
        return (string) $this->project_id;
    }

    public static function getUserOptions()
    {
        return User::getActiveUsers();
    }

    public static function getRoleOptions()
    {
        return [
            "Manager",
            "Developer",
            "QA"
        ];
    }

    public function getRole()
    {
        $list = self::getRoleOptions();
        return isset($list[$this->role_id]) ? $list[$this->role_id] : 'Not Defined';
    }

    public static function getProjectOptions()
    {
        return self::listData(Project::findActive()->all());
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
                $this->created_by_id = User::getCurrentUser();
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
        return '{{%pms_team}}';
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
                    'project_id',
                    'user_id',
                    'created_by_id'
                ],
                'required'
            ],
            [
                [
                    'project_id',
                    'user_id',
                    'role_id',
                    'created_by_id'
                ],
                'integer'
            ],
            [
                [
                    'created_on'
                ],
                'safe'
            ],
            [
                [
                    'user_id'
                ],
                'unique',
                'skipOnError' => true,
                'targetAttribute' => [
                    'project_id',
                    'user_id'
                ]
            ],
            [
                [
                    'project_id'
                ],
                'exist',
                'skipOnError' => true,
                'targetClass' => Project::className(),
                'targetAttribute' => [
                    'project_id' => 'id'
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
            'project_id' => Yii::t('app', 'Project'),
            'user_id' => Yii::t('app', 'User'),
            'role_id' => Yii::t('app', 'Role'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by_id' => Yii::t('app', 'Created By')
        ];
    }

    /**
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProject()
    {
        return $this->hasOne(Project::className(), [
            'id' => 'project_id'
        ]);
    }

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
        $relations['project_id'] = [
            'project',
            'Project',
            'id'
        ];
        $relations['user_id'] = [
            'user',
            'User',
            'id'
        ];
        $relations['created_by_id'] = [
            'createdBy',
            'User',
            'id'
        ];
        return $relations;
    }

    public function asJson($with_relations = false)
    {
        $json = [];
        $json['id'] = $this->id;
        $json['project_id'] = $this->project_id;
        $json['user_id'] = $this->user_id;
        $json['role_id'] = $this->role_id;
        $json['created_on'] = $this->created_on;
        $json['created_by_id'] = $this->created_by_id;
        if ($with_relations) {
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
        $project = array_keys(self::getProjectOptions());
        $user = array_keys(self::getUserOptions());
        for ($i = 0; $i < $count; $i ++) {
            $model = new self();
            $model->project_id = $project[rand(0, count($project) - 1)];
            $model->user_id = $user[rand(0, count($user) - 1)];
            $model->role_id = 1;
            $model->created_by_id = User::getCurrentUser();

            $model->save();
        }
    }

    public static function myProjects($id = null)
    {
        if ($id == null) {
            $id = Yii::$app->user->id;
        }
        $query = self::find()->select('project_id')->andWhere([
            'user_id' => $id
        ]);
        $user = User::findOne($id);
        if ($user->isUserTechnical() && $user->hasRank(5000)) {
            $query = Project::find()->select('id')->andWhere([
                'in',
                'type_id',
                [
                    '1'
                ]
            ]);
        }
        return $query;
    }

    public static function managedProjects()
    {
        $query = self::find()->select('project_id')->andWhere([
            'manager_id' => Yii::$app->user->id
        ]);
        return $query;
    }

    public static function pendingStatus()
    {
        $query = ProjectStatus::find()->select('project_id')->andwhere([
            'manager_id' => Yii::$app->user->id
        ]);
        return $query;
    }

    public static function addData($data)
    {
        if (self::find()->count() != 0)
            return;
        foreach ($data as $item) {
            $model = new self();

            $model->project_id = isset($item['project_id']) ? $item['project_id'] : 1;

            $model->user_id = isset($item['user_id']) ? $item['user_id'] : 1;

            $model->role_id = isset($item['role_id']) ? $item['role_id'] : 1;
            $model->save();
        }
    }

    public function getProjectStatues()
    {
        return ProjectStatus::find()->cache(10)->where([
            'project_id' => $this->project_id,
            'state_id' => ProjectStatus::STATE_APPROVED,
            'created_by_id' => $this->user_id
        ]);
    }

    public function getWorkTime()
    {
        return $this->getProjectStatues()->sum('work_time');
    }

    public function getAvgRate()
    {
        $query = ProjectStatus::find();
        $query->andWhere([
            'created_by_id' => $this->user_id,
            'state_id' => ProjectStatus::STATE_APPROVED
        ]);

        $avg_rate = $query->average('rate');
        return round($avg_rate, 2);
    }

    public function getPendingTaskHours()
    {
        return $this->user->getPendingTasks()
            ->andWhere([
            'project_id' => $this->project_id
        ])
            ->sum('estimated_time') / 3600;
    }

    public function getCompletedTaskHours()
    {
        return ceil(self::getWorkTime() / 3600);
    }

    public function getLastWorkDay()
    {
        $query = $this->getProjectStatues();
        $query->orderBy('id DESC');
        $s = $query->one();
        return $s ? $s->date : 'never';
    }

    public function getTotalRate()
    {
        $avg_hrly_rate = $this->getAvgRate();
        $avg_min_rate = $avg_hrly_rate / 60;
        $work_time = $this->getWorkTime();
        $totalrate = $avg_hrly_rate + $avg_min_rate + $work_time;
        return round($totalrate, 2);
    }

    public static function todo($query)
    {
        // $departmentPC = Department::findByTitle('PC');
        $date = date('Y-m-d');
        $department = Yii::$app->user->identity->department;
        $from = Yii::$app->user->identity->email;
        $message = TEmailTemplateHelper::renderFile('@app/modules/pms/template/todo.php', [
            'query' => $query
        ]);

        $subject = '[TODO] [' . $department . '] :' . " [ " . $date . " ]";

        $to_mails = [
            $department->email
        ];

        if ($department->type_id == Department::TYPE_TECHNICAL) {
            $to_mails[] = 'pc@toxsltech.com';
        }

        foreach ($to_mails as $to) {
            $response = EmailQueue::add([
                'from' => $from,
                'to' => $to,
                'subject' => $subject,
                'html' => $message
            ], true);
        }
        return $response;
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

        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        if ($insert) {
            $this->gitAddUser();
        }
        return parent::afterSave($insert, $changedAttributes);
    }

    public function gitAddUser()
    {
        $count = 0;
        if ($this->user->isActive()) {

            $platforms = $this->project->getProjectPlatforms()
                ->active()
                ->all();
            foreach ($platforms as $platform) {
                if (stristr($platform->type->description, $this->user->department->title)) {
                    if (Node::addMember($platform->repo_url, $this->user, $this->role_id == 1)) {
                        $count ++;
                    }
                }
            }
        }
        if ($count == 0) {
            Yii::warning($this->user . ' Not added ' . $platform . '==' . $platform->type->description);
            Yii::warning($this->user . ' Not added ' . $this->user->department->title . '==>' . $this->user->department->title);
        }
        return $count;
    }

    public function gitRemoveUser()
    {
        $count = 0;
        if ($this->user->isActive()) {

            $platforms = $this->project->getProjectPlatforms()
                ->active()
                ->all();
            foreach ($platforms as $platform) {
                if (Node::removeMember($platform->repo_url, $this->user)) {
                    $count ++;
                }
            }
        }
        return $count;
    }

    public function afterDelete()
    {
        parent::afterDelete();

        $platforms = $this->project->getProjectPlatforms()
            ->active()
            ->all();
        foreach ($platforms as $platform) {
            Node::removeMember($platform->repo_url, $this->user);
        }
        return true;
    }
}
