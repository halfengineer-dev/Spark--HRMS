<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
$Link = 'http://tms.jitalent.com:9090/candidate/upload/' . $model->id;

?>
<?= $this->render ( 'header.php' );?>

<!--body-->
    <tr>
        <td align="left" style="padding:20px 40px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;margin-bottom: 20px;" class="name">Dear Candidate,</h3>
            <p style="text-align: left;">Thank you so much for applying.  Please update required information :
            </p>
           <p><?= Html::a('Update Your Project', $Link) ?></p>
        </td>
   </tr>
 <!--body end-->
<?= $this->render ( 'footer.php' );?>

