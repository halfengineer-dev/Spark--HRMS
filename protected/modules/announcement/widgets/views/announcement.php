<?php
use sjaakp\telex\Telex;
use yii\data\ArrayDataProvider;

?>
<div class="card widget notice-view mb-0">
	<div class="card-header ">
		<h3 class="card-title">Announcements</h3>
	</div>
	<div id='announcement' class="card-body-list">

		<div class="content-list card-body">

<?php
$dataProvider = new ArrayDataProvider([
    'allModels' => $dataProvider->getModels()
]);
$options = [
    'speed' => 75,
    'direction' => "reverse",
    'timing' => "linear",
    'pauseOnHover' => true
];
?>
<?=Telex::widget(['dataProvider' => $dataProvider,
    'bodyAttribute' => 'title',
    'styleAttribute' => 'id',
    'defaultOptions' =>  $options,
])?>
		</div>

	</div>

</div>


