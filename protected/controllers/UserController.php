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
use app\modules\attendance\models\LeaveRequest;
use app\modules\employee\models\Profile;
use app\modules\helpdesk\models\Ticket;
use app\modules\pms\models\Task;
use app\modules\qa\models\Request;
use app\modules\review\models\Goal;
use Yii;
use yii\imagine\Image;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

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
                            'changepassword',
                            'toggle',
                            'image-manager',
                            'image-upload',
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
                        'ranks' => [
                            '>10000'
                        ]
                    ],
                    [
                        'actions' => [
                            'index',
                            'add',
                            'update'
                        ],
                        'allow' => true,
                        'groups' => [
                            'HR',
                            'Directors'
                        ]
                    ],

                    [
                        'actions' => [
                            'login',
                            'signup',
                            'recover',
                            'resetpassword',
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
                'class' => \yii\filters\VerbFilter::class,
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
        return $this->render('view', [
            'model' => $model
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
    public function actionAdd()
    {
        $model = new User();
        $model->loadDefaultValues();
        $model->role_id = UserRole::findByTitle('Employee');
        $model->state_id = User::STATE_INACTIVE;
        $model->scenario = 'add';
        if (Yii::$app->request->isAjax && $model->load(Yii::$app->request->post())) {

            Yii::$app->response->format = Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load(Yii::$app->request->post())) {
            // $model->state_id = User::STATE_ACTIVE;
            $model->saveUploadedFileModel($model, 'profile_file');

            if ($model->validate()) {
                $model->generatePasswordResetToken();
                $model->sendRegistrationMailtoAdmin();
                $model->sendRegistrationMailtoUser();
                $model->setPassword($model->password);
                if ($model->save()) {
                    Yii::$app->getSession()->setFlash('success', ' User Added Successfully.');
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

    public function actionResetpassword($token)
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
            \Yii::$app->getSession()->setFlash('success', \Yii::t('app', 'File Deleted Successfully.'));
            return $this->redirect([
                'index'
            ]);
        }
        return $this->render('delete', [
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
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);

        if (\Yii::$app->user->id == $model->id) {
            \Yii::$app->session->setFlash('user-action-error', 'You are not allowed to perform this operation.');
            return $this->goBack();
        }

        $transfer = [

            'app\modules\pms\models\Project' => [
                'manager_id'
            ],

            'app\modules\pms\models\Task' => [
                'assign_to_id'
            ],

            'app\models\Department' => [
                'manager_id'
            ],

            'app\modules\review\models\Goal' => [
                'manager_id'
            ],

            'app\modules\review\models\Feedback' => [
                'manager_id'
            ],

            'app\modules\helpdesk\models\Ticket' => [
                'assign_to_id'
            ],

            'app\modules\helpdesk\models\Permission' => [
                'assign_to_id'
            ],

            'app\modules\training\models\Session' => [
                'trainer_id'
            ],

            'app\modules\qa\models\Request' => [
                'assign_to_id'
            ]
        ];

        $delete = [

            'app\modules\attendance\models\Record' => [
                'user_id'
            ],

            'app\modules\attendance\models\LeaveRequest' => [
                'created_by_id'
            ],

            'app\modules\attendance\models\Event' => [
                'user_id'
            ],

            'app\modules\announcement\models\PostUser' => [
                'user_id'
            ],

            'app\models\Feed' => [
                'created_by_id'
            ],

            'app\modules\comment\models\Comment' => [
                'created_by_id'
            ],

            'app\modules\favorite\models\Item' => [
                'created_by_id'
            ],

            'app\modules\helpdesk\models\Ticket' => [
                'created_by_id'
            ],

            'app\modules\helpdesk\models\Permission' => [
                'created_by_id'
            ],

            'app\modules\review\models\MonthlyFeedback' => [
                'created_by_id'
            ],

            'app\modules\review\models\Feedback' => [
                'created_by_id'
            ],

            'app\modules\pms\models\Timer' => [
                'created_by_id'
            ],

            'app\modules\pms\models\Team' => [
                'user_id'
            ],

            'app\modules\helpdesk\models\Timer' => [
                'created_by_id'
            ],

            'app\modules\poll\models\Response' => [
                'created_by_id'
            ],

            'app\modules\qa\models\Timer' => [
                'created_by_id'
            ],

            'app\modules\pms\models\ProjectStatus' => [
                'created_by_id'
            ],

            'app\models\UserStatus' => [
                'created_by_id'
            ],

            'app\modules\review\models\My' => [
                'created_by_id'
            ]
        ];

        $close = [

            'app\modules\employee\models\Profile' => [
                'id',
                2
            ],

            'app\modules\employee\models\Address' => [
                'employee_id',
                2
            ],

            'app\modules\employee\models\Attributes' => [
                'employee_id',
                2
            ],

            'app\modules\employee\models\Award' => [
                'employee_id',
                2
            ],

            'app\modules\employee\models\Bank' => [
                'employee_id',
                2
            ],

            'app\modules\employee\models\Document' => [
                'employee_id',
                2
            ],

            'app\modules\employee\models\Education' => [
                'employee_id',
                2
            ],

            'app\modules\employee\models\Family' => [
                'employee_id',
                2
            ],

            'app\modules\employee\models\Fitness' => [
                'employee_id',
                2
            ],

            'app\modules\employee\models\HealthCard' => [
                'employee_id',
                2
            ],

            'app\modules\employee\models\Identity' => [
                'employee_id',
                2
            ],

            'app\modules\employee\models\Package' => [
                'employee_id',
                2
            ],

            'app\modules\employee\models\Reference' => [
                'employee_id',
                2
            ],

            'app\modules\employee\models\Relieve' => [
                'employee_id',
                4
            ],

            'app\modules\employee\models\Warning' => [
                'employee_id',
                2
            ],

            'app\modules\employee\models\WorkHistory' => [
                'employee_id',
                2
            ],

            'app\modules\employee\models\Skill' => [
                'employee_id',
                2
            ],

            'app\modules\employee\models\Template' => [
                'user_id',
                2
            ],

            'app\modules\attendance\models\AccessCard' => [
                'user_id',
                2
            ],

            'app\modules\pms\models\Task' => [
                'created_by_id',
                6
            ],

            'app\modules\qa\models\Request' => [
                'created_by_id',
                4
            ],

            'app\modules\qa\models\Issue' => [
                'created_by_id',
                2
            ],

            'app\modules\helpdesk\models\Ticket' => [
                'created_by_id',
                2
            ],

            'app\modules\helpdesk\models\Permission' => [
                'created_by_id',
                2
            ]
        ];

        $leaves = LeaveRequest::find()->andWhere([
            'created_by_id' => $id,
            'state_id' => LeaveRequest::STATE_PENDING
        ]);
        if (! empty($leaves)) {
            foreach ($leaves->each() as $leave) {
                $leave->state_id = LeaveRequest::STATE_CANCELLED;
                $leave->save();
            }
        }

        $goals = Goal::find()->andWhere([
            'user_id' => $id
        ])->andWhere([
            'in',
            'state_id',
            [
                Goal::STATE_DEFINED,
                Goal::STATE_INREVIEW
            ]
        ]);

        if (! empty($goals)) {
            foreach ($goals->each() as $goal) {
                $goal->final_rating = 0;
                $goal->comments = 'User Deleted';
                $goal->state_id = Goal::STATE_COMPLETED;
                $goal->save();
            }
        }
        $task = new UserTransferForm();
        $task->task = UserTransferForm::IS_CHECKED;
        $task->assign_to_id = Yii::$app->user->id;

        $projects = $model->getProjectsManaged();

        $post = Yii::$app->request->post();

        if (isset($post['UserTransferForm'])) {
            $assign_user_id = $post['UserTransferForm']['assign_to_id'];

            if ($assign_user_id != null && $post['UserTransferForm']['task'] == UserTransferForm::IS_CHECKED) {

                Task::reassign($assign_user_id, $id);

                if ($post['UserTransferForm']['ticket'] == UserTransferForm::IS_CHECKED) {
                    Ticket::reassign($assign_user_id, $id);
                }

                if ($post['UserTransferForm']['testrequest'] == UserTransferForm::IS_CHECKED) {
                    Request::reassign($assign_user_id, $id);
                }

                if ($post['UserTransferForm']['project'] == UserTransferForm::IS_CHECKED) {
                    foreach ($projects->each() as $project) {
                        $project->manager_id = $assign_user_id;
                        $project->save();
                    }
                }

                $model->state_id = User::STATE_DELETED;
                $profile = Profile::findActive()->andWhere([
                    'created_by_id' => $model->id
                ])->one();

                if ($profile != null) {
                    $profile->exit_date = date('Y-m-d');
                }
                if ($model->save()) {

                    Yii::$app->session->setFlash('success', 'User deleted successfully !');

                    $this->redirect($model->getUrl());
                }
            } else {

                if ($task->assign_to_id == null) {
                    $task->addError('assign_to_id', 'Assign to cannot be blank.');
                }

                if ($task->task == UserTransferForm::NOT_CHECKED) {
                    $task->addError('task', 'Please check tasks.');
                }
            }
        }
        $assigned_tasks = $model->assignedTasks($id);
        $assigned_tickets = $model->assignedTickets();
        $assigned_requests = $model->assignedRequests();
        return $this->render('delete', [
            'model' => $task,
            'user' => $model,
            'task_count' => $assigned_tasks,
            'ticket_count' => $assigned_tickets,
            'testrequest_count' => $assigned_requests,
            'project_count' => is_null($projects) ? 0 : count([
                $projects
            ])
        ]);
    }

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $Ids = Yii::$app->request->post('ids', []);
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
            if ($model->validate()) {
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

    public function actionImage($id, $file = null, $thumbnail = false)
    {
        $model = $this->findModel($id, false);

        if ($model->profile == null) {
            throw new \yii\web\HttpException(404, Yii::t('app', 'Missing user profile page'));
        }

        $image = $model->profile->profileImage;

        if ($image != null) {
            $file = $image->getFullPath();
        }

        if (! is_file($file)) {
            $images = $model->profile->profileImage;
            if (! empty($images)) {
                $file = $images[0]->getFullPath();
            }
            if (! is_file($file)) {
                $file = Yii::$app->view->theme->basePath . '/img/default.jpeg';
            }
        }
        if ($thumbnail) {
            $h = is_numeric($thumbnail) ? $thumbnail : 100;

            $thumb_path = UPLOAD_PATH . 'thumbnail_' . $model->image_file;
            $img = Image::thumbnail($file, $h, null, ManipulatorInterface::THUMBNAIL_INSET);
            $img->save($thumb_path);
            $file = $thumb_path;
        }
        return Yii::$app->response->sendFile($file);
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
            $model->last_password_change = date('Y-m-d h:i:s');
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

    public function actionThemeParam()
    {
        $is_collapsed = Yii::$app->session->get('is_collapsed', 'sidebar-collapsed');
        $is_collapsed = empty($is_collapsed) ? 'sidebar-collapsed' : '';
        Yii::$app->session->set('is_collapsed', $is_collapsed);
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
                    $this->menu['add'] = array(
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add'
                        ],
                        'visible' => User::isAdmin() || User::hasDepartment('HR')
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
            default:
            case 'view':

                if ($model != null && $model->id != 1)
                    $this->menu['shadow'] = array(
                        'label' => '<span class="glyphicon glyphicon-refresh ">Shadow</span>',
                        'title' => Yii::t('app', 'Login as ' . $model),
                        'url' => [
                            '/shadow/session/login',
                            'id' => $model->id
                        ],
                    /* 'htmlOptions'=>[], */
                    'visible' => User::isManager()
                    );
                if ($model != null)
                    $this->menu['add-profile'] = array(
                        'label' => '<span class="glyphicon glyphicon-plus">Profile</span>',
                        'title' => Yii::t('app', 'Add Profile'),
                        'url' => [
                            '/employee/profile/add',
                            'id' => $model->id
                        ],
                        'visible' => User::isManager()
                    );
                if ($model != null) {
                    $this->menu['add-access-card'] = array(
                        'label' => '<span class="glyphicon glyphicon-plus">Access Card</span>',
                        'title' => Yii::t('app', 'Add Access Card'),
                        'url' => [
                            '/attendance/access-card/add',
                            'id' => $model->id
                        ],
                        'visible' => User::hasDepartment('HR') && User::hasRole('Manager')
                    );
                }
                if ($model != null)
                    $this->menu['employee-profile'] = array(
                        'label' => '<span class="glyphicon glyphicon-eye-open">Employee Profile</span>',
                        'title' => Yii::t('app', 'View Profile'),
                        'url' => [
                            '/employee/profile/view',
                            'id' => $model->id
                        ]
                        // 'visible' => User::isManager()
                    );
                if ($model != null)
                    $this->menu['changepassword'] = array(
                        'label' => '<span class="glyphicon glyphicon-paste"></span>',
                        'title' => Yii::t('app', 'changepassword'),
                        'url' => [
                            'changepassword',
                            'id' => $model->id
                        ],

                        'visible' => User::isManager()
                    );
                if ($model != null)
                    $this->menu['update'] = array(
                        'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                        'title' => Yii::t('app', 'Update'),
                        'url' => $model->getUrl('update'),

                        'visible' => User::isManager()
                    );

                $this->menu['manage'] = array(
                    'label' => '<span class="glyphicon glyphicon-list"></span>',
                    'title' => Yii::t('app', 'Manage'),
                    'url' => [
                        'index'
                    ],
                    'visible' => User::isManager()
                );
                if ($model != null)
                    $this->menu['final-delete'] = array(
                        'label' => '<span class="glyphicon glyphicon-trash"></span>',
                        'title' => Yii::t('app', 'Final Delete'),
                        'url' => $model->getUrl('final-delete'),

                        'visible' => User::isAdmin()
                    );
        }
    }
}
