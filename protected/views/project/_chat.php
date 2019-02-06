<?php
use app\components\message\MessagesWidget;
?>
<div class="wrapper">
	<div class=" panel ">
		<div class="project-view panel-body">
			<?=  \app\components\PageHeader::widget(['model'=>$model]); ?>
		</div>
	</div>
	<div class=" panel ">
		<div class=" panel-body ">
		<?= MessagesWidget::widget(['model'=>$model]); ?>
	</div>
	</div>
</div>