<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>
<?php $Link = $model->getUrl();?>
 <tr>
        <td align="left" style="padding:20px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;">Greetings !</h3>
            
           <?php
						if ($model->is_halfday) {
							?>
							<p style="text-align: left; margin-bottom: 8px;">I wish to apply for a halfday leave on <?php echo $model->start_date; ?></p>
						<?php
						
							}
						 elseif ($model->is_shortleave) {
							?>
								<p style="text-align: left; margin-bottom: 8px;">I wish to apply for a short leave on <?php echo $model->start_date; ?></p>
						<?php
						
						} else {
							?>
							<p style="text-align: left; margin-bottom: 8px;">I wish to apply for a leave on <?php echo $model->start_date; ?></p>
						<?php
						}
						?>
						<p style="text-align: left; margin-bottom: 8px;"><?= Html::a($model->description,$Link) ?></p>	
						<p>
							Sincerely, <br/>
						<?php echo $model->createdBy->full_name;?>.
						</p>
         </td>
   </tr>

<?= $this->render ( 'footer.php' );?>
  