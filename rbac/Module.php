<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\rbac;

use app\components\TController;
use app\components\TModule;

/**
 * rbac module definition class
 */
class Module extends TModule
{

    const NAME = 'rbac';

    public $controllerNamespace = 'app\modules\rbac\controllers';

    // public $defaultRoute = 'rbac';


    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'RBAC'), '#', 'key ', Module::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//rbac', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Rules'), '//rbac/rule', 'lock', Module::isAdmin())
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
     * 'rbac/<id:\d+>/<title>' => 'rbac/post/view',
     * // 'rbac/post/<id:\d+>/<file>' => 'rbac/post/image',
     * //'rbac/category/<id:\d+>/<title>' => 'rbac/category/type'
     *
     * ];
     * }
     */
}
