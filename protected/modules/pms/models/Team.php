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
use Yii;
use yii\data\ActiveDataProvider;
use app\models\Department;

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

    public function __toString()
    {
        return (string) $this->project_id;
    }

    public static function getProjectOptions()
    {
        return self::listData(Project::findActive()->all());
    }

    public static function getUserOptions()
    {
        return self::listData(User::findActive()->cache()->all());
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

    public static function myProjects()
    {
        $model = self::find()->select('project_id')->andWhere([
            'user_id' => Yii::$app->user->id
        ]);
        return $model;
    }

    public static function addData($data)
    {
        $faker = \Faker\Factory::create();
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

    public function sendMail($sub, $content, $model = null, $view = null)
    {
        if (! is_null($view)) {
            $html = \Yii::$app->mailer->render($view, [
                'model' => ($model === null) ? $this->project : $model,
                'content' => $content
            ]);
        } else {
            $html = \Yii::$app->mailer->render('message', [
                'model' => ($model === null) ? $this->project : $model,
                'content' => $content
            ]);
        }

        if ($this->user->isActive()) {
            EmailQueue::add([
                'model' => $this->project,
                'to' => $this->user->email,
                'subject' => $sub,
                'html' => $html
            ], true);
        }
    }

    public static function getTeamUsers($id, $count = null)
    {
        $query = Team::find()->alias('t')->joinWith('user as u');
        $query->andWhere([
            't.project_id' => $id
        ]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);

        if ($count) {
            return $dataProvider->getCount();
        } else {
            return $dataProvider;
        }
    }

    public function getWorkTime()
    {
        $finalresult = '0';
        $results = ProjectStatus::find()->select('SUM(work_time) as totalTime')->where([
            'project_id' => $this->project_id,
            'created_by_id' => $this->user_id
        ]);

        if ($results) {
            foreach ($results->each() as $result) {
                $finalresult = $result->totalTime;
            }
            return $finalresult;
        } else {
            return $this->projectTimerTime();
        }
        return null;
    }

    public $totalTimerTime;

    public function projectTimerTime()
    {
        $ids = [];
        $finalresult = '0';
        $user = User::find()->where([
            'id' => $this->user_id
        ]);
        if ($user) {
            if ($user->department_id) {
                $tasks = Task::find()->where([
                    'project_id' => $this->project_id,
                    'assign_to_id' => $this->user_id
                ]);
                if ($tasks != null) {
                    foreach ($tasks->each() as $task) {
                        $ids[] = $task->id;
                    }
                }

                if (! empty($ids)) {
                    $query = Timer::find();
                    $query->andWhere([
                        'in',
                        'task_id',
                        $ids
                    ]);
                    $query->andWhere([
                        'created_by_id' => $this->user_id
                    ]);

                    $timers = $query->select('SUM(work_time) as totalTimerTime');
                    if ($timers != null) {
                        foreach ($timers->each() as $timer) {
                            $finalresult = $timer->totalTimerTime;
                        }
                    }
                    return $finalresult;
                }
            }
        }

        return null;
    }

    public function getAvgRate()
    {
        $avg_rate = 0;

        $query = ProjectStatus::find();
        $query->select('AVG(rate) as avg_rate');
        $query->andWhere([
            'created_by_id' => $this->user_id
        ]);
        $model = $query->groupBy('project_id');
        if ($model != null && isset($model->avg_rate)) {
            return round($model->avg_rate, 2);
        }

        return round($avg_rate, 2);
    }

    public function getTotalRate()
    {
        $avg_hrly_rate = $this->getAvgRate();
        $avg_min_rate = $avg_hrly_rate / 60;
        $work_time = $this->getWorkTime();
        $totalrate = $avg_hrly_rate + $avg_min_rate + $work_time;
        return round($totalrate, 2);
    }
    
    public static function todo($models)
    {
        $departmentPC = Department::findByTitle('PC');
        $date = date('Y-m-d');
        $department = Yii::$app->user->identity->department;
        $from = Yii::$app->user->identity->email;
        $message = \yii::$app->view->renderFile('@app/modules/pms/template/todo.php', [
            'models' => $models
        ]);
        
        $subject = '[TODO] [' . $department . '] :' . " [ " . $date . " ]";
        
        if ($department->title == 'HR' || $department->title == 'IT') {
            $to_mails = [
                $department->email
            ];
        } else {
            $to_mails = [
                $department->email,
                $departmentPC->email
            ];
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
    
}
