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
 */
namespace app\modules\overtime;

use app\components\TController;
use app\components\TModule;
use app\models\User;

/**
 * overtime module definition class
 */
class Module extends TModule
{

    const NAME = 'overtime';

    public $controllerNamespace = 'app\modules\overtime\controllers';

    // public $defaultRoute = 'overtime';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Overtime'), '#', 'key ', User::hasRankGreaterThan(100), [
//             TController::addMenu(\Yii::t('app', 'Home'), '//overtime', 'lock', User::hasRankGreaterThan(10000)),
            TController::addMenu(\Yii::t('app', 'Records'), '//overtime/record', 'lock', User::hasRankGreaterThan(100)),
            TController::addMenu(\Yii::t('app', 'Employees'), '//overtime/employee', 'lock', User::hasRankGreaterThan(10000)) // TController::addMenu(\Yii::t('app', 'Home'), '//overtime', 'lock', Module::isAdmin()),
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    /*
     * public static function getRules()
     * {
     * return [
     *
     * 'overtime/<id:\d+>/<title>' => 'overtime/post/view',
     * // 'overtime/post/<id:\d+>/<file>' => 'overtime/post/image',
     * //'overtime/category/<id:\d+>/<title>' => 'overtime/category/type'
     *
     * ];
     * }
     */
}
