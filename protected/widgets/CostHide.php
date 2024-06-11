<?php
namespace app\widgets;

use app\components\TActiveForm;
use app\components\TBaseWidget;
use app\components\helpers\TArrayHelper;
use Yii;
use yii\helpers\Html;
use app\modules\company\models\Company;
use yii\helpers\Url;

/**
 * Widget to allow selecting and adding contacts
 *
 * @author shivc
 *        
 */
class CostHide extends TBaseWidget
{

    public function renderHtml()
    {
        $hideCost = Yii::$app->request->get('hide-cost', 0);
        $hideCostRemove = Yii::$app->request->get('hide-cost-remove', 0);

        Yii::info('hideCost=' . $hideCost);

        if ($hideCost) {

            \Yii::$app->session->set('hide-cost', $hideCost);
            $url = Url::current([
                'hide-cost-remove' => 1,
                'hide-cost' => null
            ]);
        } else {
            $url = Url::current([
                'hide-cost' => 1,
                'hide-cost-remove' => null
            ]);
        }
        if ($hideCostRemove) {
            \Yii::$app->session->set('hide-cost', null);
        }

        $lebel = $hideCost ? 'Show Cost' : 'Hide Cost';
        echo '<div class=" hide-cost">';
        echo Html::a($lebel, $url);
        echo '</div>';
    }
}

