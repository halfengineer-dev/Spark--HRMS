<?php
use app\modules\company\models\Bank;
use app\modules\pms\models\Payment;
use yii\helpers\Html;
?>
<html>

<head>
<title>pdf</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>

<body style="background-color: #fff; color: #202020;">
   <?php
$contact = ($model->company && $model->company->activeContact) ? $model->company->activeContact : '';
$entity = ($model->company && $model->company->activeEntity) ? $model->company->activeEntity : '';
$client = $model->client;
?>

	<!-- first pdf -->
	<div style="background-color: transparent; overflow-x: auto;">

		<table width="100%" cellpadding="0" cellspacing="0"
			style="margin: 30px auto; max-width: 100%; background: transparent; box-shadow: 2px 2px 20px 4px rgba(0, 0, 0, 0.07); padding: 40px 64px 20px; table-layout: fixed;">
			<tr>
				<td align="center">
					<table cellspacing="0" cellpadding="0" style="width: 100%;">
						<!--- header start-->
						<tr>
							<td style="padding: 20px 0 0px;" colspan="4">
								<table style="width: 100%; border-bottom: 1px solid #000;">
									<tr>
										<td colspan="2"
											style="padding: 0 0 10px; width: 100%; text-align: left; margin: 0; font-size: 35px; font-weight: 800; color: #0083eb; text-transform: uppercase;">
											<b>Invoice</b>
										</td>
										<td style="padding: 0 0 10px; width: 50%; text-align: right"
											colspan="2"><img src="<?= $model->company->getImageUrl()?>"
											alt="logo" style="width: 120px;"></td>


									</tr>
								</table>
							</td>
						</tr>
						<!--- header end-->

						<!--- body start-->


						<tr>
							<td style="width: 100%; padding: 7px 0;" colspan="4">
								<table
									style="width: 100%; border-spacing: 0; padding: 0 0 20px;">


									<tr>
										<td colspan="2" style="width: 60%;">
											<table style="width: 100%" border-collapse="collapse">
												<tr>
													<td colspan="2"
														style="text-align: left; text-transform: uppercase; color: #0083eb; padding: 5px 0;">
														<h6 style="margin: 0; font-size: 18px;">To :</h6>
													</td>
												</tr>
												<tr>
													<td colspan="2" style="text-align: left; padding: 3px 0;">
														<h5 style="font-size: 16px; margin: 0; color: #000;">
                                    <?= $client->name; ?>
														</h5>
													</td>


												</tr>
												<tr>
													<td colspan="2" style="text-align: left; padding: 3px 0;">
														<p style="margin: 0; font-size: 14px; color: #000;">
															<b> <?= $client->company_name; ?></b>
														</p>
													</td>
												</tr>
												<tr>
													<td colspan="2"
														style="text-align: left; padding: 3px 0; width: 30%">
														<p style="margin: 0; font-size: 14px; color: #000;">
															<?= $client->address; ?>
														</p>
													</td>
												</tr>
												<tr>
													<td colspan="2"
														style="margin: 0; font-size: 14px; color: #000; text-align: left; padding: 3px 0;">
														<?php if (!empty($client && $client->registration_no)) { ?>
															<b style="font-weight: 600;"> Registration No./CIN : </b>
															<?= $client->registration_no ?><br>
														<?php } ?>
													</td>

												</tr>

												<tr>
													<td colspan="2"
														style="margin: 0; font-size: 14px; color: #000; text-align: left; padding: 3px 0;">
														<?php if (!empty($client && $client->tax_no)) { ?>
															<b style="font-weight: 600;">Tax No./GST : </b>
															<?= $client->tax_no ?>
														<?php } ?>
													</td>
												</tr>
											</table>
										</td>



										<td style="text-align: right;" colspan="2"
											style="width:40%; margin-left:auto; ">
											<table border-collapse="collapse"
												style="width: 100%; border-spacing: 0; margin-left: auto">
												<tr>

													<td colspan="4"
														style="text-align: left; background: #d0e3f2; padding: 8px 10px; font-size: 14px; width: 280px;">
														<table style="width: 100%;">
															<tr>
																<td align="left" style="width: 140px; font-size: 14px;">
																	<p style="margin-bottom: 0;">Invoice no</p>
																</td>
																<td align="left" style="font-size: 14px;">
																	: <?= $model->code ?>
																	</td>
															</tr>
														</table>
														<table style="width: 100%">
															<tr>
																<td align="left" style="width: 140px; font-size: 14px;">
																	<p style="margin-bottom: 0;">Transaction No</p>
																</td>
																<td align="left" style="font-size: 14px;">
																	: <?= $model->transaction ?>
																	</td>
															</tr>
														</table>
														<?php if ($model->gst) { ?>
														<table style="width: 100%">
															<tr>
																<td align="left" style="width: 140px; font-size: 14px;">
																	<p style="margin-bottom: 0;">GST</p>
																</td>
																<td align="left" style="font-size: 14px;">
																	: <?= $model->gst ?>
																	</td>
															</tr>
														</table>
														<?php } ?>
														<table style="width: 100%">
															<tr>
																<td align="left" style="width: 140px; font-size: 14px;">
																	<p style="margin-bottom: 0;">Date</p>
																</td>
																<td align="left" style="font-size: 14px;">
																	: <?= \Yii::$app->formatter->asDate($model->invoiced_on, 'medium'); ?>
																	</td>
															</tr>
														</table>
														<table style="width: 100%">
															<tr>
																<td align="left" style="width: 140px; font-size: 14px;">
																	<p style="margin-bottom: 0;">Payment Status</p>
																</td>
																<td align="left" style="font-size: 14px;">
																	: <?php if (!empty($model->paid_on)) { ?>
																<?= \Yii::$app->formatter->asDate($model->paid_on, 'medium'); ?>
															<?php } else { ?>
																<b>Pending</b>
															<?php } ?>
																	</td>
															</tr>
														</table>
													</td>
												</tr>

											</table>
										</td>

									</tr>

								</table>
							</td>

						</tr>

						<tr>
							<td style="padding: 20px 0;" colspan="4">
								<table
									style="width: 100%; border-spacing: 0; border-collapse: collapse;">
									<tr style="background: #0170c8">

										<th
											style="color: #fff; font-size: 14px; font-weight: 600; padding: 10px 15px; text-align: left; border: 1px solid #000; border-bottom: none">
											<b> Item & Description</b>
										</th>
										<th
											style="color: #fff; font-size: 14px; font-weight: 600; padding: 10px 15px; text-align: right; border: 1px solid #000; border-bottom: none">
											<b> Amount</b>
										</th>
									</tr>
									<tr>

										<td
											style="font-size: 14px; font-weight: 400; padding: 10px 15px; text-align: left; border: 1px solid #000;">
											<p style="font-size: 14px;">
												<?php echo $model->project ?>
											</p> <small style="font-size: 14px;">
												<?php echo $model->description ?>
											</small>
										</td>

										<td
											style="font-size: 14px; font-weight: 400; padding: 10px 15px; text-align: right; border: 1px solid #000;">
											<?php echo $model->amountCurrency ?>
										</td>
									</tr>

								</table>
							</td>
						</tr>


						<tr>
							<td style="padding: 20px 0;" colspan="4">
								<table style="width: 100%; border-spacing: 0;">
									<tr>
										<td style="padding: 10px 0; width: 65%; text-align: center;"
											colspan="3"></td>
										<td
											style="text-align: right; padding: 10px 15px; width: 35%; background: #d0e3f2;"
											colspan="1">
											<table style="width: 100%; border-spacing: 0;">
												<tr>
													<td style="text-align: left; padding: 4px;">
														<p style="color: #000; margin: 0; font-size: 14px;">Sub
															Total :</p>



													</td>
													<td style="text-align: right; padding: 4px;">
														<p style="color: #000; margin: 0; font-size: 14px;">
															<?php echo $model->amountCurrency ?>
														</p>

													</td>
												</tr>
												<?php if (isset($model->gst)) { ?>
													<tr>
													<td style="text-align: left; padding: 4px;">
														<p style="color: #000; margin: 0; font-size: 14px;">GST(<?= $model->gst . '%' ?>) : </p>
													</td>
													<td style="text-align: right; padding: 4px;">
														<p style="color: #000; margin: 0; font-size: 14px;">
																<?php echo $model->getTaxAmount(); ?>
															</p>
													</td>
												</tr>
												<?php } ?>
												<tr>
													<td style="text-align: left; padding: 4px;">

														<p
															style="color: #000; margin: 0; font-size: 14px; font-weight: 600;">Grand
															Total :</p>

													</td>
													<td style="text-align: right; padding: 4px;">

														<p style="color: #000; margin: 0; font-size: 14px;">
															<?php echo $model->getAmountWithTax(); ?>
														</p>
													</td>
												</tr>

												<tr style="background: #b6d2e9;">
													<td style="text-align: left; padding: 10px;">

														<p
															style="color: #000; margin: 0; font-size: 17px; font-weight: 600;">
															<b>Balance Due</b>
														</p>

													</td>
													<td style="text-align: right; padding: 10px;">

														<p
															style="color: #000; margin: 0; font-size: 17px; font-weight: 600;">
															<b>
																<?php echo $model->getAmountWithTax(); ?></b>
														</p>
													</td>
												</tr>
											</table>
										</td>
									</tr>
								</table>
							</td>
						</tr>


						<tr>
							<td style="padding: 20px 0;" colspan="4" width="100%">
								<table style="width: 100%; border-spacing: 0;">
									<tr>
										<td
											style="padding: 10px 0; width: 40%; text-align: left; font-size: 15px;"
											colspan="2"><b style="color: #0170c8;">Terms and Conditions</b>
											<p
												style="font-size: 14px; word-break: break-all; display: block;">
												<?php echo $payment->terms ?? '<ul><li>Invoice for IT services already provided hence refund is not possible.</li><li>All payments for software services are final and non-refundable.If you need to make any adjustments to your payment, please let us know within three (3) business days. We will process and settle the adjustment promptly.</li></ul>';?></p>
										</td>
										<td style="text-align: right; padding: 10px 15px; width: 50%;"
											colspan="2">
											<table style="width: 100%; border-spacing: 0;">


											</table>
										</td>
									</tr>
								</table>
							</td>
						</tr>


						<!--- body end-->
						<!-- footer start-->


						<sethtmlpagefooter name="ToxslSignature" value="on"
							show-this-page="1" />


						<!-- footer end-->
					</table>
				</td>
			</tr>
		</table>
	</div>

	<htmlpagefooter name="ToxslSignature">
	<table width="100%" name='footer'
		style="padding: 20px 35px 45px; margin-top: 40px;">


		<tr>

			<td
				style='font-size: 13px; color: #000; text-align: left; padding: 0;'>

				<b style="color: #0170c8;"><?php echo ($model->company && $model->company->legal_name) ? $model->company->legal_name : '' ?>
						</b>


			</td>

		</tr>
		<tr>
			<td
				style='font-size: 12px; color: #000; text-align: left; padding: 0;'>
					
						<?php echo ($model->company && $model->company->address) ? $model->company->address : '' ?>
	
					
				</td>
		</tr>



		<tr>
			<td
				style='font-size: 12px; color: #000; text-align: left; padding: 0;'>
					
						<?php if (!empty($entity && $entity->registration_no)) { ?>
							<b style="font-weight: 600;">Registration No./CIN : </b>
							<?= $entity->registration_no ?><br>
						<?php } ?>
					
				</td>
		</tr>
		<tr>
			<td
				style='font-size: 12px; color: #000; text-align: left; padding: 0;'>
				
						<?php if (!empty($entity && $entity->gst)) { ?>
							<b style="font-weight: 600;">Tax No./GST : </b>
							<?= $entity->gst ?><br>
						<?php } ?>
				
				</td>
		</tr>
	</table>
	</htmlpagefooter>

	<!-- second pdf -->
	<pagebreak>
