<?php
namespace app\modules\report\commands;

use app\components\TConsoleController;
use app\components\helpers\TEmailTemplateHelper;
use app\models\EmailQueue;
use app\models\User;

class AssignmentController extends TConsoleController
{

    public $force = false;

    public function options($actionID)
    {
        return [
            'date',
            'force'
        ];
    }

    public function optionAliases()
    {
        return [
            'd' => 'date',
            'f' => 'force'
        ];
    }
    
    /**
     * User To Generate Daily User Assignment Report 
     */
    public function actionDaily()
    {
        self::log( __FUNCTION__. ' Send Assignment report');
        $query = User::find()->alias('u')
            ->andWhere([
            'u.state_id' => User::STATE_ACTIVE
        ])
            ->andWhere([
            'not in',
            'u.role_id',
            User::ROLE_ADMIN
        ])
            ->joinWith('profile as p');

        $html = TEmailTemplateHelper::renderFile('@app/modules/report/template/daily-report.php', [
            'query' => $query
        ]);
        self::log( __FUNCTION__ . strlen($html));
        if(strlen($html) > 65000){
            $allowed_tags = array("html", "body", "b", "br", "em", "hr", "i", "li", "ol", "p", "s", "span", "table", "tr", "td", "u", "ul",'thead','tbody','th');
            $html = strip_tags($html,implode(',', $allowed_tags));
        }
        $to = \Yii::$app->params['pc_email'];
        $sub = '[Report]' . " Daily Assignment ";
        EmailQueue::add([
            'to' => $to,
            'subject' => $sub,
            'html' => $html
        ], true);
    }
}

