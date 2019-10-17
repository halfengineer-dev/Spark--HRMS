<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>


<!--body-->
    <tr>
        <td align="left" style="padding:20px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;"> <?php echo "Greetings" ?>,</h3>
            <p style="text-align: left; margin-bottom: 8px;"><?php echo "Below Inventory is in Low State. Place new Inventory Order to fix the issue." ?>
            </p>
           
         </td>
   </tr>
   <tr>
       <td>
            <table align="center" width="100%" border="1" cellspacing="0" cellpadding="5px" class="table-bordered">
        <tr align="center">
             <th width="15%">ID</th>
             <th width="15%">Inventory Name</th>
             <th width="15%">Current Stock</th>
             <th width="15%">Status</th>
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


       
<?= $this->render ( 'footer.php' );?>
  