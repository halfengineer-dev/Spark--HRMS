<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\controllers\admin;

use app\components\TActiveForm;
use app\controllers\ProjectInvitationController as BaseProjectInvitation;
use app\models\User;
use app\models\search\ProjectInvitation;
use Yii;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * InvitationController implements the CRUD actions for Invitation model.
 */
class ProjectInvitationController extends BaseProjectInvitation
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
                            // 'add',
                            'view',
                            'update',
                            'ajax',
                            'mass',
                            'index',
                            'change-state',
                            'delete'
                        ],
                        
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isUser();
                        }
                    ],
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
     * Lists all Invitation models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ProjectInvitation();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Invitation model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        return $this->render('view', [
            'model' => $model
        ]);
    }
    /**
     * Creates a new Invitation model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    /*
     * public function actionAdd()
     * {
     * $model = new \app\models\ProjectInvitation();
     * $model->loadDefaultValues();
     * $model->state_id = \app\models\ProjectInvitation::STATE_PENDING;
     * $post = \yii::$app->request->post();
     * if (\yii::$app->request->isAjax && $model->load($post)) {
     * \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
     * return TActiveForm::validate($model);
     * }
     * if ($model->load($post) && $model->save()) {
     * return $this->redirect([
     * 'view',
     * 'id' => $model->id
     * ]);
     * }
     * $this->updateMenuItems();
     * return $this->render('add', [
     * 'model' => $model
     * ]);
     * }
     */
    
    /**
     * Updates an existing Invitation model.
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
     * Deletes an existing Invitation model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->delete();
        
        if (\Yii::$app->controller->id == 'Project') {
            return $this->redirect(Yii::$app->request->referrer ?: Yii::$app->homeUrl);
        } else {
            return $this->redirect([
                'index'
            ]);
        }
    }

    /**
     * Finds the Invitation model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Invitation the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = \app\models\ProjectInvitation::findOne($id)) !== null) {
            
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
            
            case 'update':
                {
                    $this->menu['manage'] = array(
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ],
                        'visible' => User::isAdmin()
                    );
                }
                break;
            default:
            case 'view':
                {
                    $this->menu['manage'] = array(
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ],
                        'visible' => User::isAdmin()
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
        }
    }

    public function actionChangeState($id, $state)
    {
        $model = $this->findModel($id);
        $model->state_id = $state;
        $model->save();
        // $this->refresh();
        $projectlink = Html::a($model->project, Url::toRoute([
            '/project/view',
            'id' => $model->project_id
        ]));
        if ($state == ProjectInvitation::STATE_ACCEPTED)
            \Yii::$app->session->setFlash('success', 'You Are Successfully Added in a team , You can now access to your Project : ' . $projectlink);
        elseif ($state == ProjectInvitation::STATE_REJECTED)
            \Yii::$app->session->setFlash('error', 'You Are Removed from project team');
        return $this->redirect(\Yii::$app->request->referrer);
    }
}
