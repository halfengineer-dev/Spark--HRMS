<div class="wrapper pb0 pt0">
	<div class="panel widget notice-view">
		<div class="panel-heading ">
			<h3 class="panel-title">
				<span> </span> Announcement
			</h3>
		</div> 	
	<div id='announcement' class="panel-body-list">

			<div class="content-list content-image menu-action-right">
				<ul class="list-wrapper">

<?php
echo \yii\widgets\ListView::widget([
    'dataProvider' => $announcement,
    
    // 'summary' => false,
    
    'itemOptions' => [
        'class' => 'item'
    ],
    'itemView' => '_view',
    'options' => [
        'class' => 'list-view announcement-list'
    ]
]);
?>
</ul>

			</div>
		</div>

</div>
</div>
