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

use Yii;
use app\modules\electricity\models\Reading;
use app\modules\electricity\models\search\Reading as ReadingSearch;
use app\components\TController;
use yii\web\NotFoundHttpException;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\models\User;
use yii\web\HttpException;
use app\components\TActiveForm;
use app\modules\electricity\models\Meter;
use app\components\TPdfWriter;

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
                            'delete',
                            'sheet'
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
                            'ajax'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=9000'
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
    public function actionIndex($duration = 1, $unit_rate = 1, $company_id = null)
    {
        $searchModel = new ReadingSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $query = $dataProvider->query;

        // Get the current date and calculate the start date based on the selected duration
        switch ($duration) {
            case '1': // Daily
                $startDate = date('Y-m-d', strtotime('today')); // Today's date
                break;
            case '30': // Monthly
                $startDate = date('Y-m-d', strtotime('-30 days')); // 30 days ago
                break;
            case '365': // Yearly
                $startDate = date('Y-m-d', strtotime('-365 days')); // 365 days ago
                break;
            default:
                $startDate = date('Y-m-d', strtotime('today')); // Default to today
                break;
        }

        // Filter records based on the `created_on` timestamp
        $query->andWhere([
            '>=',
            'created_on',
            $startDate
        ]);

        // Calculate total readings and total charges for the filtered period
        $totalReadings = $query->sum('meter_reading');
        $totalCharges = $totalReadings * $unit_rate;

        // Return the data to the view
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'duration' => $duration,
            'totalReadings' => $totalReadings,
            'totalCharges' => $totalCharges,
            'unit_rate' => $unit_rate,
            'company_id' => $company_id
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
    public function actionDownloadPdf($date, $id)
    {
        $meter = Meter::findOne($id);
        if (! $meter) {
            throw new \yii\web\NotFoundHttpException("Meter not found.");
        }

        // Normalize date (ensure Y-m-d format)
        $date = date('Y-m-d', strtotime($date));

        // Fetch readings for this meter on that exact date
        $readings = Reading::find()->where([
            'reading_date' => $date
        ])
            ->andWhere([
            'meter_id' => $id
        ])
            ->orderBy([
            'reading_date' => SORT_ASC
        ])
            ->all();

        // Initialize PDF
        $mpdf = new \app\components\TPdfWriter();
        $mpdf->setFooter('Page {PAGENO}');

        // Render HTML
        $html = $this->renderPartial('pdf_sheet', [
            'selectedDate' => $date, // renamed for clarity (single day, not month)
            'readings' => $readings,
            'meter' => $meter
        ]);

        $mpdf->WriteHTML($html);

        // Filename: Electricity-Sheet-MTR001-2025-09-23.pdf
        $filename = 'Electricity-Sheet-' . $meter->meter_number . '-' . $date . '.pdf';
        return $mpdf->Output($filename, 'D');
    }

    public function actionSheet($meter_id)
    {
        $model = new Reading();
        $date = date('Y-m-d');
        $model->reading_date = $date;

        $get = \Yii::$app->request->get();

        // Ajax validation
        if (\Yii::$app->request->isAjax && $model->load($get)) {
            \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        // If filter form is submitted
        if ($model->load($get)) {
            $meter_id = $model->meter_id;
            $date = $get['Reading']['reading_date'];
        }

        // Fetch selected meter (like Company in attendance)
        $meter = Meter::findOne($meter_id);

        // Fetch readings (like Users in attendance)
        $readings = Reading::find()->andWhere([
            'reading_date' => $date,
            'meter_id' => $meter_id
        ])
            ->orderBy('id ASC')
            ->all(); // ✅ execute query and get array of Reading models

        return $this->render('electricity-sheet', [
            'date' => $date,
            'readings' => $readings,
            'meter' => $meter,
            'model' => $model
        ]);
    }

    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Reading();
        $model->loadDefaultValues();
        $model->state_id = Reading::STATE_ACTIVE;

        // $model->id = $old->id;
        $model->reading_date = $old->reading_date;
        $model->meter_reading = $old->meter_reading;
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
                        $this->menu['electricity'] = [
                            'label' => '<span class="glyphicon glyphicon-download">ElectricitySheet</span>',
                            'title' => Yii::t('app', 'Electricity'),
                            'url' => [
                                'sheet',
                                'meter_id' => $model->meter_id
                            ]

                            // 'visible' => User::isAdmin ()
                        ];
                    }
                }
        }
    }
}
