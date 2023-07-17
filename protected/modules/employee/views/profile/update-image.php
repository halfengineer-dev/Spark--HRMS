<?php
use app\components\profileimage\ProfileImage;
use app\base\BasePageHeader;
?>
<div class="wrapper">
	<div class="card">
      <?php
    echo BasePageHeader::widget([
        'model' => $model
    ]);
    ?>
   </div>
	<div class="card">
		<div class="profile-panel1 card-profile-img pb-5">
			<div class="card-body">
				<div class="col-md-12">
            	<?= ProfileImage::widget(['model' =>$model,'uploadUrl' => ['/employee/profile/image-upload']]) ?>
            	<?= ProfileImage::widget(['model' =>$model,'uploadUrl' => ['/employee/profile/image-upload'],'isWebCam' => true]) ?>
         </div>
			</div>
		</div>
	</div>
</div>