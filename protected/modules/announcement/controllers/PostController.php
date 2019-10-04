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
namespace app\modules\announcement\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\modules\announcement\models\Category;
use app\modules\announcement\models\Post;
use app\modules\announcement\models\PostUser;
use app\modules\announcement\models\search\Post as PostSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\data\ActiveDataProvider;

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
                        'ranks' => [
                            '>10000'
                        ]
                    ],
                    [
                        'actions' => [
                            'index',
                            'add',
                            'update',
                            'clone'
                        ],
                        'allow' => true,
                        'groups' => [
                            'Directors',
                            'HR'
                        ]
                    ],
                    [
                        'actions' => [
                            'view',
                            'ajax',
                            'close'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=100'
                        ]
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

    public function actionClose($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        $aanounc = $model->postUsers;
        $userIds = [];
        foreach ($aanounc as $as) {
            $userIds[] = $as->user_id;
        }
        $key = array_search(Yii::$app->user->identity->id, $userIds);
        $postUser = PostUser::findOne([
            'user_id' => $userIds[$key],
            'announcement_id' => $model->id
        ]);
        $postUser->state_id = PostUser::STATE_DELETED;
        $postUser->save();
    }

    /**
     * Displays a single Post model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id,false);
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
        $dept = new PostUser();
        $model->loadDefaultValues();
        $dept->loadDefaultValues();
        $model->state_id = Post::STATE_DRAFT;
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
            'type_id' => Category::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post)) {

            if (isset($post['Post'])) {
                $model->setAttributes($post['Post']);
                if (! empty($post['PostUser']['department_id'])) {
                    $deptIds = $post['PostUser']['department_id'];
                }
                if ($model->save()) {
                    if(!empty($deptIds)){
                        foreach ($deptIds as $id) {
                            $users = User::findActive()->where([
                                'type_id' => $id
                            ]);
                            if ($users != null) {
                                foreach ($users->each() as $user) {
                                    $postUser = new PostUser();
                                    $postUser->loadDefaultValues();
                                    $postUser->user_id = $user->id;
                                    $postUser->department_id = $user->type_id;
                                    $postUser->announcement_id = $model->id;
                                    $postUser->state_id = PostUser::STATE_ACTIVE;
                                    $postUser->save();
                                }
                            }
                        }
                    }else{
                        $postUser = new PostUser();
                        $postUser->loadDefaultValues();
                        $postUser->announcement_id = $model->id;
                        $postUser->state_id = PostUser::STATE_ACTIVE;
                        $postUser->save();
                    }
                  
                }
            }
            return $this->redirect($model->getUrl());
        }

        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model,
            'department' => $dept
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
        $dept = new PostUser();
        $model = $this->findModel($id);
        $ids = [];
        if (! empty($model->postUsers)) {
            foreach ($model->postUsers as $id) {
                $ids[] = $id->department_id;
            }
        }
        $dept->department_id = $ids;
        $dept->loadDefaultValues();
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            if (isset($post['Post'])) {
                $model->setAttributes($post['Post']);
                if (! empty($post['PostUser']['department_id'])) {
                    $deptIds = $post['PostUser']['department_id'];
                }
                if ($model->save()) {
                    PostUser::updateAll([
                        'state_id' => PostUser::STATE_DELETED
                    ],
                        [
                           'announcement_id' => $model->id
                        ]
                    );
                    
                    if(!empty($deptIds)){
                    foreach ($deptIds as $id) {
                        $users = User::findActive()->where([
                            'type_id' => $id
                        ]);
                        if ($users != null) {
                            foreach ($users->each() as $user) {
                                $postUser = new PostUser();
                                $postUser->loadDefaultValues();
                                $postUser->user_id = $user->id;
                                $postUser->department_id = $user->type_id;
                                $postUser->announcement_id = $model->id;
                                $postUser->state_id = PostUser::STATE_ACTIVE;
                                $postUser->save();
                            }
                        }
                    }
                    }else{
                        $postUser = new PostUser();
                        $postUser->loadDefaultValues();
                        $postUser->announcement_id = $model->id;
                        $postUser->state_id = PostUser::STATE_ACTIVE;
                        $postUser->save();
                    }
                }
            }
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems($model);
        return $this->render('update', [
            'model' => $model,
            'department' => $dept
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

        $model->title = $old->title;

        $model->content = $old->content;

        $model->is_sticky = $old->is_sticky;

        $model->type_id = $old->type_id;

        $model->state_id = $old->state_id;

        $model->end_time = $old->end_time;

        $model->company_id = $old->company_id;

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
