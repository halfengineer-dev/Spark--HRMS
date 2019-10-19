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
namespace app\modules\pms\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\Department;
use app\models\User;
use app\modules\pms\models\Project;
use app\modules\pms\models\ReleaseSheet;
use app\modules\pms\models\ReleaseSheetItem;
use app\modules\pms\models\search\ReleaseSheet as ReleaseSheetSearch;
use app\modules\pms\models\search\ReleaseSheetItem as ReleaseSheetItemSearch;
use Yii;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * ReleaseSheetController implements the CRUD actions for ReleaseSheet model.
 */
class ReleaseSheetController extends TController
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
                            'add',
                            'update',
                            'clone',
                            'ajax',
                            'message'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>5000'
                        ]
                    ],
                    [
                        'actions' => [
                            'index',
                            'view',
                            'today'
                        ],
                        'allow' => true,
                        'roles' => [
                            '@'
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all ReleaseSheet models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ReleaseSheetSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single ReleaseSheet model.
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
    
    
    public function actionToday()
    {
        $searchModel = new ReleaseSheetItemSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->joinWith('releaseSheet as s');
        $dataProvider->query->andWhere([
            's.date' => date('Y-m-d')
        ]);
        $this->updateMenuItems();
        return $this->render('/release-sheet-item/index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Creates a new ReleaseSheet model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new ReleaseSheet();
        $model->loadDefaultValues();
        $model->state_id = ReleaseSheet::STATE_NOT_RELEASED;

        if (is_numeric($id)) {
            $project = Project::findOne($id);

            if (empty($project))
                throw new NotFoundHttpException('The requested project does not exist.');
        }

        $model->checkRelatedData([
            'created_by_id' => User::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        $save = false;
        if ($model->load($post)) {
            if ($post['Project']['platform'] == null) {
                $model->addError('platform', "Platform cannot be blank");
            } else {

                $release_model = ReleaseSheet::find()->where([
                    'date' => $post['ReleaseSheet']['date']
                ])->one();

                if ($release_model != null) {
                    if (isset($release_model->releaseSheetItems)) {
                        if ($release_model->checkItem($id, $post['Project']['platform'])) {
                            $model->addError('platform', 'Project of same platform already exists in ReleaseSheet dated ' . $release_model->date);
                        } else {
                            $release_item = new ReleaseSheetItem();
                            $release_item->project_id = $id;
                            $release_item->platform_id = $post['Project']['platform'];
                            $release_item->release_sheet_id = $release_model->id;
                            if ($release_item->save()) {
                                $save = true;
                                Yii::$app->session->setFlash('success', 'Project added in ReleaseSheet !!');
                            }
                        }
                    }
                } else {
                    $new_release = new ReleaseSheet();
                    $new_release->date = $post['ReleaseSheet']['date'];
                    $new_release->type_id = $post['ReleaseSheet']['type_id'];
                    $new_release->state_id = ReleaseSheet::STATE_NOT_RELEASED;
                    if ($new_release->save()) {
                        $new_release_item = new ReleaseSheetItem();
                        $new_release_item->project_id = $id;
                        $new_release_item->platform_id = $post['Project']['platform'];
                        $new_release_item->release_sheet_id = $new_release->id;
                        if ($new_release_item->save()) {
                            $save = true;
                            Yii::$app->session->setFlash('success', 'Project added in ReleaseSheet !!');
                        }
                    }
                }
                if ($save) {
                    $this->redirect([
                        'project/view',
                        'id' => $id
                    ]);
                }
            }
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model,
            'project' => $project
        ]);
    }

    /**
     * Updates an existing ReleaseSheet model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $releaseId = ReleaseSheetItem::find()->where([
            'release_sheet_id' => $id
        ])->one();

        $project = Project::find()->where([
            'id' => $releaseId->project_id
        ])->one();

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
            'model' => $model,
            'project' => $project
        ]);
    }

    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new ReleaseSheet();
        $model->loadDefaultValues();
        $releaseId = ReleaseSheetItem::find()->where([
            'release_sheet_id' => $id
        ])->one();

        $project = Project::find()->where([
            'id' => $releaseId->project_id
        ])->one();
        $model->state_id = ReleaseSheet::STATE_RELEASED;

        $model->date = $old->date;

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
            'model' => $model,
            'project' => $project
        ]);
    }

    public function actionMessage($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        $department = Department::findActive();
        if (! empty($department)) {
            $subject = "ReleaseSheet - " . date('Y.m.d');
            foreach ($department->each() as $department) {
                $to = $department->email;
                $model->sendMail($to, $subject);
            }
            Yii::$app->session->setFlash('success', 'Thank you!!! ReleaseSheet has been sent.');
        }
        return $this->render('view', [
            'model' => $model
        ]);
    }

    /**
     * Deletes an existing ReleaseSheet model.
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
     * Truncate an existing ReleaseSheet model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = ReleaseSheet::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            ReleaseSheet::truncate();
        }
        \Yii::$app->session->setFlash('success', 'ReleaseSheet Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the ReleaseSheet model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return ReleaseSheet the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = ReleaseSheet::findOne($id)) !== null) {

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
                    // $this->menu['add'] = [
                    // 'label' => '<span class="glyphicon glyphicon-plus"></span>',
                    // 'title' => Yii::t('app', 'Add'),
                    // 'url' => [
                    // 'add'
                    // ],
                    // 'visible' => User::isAdmin ()
                    // ];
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
            case 'update':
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
                        $this->menu['manage'] = [
                            'label' => '<span class="glyphicon glyphicon-envelope"></span>',
                            'title' => Yii::t('app', 'Send Message'),
                            'url' => [
                                'message',
                                'id' => $model->id
                            ]
                            // 'visible' => User::isAdmin ()
                        ];
                        $this->menu['delete'] = [
                            'label' => '<span class="glyphicon glyphicon-trash"></span>',
                            'title' => Yii::t('app', 'Delete'),
                            'htmlOptions' => [
                                'data-confirm' => "Are you sure to delete all items?"
                            ],
                            'url' => $model->getUrl('delete')
                            // 'visible' => User::isAdmin ()
                        ];
                    }
                }
        }
    }
}
