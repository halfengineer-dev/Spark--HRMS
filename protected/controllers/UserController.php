<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\models\LoginForm;
use app\models\PasswordResetRequestForm;
use app\models\User;
use app\models\search\User as UserSearch;
use app\modules\notification\models\Notification;
use Yii;
use yii\base\Exception;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends TController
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
                            'view',
                            'update',
                            'logout',
                            'changepassword',
                            'profileImage',
                            'toggle',
                            'download',
                            'confirm-email',
                            'login',
                            'clear'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isUser() || User::isManager();
                        }
                    ],
                    
                    [
                        'actions' => [
                            'login',
                            'signup',
                            'resetpassword',
                            'recover',
                            'add-admin',
                            'profileImage',
                            'confirm-email',
                            'add-admin'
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

    public function actionClear()
    {
        $runtime = Yii::getAlias('@runtime');
        $this->cleanRuntimeDir($runtime);
        
        $this->cleanAssetsDir();
        return $this->goBack();
    }

    public function actionIndex()
    {
        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect([
                'view',
                'id' => $model->id
            ]);
        } else {
            $this->updateMenuItems($model);
            return $this->render('view', [
                'model' => $model
            ]);
        }
    }

    /**
     * Creates a new User model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd()
    {
        $this->layout = 'main';
        $model = new User();
        $model->role_id = User::ROLE_USER;
        $model->state_id = User::STATE_ACTIVE;
        $model->scenario = 'add';
        
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            
            Yii::$app->response->format = Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load(Yii::$app->request->post())) {
            $model->role_id = User::ROLE_USER;
            $model->state_id = User::STATE_ACTIVE;
            $image = UploadedFile::getInstance($model, 'profile_file');
            if (! empty($image)) {
                $image->saveAs(UPLOAD_PATH . $image->baseName . '.' . $image->extension);
                $model->profile_file = $image->baseName . '.' . $image->extension;
                
                Yii::$app->getSession()->setFlash('success', 'User Added Successfully.');
            }
            if ($model->validate()) {
                $model->generatePasswordResetToken();
                $model->sendRegistrationPasswordMailtoUser($model);
                $model->setPassword($model->password);
                if ($model->save()) {
                    Yii::$app->getSession()->setFlash('success', ' User Added Successfully.');
                    return $this->redirect([
                        'view',
                        'id' => $model->id
                    ]);
                }
            }
        }
        $this->updateMenuItems($model);
        return $this->render('add', [
            'model' => $model
        ]);
    }

    public function actionRecover()
    {
        $this->layout = 'guest-main';
        $show = true;
        $model = new PasswordResetRequestForm();
        $model->scenario = 'token_request';
        if (isset($_POST['PasswordResetRequestForm'])) {
            $email = trim($_POST['PasswordResetRequestForm']['email']);
            if ($email != null) {
                $user = User::findOne([
                    'email' => $email
                ]);
                if ($user) {
                    $user->generatePasswordResetToken();
                    if (! $user->save()) {
                        throw new Exception("Cant Generate Authentication Key");
                    }
                    $user->sendPasswordResetEmail();
                    \Yii::$app->session->setFlash('success', 'Please check your email to reset your password.');
                    $show = false;
                } else {
                    \Yii::$app->session->setFlash('error', 'Email is not registered.');
                    $show = false;
                }
            } else {
                $model->addError('email', 'Email cannot be blank');
            }
        }
        $this->updateMenuItems($model);
        return $this->render('requestPasswordResetToken', [
            'model' => $model,
            'show' => $show
        ]);
    }

    public function actionResetpassword($token)
    {
        $this->layout = 'guest-main';
        $show = true;
        $model = User::findByPasswordResetToken($token);
        if (! ($model)) {
            \Yii::$app->session->setFlash('error', 'This URL is expired.');
            $show = false;
        }
        $newModel = new User([
            'scenario' => 'resetpassword'
        ]);
        if ($newModel->load(Yii::$app->request->post()) && $newModel->validate() && ! empty($model)) {
            $model->setPassword($newModel->password);
            $model->removePasswordResetToken();
            if ($model->save()) {
                $show = false;
                \Yii::$app->session->setFlash('success', 'New password is saved successfully.');
            } else {
                $show = false;
                \Yii::$app->session->setFlash('error', 'Error while saving new password.');
            }
        }
        $this->updateMenuItems($model);
        return $this->render('resetpassword', [
            'model' => $newModel,
            'show' => $show
        ]);
    }

    /**
     * Updates an existing User model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $this->layout = 'main';
        $model = $this->findModel($id);
        $model->scenario = 'update';
        $post = \yii::$app->request->post();
        $old_image = $model->profile_file;
        $password = $model->password;
        
        if (Yii::$app->request->isAjax && $model->load($post)) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        
        if ($model->load($post)) {
            if (! empty($post['User']['password']))
                $model->setPassword($post['User']['password']);
            else
                $model->password = $password;
            $model->profile_file = $old_image;
            $model->saveUploadedFile($model, 'profile_file');
            if ($model->save())
                return $this->redirect([
                    'view',
                    'id' => $model->id
                ]);
        }
        
        $model->password = '';
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing User model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        
        if (\Yii::$app->user->id == $model->id) {
            \Yii::$app->session->setFlash('user-action-error', 'You are not allowed to perform this operation.');
            return $this->goBack();
        }
        
        $model->delete();
        return $this->redirect([
            'index'
        ]);
    }

    public function actionConfirmEmail($id)
    {
        $user = User::find()->where([
            'activation_key' => $id
        ])->one();
        if (! empty($user)) {
            $user->email_verified = User::EMAIL_VERIFIED;
            if ($user->save()) {
                \Yii::$app->getSession()->setFlash('success', 'Congratulations! your email is verified');
                
                return $this->redirect([
                    '/dashboard'
                ]);
            }
        } else {
            \Yii::$app->getSession()->setFlash('expired', 'Token is Expired Please Resend Again');
            return $this->redirect([
                'dashboard'
            ]);
        }
    }

    public function actionSignup()
    {
        $this->layout = "guest-main";
        $model = new User([
            'scenario' => 'signup'
        ]);
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            $model->scenario = 'signup';
            Yii::$app->response->format = Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load(Yii::$app->request->post())) {
            $model->state_id = User::STATE_ACTIVE;
            $model->role_id = User::ROLE_USER;
            $model->tos = true;
            $model->email_verified = User::EMAIL_NOT_VERIFIED;
            if ($model->validate()) {
                $model->scenario = 'add';
                $model->setPassword($model->password);
                $model->generatePasswordResetToken();
                if ($model->save()) {
                    $model->sendVerificationMailtoUser();
                    $model->sendRegistrationMailtoAdmin();
                    $admin = User::find()->where([
                        'role_id' => User::ROLE_ADMIN
                    ])->one();
                    Notification::create([
                        'to_user_id' => $admin->id,
                        'created_by_id' => $model->id,
                        'model' => $model,
                        'title' => 'New User Registerd Successfully.'
                    ]);
                    \Yii::$app->user->login($model, 3600 * 24 * 30);
                    return $this->redirect([
                        '/dashboard'
                    ]);
                }
            }
        }
        return $this->render('signup', [
            'model' => $model
        ]);
    }

    public function actionLogin()
    {
        $this->layout = "guest-main";
        
        if (! \Yii::$app->user->isGuest) {
            return $this->goHome();
        }
        
        $model = new LoginForm();
        
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack([
                'dashboard/index'
            ]);
        }
        return $this->render('login', [
            'model' => $model
        ]);
    }

    public function actionProfileImage()
    {
        return Yii::$app->user->identity->getProfileImage();
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();
        
        return $this->goHome();
    }

    public function actionChangepassword($id)
    {
        $this->layout = 'main';
        $model = $this->findModel($id);
        if (! ($model->isAllowed()))
            throw new \yii\web\HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        
        $newModel = new User([
            'scenario' => 'changepassword'
        ]);
        if (Yii::$app->request->isAjax && $newModel->load(Yii::$app->request->post())) {
            Yii::$app->response->format = 'json';
            return TActiveForm::validate($newModel);
        }
        if ($newModel->load(Yii::$app->request->post()) && $newModel->validate()) {
            $model->setPassword($newModel->newPassword);
            if ($model->save()) {
                Yii::$app->getSession()->setFlash('success', 'Password Changed');
                return $this->redirect([
                    'dashboard/index'
                ]);
            } else {
                \Yii::$app->getSession()->setFlash('error', "Error !!" . $model->getErrorsString());
            }
        }
        $this->updateMenuItems($model);
        return $this->render('changepassword', [
            'model' => $newModel
        ]);
    }

    public function actionDashboard()
    {
        return $this->redirect([
            'dashboard/index'
        ]);
    }

    public function actionAddAdmin()
    {
        $this->layout = "guest-main";
        $count = User::find()->count();
        if ($count != 0) {
            return $this->redirect([
                '/'
            ]);
        }
        $model = new User();
        $model->scenario = 'signup';
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            
            Yii::$app->response->format = Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load(Yii::$app->request->post())) {
            $model->role_id = User::ROLE_ADMIN;
            $model->state_id = User::STATE_ACTIVE;
            $model->email_verified = User::EMAIL_VERIFIED;
            if ($model->validate()) {
                $model->setPassword($model->password);
                $model->generatePasswordResetToken();
                if ($model->save(false)) {
                    \Yii::$app->user->login($model);
                    return $this->redirect([
                        '/dashboard'
                    ]);
                }
            }
        }
        return $this->render('signup', [
            'model' => $model
        ]);
    }

    protected function findModel($id)
    {
        if (($model = User::findOne($id)) !== null) {
            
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
                    $this->menu['add'] = array(
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add'
                        ],
                        'visible' => User::isAdmin()
                    );
                }
                break;
            case 'add':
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
            
            case 'view':
                
                if ($model != null)
                    $this->menu['shadow'] = array(
                        'label' => '<span class="glyphicon glyphicon-refresh ">Shadow</span>',
                        'title' => Yii::t('app', 'Login as ' . $model),
                        'url' => [
                            '/shadow/session/login',
                            'id' => $model->id
                        ],
                        'visible' => User::isAdmin() && !$model->isSelf()
                    );
                
                if ($model != null)
                    $this->menu['rule'] = array(
                        'label' => '<span class="glyphicon glyphicon-plus">Rule</span>',
                        'title' => Yii::t('app', 'Add Rule'),
                        'url' => [
                            'security/rule/add',
                            'id' => $model->id
                        ],
                        
                        'visible' => User::isAdmin()
                    );
                
                if ($model != null)
                    $this->menu['changepassword'] = array(
                        'label' => '<span class="glyphicon glyphicon-paste"></span>',
                        'title' => Yii::t('app', 'changepassword'),
                        'url' => [
                            'changepassword',
                            'id' => $model->id
                        ],
                        
                        'visible' => $model->isAllowed()
                    );
                if ($model != null)
                    $this->menu['update'] = array(
                        'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                        'title' => Yii::t('app', 'Update'),
                        'url' => [
                            'update',
                            'id' => $model->id
                        ],
                        
                        'visible' => $model->isAllowed()
                    );
                if ($model != null)
                    $this->menu['manage'] = array(
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ],
                        'visible' => User::isAdmin() && !$model->isSelf()
                    );
                if ($model != null)
                    $this->menu['delete'] = array(
                        'label' => '<span class="glyphicon glyphicon-trash"></span>',
                        'title' => Yii::t('app', 'Delete'),
                        'url' => [
                            'delete',
                            'id' => $model->id
                        ],
                        
                        'visible' =>User::isAdmin() && !$model->isSelf()
                    );
        }
    }
}
