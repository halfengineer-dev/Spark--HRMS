<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

$Link = $user->getVerified();

?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td colspan="2" style="padding: 30px 0;">
		<h4 style="margin: 0; font-weight: 500; font-size: 19px;">Hi <?php echo  Html::encode($user->full_name) ?>,</h4>
		<p
			style="color: #1d2227; line-height: 28px; font-size: 25px; margin: 12px 10px 16px 10px; font-weight: 400;">
			Welcome! Your new account is ready at jiPanel.</p>
		<p style="margin: 0 10px 10px 10px; padding: 0; font-size: 14px;">
			Welcome to jiPanel.<br>
			Thanks for signing up. To continue, please confirm your email address by clicking the button below.
		</p>
		<p>
			<a
				style="display: inline-block; text-decoration: none; padding: 11px 20px; background-color: #6dbd63; border: 1px solid #6dbd63; border-radius: 3px; color: #FFF; font-weight: bold;"
				href="<?php echo $Link?>" target="_blank">Verify Email</a>
		</p>
		<p>
			<font size="2" color="#333">Or, you can verify using this link.<br />
				<br />
	                          
	                              <?php echo $Link;?>
								</font>
		</p>
	</td>
</tr>

<?= $this->render ( 'footer.php' );?>