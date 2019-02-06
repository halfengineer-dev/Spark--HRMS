<?php
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\models\search\PaymentGateway */
/* @var $dataProvider yii\data\ActiveDataProvider */

?>
<div style="min-height: 60vh;">
	<div class="container">
		<div class="row">
			<div class="col-md-6 col-md-offset-3">
				<div class="content">
					<div class="wrapper-1">
						<div class="wrapper-2">


							<div>
								<h3 class="thanks-text"> <?php
        echo \Yii::t('app', "Thank You !!");
        ?> </h3>
								<p> 
					<?= \Yii::t('app', 'Thank you for contacting us. We will respond to you as soon as possible.') ?> </p>
							</div>
							<a href="<?= Url::home() ?>" class="go-home">go home</a>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
