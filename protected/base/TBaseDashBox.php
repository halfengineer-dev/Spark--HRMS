<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\base;

use app\components\TBaseWidget;

class TBaseDashBox extends TBaseWidget
{

    public $items = [];

    public $color = [
        "bg-amber",
        "bg-cyan",
        "bg-green",
        "bg-bluegray",
        "bg-deeppurple"
    ];

    public function run()
    {
        foreach ($this->items as $key => &$item) {
            
            if (! isset($item['color'])) {
                $item['color'] = $this->color[$key];
                $items[] = $item;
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
			<div class="o-item  <?php echo $item['color']?>">
				<div class="oi-title">
					<span><?php echo $item['header']?></span>
					<h4><?php echo $item['data']?></h4>
				</div>

				<div class="overview-chart-line text-center">
					<!-- 9,5,6,3,9,7,5,4,6,5,6,4,9 -->
				</div>
			</div>
		</a>
	</div>


<?php }?>
</div>

<?php
    }
}