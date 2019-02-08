<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\status;
use app\components\TController;
use app\components\TModule;
use app\models\User;
/**
 * status module definition class
 */
class Module extends TModule
{
    const NAME = 'status';

    public $controllerNamespace = 'app\modules\status\controllers';
	
	//public $defaultRoute = 'status';
	


    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Statuses'), '#', 'key ', Module::isAdmin(), [
           // TController::addMenu(\Yii::t('app', 'Home'), '//status', 'lock', Module::isAdmin()),
        ]);
    }
    /*
    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }
    */
    
   /* public static function getRules()
    {
        return [
            
            'status/<id:\d+>/<title>' => 'status/post/view',
           // 'status/post/<id:\d+>/<file>' => 'status/post/image',
           //'status/category/<id:\d+>/<title>' => 'status/category/type'
        
        ];
    }
    */
    
}
