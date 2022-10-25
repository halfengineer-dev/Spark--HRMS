<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author    : Shiv Charan Panjeta < shiv@toxsl.com >
 *
 * All Rights Reserved.
 * Proprietary and confidential :  All information contained herein is, and remains
 * the property of ToXSL Technologies Pvt. Ltd. and its partners.
 * Unauthorized copying of this file, via any medium is strictly prohibited.
 *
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

            $key = $key % count($this->color);

            if (! isset($item['color'])) {

                $item['color'] = $this->color[$key];
            }
            $item['icon'] = $this->icon[$key];
            if (! isset($item['visible'])) {
                $item['visible'] = true;
            }
        }
        $this->view->registerJs('$(".dashboox").click(function(){
                     window.location=$(this).find("a").attr("href"); 
                     return false;
                 });');
        parent::init();
    }

    public function renderHtml()
    {
        ?>

<!--state overview start-->

<div class="row state-overview">
	<?php
        foreach ($this->items as $key => $item) {

            if (! $item['visible'])
                continue;

            ?>
	

		<div class="col-lg-3 col-xl-3 col-md-6 col-sm-6 col-12">
		<div class="<?php echo $item['color']?> dashboox widget-overview">
			<div class="value-view">
				<h3>
					<?php echo $item['data']?>	
				</h3>
			</div>
			<div class="content-view">
				<h6><?php echo $item['header']?></h6>
				<a href="<?php echo $item['url']?>"> </a>
			</div>

		</div>

	</div>

<?php }?>
</div>

<?php
    }
}

