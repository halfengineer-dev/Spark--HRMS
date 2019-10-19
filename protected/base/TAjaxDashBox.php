<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\base;

use app\components\TBaseWidget;
use yii\helpers\Html;

class TAjaxDashBox extends TBaseWidget
{

    public $label;

    public $url;

    public function init()
    {
        parent::init();

        $this->options['id'] = $this->getId();
    }

    public function renderHtml()
    {
        $this->view->registerJs("$('#" . $this->id . "').load('" . $this->url . "');");

        ?>
<div class="panel">
	

	<div class="task-index panel-body">
            	
      <?php echo Html::tag('div', 'Loading', $this->options);?>
            	
      </div>
</div>
<?php
    }
}

