<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\report;

use app\components\TController;
use app\components\TModule;
use app\models\User;

/**
 * report module definition class
 */
class Module extends TModule
{

    const NAME = 'report';

    public $controllerNamespace = 'app\modules\report\controllers';

    // public $defaultRoute = 'report';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Reports'), '#', 'key ', Module::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Projects'), '//report/project', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Employees'), '//report/employee', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Tasks'), '//report/task', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Tickets'), '//report/ticket', 'lock', Module::isAdmin())
        ]);
    }
    /*
     * public static function dbFile()
     * {
     * return __DIR__ . '/db/install.sql';
     * }
     */
    
    /*
     * public static function getRules()
     * {
     * return [
     *
     * 'report/<id:\d+>/<title>' => 'report/post/view',
     * // 'report/post/<id:\d+>/<file>' => 'report/post/image',
     * //'report/category/<id:\d+>/<title>' => 'report/category/type'
     *
     * ];
     * }
     */
}
