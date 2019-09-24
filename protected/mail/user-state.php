<?php
use app\models\UserStatus;

/* @var $this yii\web\View */
/* @var $user common\models\User */

?>
<?= $this->render ( 'header.php' );?>

<tr>
	<td><h4>Dear <?= $model->createdBy->linkify()?></h4>

		<p class="feedback">
		
		<h2>Your Daily status : <?= $model->getState()?></h2> <br>
<?php
if ($model->state_id == UserStatus::STATE_REJECTED) {
    echo "Please Contact your Project Manager";
}
if ($model->state_id == UserStatus::STATE_SUBMITTED) {
    echo "Please Contact your Project Manager";
}
?>
  	</td>
</tr>

<?= $this->render ( 'footer.php' );?>
  
  