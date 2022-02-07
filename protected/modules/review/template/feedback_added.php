<?php

/* @var $this yii\web\View */
?>
<!--body-->
    <tr>
        <td align="left" style="padding:20px 40px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;margin-bottom: 20px;">Dear <?php echo $model->goal->user->full_name;?>,</h3>
            <p style="text-align: left;">Feedback for <?= $model->goal ?> has been added. </p>
           <p style="text-align: left;"><strong>Feedback Comment- </strong> <?= $model->comment; ?></p>
         </td>
   </tr>
 <!--body end-->
  