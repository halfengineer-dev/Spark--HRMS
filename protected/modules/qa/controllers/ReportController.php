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
use app\models\User;
use app\modules\qa\models\Request;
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
     * Lists all Project Summary.
     */
    public function actionIndex()
    {
        $closed = [];
        $pass = [];
        $fail = [];
        $months = Request::getLast12Months();

        foreach ($months as $m) {
            $i = date('m', strtotime($m));
            $year = date('Y', strtotime($m));
            $closed[$m] = Request::getMonthlyClosed($i, $year);
            $pass[$m] = Request::getMonthlyResult($i, $year, Request::RESULT_PASS);
            $fail[$m] = Request::getMonthlyResult($i, $year, Request::RESULT_FAIL);
        }

        return $this->render('index', [
            'months' => $months,
            'closed' => $closed,
            'pass' => $pass,
            'fail' => $fail
        ]);
    }
}
