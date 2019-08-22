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
namespace app\modules\helpdesk\controllers;

use app\components\TController;
use app\models\User;
use app\modules\qa\models\Request;
use yii\filters\AccessControl;
use yii\filters\AccessRule;
use app\modules\helpdesk\models\Ticket;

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
                            'ticket'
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
    public function actionTicket()
    {
        $data = Ticket::monthly();
        $new = Ticket::monthly(Ticket::STATE_NEW);
        $Inprogress = Ticket::monthly(Ticket::STATE_INPROGRESS);
        $fixed = Ticket::monthly(Ticket::STATE_FIXED);
        return $this->render('index', [
            'data' =>$data,
            'new' => $new,
            'Inprogress' => $Inprogress,
            'fixed' => $fixed
        ]);
    }
}
