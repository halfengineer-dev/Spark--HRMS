<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\modules\inventory;

use app\components\TController;
use app\components\TModule;
use app\modules\inventory\models\Consume;
use app\modules\inventory\models\Item;
use app\modules\inventory\models\Order;
use app\modules\inventory\models\Type;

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

    public static function transferAll($from_user_id, $to_user_id = null)
    {
        $data = [];

        $consume = Consume::find()->where([
            'created_by_id' => $from_user_id
        ]);

        if ($to_user_id != null) {
            foreach ($consume->each() as $model) {
                $model->created_by_id = $to_user_id;
                $model->updateAttributes([
                    'created_by_id'
                ]);
            }
        }

        $data['Inventory Consume'] = $consume->count();

        $items = Item::find()->where([
            'created_by_id' => $from_user_id
        ]);

        if ($to_user_id != null) {
            foreach ($items->each() as $item) {
                $item->created_by_id = $to_user_id;
                $item->updateAttributes([
                    'created_by_id'
                ]);
            }
        }

        $data['Inventory Item'] = $items->count();

        $orders = Order::find()->where([
            'created_by_id' => $from_user_id
        ]);

        if ($to_user_id != null) {
            foreach ($orders->each() as $order) {
                $order->created_by_id = $to_user_id;
                $order->updateAttributes([
                    'created_by_id'
                ]);
            }
        }

        $data['Inventory Order'] = $orders->count();

        $types = Type::find()->where([
            'created_by_id' => $from_user_id
        ]);

        if ($to_user_id != null) {
            foreach ($types->each() as $type) {
                $type->created_by_id = $to_user_id;
                $type->updateAttributes([
                    'created_by_id'
                ]);
            }
        }

        $data['Inventory type'] = $types->count();

        $data = array_filter($data, function (&$item) {

            if ($item == 0) {
                return false;
            }
            return true;
        });

        return $data;
    }
}
