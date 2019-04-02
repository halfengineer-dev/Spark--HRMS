<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\proposal;
use app\components\TController;
use app\components\TModule;
use app\models\User;
/**
 * proposal module definition class
 */
class Module extends TModule
{
    const NAME = 'proposal';

    public $controllerNamespace = 'app\modules\proposal\controllers';
	
	//public $defaultRoute = 'proposal';
	


    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Proposals'), '#', 'key ', Module::isAdmin(), [
           // TController::addMenu(\Yii::t('app', 'Home'), '//proposal', 'lock', Module::isAdmin()),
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
            
            'proposal/<id:\d+>/<title>' => 'proposal/post/view',
           // 'proposal/post/<id:\d+>/<file>' => 'proposal/post/image',
           //'proposal/category/<id:\d+>/<title>' => 'proposal/category/type'
        
        ];
    }
    */
    
}
