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
namespace app\modules\favorite\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\modules\favorite\models\Item;
use app\modules\favorite\models\search\Item as FavoriteItemSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use app\modules\pms\models\search\Project as ProjectSearch;
use app\modules\pms\models\search\Task as TaskSearch;
use app\models\search\User as UserSearch;
use app\modules\training\models\search\Session as SessionSearch;
use app\modules\pms\models\search\Client as ClientSearch;
use app\modules\pms\models\search\Invoice as InvoiceSearch;
use app\modules\review\models\search\Goal as GoalSearch;
use app\modules\pms\models\search\Agreement as AgreementSearch;
use app\modules\inventory\models\search\Item as ItemSearch;
use app\modules\company\models\search\Company as CompanySearch;
use app\modules\wiki\models\search\Document as DocumentSearch;

/**
 * FavoriteController implements the CRUD actions for Item model.
 */
class ItemController extends TController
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
                            'count-favorite'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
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
     * Lists all Item models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new FavoriteItemSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $projectModel = new ProjectSearch();
        $taskModel = new TaskSearch();
        $userModel = new UserSearch();
        $sessionModel = new SessionSearch();
        $clientModel = new ClientSearch();
        $invoiceModel = new InvoiceSearch();
        $goalModel = new GoalSearch();
        $agreementModel = new AgreementSearch();
        $itemModel = new ItemSearch();
        $companyModel = new CompanySearch();
        $documentModel = new DocumentSearch();
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'projectModel'=> $projectModel,
            'taskModel' => $taskModel,
            'userModel' => $userModel,
            'sesssionModel' => $sessionModel,
            'clientModel' => $clientModel,
            'invoiceModel' => $invoiceModel,
            'goalModel' => $goalModel,
            'agreementModel' => $agreementModel,
            'itemModel' => $itemModel,
            'companyModel' => $companyModel,
            'documentModel' => $documentModel
        ]);
    }

    /**
     * Displays a single Item model.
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
     * Creates a new Item model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd()
    {
        \Yii::$app->response->format = 'json';
        $response = [
            'status' => '400',
            'count' => 0
        ];
        $post = \yii::$app->request->post();
        if(!empty($post['model'] && $post['id'] )){
            $type = $post['model'];
            $modelClass = trim($type, '"');
            $id = $post['id'];
            $model = $modelClass::findOne($id);
            Item::add($model);
            $response['status'] = 200;
            return $this->redirect($model->getUrl());
        }
        return $response;
    }

    /**
     * Updates an existing Item model.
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

    public function actionCountFavorite()
    {
        \Yii::$app->response->format = 'json';
        $response = [
            'status' => '400',
            'count' => 0
        ];
        $count = Item::find()->where([
            'state_id' => Item::STATE_ACTIVE,
            'created_by_id' => \Yii::$app->user->id
        ])->count();

        if (! empty($count)) {
            $favorites = Item::find()->where([
                'state_id' => Item::STATE_ACTIVE,
                'created_by_id' => \Yii::$app->user->id
            ])
                ->limit('5')
                ->orderBy([
                'id' => SORT_DESC
            ])
                ->all();
            if ($favorites) {
                foreach ($favorites as $favorite) {

                    $time = \Yii::$app->formatter->asRelativeTime(strtotime($favorite->created_on));

                    $url = $favorite->createUrl($favorite->model_type, $favorite->model_id);

                    $response['data'][] = [
                        'key' => $favorite->id,
                        'html' => "<a class='content' data-id='{$favorite->id}' href='$url'> <div class='notification-item'>
                        <p class='item-title'>$favorite<spna class='pull-right'> $time </span></p>
                       
                        </div>
                        </a>"
                    ];
                }
            }
            $response['status'] = 200;
            $response['count'] = $count;
        }

        return $response;
    }

    /**
     * Deletes an existing Favorite model.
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
     * Truncate an existing Favorite model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Item::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Item::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Favorite Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $Ids = Yii::$app->request->post('ids', []);
        $status = Item::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }
    
    /**
     * Finds the Item model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Item the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Item::findOne($id)) !== null) {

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
                    
                    $this->menu['clear'] = [
                        'label' => '<span class="glyphicon glyphicon-remove"></span>',
                        'title' => Yii::t('app', 'Clear'),
                        'url' => [
                            'clear'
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
                            'url' => [
                                'clone',
                                'id' => $model->id
                            ]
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
