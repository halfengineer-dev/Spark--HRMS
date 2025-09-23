<?php
use yii\helpers\Url;
?>
<div class="wrapper">
    <div class="card">
        <div class="reading-index">
            <?=\app\components\PageHeader::widget();?>
        </div>
    </div>
    <div class="card">
        <header class="card-header">
            <?php

            echo strtoupper(Yii::$app->controller->action->id);
            ?>
        </header>
        <div class="card-body">
            <div class="content-section clearfix">
                <!-- Duration Tabs (Daily, Monthly, Yearly) -->
                <ul class="nav nav-tabs">
                    <li <?php

                    if ($duration == '1')
                        echo 'class="active"';
                    ?>>
                        <a href="<?=Url::to(['index','duration' => '1','unit_rate' => $unit_rate,'company_id' => $company_id])?>">Daily</a>
                    </li>
                    <li <?php

                    if ($duration == '30')
                        echo 'class="active"';
                    ?>>
                        <a href="<?=Url::to(['index','duration' => '30','unit_rate' => $unit_rate,'company_id' => $company_id])?>">Monthly</a>
                    </li>
                    <li <?php

                    if ($duration == '365')
                        echo 'class="active"';
                    ?>>
                        <a href="<?=Url::to(['index','duration' => '365','unit_rate' => $unit_rate,'company_id' => $company_id])?>">Yearly</a>
                    </li>
                </ul>

                <!-- Render the Grid -->
                <?=$this->render('_grid', ['dataProvider' => $dataProvider,'searchModel' => $searchModel,'totalReadings' => $totalReadings,'totalCharges' => $totalCharges]);?>
            </div>
        </div>
    </div>
</div>
