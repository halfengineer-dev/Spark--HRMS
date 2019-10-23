<?php

/* @var $this yii\web\View */
/* @var $user @app\models\User */
?>
<!--body-->
    <tr>
        <td align="left" style="padding:20px 40px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px; margin-bottom: 20px;"> <?php echo "Greetings" ?>,</h3>
            <p style="text-align: left; margin-bottom: 10px;"><?php echo "Below Inventory is in Low State. Place new Inventory Order to fix the issue." ?>
            </p>
           <table align="center" width="100%" border="1" cellspacing="0" cellpadding="5px" class="table-bordered">
              <tr align="center">
                   <th>ID</th>
                   <th>Inventory Name</th>
                   <th>Current Stock</th>
                   <th>Status</th>
                </tr>
                <tr align="center">
                   <td><?php echo $model->id;?></td>
                   <td><?php echo $model->title;?></td>
                   <td><?php echo $model->current_stock;?></td>
                   <td><?php echo $model->getStateBadge();?></td>
                </tr>   
        </table>
         </td>
   </tr>
 <!--body end-->
  