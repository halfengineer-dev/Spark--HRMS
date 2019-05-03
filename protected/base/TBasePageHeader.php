<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\base;

use app\models\User;
use Yii;
use yii\helpers\Inflector;
use app\components\TBaseWidget;

class TBasePageHeader extends TBaseWidget
{

    public $title;

    public $subtitle;

    public $model;

    public $showActions = true;

    public $showAdd = true;

    public function run()
    {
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
        $this->renderHtml();
    }

    public function renderHtml()
    {
        ?>


<div class="page-head panel-body">
	<h1><?php echo \yii\helpers\Html::encode($this->title);?> <div class="state-information pull-right">
			<?php if($this->showActions):?>

		       <?php if (!User::isGuest())  echo \app\components\TToolButtons::widget(); ?>
				
		
			<?php endif;?>
			</div></h1>
           <?php if ($this->model != null) echo $this->model->getStateBadge()?>
			
</div>
<!-- panel-menu -->



<?php
    }
}