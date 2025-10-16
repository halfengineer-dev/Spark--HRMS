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
use app\components\TPdfWriter;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\components\helpers\TEmailTemplateHelper;
use app\components\helpers\TFileHelper;
use app\models\EmailQueue;
use app\models\User;
use app\modules\esign\helpers\PdfSignHelper;
use app\modules\finance\models\Currency;
use app\modules\payment\models\Gateway;
use app\modules\payment\models\Transaction;
use app\modules\pms\models\Client;
use app\modules\pms\models\Invoice;
use app\modules\pms\models\InvoiceForm;
use app\modules\pms\models\Milestone;
use app\modules\pms\models\Payment;
use app\modules\pms\models\Project;
use app\modules\pms\models\ReplyForm;
use app\modules\pms\models\search\Invoice as InvoiceSearch;
use app\modules\smtp\models\Account;
use Yii;
use yii\helpers\Url;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * InvoiceController implements the CRUD actions for Invoice model.
 */
class InvoiceController extends TController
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
                            'mass'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ],
                    [
                        'actions' => [
                            'preview'
                        ],
                        'allow' => true,
                        'ranks' => [
                            '>=10000'
                        ]
                    ],
                    [
                        'actions' => [
                            'index',
                            'add',
                            'view',
                            'update',
                            'clone',
                            'ajax',
                            'transaction',
                            'report',
                            'client',
                            'export-hours-pdf',
                            'method',
                            'send-email'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::hasAccess(9000) || User::hasAccess(5000, 'Finance');
                        }
                    ],
                    [
                        'actions' => [
                            'payment',
                            'success',
                            'pay'
                        ],
                        'allow' => true,
                        'roles' => [
                            '*',
                            '?'
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all Invoice models.
     *
     * @return mixed
     */
    public function actionIndex($id = null)
    {
        $searchModel = new InvoiceSearch();
        $params = Yii::$app->request->queryParams;

        if (is_numeric($id)) {
            $project = Project::findOne($id);
            if (is_null($project)) {
                throw new NotFoundHttpException('The requested project does not exist.');
            }
            // if (! $project->isActive()) {
            // throw new NotFoundHttpException('The requested Project is not in a valid state.');
            // }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }

            $searchModel->project_id = $project->id;
            // $params['Invoice']['project_id'] = $project->id;
            $this->menu['report'] = [
                'label' => '<span class="glyphicon glyphicon-download"></span>Report',
                'title' => Yii::t('app', 'Report'),
                'url' => [
                    'report',
                    'id' => $project->id
                ]
            ];
        }

        $dataProvider = $searchModel->search($params);

        $dataProvider->query->andFilterWhere([
            'project_id' => $searchModel->project_id
        ]);

        $this->updateMenuItems($searchModel);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    /**
     * Lists all Invoice models.
     *
     * @return mixed
     */
    public function actionClient($id)
    {
        $searchModel = new InvoiceSearch();
        $params = Yii::$app->request->queryParams;

        if (is_numeric($id)) {
            $client = Client::findOne($id);
            if (is_null($client)) {
                throw new NotFoundHttpException('The requested client does not exist.');
            }

            $searchModel->client_id = $client->id;
            $params['Invoice']['client_id'] = $client->id;
        }

        $dataProvider = $searchModel->search($params);
        $dataProvider->query->andFilterWhere([
            'i.client_id' => $searchModel->client_id
        ]);

        return $this->render('client', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionMethod($id, $showhtml = false)
    {
        $model = $this->findModel($id);
        if ($model->isPaid()) {
            $this->generatePdf($model, null, $showhtml);
        }
        $payment = new Payment();
        $payment->transaction_type_id = $model->transaction_type_id;
        $payment->terms = '<ul>
    <li>Invoice for IT services already provided hence refund is not possible.</li>
    <li>All payments for software services are final and non-refundable.If you need to make any adjustments to your payment, please let us know within three (3) business days. We will process and settle the adjustment promptly.</li>
</ul>';
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $payment->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($payment);
        }

        if ($payment->load($post)) {

            return $this->generatePdf($model, $payment, $showhtml);
        }
        $this->updateMenuItems($model);
        return $this->render('method', [
            'model' => $model,
            'payment' => $payment
        ]);
    }

    /**
     * Displays a single Invoice model.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);

        if ($model->isPending() && $model->getWithdrawals()->count() == 0 && $model->transaction_type_id != 1) {
            \Yii::$app->session->setFlash('warning', 'withdrawal missing');
            return $this->redirect(Url::to([
                '/pms/withdrawal/add',
                'id' => $model->id
            ]));
        }
        $this->updateMenuItems($model);

        return $this->render('view', [
            'model' => $model
        ]);
    }

    /**
     * Creates a new Invoice model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionAdd($id = null, $m = null)
    {
        $model = new Invoice();
        $model->loadDefaultValues();
        $model->state_id = Invoice::STATE_DRAFT;
        $model->invoiced_on = date('Y-m-d');

        if (is_numeric($id)) {
            $project = Project::findOne($id);
            if ($project == null) {
                throw new NotFoundHttpException('The requested Project does not exist.');
            }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            if (! $project->isNotClosed()) {
                throw new HttpException(403, Yii::t('app', 'The requested Project is not active.'));
            }

            $model->project_id = $id;
            $model->client_id = $project->client_id;
            $model->company_id = $project->company_id;
            $ctype = Milestone::find()->where([
                'project_id' => $id
            ])->one();
            if ($ctype != null) {
                $model->currency_type_id = $ctype->currency_type_id;
            }
        }

        if (is_numeric($m)) {
            $milestone = Milestone::findOne($m);
            $project = $milestone->project;
            if ($project == null) {
                throw new NotFoundHttpException('The requested Project does not exist.');
            }
            if (! $project->isAllowed()) {
                throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
            }
            if (! $project->isNotClosed()) {
                throw new HttpException(403, Yii::t('app', 'The requested Project is not active.'));
            }

            $model->amount = $milestone->amount;
            $model->milestone_id = $milestone->id;
            $model->project_id = $milestone->project_id;
            $model->client_id = $project->client_id;
            $model->company_id = $project->company_id;
            $model->currency_type_id = $milestone->currency_type_id;
            $model->description = $milestone->description;
        }

        $model->type_id = $project->getInvoices()->count() > 0 ? Invoice::TYPE_MILESTONE : Invoice::TYPE_ADVANCE;

        $model->checkRelatedData([
            'created_by_id' => User::class,
            'currency_type_id' => Currency::class,
            'project_id' => Project::class,
            'client_id' => Client::class
        ]);
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }

        if ($model->load($post) && $model->save()) {
            \Yii::$app->session->setFlash('success', 'Added');
            return $this->redirect($model->getUrl());
        }
        $this->updateMenuItems();
        return $this->render('add', [
            'model' => $model
        ]);
    }

    /**
     * Updates an existing Invoice model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if (! User::isAdmin() && $model->state_id >= Invoice::STATE_PAID) {
            throw new HttpException(403, Yii::t('app', 'You cannot update it in current state.'));
        }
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
     * Clone an existing Invoice model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClone($id)
    {
        $old = $this->findModel($id);

        $model = new Invoice();
        $model->loadDefaultValues();
        $model->state_id = Invoice::STATE_DRAFT;

        $model->currency_type_id = $old->currency_type_id;

        $model->type_id = $old->type_id;

        $model->gst = $old->gst;

        $model->invoiced_on = $old->invoiced_on;

        $model->paid_on = $old->paid_on;

        $model->transaction_type_id = $old->transaction_type_id;

        $model->state_id = $old->state_id;

        $model->description = $old->description;

        $model->project_id = $old->project_id;

        $model->milestone_id = $old->milestone_id;

        $model->client_id = $old->client_id;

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
     * Deletes an existing Invoice model.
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

    public function generatePdf($model, $payment, $showhtml = false)
    {
        $html = $this->renderPartial('invoice-pdf', [
            'model' => $model,
            'payment' => $payment,
            'pdf' => true
        ]);
        if ($showhtml) {
            echo $html;
            exit();
        }
        $mpdf = new TPdfWriter([
            'margin_left' => 0,
            'margin_right' => 0,
            'margin_top' => 0,
            'margin_bottom' => 17,
            'margin_header' => 0,
            'margin_footer' => 0,
            'default_font_size' => 9,
            'default_font' => 'dejavusans',
            'no-protection' => true
        ]);
        $mpdf->enableImageWaterMark($model->company->getImagePath());
        $mpdf->WriteHTML($html);
        $name = $model->id . '-' . $model->project;
        $name = TFileHelper::cleanFilePath($name);
        $pathsrc = TFileHelper::getTempDirectory() . '/' . $name . '.pdf';
        $mpdf->Output($pathsrc, 'F');

        $pathout = TFileHelper::getTempDirectory() . '/' . $name . '.signed.pdf';
        PdfSignHelper::sign($pathsrc, $pathout, $model->company->legal_name, $model->company->country, 'Invoice for ' . $model->project, $model->company->getActiveContact()->email ?? '');
        @ob_clean();
        return Yii::$app->response->sendFile($pathout);
        // $mpdf->Output($model . '.pdf', 'D');
        // exit();
    }

    public function actionPreview($id)
    {
        $model = $this->findModel($id);
        $this->updateMenuItems($model);
        $html = $this->renderPartial('template', [
            'model' => $model,
            'pdf' => false
        ]);
        echo $html;
        exit();
    }

    public function actionReport($id, $showhtml = false)
    {
        if (! is_numeric($id)) {
            throw new NotFoundHttpException('The requested project does not exist.');
        }
        $project = Project::findOne($id);
        if (is_null($project)) {
            throw new NotFoundHttpException('The requested project does not exist.');
        }
        if (! $project->isAllowed()) {
            throw new HttpException(403, Yii::t('app', 'You are not allowed to access this page.'));
        }

        $html = $this->renderPartial('report', [
            'project' => $project,
            'pdf' => ! $showhtml
        ]);
        if ($showhtml) {
            return $html;
        }
        $mpdf = new TPdfWriter([
            'no-protection' => true
        ]);

        $mpdf->WriteHTML($html);

        $mpdf->Output($project . '-invoices.pdf', 'D');
        exit();
    }

    /**
     * Exports invoice along with Working hours and team members
     *
     * @param integer $id
     */
    public function actionExportHoursPdf($id, $showhtml = 0)
    {
        $form = new InvoiceForm();
        $model = $this->findModel($id);
        $time = $model->milestone->getTotalActualTime();
        $team = $model->project->getTeamUsers();

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $form->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($form);
        }

        foreach ($team as $id => $member) {
            $userTime = $model->milestone->getTasks()
                ->andWhere([
                'assign_to_id' => $id
            ])
                ->sum('actual_time');
            $msg['member'][] = $member;
            $msg['time'][] = \Yii::$app->formatter->asHours($userTime);
        }

        $a = [];
        $table = '<table style="border-collapse:collapse;margin:auto; border-spacing:0; " cellpadding="10" border="1" width="100%" bordercolor="#ddd" ><tr><th style="border-collapse:collapse;">Team Member</th><th style="border-collapse:collapse;">Working Hours</th></tr>';
        for ($i = 0; $i < count($team); $i ++) {
            $a[$i] = '<tr><td style="text-align:left; border-collapse:collapse; padding: 15px 30px;" >' . $msg['member'][$i] . '</td><td style="border-collapse:collapse; text-align:center">' . $msg['time'][$i] . '</td></tr>';
        }
        $form->content = '<br><b>Total Working Hours: </b>' . $time . '<br>' . $table . implode(' ', $a) . '</table>';
        if ($form->load($post)) {
            $html = $this->renderPartial('invoice-hours-pdf', [
                'model' => $model,
                'form' => $form,
                'pdf' => true,
                'team' => $team
            ]);
            if ($showhtml) {
                echo $html;
                exit();
            }
            $mpdf = new TPdfWriter([
                'no-protection' => true
            ]);
            $mpdf->enableImageWaterMark($model->company->getImagePath());
            $mpdf->WriteHTML($html);
            $name = $model->id . '-' . $model->project;
            $name = TFileHelper::cleanFilePath($name);
            $pathsrc = TFileHelper::getTempDirectory() . '/' . $name . '.pdf';
            $mpdf->Output($pathsrc, 'F');

            $pathout = TFileHelper::getTempDirectory() . '/' . $name . '.signed.pdf';
            PdfSignHelper::sign($pathsrc, $pathout, $model->company->legal_name, $model->company->country, 'Invoice for ' . $model->project, $model->company->getActiveContact()->email);
            @ob_clean();
            return Yii::$app->response->sendFile($pathout);
        }
        return $this->render('invoice-update', [
            'model' => $form
        ]);
    }

    /**
     * Truncate an existing Invoice model.
     * If truncate is successful, the browser will be redirected to the 'index' page.
     *
     * @param integer $id
     * @return mixed
     */
    public function actionClear($truncate = true)
    {
        $query = Invoice::find();
        foreach ($query->each() as $model) {
            $model->delete();
        }
        if ($truncate) {
            Invoice::truncate();
        }
        \Yii::$app->session->setFlash('success', 'Invoice Cleared !!!');
        return $this->redirect([
            'index'
        ]);
    }

    public function actionTransaction($id)
    {
        $model = $this->findModel($id);
        $model->scenario = "transaction";
        $model->paid_on = date('Y-m-d H:i:s');
        $model->loadDefaultValues();
        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $model->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($model);
        }
        if ($model->load($post)) {
            $model->state_id = Invoice::STATE_PAID;
            // $model->paid_on = date('Y-m-d H:i:s');
            if ($model->save()) {
                return $this->goBack($model->getUrl());
            }
        }

        return $this->render('transaction', [
            'model' => $model
        ]);
    }

    public function actionPay($id)
    {
        $this->layout = 'guest-main';
        $model = Invoice::findOne($id);
        if (! $model) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
        return $this->render('pay', [
            'model' => $model
        ]);
    }

    public function actionPayment($id = null)
    {
        $model = Invoice::findOne($id);
        if (! $model) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
        $transaction = new Transaction();
        $transaction->loadDefaultValues();
        $transaction->state_id = Transaction::STATE_PENDING;
        $transaction->amount = $model->amount;
        $transaction->description = $model->client->name;
        $transaction->currency = "USD";
        $transaction->model_id = $id;
        $transaction->model_type = get_class($model);
        $transaction->name = $model->client->name;
        $transaction->email = $model->client->email;
        $gateway = Gateway::findActive()->one();
        $transaction->type_id = $gateway->id;
        if ($transaction->save()) {
            return $this->redirect($transaction->getUrl('process'));
        } else {
            return $transaction->getErrorsString();
        }
    }

    public function actionSuccess($transaction_id)
    {
        $this->layout = 'guest-main';
        $transaction = Transaction::findOne($transaction_id);
        if (! $transaction) {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
        if ($transaction->state_id == Transaction::STATE_SUCCESS) {
            $invoice = Invoice::find()->where([
                'id' => $transaction->model_id
            ])->one();
            if ($invoice) {
                $invoice->state_id = Invoice::STATE_PAID;
                $invoice->transaction = $transaction_id;
                // $invoice->transaction_type_id PENDING
                $invoice->save();
            }
            return $this->render('thank-you', [
                'transaction' => $transaction
            ]);
        }
    }

    /**
     * Finds the Invoice model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return Invoice the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id, $accessCheck = true)
    {
        if (($model = Invoice::findOne($id)) !== null) {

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
                    ];
                }
                break;
            case 'index':
                {
                    if (isset($model->project_id)) {
                        $this->menu['add'] = [
                            'label' => '<span class="glyphicon glyphicon-plus"></span>',
                            'title' => Yii::t('app', 'Add'),
                            'url' => [
                                'add',
                                'id' => $model->project_id
                            ]
                            // 'visible' => User::isAdmin ()
                        ];
                    }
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
                    $this->menu['add'] = [
                        'label' => '<span class="glyphicon glyphicon-plus"></span>',
                        'title' => Yii::t('app', 'add'),
                        'url' => [
                            'add',
                            'id' => $model->id
                        ]
                    ];
                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
                    ];
                }
                break;
            case 'clone':
                {
                    $this->menu['index'] = [
                        'label' => '<span class="glyphicon glyphicon-list"></span>',
                        'title' => Yii::t('app', 'Manage'),
                        'url' => [
                            'index'
                        ]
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
                    ];
                    if ($model != null) {
                        $this->menu['add-withdrawal'] = array(
                            'label' => '<span class="fa fa-plus"></span> Add Wihdrawal',
                            'title' => Yii::t('app', 'Wihdrawal'),
                            'url' => [
                                'withdrawal/add',
                                'id' => $model->id
                            ]
                        );
                        $this->menu['transaction'] = array(
                            'label' => '<span class="fa fa-money-bill"></span> Transaction',
                            'title' => Yii::t('app', 'Transaction'),
                            'url' => $model->getUrl('transaction')
                        );
                        $this->menu['pay'] = array(
                            'label' => '<span class="fa fa-money-bill"></span> Pay',
                            'title' => Yii::t('app', 'Pay'),
                            'url' => $model->getUrl('pay')
                        );
                        $this->menu['clone'] = array(
                            'label' => '<i class="fa fa-clone"></i>',
                            'title' => Yii::t('app', 'Clone'),
                            'url' => $model->getUrl('clone')
                        );
                        $this->menu['update'] = [
                            'label' => '<span class="glyphicon glyphicon-pencil"></span>',
                            'title' => Yii::t('app', 'Update'),
                            'url' => $model->getUrl('update')
                        ];
                        $this->menu['send-email'] = [
                            'label' => '<span class="glyphicon glyphicon-send"></span> Email',
                            'title' => Yii::t('app', 'Send Email'),
                            'url' => $model->getUrl('send-email')
                        ];
                        $this->menu['export-pdf'] = [
                            'label' => '<span class="glyphicon glyphicon-print"></span> PDF',
                            'title' => Yii::t('app', 'Print Pdf'),
                            'url' => $model->getUrl('method')
                        ];
                        $this->menu['export-hours-pdf'] = [
                            'label' => '<span class="glyphicon glyphicon-print"></span> Pdf with team',
                            'title' => Yii::t('app', 'PDF with Working Hours'),
                            'url' => $model->getUrl('export-hours-pdf')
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

    public function actionMass($action = 'delete')
    {
        \Yii::$app->response->format = 'json';
        $response['status'] = 'NOK';

        $status = Invoice::massDelete('delete');
        if ($status == true) {
            $response['status'] = 'OK';
        }
        return $response;
    }

    public function actionSendEmail($id)
    {
        $model = $this->findModel($id);
        $reply = new ReplyForm();
        $reply->subject = 'Invoice: ' . $model->project;
        $reply->email = $model->client->email;
        $path = $model->getPdfFile();

        $post = \yii::$app->request->post();
        if (\yii::$app->request->isAjax && $reply->load($post)) {
            \yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
            return TActiveForm::validate($reply);
        }

        if ($reply->load($post)) {
            $reply->emailAccount = Account::getEmailAccount($reply->emailAccount);
            $message = TEmailTemplateHelper::renderFile('@app/modules/pms/template/invoice.php', [
                'model' => $model,
                'body' => $reply->body
            ]);
            EmailQueue::add([
                'subject' => $reply->subject,
                'from' => $reply->emailAccount,
                'to' => $reply->email,
                'html' => $message,
                'attachments' => $path
            ]);
            unlink($path);
            Yii::$app->session->setFlash('success', 'Email sent successfully.');
            $model->updateHistory('Email sent');
            return $this->redirect($model->getUrl());
        }

        $this->updateMenuItems($model);
        return $this->render('send-email', [
            'model' => $model,
            'reply' => $reply
        ]);
    }
}
