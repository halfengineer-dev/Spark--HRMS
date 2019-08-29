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
namespace app\modules\poll\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\models\User;
use app\modules\announcement\models\Category;
use app\modules\announcement\models\Post as Announcement;
use app\modules\announcement\models\PostUser;
use app\modules\poll\models\PollUser;
use app\modules\poll\models\Post;
use app\modules\poll\models\Response;
use app\modules\poll\models\Type;
use app\modules\poll\models\search\Post as PostSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use yii\helpers\Url;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * PostController implements the CRUD actions for Post model.
 */
class PostController extends TController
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
                            'view',
                            'update',
                            'ajax',
                            'assign',
                            'clone',
                            'export',

                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::hasRole("Manager");
                        }
                    ],
                    [
                        'actions' => [
                            'response'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::hasRole("Employee");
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
     * Lists all Post models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new PostSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Post model.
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
     * Creates a new Post model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd(/* $id*/)
    {
        $model = new Post();
        $model->loadDefaultValues();
        $model->state_id = Post::STATE_ACTIVE;

        /*
         * if (is_numeric($id)) {
         * $resume = Resume::findOne($id);
         * if ($resume)
         * $model->id = $id;
         * else
         * throw new NotFoundHttpException('The requested resume does not exist.');
         * }
         */

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'type_id' => Type::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->getUrl('view', $model->id));
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    public function actionAssign($id)
    {
        $searchModel = new \app\models\search\User();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $subQuery = PollUser::find()->select('user_id')->where([
            'poll_id' => $id
        ]);
        $dataProvider->query->andWhere([
            'not',
            [
                'id' => $subQuery
            ]
        ]);

        $model = new PollUser();
        $model->loadDefaultValues();
        $model->state_id = PollUser::STATE_ACTIVE;

        if (is_numeric($id)) {
            $poll = Post::findOne($id);
            if ($poll == null) {
                throw new NotFoundHttpException('The requested session does not exist.');
            }
            $model->poll_id = $id;
        }

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'question_id' => Post::class,
            'user_id' => User::class
        ]);

        $post = \yii::$app->request->post();

        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        $announcemnt = new Announcement();
        $announcemnt->loadDefaultValues();
        $announcemnt->checkRelatedData([
            'created_by_id' => User::class,
            'type_id' => Category::class
        ]);
        $postUser = new PostUser();
        $announcementCategory = Category::findByTitle('Critical');
        if (isset($post['Session']) && isset($post['Session']['ids'])) {
            $sessionIds = ($post['Session']['ids']);
            if (! empty($sessionIds)) {
                if (! empty($announcementCategory)) {
                    $announcemnt->title = $poll->question;
                    $announcemnt->content = "<a href='" . $poll->getUrl('response') . "'>" . $poll->getUrl('response') . "</a>";
                    $announcemnt->state_id = Announcement::STATE_DRAFT;
                    $announcemnt->type_id = $announcementCategory->id;
                    $announcemnt->is_sticky = 1;
                    $announcemnt->save();
                }

                foreach ($sessionIds as $sessionId) {
                    $user = User::findOne([
                        'id' => $sessionId,
                        'state_id' => User::STATE_ACTIVE
                    ]);
                    $new = new PollUser();
                    $new->loadDefaultValues();
                    $postUser = new PostUser();
                    $postUser->loadDefaultValues();
                    $new->state_id = PollUser::STATE_ACTIVE;
                    $new->poll_id = $id;
                    $new->user_id = $sessionId;
                    if (! $new->save()) {
                        print_r($new->getErrors());
                    }
                    if (! empty($announcementCategory && $user != null)) {
                        $postUser->user_id = $sessionId;
                        $postUser->announcement_id = $announcemnt->id;
                        $postUser->state_id = PostUser::STATE_ACTIVE;
                        $postUser->department_id = $user->type_id;
                        if (! $postUser->save()) {
                            print_r($new->getErrors());
                            die();
                        }
                    }
                }
                return $this->redirect([
                    '/poll/post/view',
                    'id' => $id
                ]);
            }
        }
        $this->updateMenuItems();
        return $this->render('assign', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Updates an existing Post model.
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
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model
        ]);
    }

    public function actionExport($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        $searchModel = new \app\modules\poll\models\search\Response();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere([
            'question_id' => $model->id
        ]);
        return $this->render('grid-response', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Clone an existing Post model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Post();
        $model->loadDefaultValues();
        $model->state_id = Post::STATE_ACTIVE;

        // $model->id = $old->id;
        $model->question = $old->question;
        $model->option_1 = $old->option_1;
        $model->option_2 = $old->option_2;
        $model->option_3 = $old->option_3;
        $model->option_4 = $old->option_4;
        $model->option_5 = $old->option_5;
        $model->type_id = $old->type_id;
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
     * Deletes an existing Post model.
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

    /**
     * Truncate an existing Post model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Post::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Post::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Post Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $Ids = Yii::$app->request->post('ids', []);
        $status = Post::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    /**
     * Finds the Post model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Post the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Post::findOne($id)) !== null) {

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
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'add'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['clear'] = [
                        'label' => '<span class="glyphicon glyphicon-remove"></span>',
                        'title' => Yii::t('app', 'Clear'),
                        'url' => [
                            'clear'
                        ],
                        'htmlOptions' => [
                            'data-confirm' => "Are you sure to delete all items?"
                        ],
                        'visible' => User::isAdmin()
                    ];
                }
                break;
            case 'response':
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
            case 'export':
                {
                    $this->menu['index'] = [
                        'label' => '<i class="fa fa-print"></i> ' . Yii::t('app', 'Export'),
                        'title' => 'Export',
                        'url' => Url::current([
                            'export' => 1
                        ]),
                        'visible' => User::isAdmin()
                    ];
                }
                break;

            case 'clone':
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
            default:
            case 'view':
                {

                    $this->menu['manage'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                    ];
                    if ($model != null) {
                        $this->menu['export'] = array(
                            'label' => '<span class="fa fa-cloud-download">Export</span>',
                            'title' => Yii::t('app', 'Export'),
                            'url' => array(
                                'export',
                                'id' => $model->id,
                                'export' => 1
                            )
                        );
                        $this->menu['clone'] = array(
                            'label' => '<span class="glyphicon glyphicon-copy"></span>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ]
                        );

                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update')
                        ];
                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'url' => $model->getUrl('delete')
                        ];
                    }
                }
        }
    }

    public function actionResponse($id)
    {
        $response = Response::findOne([
            'question_id' => $id,
            'created_by_id' => \Yii::$app->user->id
        ]);

        if ($response != null) {
            $model = $response;
        } else {
            $model = new Response();
            $model->state_id = Response::STATE_ACTIVE;
        }

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'question_id' => Post::class
        ]);
        $poll = $this->findModel($id);
        $model->question_id = $id;
        $post = \yii::$app->request->post();

        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {
            $model->answer = $post['Response']['answer'];
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Your answer is saved successfully.Thank you !');
                return $this->redirect(Yii::$app->request->referrer);
            }
        }

        $this->updateMenuItems($model);
        return $this->render('/response/add', [
            'model' => $model,
            'question' => $poll
        ]);
    }
}
