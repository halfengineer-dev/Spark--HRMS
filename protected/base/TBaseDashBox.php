<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\base;

use yii\web\NotFoundHttpException;
use app\components\TBaseWidget;

class TBaseDashBox extends TBaseWidget
{
    
    public $items = [];
    
    public function run()
    {
        foreach ($this->items as &$item) {
            if (! isset($item['color'])) {
                $item['color'] = 'green';
            }
            /*
             * if (! isset($item['data'])) {
             * throw new NotFoundHttpException('The requested user does not exist.');
             * }
             */
        }
        parent::run();
    }
    
    public function renderHtml()
    {
        ?>

<!--state overview start-->

<div class="row state-overview">
	<?php foreach ( $this->items as $item) {?>

	
	<div class="col-md-3 col-sm-3">
		<a href="<?php echo $item['url']?>">
                        <div class="o-item bg-amber  <?php echo $item['color']?>">
                            <div class="oi-title">
                                 <span><?php echo $item['header']?></span>
                                <h4><?php echo $item['data']?></h4>
                            </div>
                            
                            <div class="overview-chart-line text-center"><!-- 9,5,6,3,9,7,5,4,6,5,6,4,9 --></div>  
                        </div>
    	</a>
    </div>


<?php }?>
</div>

<?php
    }
}