<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\skill;
use app\components\TController;
use app\components\TModule;
use app\models\User;
/**
 * skill module definition class
 */
class Module extends TModule
{
    const NAME = 'skill';

    public $controllerNamespace = 'app\modules\skill\controllers';
	
	public $defaultRoute = 'skill';
	


    public static function subNav()
    {
        return TController::addMenu(\Yii::t('app', 'Skills'), '#', 'key ', Module::isAdmin(), [
            TController::addMenu(\Yii::t('app', 'Home'), '//skill', 'lock', Module::isAdmin()),
            TController::addMenu(\Yii::t('app', 'Type'), '//skill/type', 'lock', Module::isAdmin()),
        ]);
    }

    public static function dbFile()
    {
        return __DIR__ . '/db/install.sql';
    }
  
    
    public static function getRules()
    {
        return [
            
            'skill/<id:\d+>/<title>' => 'skill/skill/view',
            'skill/type/<id:\d+>/<title>' => 'skill/type/view'
        
        ];
    }
  
    
}
