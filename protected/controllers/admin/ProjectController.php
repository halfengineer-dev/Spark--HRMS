<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\controllers\admin;

use app\components\TActiveForm;
use app\controllers\ProjectController as BaseProjectController;
use app\models\File;
use app\models\Project;
use app\models\ProjectInvitation;
use app\models\ProjectInvoice;
use app\models\ProjectPlatform;
use app\models\ProjectSkill;
use app\models\ProjectTeam;
use app\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\models\ProjectMilestone;

/**
 * ProjectController implements the CRUD actions for Project model.
 */
class ProjectController extends BaseProjectController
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
                            'delete',
                            'add',
                            'index',
                            'view',
                            'team',
                            'milestones',
                            'invitation',
                            'task',
                            'invoice',
                            'platform',
                            'add-skill',
                            'assign',
                            'video-call',
                            'chat',
                            'update'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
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
     * Creates a new Project model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */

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
