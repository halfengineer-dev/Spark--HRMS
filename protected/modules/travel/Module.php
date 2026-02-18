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
namespace app\modules\travel;

use app\components\TController;
use app\components\TModule;
use app\models\User;

/**
 * travel module definition class
 */
class Module extends TModule
{

    const NAME = 'travel';

    public $controllerNamespace = 'app\modules\travel\controllers';

    // public $defaultRoute = 'travel';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Travels'), '#', 'bus', User::isAdmin() || User::hasDepartment("Finance"), [
            TController::addMenu(\Yii::t('app', 'Home'), '//travel', 'home', User::hasDepartment("Finance")),
            TController::addMenu(\Yii::t('app', 'Types'), '//travel/type', 'list', User::isAdmin() || User::hasDepartment("Finance")),
            TController::addMenu(\Yii::t('app', 'Requests'), '//travel/request', 'file-text', User::isAdmin() || User::hasDepartment("Finance")),
            TController::addMenu(\Yii::t('app', 'Request Routes'), '//travel/route', 'map', User::isAdmin() || User::hasDepartment("Finance")),
            TController::addMenu(\Yii::t('app', 'Bookings'), '//travel/booking', 'calendar-check', User::isAdmin() || User::hasDepartment("Finance")),
            TController::addMenu(\Yii::t('app', 'Accomodations'), '//travel/accomodation', 'file-text', User::isAdmin() || User::hasDepartment("Finance")),
            TController::addMenu(\Yii::t('app', 'Events'), '//travel/event', 'calendar', User::isAdmin() || User::hasDepartment("Finance")),
            TController::addMenu(\Yii::t('app', 'Expenses'), '//travel/expense', 'credit-card', User::isAdmin() || User::hasDepartment("Finance")),
            TController::addMenu(\Yii::t('app', 'Participants'), '//travel/participant', 'users', User::isAdmin() || User::hasDepartment("Finance")),
            TController::addMenu(\Yii::t('app', 'Report'), '//travel/default/report', 'line-chart', User::isAdmin() || User::hasDepartment("Finance")),
            TController::addMenu(\Yii::t('app', 'Settings'), '//travel/default/settings', 'cog', User::isAdmin() || User::hasDepartment("Finance"))
        ]);
    }

    public static function getRules()
    {
        return [
            'travel/report' => 'travel/default/report',
            'travel/<id:\d+>/<title>' => 'travel/post/view',
            'travel/<action>' => 'travel/<action>/index',
            'travel/<action>/view/<id:\d+>' => 'travel/<action>/view'
        ];
    }
    /*
     * public static function getCronJobs()
     * {
     * return [
     * "* * * * * \t /travel/test",
     * ];
     * }
     */
}
