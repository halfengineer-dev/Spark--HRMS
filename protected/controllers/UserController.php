<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 */
namespace app\controllers;

use Imagine\Image\ManipulatorInterface;
use app\components\TActiveForm;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\EmailQueue;
use app\models\LoginForm;
use app\models\User;
use app\models\UserRole;
use app\models\UserTransferForm;
use app\models\search\User as UserSearch;
use app\modules\helpdesk\models\Ticket;
use app\modules\helpdesk\models\TicketType;
use app\modules\helpdesk\models\Type;
use app\modules\pms\models\Team;
use Yii;
use yii\filters\VerbFilter;
use yii\helpers\Url;
use yii\imagine\Image;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use app\modules\employee\models\Profile;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends TController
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
                            'view',
                            'logout',
                            'change-password',
                            'theme-param',
                            'ajax',
                            'image'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
                        ]
                    ],
                    [
                        'actions' => [
                            'mass',
                            'shadow',
                            'final-delete',
                            'delete',
                            'clear'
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
                            'transfer',
                            'create-ticket',
                            'summary'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR',
                            'Directors'
                        ]
                    ],
                    [
                        'actions' => [
                            'summary'
                        ],
                        'allow' => true,
                        'groups' => [
                            'PC'
                        ]
                    ],

                    [
                        'actions' => [
                            'login',
                            'signup',
                            'recover',
                            'reset-password',
                            'login-user',
                            'profileImage',
                            'download',
                            'add-admin',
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
                'class' => VerbFilter::class,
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

    /**
     * Lists all User models.
     *
     * @return mixed
     */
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

    /**
     * Displays a single User model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);

        $this->updateMenuItems($model);

        if ($model->isSelf() || User::hasDepartment('HR') || User::hasRole('GeneralManager')) {

            return $this->render('view', [
                'model' => $model
            ]);
        }
        return $this->render('view-mini', [
            'model' => $model
        ]);
    }

    public function actionSummary($id, $date = null)
    {
        $models = [
            'Projects' => 'Projects',
            'Experience' => 'Experience',
            'Tasks' => 'Tasks',
            'Salary' => 'Current Salary',
            'Tickets' => 'Tickets',
            'Skills' => 'Skills',
            'Awards' => 'Awards',
            'Warnings' => 'Warnings',
            'Hours' => 'Total Working Hours',
            'Sick' => 'Sick',
            'Absent' => 'Absent Days',
            'Leaves' => 'Approved Leaves'
        ];

        $user = User::findOne($id);
        $dataArray = [];

        $week_start = date('Y-m-d');

        $month = date('Y-m-d', strtotime($week_start . ' -30 days'));

        $new = date('');

        $year = date('Y-m-d');

        foreach ($models as $key => $value) {
            $columns = array();
            $columns['id'] = $value;

            switch ($key) {

                case 'Projects':
                    $columns['Overall'] = Team::myProjects($id)->count();
                    $columns['30 Days'] = null;
                    break;

                case 'Experience':
                    $columns['Overall'] = $user->getExperience();
                    $columns['30 Days'] = null;
                    break;

                case 'Tasks':
                    $columns['Overall'] = $user->getTask($new, $year)->count();
                    $columns['30 Days'] = $user->getTask($week_start, $month)->count();
                    break;

                case 'Salary':
                    if (User::isAdmin()) {
                        $columns['Overall'] = $user->lastSalary($new, $year);
                        $columns['30 Days'] = $user->lastSalary($week_start, $month);
                    }
                    break;

                case 'Tickets':
                    $columns['Overall'] = $user->getTickets($new, $year)->count();
                    $columns['30 Days'] = $user->getTickets($week_start, $month)->count();
                    break;

                case 'Skills':
                    $columns['Overall'] = $user->userSkills;
                    $columns['30 Days'] = null;
                    break;

                case 'Awards':
                    $columns['Overall'] = $user->profile ? $user->profile->getAwards()->count() : 0;
                    $columns['30 Days'] = null;
                    break;

                case 'Warnings':
                    $columns['Overall'] = $user->profile ? $user->profile->getWarnings()->count() : 0;
                    $columns['30 Days'] = null;
                    break;

                case 'Hours':
                    $columns['Overall'] = $user->getTotalWorkingHours($new, $year) != null ? $user->getTotalWorkingHours($new, $year) : 0;
                    $columns['30 Days'] = $user->getTotalWorkingHours($week_start, $month) != null ? $user->getTotalWorkingHours($week_start, $month) : 0;
                    break;

                case 'Sick':
                    $columns['Overall'] = $user->getSick($new, $year, true)->count();
                    $columns['30 Days'] = $user->getSick($month, $year, true)->count();
                    break;

                case 'Absent':
                    $columns['Overall'] = $user->getAbsentDays($new, $year, true);
                    $columns['30 Days'] = $user->getAbsentDays($month, $year, true);
                    break;

                case 'Leaves':
                    $columns['Overall'] = $user->getApprovedLeaves($new, $year)->count();
                    $columns['30 Days'] = $user->getApprovedLeaves($week_start, $month)->count();
                    break;
            }
            $dataArray[] = $columns;
        }

        return $this->renderPartial('summary', [
            'items' => $dataArray,
            'month' => $month,
            'user' => $user
        ]);
    }

    public function actionImage($id, $file = null, $thumbnail = false)
    {
        $model = $this->findModel($id, false);

        if ($model->profile == null) {
            throw new \yii\web\HttpException(404, Yii::t('app', 'Missing user profile page'));
        }

        $file = $model->getProfileImagePath();
        if ($thumbnail) {
            $h = is_numeric($thumbnail) ? $thumbnail : 100;
            $thumb_path = Yii::$app->runtimePath . '/thumbnail_' . $h . '_' . basename($file);
            if (is_file($thumb_path)) {
                $file = $thumb_path;
            } else {
                try {
                    $img = @Image::thumbnail($file, $h, null, ManipulatorInterface::THUMBNAIL_INSET);
                } catch (\RuntimeException $e) {
                    throw new \yii\web\HttpException(404, Yii::t('app', 'Missing user profile page'));
                }
                if ($img) {
                    $img->save($thumb_path);
                    $file = $thumb_path;
                }
            }
        }
        @ob_clean();
        return Yii::$app->response->sendFile($file);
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
            if ($model->validate()) {
                $model->setPassword($model->password);
                $model->generatePasswordResetToken();
                if ($model->save(false)) {
                    return $this->redirect([
                        'login'
                    ]);
                }
            }
        }
        return $this->render('signup', [
            'model' => $model
        ]);
    }

    /**
     * Creates a new User model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($profile_id = null)
    {
        $model = new User();

        // if last added user profile not exist
        $lastAddedUser = User::getLastAddedUser();
        $exist = Profile::find()->where([
            'id' => $lastAddedUser->id
        ])->exists();
        if (! $exist) {
            throw new HttpException(403, Yii::t('app', 'Please complete profile first of' . $lastAddedUser->full_name));
        }

        $model->loadDefaultValues();
        $model->role_id = UserRole::findByTitle('Employee');
        $model->state_id = User::STATE_INACTIVE;
        $model->scenario = 'add';
        if ($profile_id) {
            // fetches profile data from jitalent
            $profile = User::getProfileData($profile_id);
            if (isset($profile['candidate'])) {
                $model->full_name = $profile['candidate']['full_name'];
                $model->email = $profile['candidate']['email'];
            }
        }

        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {

            Yii::$app->response->format = Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load(Yii::$app->request->post())) {
            $model->saveUploadedFileModel($model, 'profile_file');

            if ($model->validate() && $model->ldapAddUser()) {
                $model->generatePasswordResetToken();
                $model->setPassword($model->password);
                if ($model->save()) {
                    $model->sendRegistrationMailtoAdmin();
                    $model->sendRegistrationMailtoUser();
                    Yii::$app->getSession()->setFlash('success', ' User Added Successfully.');

                    if ($profile_id) {
                        return $this->redirect(Url::toRoute([
                            '/employee/profile/add',
                            'id' => $model->id,
                            'profile_id' => $profile_id
                        ]));
                    }
                    return $this->redirect($model->getUrl());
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
        $model = new User();
        $model->scenario = 'token_request';
        if (isset($_POST['User'])) {
            $email = trim($_POST['User']['email']);
            if ($email != null) {

                $user = User::findOne([
                    'email' => $email
                ]);
                if ($user) {
                    $user->generatePasswordResetToken();
                    if (! $user->save()) {
                        throw new HttpException("Cant Generate Authentication Key");
                    }

                    $email = $user->email;
                    $sub = "Recover Your Account at: " . \Yii::$app->params['company'];
                    EmailQueue::add([
                        'from' => \Yii::$app->params['adminEmail'],
                        'to' => $email,
                        'subject' => $sub,
                        'html' => \yii::$app->view->renderFile('@app/mail/passwordResetToken.php', [
                            'user' => $user
                        ])
                    ]);

                    \Yii::$app->session->setFlash('success', 'Please check your email to reset your password.');
                } else {

                    \Yii::$app->session->setFlash('error', 'Email is not registered.');
                }
            } else {
                $model->addError('email', 'Email cannot be blank');
            }
        }
        $this->updateMenuItems($model);
        return $this->render('requestPasswordResetToken', [
            'model' => $model
        ]);
    }

    public function actionResetPassword($token)
    {
        $this->layout = 'guest-main';
        $model = User::findByPasswordResetToken($token);
        if (! ($model)) {
            \Yii::$app->session->setFlash('error', 'This URL is expired.');
            return $this->redirect([
                'user/recover'
            ]);
        }
        $newModel = new User([
            'scenario' => 'resetpassword'
        ]);
        if ($newModel->load(Yii::$app->request->post()) && $newModel->validate()) {
            $model->setPassword($newModel->password);
            $model->removePasswordResetToken();
            $model->generateAuthKey();
            $model->last_password_change = date('Y-m-d H:i:s');

            if ($model->save()) {
                \Yii::$app->session->setFlash('success', 'New password is saved successfully.');
            } else {
                \Yii::$app->session->setFlash('error', 'Error while saving new password.');
            }
        }
        $this->updateMenuItems($model);
        return $this->render('resetpassword', [
            'model' => $newModel
        ]);
    }

    public function actionLoginUser($token)
    {
        $this->layout = 'guest-main';
        $model = User::findByPasswordResetToken($token);
        if (! ($model)) {
            \Yii::$app->session->setFlash('error', 'This URL is expired.');
        } else {

            $model->removePasswordResetToken();
            $model->generateAuthKey();

            if ($model->save()) {
                \Yii::$app->session->setFlash('success', 'Login successfully.');
                \Yii::$app->user->login($model, 3600 * 24 * 30);
                return $this->redirect([
                    'changepassword'
                ]);
            } else {
                \Yii::$app->session->setFlash('error', 'Error while saving  .');
            }
        }
        return $this->redirect([
            'login'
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
            $model->saveUploadedFileModel($model, 'profile_file');
            if ($model->save())
                return $this->redirect($model->getUrl());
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
    public function actionFinalDelete($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        if (\Yii::$app->request->isPost) {
            $model->delete();
            if (\Yii::$app->request->isAjax) {
                return true;
            }
            \Yii::$app->getSession()->setFlash('success', \Yii::t('app', 'User Deleted Successfully.'));
            return $this->redirect([
                'index'
            ]);
        }
        return $this->render('final-delete', [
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
    // TODO::Start Here
    public function actionTransfer($id, $softdelete = false)
    {
        Yii::info('User Transfer action invoked');
        $user = $this->findModel($id);

        if (\Yii::$app->user->id == $user->id) {
            \Yii::$app->session->setFlash('user-action-error', 'You are not allowed to perform this operation.');
            return $this->goBack();
        }

        $model = new UserTransferForm();
        $model->from_user = $id;
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        $post = Yii::$app->request->post();

        if ($model->load($post) && $model->validate()) {
            $data = [];
            $list = self::moduleList();
            foreach ($list as $item) {
                $className = $item['class'];
                if (method_exists($className, 'transfer')) {
                    $data = array_merge($data, $className::transfer($id, $model->assign_to_id, $softdelete));
                }
            }
            if ($softdelete) {
                $user->softdelete();
            }
            \Yii::$app->getSession()->setFlash('success', "Transfer successfull !!!!");

            $previous = Url::previous('relieve');
            if ($previous) {
                Yii::$app->getSession()->remove('relieve');
                return $this->redirect($previous);
            }
            return $this->redirect([
                'user/view',
                'id' => $id
            ]);
        }

        $this->updateMenuItems($user);
        $data = $user->getTranaferList();
        return $this->render('transfer', [
            'user' => $user,
            'data' => $data,
            'model' => $model
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);

        if (\yii::$app->request->post()) {

            // $model->delete();
            $model->state_id = User::STATE_DELETED;
            $model->save();
            if (\Yii::$app->request->isAjax) {
                return true;
            }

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

        $status = User::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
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
            $model->role_id = UserRole::findByTitle('Employee');
            if ($model->validate() && $model->ldapAddUser()) {

                $model->setPassword($model->password);
                $model->generatePasswordResetToken();
                $model->state_id = User::STATE_ACTIVE;
                $model->role_id = UserRole::findByTitle('Employee');
                if ($model->save(false)) {
                    $model->sendRegistrationMailtoAdmin();
                    \Yii::$app->user->login($model);
                    return $this->redirect([
                        'dashboard'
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
            // TODO: change redirect to return url
            return $this->goBack(Yii::$app->getHomeUrl());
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
        Yii::$app->user->identity->stopAllTimers();
        Yii::$app->user->logout();

        return $this->goHome();
    }

    public function actionChangePassword($id = null)
    {
        if ($id == null) {
            $id = Yii::$app->user->id;
        }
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
            $oldpassword = $newModel->password;
            $model->setPassword($newModel->newPassword);
            $model->last_password_change = date('Y-m-d h:i:s');
            $model->generateAuthKey();
            if ($model->save()) {
                $msg = 'Password changed.';
                if (defined('ENABLE_LDAP')) {
                    $msg = $model->ldapChangePassword($oldpassword, $newModel->newPassword);
                }
                Yii::$app->getSession()->setFlash('success', $msg);
                $model->sendPasswordChangeMailtoUser();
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

    public function actionThemeParam()
    {
        $is_collapsed = Yii::$app->session->get('is_collapsed', 'sidebar-collapsed');
        $is_collapsed = empty($is_collapsed) ? 'sidebar-collapsed' : '';
        Yii::$app->session->set('is_collapsed', $is_collapsed);
    }

    /**
     * Creates ticket to IT for activating/deleting User
     *
     * @param integer $id
     */
    public function actionCreateTicket($id, $remove_user = false)
    {
        $helpdesk = Type::findActive()->andWhere([
            'like',
            'title',
            'IT'
        ])->one();
        $type = TicketType::findActive()->andWhere([
            'like',
            'title',
            'Software Problems'
        ])->one();
        $model = $this->findModel($id);

        $ticket = new Ticket();
        $ticket->loadDefaultValues();
        if ($remove_user) {
            $ticket->title = 'Delete User : ' . $model->full_name;
        } else {
            $ticket->title = 'Activate User : ' . $model->full_name;
        }
        $ticket->description = $model->full_name . '<br>' . 'Email: ' . $model->email . '<br>';
        $ticket->description .= 'Department : ' . $model->department . '<br>';
        $ticket->description .= 'IP : ' . Yii::$app->request->userIP . PHP_EOL;
        $ticket->helpdesk_id = $helpdesk->id;
        $ticket->type_id = $type->id;
        $ticket->state_id = Ticket::STATE_NEW;
        $ticket->estimated_time = 1800;
        $ticket->planned_start_date = date('Y-m-d H:i:s');
        $ticket->planned_end_date = date('Y-m-d H:i:s', strtotime("+1 day"));
        if ($ticket->save()) {
            return $this->redirect([
                '/helpdesk/ticket/update',
                'id' => $ticket->id
            ]);
        }
        \Yii::$app->session->setFlash('danger', $ticket->getErrorsString());
        return $this->redirect(\Yii::$app->request->referrer);
    }

    protected function findModel($id, $accessCheck = true)
    {
        if (($model = User::findOne($id)) !== null) {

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
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add'
                        ],
                        'visible' => User::isAdmin() || User::hasDepartment('HR')
                    ];
                }
                break;
            case 'transfer':
            case 'add':
                {
                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ],
                        'visible' => User::isAdmin()
                    ];
                }
                break;
            default:
            case 'view':

                if ($model != null) {
                    if (User::isAdmin())
                        $this->menu['shadow/session/login'] = [
                            'label' => '<span class="glyphicon glyphicon-refresh "></span> Shadow',
                            'title' => Yii::t('app', 'Login as ' . $model),
                            'url' => [
                                '/shadow/session/login',
                                'id' => $model->id
                            ],
                            'visible' => User::isManager()
                        ];

                    $this->menu['attendace/calendar/user'] = [
                        'label' => 'Attendance',
                        'title' => '<span class="glyphicon glyphicon-calendar"></span> Attendance',
                        'url' => [
                            '/attendance/calendar/user',
                            'id' => $model->id
                        ],
                        'visible' => User::isManager()
                    ];
                    $this->menu['transfer'] = [
                        'label' => 'Work Transfer',
                        'title' => Yii::t('app', 'Work Transfer'),
                        'url' => [
                            'transfer',
                            'id' => $model->id
                        ],
                        'visible' => User::isManager()
                    ];

                    $this->menu['create-ticket'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span> Ticket',
                        'title' => Yii::t('app', 'Add Ticket'),
                        'url' => [
                            'create-ticket',
                            'id' => $model->id
                        ],
                        'visible' => (User::isAdmin() || User::hasDepartment('HR'))
                    ];
                    $this->menu['employee/profile/view'] = [
                        'label' => '<span class="glyphicon glyphicon-eye-open"></span> Employee Profile',
                        'title' => Yii::t('app', 'View Profile'),
                        'url' => [
                            '/employee/profile/view',
                            'id' => $model->id
                        ]
                        // 'visible' => User::isAdmin() || User::hasDepartment('HR')
                    ];
                    $this->menu['employee/profile/update-image'] = [
                        'label' => '<span class="glyphicon glyphicon-pencil"></span> Update Profile Image',
                        'title' => Yii::t('app', 'Update Profile'),

                        'url' => [
                            'employee/profile/update-image',
                            'id' => $model->id
                        ],
                        'visible' => User::hasDepartment('HR')
                    ];
                    $this->menu['changepassword'] = [
                        'label' => '<span class="glyphicon glyphicon-paste"></span>',
                        'title' => Yii::t('app', 'changepassword'),
                        'url' => [
                            'changepassword',
                            'id' => $model->id
                        ],

                        'visible' => User::isManager()
                    ];
                    $this->menu['update'] = [
                        'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                        'title' => Yii::t('app', 'Update'),
                        'url' => $model->getUrl('update'),

                        'visible' => User::isManager()
                    ];

                    $this->menu['final-delete'] = [
                        'label' => '<span class="glyphicon glyphicon-trash"></span>',
                        'title' => Yii::t('app', 'Final Delete'),
                        'url' => $model->getUrl('final-delete'),

                        'visible' => User::isAdmin()
                    ];
                }
                $this->menu['index'] = [
                    'label' => '<span class="glyphicon glyphicon-list"></span>',
                    'title' => Yii::t('app', 'Manage'),
                    'url' => [
                        'index'
                    ],
                    'visible' => User::isManager()
                ];
        }
    }
}
