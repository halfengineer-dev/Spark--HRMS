<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
 ████████╗ ██████╗ ██╗  ██╗███████╗██╗
 ╚══██╔══╝██╔═══██╗╚██╗██╔╝██╔════╝██║
 .  ██║   ██║   ██║ ╚███╔╝ ███████╗██║
 .  ██║   ██║   ██║ ██╔██╗ ╚════██║██║
 .  ██║   ╚██████╔╝██╔╝ ██╗███████║███████╗
 .  ╚═╝    ╚═════╝ ╚═╝  ╚═╝╚══════╝╚══════╝

 */
namespace app\modules\electricity\controllers;

use app\components\TActiveForm;
use app\components\TController;
use app\components\TPdfWriter;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use app\modules\electricity\models\Meter;
use app\modules\electricity\models\Reading;
use app\modules\electricity\models\search\Reading as ReadingSearch;
use Yii;
use yii\data\ArrayDataProvider;
use yii\helpers\Url;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * ReadingController implements the CRUD actions for Reading model.
 */
class ReadingController extends TController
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
                            'clear',
                            'delete'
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
                            'clone',
                            'ajax',
                            'sheet',
                            'select'
                        ],
                        'allow' => true,
                        'groups' => [
                            'Directors',
                            'HR',
                            'Finance'
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all Reading models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new ReadingSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $this->updateMenuItems();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Displays a single Reading model.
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
     * Lists all Meters.
     *
     * @return mixed
     */
    public function actionSelect()
    {
        $this->updateMenuItems();

        return $this->render('select', [
            'meters' => Meter::findActive()->all()
        ]);
    }

    /**
     * Creates a new Reading model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id)
    {
        $model = new Reading();
        $model->loadDefaultValues();
        $model->state_id = Reading::STATE_ACTIVE;

        if (is_numeric($id)) {
            $meter = Meter::findOne($id);
            if ($meter == null) {
                throw new NotFoundHttpException('The requested meter does not exist.');
            }
            $model->meter_id = $id;
        }
        $model->date = date('Y-m-d');
        $model->time = '08:00';

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'meter_id' => Meter::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post) && $model->save()) {
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Reading model.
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

    /**
     * Clone an existing Reading model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionDownloadPdf($date)
    {
        $readings = Reading::findActive()->andWhere([
            'date' => $date
        ])->all();
        $mpdf = new TPdfWriter();
        $mpdf->setFooter('Page {PAGENO}');
        $mpdf->WriteHTML($this->renderPartial('pdf_sheet', [
            'date' => $date,
            'readings' => $readings
        ]));
        $filename = 'Reading Sheet' . date('Y-m-d') . '.pdf';
        $mpdf->Output($filename, 'D');
        exit();
    }

    public function actionExport($meter_id = null, $date = null)
    {
        if ($date == null) {
            $date = date('Y-m', strtotime("last month"));
        }

        $result = [];
        $data = [];
        $meter = Reading::findActive()->andWhere([
            'DATE_FORMAT(date, "%Y-%m")' => $date
        ])->andFilterWhere([
            'meter_id' => $meter_id
        ]);

        if ($meter->count() < 1) {
            \Yii::$app->session->setFlash('warning', 'No data found');
            return $this->redirect(\Yii::$app->request->referrer);
        }

        foreach ($meter->each() as $reading) {
            $result['date'] = $reading->date != null ? $reading->date : "";
            $result['time'] = $reading->time != null ? $reading->time : "";
            $result['meter'] = $reading->meter->meter_number != null ? $reading->meter->meter_number : "";
            $result['readings'] = $reading->value != null ? $reading->value : "";
            $result['created_on'] = $reading->created_on != null ? $reading->created_on : "";
            $data[] = $result;
        }
        $dataProvider = new ArrayDataProvider([
            'allModels' => $data
        ]);

        return $this->render('export', [
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionSheet($date = null)
    {
        $model = new Reading();
        if ($date === null) {
            $date = date('Y-m-d');
        }
        $model->date = $date;

        $get = \Yii::$app->request->get();

        if (\Yii::$app->request->isAjax && $model->load($get)) {
            \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($get)) {
            $date = $model->date;
        }

        $readings = Reading::findActive()->andWhere([
            'date' => $date
        ])
            ->orderBy([
            'time' => SORT_ASC
        ])
            ->all();

        return $this->render('electricity-sheet', [
            'date' => $date,
            'model' => $model,
            'readings' => $readings
        ]);
    }

    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Reading();
        $model->loadDefaultValues();
        $model->state_id = Reading::STATE_ACTIVE;

        // $model->id = $old->id;
        $model->value = $old->value;
        $model->date = $old->date;
        $model->time = $old->time;
        $model->meter_id = $old->meter_id;
        $model->remark = $old->remark;
        // $model->state_id = $old->state_id;
        $model->type_id = $old->type_id;
        // $model->created_on = $old->created_on;
        $model->updated_on = $old->updated_on;
        // $model->created_by_id = $old->created_by_id;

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
     * Deletes an existing Reading model.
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

    public function actionExportMonthlyReport()
    {
        $model = new Reading();
        $meter_id = null;
        $get = Yii::$app->request->get();
        if ($model->load($get)) {
            $meter_id = $model->meter_id;
        }
        return $this->render('export-monthly-report', [
            'model' => $model,
            'meter_id' => $meter_id
        ]);
    }

    /**
     * Truncate an existing Reading model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Reading::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Reading::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Reading Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the Reading model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Reading the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Reading::findOne($id)) !== null) {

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
                    $this->menu['index'] = [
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
                    $this->menu['reading'] = [
                        'label' => '<span class="glyphicon glyphicon-download">Today Sheet</span>',
                        'title' => Yii::t('app', 'Reading'),
                        'url' => [
                            'sheet'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    $this->menu['export'] = array(
                        'label' => '<span class="glyphicon glyphicon-file">Export Monthly Sheet</span>',
                        'title' => Yii::t('app', 'Export'),
                        'url' => [
                            'export-monthly-report'
                        ]
                    );
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'Add'),
                        'url' => [
                            'select'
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
                    $this->menu['index'] = [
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
                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                        // 'visible' => User::isAdmin ()
                    ];
                    if ($model != null) {
                        $this->menu['clone'] = [
                            'label' => '<i class="fa fa-clone"></i> Clone',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => $model->getUrl('clone')
                            // 'visible' => User::isAdmin ()
                        ];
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