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
				<!-- Render the Grid -->
                <?=$this->render('_grid', ['dataProvider' => $dataProvider,'searchModel' => $searchModel]);?>
            </div>
		</div>
	</div>
</div>
