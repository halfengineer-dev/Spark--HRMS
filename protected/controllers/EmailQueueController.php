<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\models\EmailQueue;
use app\models\User;
use app\models\search\EmailQueue as EmailQueueSearch;
use app\modules\massemailer\models\CampaignEmail;
use app\modules\massemailer\models\Unsubscribe;
use Yii;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * EmailQueueController implements the CRUD actions for EmailQueue model.
 */
class EmailQueueController extends TController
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
                            'ajax',
                            'view',
                            'show',
                            
                            'image'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
                        ]
                    ],
                    [
                        'actions' => [
                            'unsubscribe',
                            'subscribe',
                            'show',
                            'image'
                        ],
                        'allow' => true,
                        'roles' => [
                            '?',
                            '*'
                        ]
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

   

    public function actionClear($truncate = false)
    {
        if ($truncate) {
            EmailQueue::truncate();
        } else {
            $query = EmailQueue::find();
            
            foreach ($query->batch() as $models) {
                foreach ($models as $model) {
                    $model->delete();
                }
            }
        }
        return $this->redirect([
            'index'
        ]);
    }
    /**
     * Lists all EmailQueue models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new EmailQueueSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single EmailQueue model.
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
     * Creates a new EmailQueue model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd()
    {
        $model = new EmailQueue();
        $model->loadDefaultValues();
        $model->state_id = EmailQueue::STATE_PENDING;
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
        return $this->render('add', [
            'model' => $model
        ]);
    }
 public function actionSendNow($id)
    {
        $model = $this->findModel($id);
        if ($model->state_id == EmailQueue::STATE_PENDING) {
            $model->sendNow();
        }
        $this->updateMenuItems($model);
        return $this->render('view', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing EmailQueue model.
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
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing EmailQueue model.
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

    public function actionImage($id)
    {
        $model = $this->findModel($id, false);
        $campaign = CampaignEmail::find()->where([
            'email_queue_id' => $model->id
        ])->one();
        if ($campaign) {
            $campaign->state_id = CampaignEmail::STATE_SEEN;
            $campaign->save();
            
            header("Content-Type: image/png");
            $image = imagecreate(1, 1);
            /*
             * $background_color = imagecolorallocate($image, 0, 0, 0);
             * $text_color = imagecolorallocate($image, 0xFF, 0xFF, 0xFF);
             * imagestring($image, 5, 5, 5, "TMS", $text_color);
             */
            @imagepng($image);
            imagedestroy($image);
        }
    }

    public function actionShow($id)
    {
        $model = $this->findModel($id, false);
        if ($model == null)
            throw new NotFoundHttpException('The requested page does not exist.');
        echo $model->message . $model->getFooter();
        exit();
    }

    public function actionUnsubscribe($id)
    {
        $this->layout = 'guest-out';
        $model = $this->findModel($id, false);
        $unsubs = new Unsubscribe();
        $unsubs->email = $model->to_email;
        $unsubs->save();
        return $this->render('unsubscribe-view', [
            'model' => $model
        ]);
    }

    public function actionSubscribe($id)
    {
        $this->layout = 'guest-out';
        $model = $this->findModel($id, false);
        $unsubscribe = Unsubscribe::check($model->to_email);
        if ($unsubscribe) {
            $unsubscribe->delete();
        }
        return $this->render('subscribe-view', [
            'model' => $model
        ]);
    }

    /**
     * Finds the EmailQueue model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return EmailQueue the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = EmailQueue::findOne($id)) !== null) {
            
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
            case 'index':
                {
                    $this->menu['clear'] = array(
                        'label' => '<span class="glyphicon glyphicon-remove"></span>',
                        'title' => Yii::t('app', 'Clear'),
                        'url' => [
                            'clear'
                        ],
                        'visible' => User::isAdmin()
                    );
                }
                break;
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
}
