<?= $this->render ( 'header.php' );?>
<tr>
	<td colspan="2" align="left"
		style=" padding:20px 20px 0 20px; border-top: 1px solid rgb(233, 237, 238);">
		<p
			style="font-size: 14px; text-align: left; color: #000; margin-bottom: 8px;">
		Dear Admin,<br>
		A new user has been registered successfully.</p></td>
</tr>
<tr>
	<td colspan="2" align="left"
		style=" padding:20px 20px 0 20px; border-top: 1px solid rgb(233, 237, 238);">
		<p
			style="font-size: 14px; text-align: left; color: #000; margin-bottom: 8px;">
			<?php echo $content;?> 
		</p>
	</td>
</tr>
<?= $this->render ( 'footer.php' );?>