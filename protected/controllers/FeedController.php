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

use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\Feed;
use app\models\User;
use app\models\search\Feed as FeedSearch;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\Milestone;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * FeedController implements the CRUD actions for Feed model.
 */
class FeedController extends TController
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
                            'ajax',
                            'more',
                            'module',
                            'get',
                            'project'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
                        ]
                    ],
                    [
                        'actions' => [
                            'index',
                            'delete',
                            'mass',
                            'clear'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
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

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';
        $status = Feed::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    /**
     * Lists all Feed models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new FeedSearch();
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Feed model.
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
     * Deletes an existing Feed model.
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
     * Truncate an existing Feed model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Feed::find();

        foreach ($query->batch() as $models) {
            foreach ($models as $model) {
                $model->delete();
            }
        }
        if ($truncate) {
            Feed::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Feed Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Feed model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Feed the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Feed::findOne($id)) !== null) {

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
            default:
            case 'view':
                {
                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    if ($model != null) {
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

    public function actionMore($id = null)
    {
        $dataProvider = Feed::getRecentFeedsWhere();

        return $this->render('more', [
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Get Project Activities
     *
     * @param integer $id
     * @return string
     */
    public function actionProject($id = null)
    {
        $query = Feed::find()->cache();

        if (! User::hasRankGreaterThan(9000)) {
            $query->where([
                'created_by_id' => \Yii::$app->user->id
            ]);
            $query->andWhere([
                'not in',
                'model_type',
                [
                    Milestone::class,
                    Invoice::class
                ]
            ]);
        }

        $query->andWhere([
            'project_id' => $id
        ]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);

        return $this->render('more', [
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionModule($id)
    {
        $conditions = [];

        if ($id != Yii::$app->id) {
            $conditions = [
                'model_type' => $id
            ];
        }
        $dataProvider = Feed::getRecentFeedsWhere($conditions);
        return $this->render('more', [
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionGet($model, $id, $u = null, $q = null)
    {
        if (! class_exists($model)) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        $object = $model::findOne($id);

        if ($object == null) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }

        if (! $object->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $object->getFeeds(),
            'sort' => [
                'defaultOrder' => [
                    'id' => SORT_DESC
                ]
            ]
        ]);
        $dataProvider->query->andFilterWhere([
            'created_by' => $u
        ]);

        $this->updateMenuItems();
        return $this->render('more', [
            'dataProvider' => $dataProvider
        ]);
    }
}
