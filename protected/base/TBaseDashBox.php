<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\base;

use app\components\TDashBox;

class TBaseDashBox extends TDashBox
{

    public $items = [];
 
    public $visible = true; 
    
    public $color = [
        "red",
        "bg-primary",
        "green",
        "orange",
        "bg-info",
        "bg-gray"
    ];
    
    public $icon = [
        "tasks",
        "tasks",
        "clock-o",
        "file-text",
        "money",
        "file"
    ];
    
    public function run()
    {
        foreach ($this->items as $key => &$item) {

            if (! isset($item['color'])) {
                $item['color'] = $this->color[$key];
                $item['icon'] = $this->icon[$key];
                $items[] = $item;
            }
          
        }
        parent::run();
    }
    
    public function renderHtml()
    {
        ?>

<!--state overview start-->

<div class="row state-overview">
	<?php foreach ( $this->items as $item) {?>
	
	<a href="<?php echo $item['url']?>">
		<div class="col-md-3">
			<section class=<?php echo $item['color']?>>
				<div class="symbol">
					<i class="fa fa-<?php echo $item['icon']?>"></i>
				</div>
				<div class="value white">
					<h3 data-speed="1000" data-to="320" data-from="0" class="timer"><?php echo $item['data']?></h3>
					<p><?php echo $item['header']?></p>
				</div>
			</section>
		</div>

	</a>
<?php }?>
</div>

<?php
    }
}