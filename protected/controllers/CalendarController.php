<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\models\Calendar;
use app\models\User;
use app\models\search\Calendar as CalendarSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\modules\pms\models\Project;
use yii2fullcalendar\models\Event;
use app\modules\pms\models\Task;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;

/**
 * CalendarController implements the CRUD actions for Calendar model.
 */
class CalendarController extends TController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'ruleConfig' => [
                    'class' => AccessRule::class
                ],
                'rules' => [
                    [
                        'actions' => [
                            'index',
                            'add',
                            'view',
                            'update',
                            'delete',
                            'ajax',
                            'projects',
                            'tasks',
                            'events',
                            'review'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
                        
                        ]
                    ],
                    [
                        'actions' => [
                            'index',
                            'add',
                            'view',
                            'update',
                            'delete',
                            'ajax'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ]
                
                ]
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => [
                    'delete' => [
                        'post'
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all Calendar models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new CalendarSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all Calendar models.
     *
     * @return mixed
     */
    public function actionProjects()
    {
        $models = Project::find()->where([
            'in',
            'state_id',
            [
                Project::STATE_ACTIVE
            ]
        ])->all();
        $events = [];
        if (! empty($models)) {
            foreach ($models as $model) {
                $event = new Event();
                $event->id = $model->id;
                $event->title = $model->title . '[' . $model->getState() . ']';
                $event->url = $model->url;
                $event->start = date('Y-m-d\TH:i:s\Z', strtotime($model->planned_start_date));
                $event->backgroundColor = "#fa5604";
                $events[] = $event;
            }
        }
        
        $this->updateMenuItems();
        return $this->render('index', [
            'events' => $events
        ]);
    }

    /**
     * Lists all Calendar models.
     *
     * @return mixed
     */
    public function actionTasks()
    {
        $models = Task::find()->where([
            'in',
            'state_id',
            [
                Task::STATE_INPROGRESS,
                Task::STATE_ASSIGNED
            ]
        ])->all();
        $events = [];
        if (! empty($models)) {
            foreach ($models as $model) {
                $event = new Event();
                $event->id = $model->id;
                $event->title = $model->title . '[' . $model->getState() . ']';
                $event->url = $model->url;
                $event->start = date('Y-m-d\TH:i:s\Z', strtotime($model->planned_start_date));
                $event->backgroundColor = "#fa5604";
                $events[] = $event;
            }
        }
        
        $this->updateMenuItems();
        return $this->render('index', [
            'events' => $events
        ]);
    }

    /**
     * Lists all Calendar models.
     *
     * @return mixed
     */
    public function actionEvents()
    {
        $models = User::find()->where([
            'in',
            'state_id',
            [
                Project::STATE_ACTIVE
            ]
        ])->all();
        $events = [];
        if (! empty($models)) {
            foreach ($models as $model) {
                $event = new Event();
                $event->id = $model->id;
                $event->title = $model->title . '[' . $model->getState() . ']';
                $event->url = $model->url;
                $event->start = date('Y-m-d\TH:i:s\Z', strtotime($model->date_of_birth));
                $event->backgroundColor = "#fa5604";
                $events[] = $event;
            }
        }
        
        $this->updateMenuItems();
        return $this->render('index', [
            'events' => $events
        ]);
    }

    /**
     * Displays a single Calendar model.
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
     * Creates a new Calendar model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd()
    {
        $model = new Calendar();
        $model->loadDefaultValues();
        // $model->state_id = Calendar::STATE_ACTIVE;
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
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Calendar model.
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
     * Deletes an existing Calendar model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        $model->delete();
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Calendar model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Calendar the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Calendar::findOne($id)) !== null) {
            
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
                        ]
                        // 'visible' => User::isAdmin ()
                    );
                }
                break;
            case 'index':
                {
                    /*
                     * $this->menu ['add'] = array (
                     * 'label' => '<span class="glyphicon glyphicon-plus"></span>',
                     * 'title' => Yii::t ( 'app', 'Add' ),
                     * 'url' => [
                     * 'add'
                     * ],
                     * // 'visible' => User::isAdmin ()
                     * );
                     */
                }
                break;
            case 'update':
                {
                    $this->menu['add'] = array(
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'add'),
                        'url' => [
                            'add'
                        ]
                        // 'visible' => User::isAdmin ()
                    );
                    $this->menu['manage'] = array(
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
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
                        ]
                        // 'visible' => User::isAdmin ()
                    );
                    if ($model != null) {
                        $this->menu['update'] = array(
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => [
                                'update',
                                'id' => $model->id
                            ]
                            // 'visible' => User::isAdmin ()
                        );
                        $this->menu['delete'] = array(
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => [
                                'delete',
                                'id' => $model->id
                            ]
                            // 'visible' => User::isAdmin ()
                        );
                    }
                }
        }
    }
}
