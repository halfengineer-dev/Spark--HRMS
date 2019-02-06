<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\qa;
use app\components\TController;
use app\components\TModule;
use app\models\User;
/**
 * qa module definition class
 */
class Module extends TModule
{
    const NAME = 'qa';

    public $controllerNamespace = 'app\modules\qa\controllers';
	
	//public $defaultRoute = 'qa';
	


    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Qas'), '#', 'key ', Module::isAdmin(), [
           // TController::addMenu(\Yii::t('app', 'Home'), '//qa', 'lock', Module::isAdmin()),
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
            
            'qa/<id:\d+>/<title>' => 'qa/post/view',
           // 'qa/post/<id:\d+>/<file>' => 'qa/post/image',
           //'qa/category/<id:\d+>/<title>' => 'qa/category/type'
        
        ];
    }
    */
    
}
