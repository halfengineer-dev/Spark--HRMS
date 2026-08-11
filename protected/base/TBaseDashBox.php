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
        "clock",
        "file-text",
        "money-bill",
        "file",
        "key",
        "hourglass",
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

        <div class="row state-overview my-2">
            <?php
            foreach ($this->items as $key => $item) {

                if (! $item['visible'])
                    continue;

                $iconClass = !empty($item['icon']) ? 'fa fa-' . $item['icon'] : 'fa fa-tachometer';
            ?>


                <div class="col-lg-3 col-xl-3 col-md-6 col-sm-6 col-12 mb-3">
                    <div class="<?php echo $item['color'] ?> dashboox widget-overview dashboox-v2 p-3 rounded shadow-sm position-relative overflow-hidden">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="stat-icon-wrapper rounded-circle d-flex align-items-center justify-content-center">
                                <i class="<?php echo $iconClass; ?> fa-lg"></i>
                            </div>
                        </div>
                        <div class="value-view">
                            <h3 class="mb-1 font-weight-bold">
                                <?php echo $item['data'] ?>
                            </h3>
                        </div>
                        <div class="content-view">
                            <h6 class="mb-0 text-uppercase letter-spacing-1 text-truncate"><?php echo $item['header'] ?></h6>
                            <a href="<?php echo $item['url'] ?>"> </a>
                        </div>

                    </div>

                </div>

            <?php } ?>
        </div>

<?php
    }
}
