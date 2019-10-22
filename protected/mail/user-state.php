<?php
use app\models\UserStatus;

/* @var $this yii\web\View */
/* @var $user common\models\User */

?>
<?= $this->render ( 'header.php' );?>
<!--body-->
    <tr>
        <td align="left" style="padding:20px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;" class="name">Dear <?= $model->createdBy->linkify()?>,</h3>
            <p style="text-align: left; margin-bottom: 8px;">Your Daily status :<?= $model->getState()?>
            </p>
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
 <!--body end-->
 <?= $this->render ( 'footer.php' );?>
