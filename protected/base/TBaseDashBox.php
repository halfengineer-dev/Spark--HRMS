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
                //$this->items[] = $item;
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
            <div class="<?php echo $item['color']?> widget-overview">
                <div class="value-view">
                    <h3><?php echo $item['data']?></h3>
                </div>
                <div class="content-view">
                    <p><?php echo $item['header']?></p>
                </div>
					
			</div>
	
		</div>

	</a>
<?php }?>
</div>

<?php
    }
}

