<?php
use yii\helpers\Html;
use yii\helpers\Url;

?>
<div class="wrapper">
<div class="panel widget notice-view">
	<div class="panel-heading ">
		<h3 class="panel-title">Announcements</h3>
	</div>
	<div id='announcement' class="panel-body-list">

		<div class="content-list panel-body">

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

