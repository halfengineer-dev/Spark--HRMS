<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>
<div class="wrapper">
	<div class="panel widget notice-view">
		<div class="panel-heading ">
			<h3 class="panel-title">Summary</h3>
		</div>
		<div id='summary' class="panel-body-list">
			<div class="content-list panel-body">
					<?php if($rejectedUserStatus > 0) {?>
					<div class="alert-wrapper mb-10">
					<div class="alert alert-danger">
    					You have <?= $rejectedUserStatus?> Rejected User Status.
    					</div>
				</div>
				<?php }?>
				<?php if($workingHours > 0 && $workingHours < 33480) {?>
				<div class="alert-wrapper mb-10">
					<div class="alert alert-danger">You working hours are less than
						09:30 yesteraday.</div>
				</div>
				<?php }?>
				<?php if($submittedStatus == 0 && date('l', strtotime(date('Y-m-d','-1 day'))) != "Sunday") {?>
				<div class="alert-wrapper mb-10">
					<div class="alert alert-danger">You did not submit the user-status
						Yesterday.</div>
				</div>
				<?php }?>
				
				<?php
    if ( ! \Yii::$app->user->identity->checkPasswordDuration()) {
        ?>
				    <div class="alert-wrapper mb-10">
					<div class="alert alert-danger">You must change your password <?php
       echo  Html::a('Click', \Yii::$app->user->identity->getUrl('changepassword'))?>
        </div>
				</div>
				<?php
    }
    ?>
			</div>
		</div>
	</div>
</div>
