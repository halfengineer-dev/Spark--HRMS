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
namespace app\modules\qa\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\models\User;
use app\modules\qa\models\Request;
use app\modules\qa\models\Timer;
use app\modules\qa\models\search\Timer as TimerSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * TimerController implements the CRUD actions for Timer model.
 */
class TimerController extends TController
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
                            'clear',
                            'delete',
                            'mass'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'index',
                            'add',
                            'update',
                            'clone'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::hasRole('Manager');
                        }
                    ],
                    [
                        'actions' => [
                            'view',
                            'ajax',
                            'start',
                            'stop'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::hasRole('Employee');
                        }
                    ],
                    [
                        'actions' => [

                            'view'
                        ],
                        'allow' => true,
                        'roles' => [
                            '?',
                            '*'
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all Timer models.
     *
     * @return mixed
     */
    public function actionIndex($id = null)
    {
        $searchModel = new TimerSearch();
        $params = Yii::$app->request->queryParams;

        if (is_numeric($id)) {
            $request = Request::findOne($id);
            if (is_null($request)) {
                throw new NotFoundHttpException('The requested request does not exist.');
            }
            $searchModel->request_id = $request->id;
            $params['Timer']['request_id'] = $request->id;
        }
        $dataProvider = $searchModel->search($params);
        $this->updateMenuItems($searchModel);
        if (\yii::$app->request->isAjax && $id != null) {
            return $this->renderAjax('_ajax-grid', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider
                // 'menu' => $this->menu['add']
            ]);
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Timer model.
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
     * Creates a new Timer model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd(/* $id*/)
    {
        $model = new Timer();
        $model->loadDefaultValues();
        $model->state_id = Timer::STATE_STOP;

        /*
         * if (is_numeric($id)) {
         * $post = Post::findOne($id);
         * if ($post == null)
         * {
         * throw new NotFoundHttpException('The requested post does not exist.');
         * }
         * $model->id = $id;
         *
         * }
         */

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'request_id' => Request::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Timer model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $timer = Timer::find()->where([
            'request_id' => $id,
            'state_id' => Timer::STATE_START
        ])->one();

        if ($timer != null) {
            $timer->stopped_on = date('Y-m-d H:i:s');
            $timer->save();
        }
    }

    /**
     * Clone an existing Timer model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Timer();
        $model->loadDefaultValues();

        $model->work_time = $old->work_time;

        $model->request_id = $old->request_id;

        $model->type_id = $old->type_id;

        $model->state_id = $old->state_id;

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing Timer model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if (\yii::$app->request->post()) {
            $model->delete();
            return $this->redirect([
                'index'
            ]);
        }
        return $this->render('delete', [
            'model' => $model
        ]);
    }

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $Ids = Yii::$app->request->post('ids', []);
        $status = Timer::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    /**
     * Truncate an existing Timer model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Timer::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Timer::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Timer Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionStart($id)
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $model = Request::find()->where([
            'id' => $id
        ])->one();
        if (! empty($model)) {
            if (! $model->isAllowed())
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }

        Timer::start($model);
        $timer = Timer::getCurrentTimer();
        $response['html'] = '<div class="left-data">' . $timer->task->linkify() . '</div>
            
									 	<input type="hidden" id="model-id"
										value="' . $timer->request_id . '"><a
										class="search-submit" id="stop-btn"> <i
											class="fa fa-stop"></i>
									</a>';
        $response['status'] = 'OK';
        return $response;
    }

    public function actionStop($id)
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $model = Request::find()->where([
            'id' => $id
        ])->one();

        if (! empty($model)) {
            if (! $model->isAllowed())
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }

        Timer::stop($model);
        $response['html'] = '<div class="left-data  text-center"><a href="" class="font12">Timer not Running</a></div>';
        $response['status'] = 'OK';

        return $response;
    }

    /**
     * Finds the Timer model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Timer the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Timer::findOne($id)) !== null) {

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
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                }
                break;
            case 'index':
                {
                    /*
                     * $this->menu['add'] = [
                     * 'label' => '<span class="glyphicon glyphicon-plus"></span>',
                     * 'title' => Yii::t('app', 'Add'),
                     * 'url' => [
                     * 'add'
                     * ]
                     * // 'visible' => User::isAdmin ()
                     * ];
                     */
                    $this->menu['clear'] = [
                        'label' => '<span class="glyphicon glyphicon-remove"></span>',
                        'title' => Yii::t('app', 'Clear'),
                        'url' => [
                            'clear'
                        ],
                        'htmlOptions' => [
                            'data-confirm' => "Are you sure to delete these items?"
                        ],
                        'visible' => User::isAdmin()
                    ];
                }
                break;
            case 'update':
                {
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'add'),
                        'url' => [
                            'add'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                }
                break;

            default:
            case 'view':
                {
                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    if ($model != null) {
                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-copy"></span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => $model->getUrl('clone')
                            // 'visible' => User::isAdmin ()
                        );
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update')
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete')
                            // 'visible' => User::isAdmin ()
                        ];
                    }
                }
        }
    }
}