<?php if ( isset($payment) && $payment) { ?>
	
	<div
		style="background-color: #fff; overflow-x: auto; table-layout: fixed;">

		<table width="100%" cellpadding="0" cellspacing="0"
			style="margin: 10px auto; max-width: 100%; background: #fff; box-shadow: 2px 2px 20px 4px rgba(0, 0, 0, 0.07); padding: 40px 50px 64px; table-layout: fixed;">
			<tr>
				<td align="center">
					<table cellspacing="0" cellpadding="0" style="width: 100%;">

						<!--- header start-->
						<tr>
							<td style="padding: 0;" colspan="4">
								<table style="width: 100%;" cellpadding="0" cellspacing="0">
									<tr>
										<td colspan="1" width="50%"></td>
										<td style="padding: 0 0 10px; width: 50%; text-align: right"
											colspan="3"><img src="<?= $model->company->getImageUrl()?>"
											alt="logo" style="width: 120px;"></td>
									</tr>
								</table>
							</td>
						</tr>
						<!--- header end-->

						<!--- body start-->
						        <?php  if($model->withdrawals) { ?>
						<tr>
							<td style="padding: 0 0 10px;" colspan="4">
								<table
									style="width: 100%; border-spacing: 0; border: 1px solid #000;"
									cellspacing="0" cellpadding="0">

									<tr>

										<td
											style="background: #0170c8; color: #fff; font-size: 18px; font-weight: 400; padding: 10px 15px; text-align: left;">
											<b>Payment Link</b>
										</td>
									</tr>
									<tr>
										<td
											style="padding: 30px 15px; text-align: left; border: 1px solid #fff;">
                                    <?php
        foreach ($model->pendingWithdrawals as $withdrawls) {
            ?>
                                       <p
												style="color: #888888; margin: 0; margin-top: 5px; margin-bottom: 0;">
                                          <?= Html::a($withdrawls->payment_link, $withdrawls->payment_link); ?>
                                       </p>

                                       <?php
        }
        ?>
        				</td>
									</tr>



								</table>
							</td>
						</tr>
       <?php
    }
    ?>
						<tr>
							<td style="padding: 0px 0;" colspan="4">
								<table
									style="width: 100%; border-spacing: 0; border: 1px solid #000;"
									cellspacing="0" cellpadding="0">
									<tr>

										<th
											style="background: #0170c8; border: 0; color: #fff; font-size: 18px; font-weight: 400; padding: 10px 15px; text-align: left;">
											<b>Payment Options</b>
										</th>

									</tr>
									<tr>
										<td style="height: 10px;"></td>
									</tr>
                                    <?php
    foreach ($payment->transaction_type_id as $key => $value) {
        if ($value == Payment::TYPE_ONLINE_UPWORK) {
            ?>
                <?php if($entity) {?>
                              <tr>

										<td style="border-bottom: 1px solid #000;">
											<table style="width: 100%; border-spacing: 0;"
												cellspacing="0" cellpadding="0">
												<tr>
													<td
														style="font-size: 16px; font-weight: 300; padding: 10px; text-align: left; border: 1px solid #fff;">
														<b> <?= $key +1?>. Online/Paypal</b>
													</td>
												</tr>
												<tr>
													<td style="padding: 10px; text-align: center;">
                                       
                                     <?php

                $link = $model->getAbsoluteUrl('pay');
                $link1 = $entity->website . '/paypal/transaction/add?a=' . $model->amount . '&c=' . $model->currency . '&d=' . $model . '';
                ?>
				 <?php echo '<barcode code="' . $link1 . '" size="1.0" type="QR" error="M" class="barcode" />'; ?><br>
														<br> <a href="<?= $link1 ?>"><?= $link?></a> 
				<?php } ?>
                                    </td>
												</tr>
											</table>
										</td>
									</tr>
									<tr>
										<td style="padding: 5px 0;"></td>
									</tr>
                              
                              
                              <?php
        } else if ($value == Payment::TYPE_WIRETRANSFER) {
            $banksQuery = $model->company->getBanks()->andWhere([
                'state_id' => Bank::STATE_ACTIVE,
                'type_id' => $model->currency_type_id
            ]);
            ?>
                                 <tr>
										<td style="border-top: 1px solid #000;">
											<table style="width: 100%; border-spacing: 0;"
												cellspacing="0" cellpadding="0">
												<tr>
													<td
														style="font-size: 16px; font-weight: 300; padding: 10px 0 0; text-align: left; border: 1px solid #fff;">
														<b> <?= $key +1  .'. '.$payment->getTransactionType($value)?></b>
													</td>
												</tr>

												<tr>
													<td
														style="color: #888888; padding: 7px 10px 10px; font-size: 8px; text-align: left;">
									    <?php

            echo '<pre>';
            foreach ($banksQuery->each() as $bank) {
                echo $bank->getPaymentMethodData($bank, $value);
            }
            ?>
   </td>
												</tr>
											</table>
										</td>
									</tr>
                                 <?php
        } else if ($value == Payment::TYPE_PAYPAL_PAYONEER) {
            $banksQuery = $model->company->getBanks()->andWhere([
                'state_id' => Bank::STATE_ACTIVE,
                'type_id' => $model->currency_type_id
            ]);
            ?>
			
                                 <tr>
										<td style="border-bottom: 1px solid #fff;">
											<table style="width: 100%; border-spacing: 0;"
												cellspacing="0" cellpadding="0">
												<tr>
													<td
														style="font-size: 16px; font-weight: 300; padding: 10px; text-align: left; border: 1px solid #fff;">
														<b> <?= $key +1  .'. '.$payment->getTransactionType($value)?></b>
													</td>
												</tr>
												<tr>
													
 <?php

            if ($model->withdrawals) {
                foreach ($model->withdrawals as $withdrawls) {
                    ?>
					<td
														style="color: #888888; text-align: left; padding: 10px 15px; border-top: 1px solid #000; border-bottom: 1px solid #000;">
														<p style="color: #888888;">
                                          <?= Html::a($withdrawls->payment_link, $withdrawls->payment_link); ?>
                                       </p>

                                       <?php
                }
            }
            ?>
</td>
												</tr>
												<tr>
													<td
														style="color: #888888; padding: 10px; font-size: 8px; text-align: left;">
									    <?php

            echo '<pre>';
            foreach ($banksQuery->each() as $bank) {
                echo $bank->getPaymentMethodData($bank, $value);
            }
            ?>
										
   </td>
												</tr>
											</table>
										</td>
									</tr>
									<tr>
										<td style="padding: 5px 0;"></td>
									</tr>
                                 <?php }?>

                <?php } ?>
                             
                           </table>
							</td>
						</tr>



						<!-- footer end-->
					</table>
				</td>
			</tr>
		</table>
	</div>
	<?php }?>




















</body>

</html>
