<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\inventory;

use app\components\TController;
use app\components\TModule;

/**
 * inventory module definition class
 */
class Module extends TModule
{

    const NAME = 'inventory';

    public $controllerNamespace = 'app\modules\inventory\controllers';

    // public $defaultRoute = 'inventory';
    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Inventories'), '#', 'key ', Module::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//inventory', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Types'), '//inventory/type', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Items'), '//inventory/item', 'lock', Module::isAdmin())
        
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }

    public static function getRules()
    {
        return [
            
            'inventory/<id:\d+>/<title>' => 'inventory/item/view'
            // 'inventory/post/<id:\d+>/<file>' => 'inventory/post/image',
            // 'inventory/category/<id:\d+>/<title>' => 'inventory/category/type'
        
        ];
    }
}
