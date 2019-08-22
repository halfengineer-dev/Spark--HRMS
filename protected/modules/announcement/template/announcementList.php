<?php include 'header.php';?>
<tr>
	<td align="left"
		style="font-family: Lato, sans-serif; padding-top: 30px; padding-bottom: 0; color: #333333;"><h3
			style="margin: 0; font-weight: 500; font-size: 19px;">
			 <?php echo "Hello" . " " . $user->full_name . "!" ?></h3></td>
</tr>

<tr>

	<td align="left">
		<p
			style="font-size: 14px; padding: 0 0px 23px; border-bottom: 1px solid #ececec; text-align: left; color: #666; margin-bottom: 8px;">
		     <?php echo "Please check the new announcement on ProMIS.ONE." ?></p>
	</td>
</tr>

<tr>

	<td align="left">
		<p
			style="font-size: 14px; padding: 0 0px 23px; border-bottom: 1px solid #ececec; text-align: left; color: #666; margin-bottom: 8px;">
		     <?php echo "Title:", $model->linkify(); ?><br>
		      <?php echo "Description:", $model->content; ?><br>
	</td>
</tr>


<?= $this->render ( 'footer.php' );?>