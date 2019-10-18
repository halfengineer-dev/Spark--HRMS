<?php
/**
 *@copyright : ToXSL Technologies Pvt. Ltd. < www.toxsl.com >
 *@author	 : Shiv Charan Panjeta < shiv@toxsl.com >
 */
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\EmailQueue */

/* $this->title = $model->label() .' : ' . $model->name; */

?>

<div class="wrapper">
	<div class="container">
		<div class="clearfix">
			<div class="col-md-offset-3 col-md-6">
				<div class="content-view-section clearfix panel">

					<div class="panel-body">
						<div class="email-list-view panel-body">
							<h1>Thank You</h1>
							<p>You have been successfully removed form this subscriber
								list.You will no longer hear from us</p>
							<hr />
							<div class="bottom-content">
								<p>
									<i class="fa fa-question"></i> Did you unsubscribe by accident?
									<a
										href="<?php
        
        echo Url::toRoute([
            'email-queue/subscribe',
            'id' => \Yii::$app->request->get('id')
        
        ]);
        ?>"
										class="content-link"> Click Here To re-subscribe</a>
								
								
								<hr />
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>
	</div>

</div>

