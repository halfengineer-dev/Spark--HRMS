<?php
use sjaakp\telex\Telex;
use yii\data\ArrayDataProvider;

?>
<div class="wrapper pb-0">

	<div class="card ">
		<div class="card-header ">
			<h3 class="card-title">Announcements</h3>
		</div>
		<div id='announcement' class="card-body-list">

			<div class="content-list card-body">

<?php

$options = [
    'speed' => 50,
    // 'direction' => "reverse",
    'timing' => "linear",
    'pauseOnHover' => true
];
?>
<?php /*Telex::widget(['dataProvider' => $dataProvider,'bodyAttribute' => 'title','styleAttribute' => 'id','defaultOptions' => $options]) */?>
		</div>

		</div>

	</div>

</div>

