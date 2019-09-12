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
namespace app\modules\finance\controllers;

use app\components\TController;
use app\models\User;
use app\modules\finance\models\Expense;
use app\modules\finance\models\search\Expense as ExpenseSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\AccessRule;

class ReportController extends TController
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
                            'index'
                        ],
                        'allow' => true,
                        'matchCallback' => function () {
                            return User::isAdmin();
                        }
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all Expenses Summary.
     */
    public function actionIndex($duration = "yearly",$company_id= null)
    {
        $model = new Expense();
        $searchModel = new ExpenseSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $types = Expense::getTypeOptions();
        $get = Yii::$app->request->get();
        if(!empty($get)){
            $company_id= isset($get['company_id'])?$get['company_id']:null;
            $year = isset($get['year'])?$get['year']:null;
        }
        
      

        if ($duration != "yearly") {
            $year = isset($year) ? $year . '-01' : date('Y-m-d');
            $title = $year;
            $searchAttribute = date('Y-m', strtotime($year));
        } else {
            $year = isset($year) ? $year . '-01-01' : date('Y-m-d');
            $title = date('Y', strtotime($year));
            $searchAttribute = date('Y', strtotime($year));
        }
        $dataProvider->query->andFilterWhere([
            'YEAR(`day`)' => $year
        ]);
        $data = [];
        $record = [];
        if (! empty($types)) {
            foreach ($types as $type => $value) {
                $data['name'] = $value;
                $data['y'] = Expense::getTotalExpense($type, $searchAttribute,$company_id);
                $data['selected'] = true;
                $record[] = $data;
            }
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'year' => $year,
            'data' => $record,
            'duration' => $duration,
            'title' => $title,
            'model' => $model,
            'company_id' => $company_id
        ]);
    }
}
