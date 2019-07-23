<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>
<?php $Link = $model->getUrl();?>
<tr>
	<td><h4>Greetings !</h4>
						<?php
						if ($model->is_halfday) {
							?>
						<p class="feedback">I wish to apply for a halfday leave on <?php echo $model->start_date; ?></p>
						<?php
						
} elseif ($model->is_shortleave) {
							?>
						<p class="feedback">I wish to apply for a short leave on <?php echo $model->start_date; ?></p>
						<?php
						
} else {
							?>
						<p class="feedback">I wish to apply for a leave on <?php echo $model->start_date; ?></p>
						<?php
						}
						?>
						
						
						
						</td>
</tr>

<tr>
	<td>
	<?= Html::a($model->description,$Link) ?>

						</td>
</tr>



<tr><td>&nbsp;</td></tr>

					<tr> <td>
						Sincerely, <br/>
						<?php echo $model->createdBy->full_name;?>.
						
						</td>
					</tr>

<?= $this->render ( 'footer.php' );?>
  