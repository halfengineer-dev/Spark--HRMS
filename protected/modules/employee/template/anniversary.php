<?php
use yii\helpers\Html;

/* @var $this yii\web\View */

//$Link = $user->getLoginUrl();
?>

<!--body-->
    <tr>
        <td align="left" style="padding:20px 40px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;" class="name">Hi <?php echo  Html::encode($user->full_name) ?>,</h3>
            <p style="text-align: left; margin-bottom: 8px;">Happy <?= $years_msg ?> Work Anniversary !!!!
            </p>
            <p style="text-align: left; margin-bottom: 8px;">You have successfully completed <?= $years_msg ?> with us.
            </p>
    		<p><?php //echo Html::a(Html::encode($Link), $Link) ?></p>

         </td>
   </tr>
 <!--body end-->
  
  