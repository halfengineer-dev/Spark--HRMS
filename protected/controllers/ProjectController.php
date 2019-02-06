<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\models\File;
use app\models\Project;
use app\models\ProjectInvitation;
use app\models\ProjectInvoice;
use app\models\ProjectMilestone;
use app\models\ProjectPlatform;
use app\models\ProjectSkill;
use app\models\ProjectStatus;
use app\models\ProjectTeam;
use app\models\User;
use app\models\search\Project as ProjectSearch;
use app\modules\notification\models\Notification;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * ProjectController implements the CRUD actions for Project model.
 */
class ProjectController extends TController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'ruleConfig' => [
                    'class' => AccessRule::className()
                ],
                'rules' => [
                    [
                        'actions' => [
                            'index',
                            'add',
                            'view',
                            'update',
                            'ajax',
                            'mass',
                            'invitation',
                            'platform',
                            'milestones',
                            'task',
                            'invoice',
                            'home',
                            'search',
                            'ajax-view',
                            'status',
                            'chat',
                            'video-call'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isUser();
                        }
                    ]
                ]
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::className(),
                'actions' => [
                    'delete' => [
                        'post'
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all Project models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ProjectSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Project model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id, $title = null)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        return $this->render('view', [
            'model' => $model
        ]);
    }

    /**
     * Creates a new Project model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd()
    {
        $model = new Project();
        $model->scenario = 'add';
        $file = new File();
        $model->state_id = Project::STATE_NSY;
        $model->planned_start_date = date('Y-m-d');
        $model->planned_end_date = date('Y-m-d', strtotime("+1 day"));
        $model->loadDefaultValues();
        $model->checkRelatedData([
            'type_id' => 'app\models\Project'
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            if ($model->save()) {
                 $model->addOwner();
                 if ($_FILES)
                     File::UploadFiles($model, 'files');
                 return $this->redirect([
                     'platform',
                     'id' => $model->id
                 ]);


            }
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model,
            'file' => $file
        ]);
    }

    public function actionPlatform($id)
    {
        $project = $this->findModel($id);
        $model = new ProjectPlatform();
        $model->loadDefaultValues();
        $model->project_id = $id;
        $model->state_id = ProjectPlatform::STATE_ACTIVE;
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            if (isset($_POST['save-page'])) {
                $this->refresh();
                return $this->redirect([
                    'platform',
                    'id' => $id
                ]);
            } elseif (isset($_POST['save-data'])) {
                if ($project->state_id == Project::STATE_NSY)
                    return $this->redirect([
                        'milestones',
                        'id' => $id
                    ]);
                else
                    return $this->redirect([
                        'view',
                        'id' => $id
                    ]);
            }
        }
        $this->updateMenuItems();
        return $this->render('_platform', [
            'model' => $model,
            'project' => $project
        ]);
    }

    public function actionMilestones($id)
    {
        $project = $this->findModel($id);
        $model = new ProjectMilestone();
        $model->scenario = 'add';
        $model->loadDefaultValues();
        $model->project_id = $id;
        $model->planned_start_date = date('Y-m-d');
        $model->planned_end_date = date('Y-m-d', strtotime("+1 day"));
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            if ($model->save()) {
                $sub = 'New Milestone';
                $content = 'A new milestone has been created for the project';
                $model->project->sendMailToTeam($sub, $content, $model);
                
                if (isset($_POST['save-page'])) {
                    $this->refresh();
                    return $this->redirect([
                        'milestones',
                        'id' => $id
                    ]);
                } elseif (isset($_POST['save-data'])) {
                    if ($model->state_id != Project::STATE_NSY) {
                        
                        return $this->redirect([
                            'view',
                            'id' => $id
                        ]);
                    } else {
                        return $this->redirect([
                            'task',
                            'id' => $id
                        ]);
                    }
                }
            }
        }
        $this->updateMenuItems();
        return $this->render('_milestones', [
            'model' => $model,
            'project' => $project
        ]);
    }

    public function actionInvoice($id)
    {
        $project = $this->findModel($id);
        $model = new ProjectInvoice();
        $model->loadDefaultValues();
        $model->project_id = $id;
        $model->state_id = ProjectInvoice::STATE_DRAFT;
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            $sub = 'New Invoice';
            $content = 'A New Invoice has been created';
            $model->project->sendMailToTeam($sub, $content);
            
            if ($project->state_id != Project::STATE_NSY) {
                return $this->redirect([
                    'view',
                    'id' => $id
                ]);
            } else {
                return $this->redirect([
                    '/project-invoice/view',
                    'id' => $model->id
                ]);
            }
        }
        $this->updateMenuItems();
        return $this->render('_invoice', [
            'model' => $model,
            'project' => $project
        ]);
    }

    public function actionTask($id)
    {
        $project = $this->findModel($id);
        $model = new \app\models\Task();
        $model->loadDefaultValues();
        $model->start_date = date('Y-m-d');
        $model->end_date = date('Y-m-d', strtotime("+1 day"));
        $model->project_id = $project->id;
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            
            $estimated_time = $post['Task']['estimated_time'];
            $model->estimated_time = $model->getHourToMinute($estimated_time);
            if ($model->save()) {
                $sub = 'New Task';
                $content = 'A New Task has been assigned to you';
                $model->project->sendMailToTeam($sub, $content, $model, 'taskstatus');
                if (! empty($model->assign_to_id)) {
                    Notification::create([
                        'to_user_id' => $model->assign_to_id,
                        'created_by_id' => $project->created_by_id,
                        'model' => $model,
                        'title' => 'A Task [ ' . $model->title . ' ] is Assigned to you'
                    ]);
                }
                
                if (isset($_POST['save-page'])) {
                    $this->refresh();
                    return $this->redirect([
                        'task',
                        'id' => $id
                    ]);
                } elseif (isset($_POST['save-data'])) {
                    if ($project->state_id == Project::STATE_NSY) {
                        return $this->redirect([
                            'invitation',
                            'id' => $id
                        ]);
                    } else {
                        return $this->redirect([
                            'view',
                            'id' => $id
                        ]);
                    }
                } else
                    return $this->redirect([
                        'invitation',
                        'id' => $id
                    ]);
            }
        }
        $this->updateMenuItems();
        return $this->render('_task', [
            'model' => $model,
            'project' => $project
        ]);
    }

    public function actionInvitation($id)
    {
        $project = $this->findModel($id);
        $model = new ProjectInvitation();
        $model->loadDefaultValues();
        $model->project_id = $id;
        $model->message = $model->getInvitationMessage(true);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $check = ProjectInvitation::find()->where([
                'project_id' => $model->project_id,
                'email' => $model->email
            ])->one();
            
            if (! empty($check)) {
                \Yii::$app->session->setFlash('invite', 'Already Invited.');
                return $this->refresh();
            }
            
            $model->state_id = ProjectInvitation::STATE_PENDING;
            if ($model->save()) {
                $model->getInvitationMessage();
                if (isset($_POST['save-data'])) {
                    $project->state_id = Project::STATE_PLAN;
                    $project->save();
                    $model->sendInvitationEmail();
                    \Yii::$app->session->setFlash('invite', 'Invitation is send successfully.');
                    return $this->redirect([
                        '/project/view',
                        'id' => $id
                    ]);
                } elseif (isset($_POST['save-page'])) {
                    $model->sendInvitationEmail();
                    \Yii::$app->session->setFlash('invite', 'Invitation is send successfully.');
                    return $this->refresh();
                }
            }
        }
        $this->updateMenuItems();
        return $this->render('_invitation', [
            'model' => $model,
            'project' => $project
        ]);
    }

    public function actionAddSkill($id)
    {
        $project = $this->findModel($id);
        $model = new ProjectSkill();
        $model->loadDefaultValues();
        $model->project_id = $id;
        $model->state_id = ProjectPlatform::STATE_ACTIVE;
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            if ($project->state_id != Project::STATE_NSY)
                return $this->redirect([
                    '/project/view',
                    'id' => $id
                ]);
            else
                return $this->redirect([
                    'add-milestones',
                    'id' => $id
                ]);
        }
        $this->updateMenuItems();
        return $this->render('/project-skill/add', [
            'model' => $model,
            'project' => $project
        ]);
    }

    public function actionStatus($id)
    {
        $project = $this->findModel($id);
        $model = new ProjectStatus();
        $model->date = date('Y-m-d');
        $model->loadDefaultValues();
        $model->project_id = $id;
        $model->state_id = ProjectPlatform::STATE_ACTIVE;
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $worktime = $post['ProjectStatus']['work_time'];
            $minute = $model->getHourToMinute($worktime);
            
            if ($minute == 0 || $model->work_time == '00:00') {
                $model->addError('work_time', 'Work Time Should Not Be 00:00');
            } else {
                $model->work_time = $minute;
                if ($model->save()) {
                    return $this->redirect([
                        'view',
                        'id' => $id
                    ]);
                }
            }
        }
        $this->updateMenuItems();
        return $this->render('_status', [
            'model' => $model,
            'project' => $project
        ]);
    }

    public function actionAssign($id)
    {
        $model = $this->findModel($id);
        $model->loadDefaultValues();
        $projectTeam = $model->getProjectTeamList(); // Find Project Team
        $searchModel = new \app\models\search\User();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('assign', [
            'model' => $model,
            'dataProvider' => $dataProvider,
            'projectTeam' => $projectTeam,
            'searchModel' => $searchModel
        ]);
    }

    public function actionTeam()
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $Ids = Yii::$app->request->post('ids');
        $projectId = Yii::$app->request->post('pId');
        
        $selected = ProjectTeam::find()->where([
            'project_id' => $projectId
        ])->all();
        
        $already_there = array();
        foreach ($selected as $user) {
            if (in_array($user->user_id, $Ids))
                $already_there[] = $user->user_id;
        }
        $items = array_diff($Ids, $already_there);
        foreach ($items as $Id) {
            $model = User::find()->where([
                'id' => $Id
            ])->one();
            $projectTeam = new ProjectTeam();
            $projectTeam->user_id = $model->id;
            $projectTeam->role_id = $model->role_id;
            $projectTeam->project_id = $projectId;
            if (! $projectTeam->save()) {
                return $response['status'] = $projectTeam->getErrors();
            }
        }
        $response['status'] = 'OK';
        return $response;
    }

    /**
     * Updates an existing Project model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            if ($_FILES)
                File::UploadFiles($model, 'files');
            return $this->redirect([
                'view',
                'id' => $model->id
            ]);
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing Project model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        $model->delete();
        /*
         * return
         * \Yii::$app->request->referrer
         * ;
         */
        
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Project model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Project the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Project::findOne($id)) !== null) {
            
            if ($accessCheck && ! ($model->isAllowed()))
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    protected function updateMenuItems($model = null)
    {
        switch (\Yii::$app->controller->action->id) {
            
            case 'add':
                {
                    $this->menu['manage'] = array(
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ],
                        'visible' => User::isUser()
                    );
                }
                break;
            case 'index':
                {
                    $this->menu['add'] = array(
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add'
                        ],
                        'visible' => User::isUser()
                    );
                }
                break;
            case 'update':
                {
                    $this->menu['add'] = array(
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'add'),
                        'url' => [
                            'add'
                        ],
                        'visible' => User::isUser()
                    );
                    $this->menu['manage'] = array(
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ],
                        'visible' => User::isUser()
                    );
                }
                break;
            default:
            case 'view':
                {
                    if ($model != null) {
                        $this->menu['chat'] = [
                            'label' => '<i class="fa fa-comment-o"></i>',
                            'title' => Yii::t('app', 'Chat'),
                            'url' => [
                                'chat',
                                'id' => $model->id
                            ],
                            'visible' => $model->isAllowed()
                        ];
                        $this->menu['video-call'] = [
                            'label' => '<i class="fa fa-video-camera"></i>',
                            'title' => Yii::t('app', 'Video Call'),
                            'url' => [
                                'video-call',
                                'id' => $model->id
                            ],
                            'visible' => $model->isAllowed()
                        ];
                    }
                    $this->menu['manage'] = array(
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ],
                        'visible' => User::isUser()
                    );
                    if ($model != null) {
                        $this->menu['update'] = array(
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => [
                                'update',
                                'id' => $model->id
                            ],
                            'visible' => $model->isAllowed()
                        );
                        
                        $this->menu['delete'] = array(
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => [
                                'delete',
                                'id' => $model->id
                            ],
                            'visible' => User::isAdmin()
                        );
                    }
                }
                break;
            case 'chat':
                $this->menu['video-call'] = [
                    'label' => '<i class="fa fa-video-camera"></i>',
                    'title' => Yii::t('app', 'Video Call'),
                    'url' => [
                        'video-call',
                        'id' => $model->id
                    ],
                    'visible' => $model->isAllowed()
                ];
                break;
        }
    }

    public function actionSearch($q)
    {
        $searchModel = new Project();
        
        if (is_numeric($q)) {
            if (($model = Project::findOne($q)) !== null) {
                return $this->redirect([
                    'view',
                    'id' => $q
                ]);
            }
        }
        $query = Project::find();
        $query->orFilterWhere([
            'like',
            'id',
            $q
        ])->orFilterWhere([
            'like',
            'title',
            $q
        ]);
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionChat($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        return $this->render('_chat', [
            'model' => $model
        ]);
    }

    public function actionVideoCall($id)
    {
        $model = $this->findModel($id);
        $url = $model->videoCallSetup();
        
        if ($url) {
            return $this->redirect($url);
        }
        return $this->render('_video-call', [
            'model' => $model
        ]);
    }
}
