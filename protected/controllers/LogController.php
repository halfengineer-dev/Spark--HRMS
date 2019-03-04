<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\controllers;

use app\models\Log;
use app\models\User;
use app\models\search\Log as LogSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\components\TController;
use app\modules\seo\models\Redirect;
use yii\helpers\StringHelper;

/**
 * LogController implements the CRUD actions for Log model.
 */
class LogController extends TController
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
                            'view'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isManager();
                        }
                    ],
                    [
                        'actions' => [
                            'index',
                            'view',
                            'mass',
                            'clear',
                            'delete'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                        return User::isAdmin();
                        }
                        ],
                    [
                        'actions' => [
                            'custom-error',
                            'view'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@',
                            '*'
                        ]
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
     * Lists all Log models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new LogSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionClear($truncate = true)
    {
        $query = Log::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Log::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Done !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionCustomError()
    {
        if (\Yii::$app->user->isGuest) {
            $this->layout = "guest-out";
        }
        $exception = Yii::$app->errorHandler->exception;
        
        if ($exception !== null && $exception->statusCode != 404) {
            $log = new Log();
            
            $log->link = $exception->statusCode . ":  " . \yii::$app->request->url;
            $log->error = $exception->getMessage();
            $log->description = $exception->getTraceAsString();
            
            if (\Yii::$app->controller->module->id == 'api') {
                $log->type_id = Log::TYPE_API;
            } else {
                $log->type_id = Log::TYPE_WEB;
            }
            $log->save();
        } elseif (strstr(\yii::$app->request->url, 'admin/')) {
            $url = str_replace('admin/', '', \yii::$app->request->url);
            return $this->redirect($url);
        } else {
            Redirect::check();
        }
        
        return $this->render('error', [
            'name' => $exception->getMessage(),
            'status' => $exception->statusCode
        ]);
    }

    /**
     * Displays a single Log model.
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

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        $model->delete();
        return $this->redirect([
            'index'
        ]);
    }

    protected function findModel($id)
    {
        if (($model = Log::findOne($id)) !== null) {
            
            if (! ($model->isAllowed()))
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    protected function updateMenuItems($model = null)
    {
        switch (\Yii::$app->controller->action->id) {
            case 'index':
                {
                    $this->menu['clear'] = array(
                        'label' => '<span class=" glyphicon glyphicon-remove"></span>',
                        'title' => Yii::t('app', 'Clear'),
                        'htmlOptions' => [
                            'data-confirm' => 'Are you sure?'
                        ],
                        'url' => [
                            'clear'
                        ],
                        'visible' => User::isAdmin()
                    );
                }
                break;
        }
    }
}
