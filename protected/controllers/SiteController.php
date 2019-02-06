<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\models\ContactForm;
use app\models\EmailQueue;
use app\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\web\Response;
use app\modules\blog\models\Post;
use yii\data\ActiveDataProvider;

class SiteController extends TController
{

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => [
                            'index',
                            'error',
                            'demo',
                            'contact',
                            'features',
                            'pricing',
                            'story',
                            'case',
                            'technical',
                            'how'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isUser();
                        }
                    ],
                    [
                        'actions' => [
                            'privacy',
                            'terms',
                            'about',
                            'contact'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
                        ]
                    ],
                    [
                        'actions' => [
                            'index'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isManager();
                        }
                    ],
                    [
                        'actions' => [
                            'index',
                            'privacy',
                            'terms',
                            'about',
                            'contact',
                            'features',
                            'pricing',
                            'story',
                            'case',
                            'technical',
                            'how',
                            'terms',
                            'thankyou'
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

    public function actions()
    {
        return [
            
            'error' => [
                'class' => 'yii\web\ErrorAction'
            ],
            
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null
            ]
        ];
    }

    public function actionError()
    {
        $exception = \Yii::$app->errorHandler->exception;
        return $this->render('error', [
            'message' => $exception->getMessage(),
            'name' => 'Error'
        ]);
    }

    public function actionIndex($home = 0)
    {
        $this->layout = 'guest-main';
        $this->updateMenuItems();
        
        /* this condition is used to check that normal Role_User do not pass to the guest view */
        if (! \Yii::$app->user->isGuest) {
            if ($home && User::isAdmin()) {
                return $this->render('index');
            }
            $this->layout = 'main';
            return $this->redirect('dashboard/index');
        }
        return $this->render('index');
    }

    public function actionContact()
    {
        $this->layout = 'guest-main';
        $model = new ContactForm();
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load(Yii::$app->request->post())) {
            $sub = 'New Contact: ' . $model->subject;
            $from = $model->email;
            $message = \yii::$app->view->renderFile('@app/mail/contact.php', [
                'user' => $model
            ]);
            
            EmailQueue::sendEmailToAdmins([
                'from' => $from,
                'subject' => $sub,
                'html' => $message
            
            ], true);
            
            Yii::$app->session->setFlash('contactFormSubmitted');
            return $this->redirect([
                '/site/thankyou'
            ]);
        }
        
        return $this->render('contact', [
            'model' => $model
        ]);
    }
    
    public function actionThankyou()
    {
        $this->layout = "guest-main";
        return $this->render('thankyou');
    }

    public function actionAbout()
    {
        $this->layout = 'guest-main';
        return $this->render('about');
    }

    public function actionDemo()
    {
        $this->layout = 'guest-main';
        return $this->render('demo');
    }

    public function actionFeatures()
    {
        $this->layout = 'guest-main';
        return $this->render('features');
    }

    public function actionPricing()
    {
        $this->layout = 'guest-main';
        return $this->render('pricing');
    }

    public function actionPrivacy()
    {
        $this->layout = 'guest-main';
        return $this->render('privacy');
    }

    public function actionStory()
    {
        $this->layout = 'guest-main';
        return $this->render('story');
    }

    public function actionCase()
    {
        $this->layout = 'guest-main';
        $query = User::find();
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        return $this->render('case', [
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionTechnical()
    {
        $this->layout = 'guest-main';
        return $this->render('technical');
    }

    public function actionHow()
    {
        $this->layout = 'guest-main';
        return $this->render('how');
    }

    public function actionTerms()
    {
        $this->layout = 'guest-main';
        return $this->render('terms');
    }

    protected function updateMenuItems($model = null)
    {
        // create static model if model is null
        switch ($this->action->id) {
            case 'add':
                {
                    $this->menu[] = array(
                        'label' => Yii::t('app', 'Manage'),
                        'url' => array(
                            'index'
                        ),
                        'visible' => User::isAdmin()
                    );
                }
                break;
            default:
            case 'view':
                {
                    $this->menu[] = array(
                        'label' => '<span class="glyphicon glyphicon-list"></span>Manage',
                        'title' => 'Manage',
                        'url' => array(
                            'index'
                        ),
                        'visible' => User::isAdmin()
                    );
                    
                    if ($model != null)
                        $this->menu[] = array(
                            'label' => Yii::t('app', 'Update'),
                            'url' => array(
                                'update',
                                'id' => $model->id
                            ),
                            'visible' => ! User::isAdmin()
                        );
                }
                break;
        }
    }
}
