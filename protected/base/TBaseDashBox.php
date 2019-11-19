<?php

/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
namespace app\base;

use app\components\TDashBox;

class TBaseDashBox extends TDashBox
{

    public $color = [
        "red",
        "bg-primary",
        "green",
        "orange",
        "bg-info",
        "bg-gray",
        'bg-danger',
        'bg-warning',
        'bg-danger'
    ];

    public $icon = [
        "tasks",
        "tasks",
        "clock-o",
        "file-text",
        "money",
        "file",
        "key",
        "timer",
        "lock"
        
    ];

    public function init()
    {
        foreach ($this->items as $key => &$item) {
            if (! isset($item['color'])) {
                $item['color'] = $this->color[$key];
                $item['icon'] = $this->icon[$key];
            }
            if (! isset($item['visible'])) {
                $item['visible'] = true;
            }
        }

        parent::init();
    }

    public function renderHtml()
    {
        ?>

<!--state overview start-->

<div class="row state-overview">
	<?php

foreach ($this->items as $item) {

            if (! $item['visible'])
                continue;

            ?>
	
<a href="<?php echo $item['url']?>">
		<div class="col-md-3">
			<div class="<?php echo $item['color']?> widget-overview">
				<div class="value-view">
					<h3>
					<?php echo $item['data']?>	
				</h3>
				</div>
				<div class="content-view">
					<p>
					<?php echo $item['header']?>
				</p>
				</div>

			</div>
	
	</a>
</div>


<?php }?>
</div>

<?php
    }
}

