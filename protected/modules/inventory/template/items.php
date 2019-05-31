<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td align="left"
		style="font-family: Lato, sans-serif; padding-top: 30px; padding-bottom: 0; color: #333333;"><h3
			style="margin: 0; font-weight: 500; font-size: 19px;">
			 <?php echo "Greetings" ?></h3></td>
</tr>

<tr>

	<td align="left">
		<p
			style="font-size: 14px; padding: 0 0px 23px; border-bottom: 1px solid #ececec; text-align: left; color: #666; margin-bottom: 8px;">
		     <?php echo "Below Inventory is in Low State. Place new Inventory Order to fix the issue." ?></p>
	</td>
</tr>

<tr>

        <td align="left">
        <table align="center" width="100%" border="1" cellspacing="0" cellpadding="5px" class="table-bordered">
        <tr align="center">
             <th class="subheading centertxt" width="15%">ID</th>
             <th class="subheading centertxt" width="15%">Inventory Name</th>
             <th class="subheading centertxt" width="15%">Current Stock</th>
             <th class="subheading centertxt" width="15%">Status</th>
          </tr>
          <tr align="center">
             <td class="centertxt"><?php echo $model->id;?></td>
             <td class="centertxt"><?php echo $model->title;?></td>
             <td class="centertxt"><?php echo $model->current_stock;?></td>
             <td class="centertxt"><?php echo $model->getStateBadge();?></td>
          </tr>   
        </table>
<?= $this->render ( 'footer.php' );?>
  