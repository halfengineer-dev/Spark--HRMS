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
namespace app\modules\qa\controllers;

use app\components\TController;
use app\components\filters\AccessControl;
use app\components\filters\AccessRule;
use app\modules\qa\models\Request;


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
                        'groups' => [
                            'Marketing',
                            'Project Coordinator',
                            'Directors'
                        ]
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all Project Summary.
     */
    public function actionIndex($company_id=null)
    {
        $closed = [];
        $pass = [];
        $fail = [];
        $months = Request::getLast12Months();
        $get = \Yii::$app->request->get();
        if(!empty($get)){
            $company_id= isset($get['company_id'])?$get['company_id']:null;
        }    
        foreach ($months as $m) {
            $i = date('m', strtotime($m));
            $year = date('Y', strtotime($m));
            $closed[$m] = Request::getMonthlyClosed($i, $year,$company_id);
            $pass[$m] = Request::getMonthlyResult($i, $year, Request::RESULT_PASS,$company_id);
            $fail[$m] = Request::getMonthlyResult($i, $year, Request::RESULT_FAIL,$company_id);
        }
        
        return $this->render('index', [
            'months' => $months,
            'closed' => $closed,
            'pass' => $pass,
            'fail' => $fail,
            'company_id'=> $company_id
        ]);
    }
}
