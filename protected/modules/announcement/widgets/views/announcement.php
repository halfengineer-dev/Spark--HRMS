<?php
use yii\helpers\Html;
use yii\helpers\Url;

?>
<div class="wrapper py-0">
<div class="card widget notice-view mb-0">
	<div class="card-header ">
		<h3 class="card-title">Announcements</h3>
	</div>
	<div id='announcement' class="card-body-list">

		<div class="content-list card-body">

<?php
echo \yii\widgets\ListView::widget([
    'dataProvider' => $dataProvider,
    'itemOptions' => [
        'class' => 'item'
    ],
    'itemView' => '_view',
    'options' => [
        'class' => 'list-view announcement-list'
    ]
]);
?>
<?php if ( $dataProvider->getCount() > 5){?>
<span><?=Html::a('Show More ... ', Url::toRoute('/announcement/post'), ['class' => 'btn btn-success']);?></span>
<?php }?>
		</div>

	</div>

</div>
</div>

