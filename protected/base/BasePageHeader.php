<?php
/**
 *
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author     : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 */
namespace app\base;

use app\models\User;
use Yii;
use yii\helpers\Inflector;
use app\modules\favorite\widgets\Favorite;
use app\components\TBaseWidget;

class BasePageHeader extends TBaseWidget
{

    public $title;

    public $subtitle;

    public $model;

    public $extra;

    public $showActions = true;

    public $showAdd = true;

    public function init()
    {
        parent::init();

        if ($this->title === null) {
            if ($this->model != null) {
                $this->title = (string) $this->model;
            } else {
                $id = str_replace('admin/', '', Yii::$app->controller->id);
                $this->title = Inflector::pluralize(Inflector::camel2words($id));
            }
        }
        if ($this->subtitle === null) {

            $this->subtitle = Inflector::camel2words(Yii::$app->controller->action->id);
        }
        $this->showActions = ! User::isGuest();
    }

    public function renderHtml()
    {
        ?>


<div class="page-head">
	<h1><?php echo \yii\helpers\Html::encode($this->title);?></h1>

	<div class="row">
		<div class="col-sm-4 mt15">
           <?php if ($this->model != null) echo $this->model->getStateBadge();?>
            <?php
        if (yii::$app->hasModule('favorite') && $this->model != null) {

            echo Favorite::widget([
                'model' => $this->model
            ]);
        }
        echo $this->extra;

        ?>
        
         </div>
		<div class="col-sm-8">
			<?php if($this->showActions){?>
			<div class="state-information">
		
		       <?php echo \app\components\TToolButtons::widget(); ?>
				
			</div>
			<?php }?>
		</div>
	</div>
</div>
<!-- panel-menu -->



<?php
    }
}