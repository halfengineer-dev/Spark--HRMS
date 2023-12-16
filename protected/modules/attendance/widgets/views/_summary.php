<?php
use yii\helpers\Html;
?>
<div class="card widget notice-view">
	<div class="card-header ">
		<h3 class="card-title">Summary</h3>
	</div>
	<div id='summary' class="card-body-list">
		<div class="content-list card-body announcement">
					
				
				<?php
    if (! \Yii::$app->user->identity->checkPasswordDuration()) {
        ?>
				    <div class="alert-wrapper mb-10">
				<div class="alert alert-danger">You must change your password <?php
        echo Html::a('Click', \Yii::$app->user->identity->getUrl('changepassword'))?>
        </div>
			</div>
				<?php
    }
    ?>
    	<div id="tx"></div>
			<script>
        $(document).ready(function () {
            var qtx = Telex.widget('tx', {
            	  speed: 75,
                  direction: "normal",
                  timing: "linear",
                  pauseOnHover: true
                   },
            [   
            	<?php if($submittedProjectStatus > 0) {?>
            	{
                    'id': 'm1',
                    'class': 'alert alert-success',
                    'content':'You have <?= $submittedProjectStatus ?> Project Status to be approved.'
                },
			<?php }?>
            
			<?php
if ($workingHours >= 0 && $workingHours < 33480) {
    ?>
			{
                'id': 'm2',
                'class': 'alert alert-warning',
                content: 'Your Working Hour are less than 9:30 Yesterday'
            },
			<?php }?>
			<?php
if (($submittedStatus == 0 && $workingHours > 0) && date('l', strtotime('-1 day')) != "Sunday") {
    ?>{
                    'id': 'm3',
                    'class': 'alert alert-danger',
                    'content': 'You did not submit your daily status yesterday'
                }
			
			<?php }?>
			
			<?php
			if ($pendingTeamProjectStatus > 0) {
    ?>{
                    'id': 'm4',
                    'class': 'alert alert-danger',
                    'content': '<?= $pendingTeamProjectStatus ?> Project Status of your Team <?= ($pendingTeamProjectStatus == 1) ? 'is' : 'are'?> pending to approve.'
                }
			
			<?php }?>
            	
            ]);
        });
    </script>
		</div>
	</div>
</div>

