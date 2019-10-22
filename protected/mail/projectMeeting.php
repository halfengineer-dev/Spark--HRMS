<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */
$Link = $model->getUrl();
?>
<?= $this->render ( 'header.php' );?>

<!--body-->
    <tr>
        <td align="left" style="padding:20px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;" class="name">Greeting,</h3>
            <p style="text-align: left; margin-bottom: 8px;">Team Please check your daily status     </p>
            <p style="text-align: left; margin-bottom: 8px;">For project details, Please click on the URL.
            </p>
            <?= Html::a(Html::encode($Link), $Link) ?>
        </td>
   </tr>
 <!--body end-->

<?= $this->render ( 'footer.php' );?>
  