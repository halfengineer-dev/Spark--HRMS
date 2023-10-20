<?php
use app\modules\company\models\Bank;
use app\modules\pms\models\Payment;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;
?>
<html>

<head>
   <title>pdf</title>
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>

<body style="background-color:#fff;color: #202020; ">
   <?php
   $contact = ($model->company && $model->company->contacts) ? $model->company->contacts[0] : '';
   $entity = ($model->company && $model->company->entities) ? $model->company->entities[0] : '';
   $client = $model->client;
   ?>
   <htmlpagefooter name="ToxslSignature">
      <table width="1000" name='footer'>
         <tr>
            <td style='font-size: 15px; padding-bottom: 50px; padding-left: 50px;'><b>
                  <?php echo $model->company->legal_name ?>
               </b></td>
            <td style='font-size: 15px; padding-bottom: 50px; padding-right: 50px;' align='right' width="50%">
               <b>TERMS AND CONDITIONS</b>
               <br>
               <small>
                  <?= $payment->terms ?>
               </small>
            </td>
         </tr>
      </table>
   </htmlpagefooter>
   <!-- first pdf -->
   <div style="background-color: #fff; overflow-x: auto;">

      <table width="100%" cellpadding="0" cellspacing="0"
         style="margin: 30px auto;max-width: 100%;background:#fff;box-shadow: 2px 2px 20px 4px rgba(0, 0, 0, 0.07); padding:30px">
         <tr>
            <td align="center">
               <table cellspacing="0" cellpadding="0" style="width: 100%; ">
                  <!--- header start-->
                  <tr>
                     <td style="padding:20px 30px 0px; " colspan="5">
                        <table style="width: 100%; border-bottom: 1px solid #ebebeb;">
                           <tr>
                           <?php if($model->company && $model->company == 'ToXSL') {?>
                              <td style="padding:0 0 10px;width:50%;text-align:left"  colspan="5" >
                                 <img src="<?= $this->theme->getUrl('img/pdf-img/toxsl_logo.svg')?>" alt="logo">
                              </td>
                              <?php } else if($model->company && $model->company == 'OZVID') {?>
                               <td style="padding:0 0 10px;width:50%;text-align:left"  colspan="5" >
                                 <img src="<?= $this->theme->getUrl('img/pdf-img/ozvid_logo.png')?>" alt="logo">
                              </td>
                              <?php }?>
                              <td colspan="5"
                                 style="padding:0 0 10px; width: 100%; text-align: right; margin: 0; font-size: 35px; font-weight:800; color: #0083eb; text-transform: uppercase;">
                                 <b>Invoice</b>
                              </td>
                           </tr>
                        </table>
                     </td>
                  </tr>
                  <!--- header end-->

                  <!--- body start-->


                  <tr>
                     <td style="width: 100%; padding:7px 30px;" colspan="5">
                        <table
                           style="width: 100%; border-spacing: 0; border-bottom: 1px solid #ebebeb; padding: 0 0 20px;">
                           <tr>
                              <td colspan="2"
                                 style="text-align: left; text-transform: uppercase; color:#0083eb;  padding: 5px 0;">
                                 <h6 style="margin: 0; font-size: 22px;">Bill To :</h6>
                              </td>
                              <td colspan="3"
                                 style="text-align: right; text-transform: uppercase; color:#0083eb;  padding: 5px 0;">
                                 <h6 style="margin: 0; font-size: 22px; ">Bill From :</h6>
                              </td>
                           </tr>
                           <tr>
                              <td colspan="2" style="text-align: left; padding: 3px 0;">
                                 <h5 style="font-size: 18px; margin: 0; color: #000;">
                                    <?= $client->name; ?>
                                 </h5>
                              </td>
                              <td colspan="3" style="text-align: right;  padding: 3px 0;">
                                 <p style="color: #000; margin: 0; font-weight: 600; font-size: 18px;">
                                    <?php echo  ($model->company && $model->company->legal_name) ? $model->company->legal_name : ''?>
                                 </p>
                              </td>
                           </tr>
                           <tr>
                              <td colspan="2" style="width: 60%; text-align: left; padding: 3px 0;">
                                 <p style="margin: 0; font-size: 18px; color: #000;">
                                    <?= $client->company_name; ?>
                                 </p>
                              </td>
                              <td colspan="3" style="text-align: right; padding: 3px 0;" rowspan="2">
                                 <p style="color: #000; margin: 0; font-weight: 400; font-size: 18px;">
                                    <?php echo ($model->company && $model->company->address) ? $model->company->address :'' ?>

                                 </p>
                              </td>
                           </tr>

                           <tr>
                              <td colspan="2" style="text-align: left; padding: 3px 0;">
                                 <p style="margin: 0;font-size: 18px; color: #000;">
                                    <?= $client->address; ?>
                                 </p>
                              </td>
                              <td colspan="3" style="text-align: right; padding: 3px 0;"> </td>
                           </tr>
                           <tr>
                              <td colspan="2"
                                 style="margin: 0;font-size: 18px; color: #000; text-align: left; padding: 3px 0;">
                                 <?php if (!empty($client && $client->registration_no)) { ?>
                                    <b> Registration No./CIN : </b>
                                    <?= $client->registration_no ?><br>
                                 <?php } ?>
                              </td>
                              <td colspan="3" 
                                 style="text-align: right; margin: 0;font-size: 18px; color: #000; padding: 3px 0; white-space:nowrap;">
                                 <?php if (!empty($entity && $entity->registration_no)) { ?>
                                    <b>Registration No./CIN : </b>
                                    <?= $entity->registration_no ?><br>
                                 <?php } ?>
                              </td>
                           </tr>
                           <tr>
                              <td colspan="2"
                                 style="margin: 0;font-size: 18px; color: #000; text-align: left; padding: 3px 0;">
                                 <?php if (!empty($client && $client->tax_no)) { ?>
                                    <b> Tax No./GST : </b>
                                    <?= $client->tax_no ?>
                                 <?php } ?>
                              </td>
                              <td colspan="3"
                                 style="text-align: right; margin: 0;font-size: 18px; color: #000; padding: 8px 0;">
                                 <?php if (!empty($entity && $entity->gst)) { ?>
                                    <b>Tax No./GST : </b>
                                    <?= $entity->gst ?><br>
                                 <?php } ?>
                                 </td>
                           </tr>
                          <tr>
                           <td colspan="3" style="text-align: left; padding: 3px 0;">
                           </td>
                          <td colspan="3"
                                 style="text-align: right; margin: 0;font-size: 18px; color: #000; padding: 15px 0 0px;"> <p style="margin: 0;font-size:19px; color: #000;">
                                 <?php if (!empty($model->paid_on)) { ?>
                                 <b>Paid On: 	
                                   <?= \Yii::$app->formatter->asDate($model->paid_on, 'medium');  ?></b></p>
                                 <?php } else { ?>
                                     <b>Pending</b>
                                <?php } ?>
                                 </td>
                          </tr>
                        </table>
                     </td>

                  </tr>


                  <tr>
                     <td style="padding:30px 30px;" colspan="5" width="100%">
                        <table style="width: 100%; border-spacing: 0; border-collapse: collapse; ">
                           <tr style="background: #f2f5ff;  white-space: nowrap;">
                              <td
                                 style="text-transform:uppercase ; font-size: 18px; font-weight: 700; padding:15px; text-align: left; border: 1px solid #ebebeb;  white-space: nowrap;">
                                 <b> Invoice No</b>
                              </td>
                              <td
                                 style="text-transform:uppercase ; font-size: 18px; font-weight: 600; padding: 20px;text-align: left; border: 1px solid #ebebeb; white-space: nowrap;">
                                 <b> Transaction No</b>
                              </td>
                              <?php if($model->gst) {?>
                              <td
                                 style="text-transform:uppercase ; font-size: 18px; font-weight: 600; padding: 15px; text-align: left; border: 1px solid #ebebeb;  white-space: nowrap;">
                                 <b>GST</b>
                              </td>
                              <?php }?>
                              <td
                                 style="text-transform:uppercase ; font-size: 18px; font-weight: 600; padding: 15px; text-align: left;border: 1px solid #ebebeb;  white-space: nowrap;">
                                 <b>Date</b>
                              </td>
                              <td
                                 style="text-transform:uppercase ; font-size: 18px; font-weight: 600; padding: 22px; text-align: left;border: 1px solid #ebebeb;  white-space: nowrap;">
                                 <b>Payment Method</b>
                              </td>
                           </tr>
                           <tr>
                              <td
                                 style=" font-size: 18px; font-weight: 400; padding: 15px; text-align: left; border: 1px solid #ebebeb;">
                                 <?= $model->code ?>
                              </td>
                              <td
                                 style=" font-size: 18px; font-weight: 400; padding: 15px; text-align: left; border: 1px solid #ebebeb;">
                                 <?= $model->transaction ?>
                              </td>
							<?php if($model->gst) {?>
                              <td
                                 style=" font-size: 18px; font-weight: 400; padding: 15px; text-align: left; border: 1px solid #ebebeb;">
                                 <?= $model->gst ?>
                              </td>
                              <?php }?>
                              <td
                                 style=" font-size: 18px; font-weight: 400; padding: 15px; text-align: left; border: 1px solid #ebebeb;">
                                 <?= \Yii::$app->formatter->asDate($model->invoiced_on, 'medium'); ?>
                              </td>
                              <td
                                 style=" font-size: 18px; font-weight: 400; padding: 15px; text-align: left; border: 1px solid #ebebeb;">
                                  <?= $model->getTransactionType() ?>
                              </td>
                           </tr>

                        </table>
                     </td>
                  </tr>

                  <tr>
                     <td style="padding: 20px;" colspan="5" width="100%">
                        <table style="width: 100%; border-spacing: 0; border-collapse: collapse;">
                           <tr style="background: #f2f5ff">
                              <th
                                 style="text-transform:uppercase ; font-size: 18px; font-weight: 600; padding: 15px; text-align: left;border: 1px solid #ebebeb;">
                                 <b> #</b>
                              </th>
                              <th
                                 style="text-transform:uppercase ; font-size: 18px; font-weight: 600; padding: 15px;text-align: left;border: 1px solid #ebebeb;">
                                 <b> Item & Description</b>
                              </th>
                              <th
                                 style="text-transform:uppercase ; font-size: 18px; font-weight: 600; padding: 15px; text-align: left;border: 1px solid #ebebeb;">
                                 <b> Amount</b>
                              </th>
                           </tr>
                           <tr>
                              <td
                                 style=" font-size: 18px; font-weight: 400; padding: 15px; text-align: left; border: 1px solid #ebebeb;">
                                 1
                              </td>
                              <td
                                 style=" font-size: 18px; font-weight: 400; padding: 15px; text-align: left; border: 1px solid #ebebeb;">
                                 <p>
                                    <?php echo $model->project ?>
                                 </p>
                                 <small>
                                    <?php echo $model->description ?>
                                 </small>
                              </td>

                              <td
                                 style=" font-size: 18px; font-weight: 400; padding: 15px; text-align: left; border: 1px solid #ebebeb;">
                                 <?php echo $model->amountCurrency ?>
                              </td>
                           </tr>

                        </table>
                     </td>
                  </tr>


                  <tr>
                     <td style="padding:30px 30px;" colspan="5" width="100%">
                        <table style="width: 100%; border-spacing: 0;">
                           <tr style="background: #f2f5ff">
                              <td style="padding:10px 30px; width: 50%;">

                                 <h5 style="font-size: 20px; margin: 0; color: #000; padding: 5px 0; font-weight: 500;">
                                    <b> Thanks for your business</b>
                                 </h5>

                              </td>
                              <td style="text-align: right;padding:20px 30px; width: 40%;">
                                 <table style="width: 100%; border-spacing: 0;">
                                    <tr>
                                       <td style="text-align: left;  padding: 10px;">
                                          <p style="color: #000; margin: 0; font-size: 18px;">Sub Total :</p>



                                       </td>
                                       <td style="text-align: right; padding: 10px;">
                                          <p style="color: #000; margin: 0; font-size: 18px;">
                                             <?php echo $model->amountCurrency ?>
                                          </p>

                                       </td>
                                    </tr>
                                    <?php if (isset($model->gst)) { ?>
                                       <tr>
                                          <td style="text-align: left;padding: 10px;">
                                             <p style="color: #000; margin: 0;font-size: 18px;">GST(<?= $model->gst .'%'?>) : </p>
                                          </td>
                                          <td style="text-align: right; padding: 10px;">
                                             <p style="color: #000; margin: 0; font-size: 18px; ">
                                               <?php echo $model->getTaxAmount(); ?>
                                             </p>
                                          </td>
                                       </tr>
                                    <?php } ?>
                                    <tr>
                                       <td style="text-align: left; padding:10px;">

                                          <p style="color: #000; margin: 0; font-size: 18px; font-weight: 600;">Grand
                                             Total :</p>

                                       </td>
                                       <td style="text-align: right; padding:10px;">

                                          <p style="color: #000; margin: 0; font-size: 18px;">
                                             <?php echo $model->getAmountWithTax(); ?>
                                          </p>
                                       </td>
                                    </tr>

                                    <tr style="background: #eef2ff;">
                                       <td style="text-align: left; padding: 10px;">

                                          <p style="color: #000; margin: 0; font-size:18px; font-weight: 600;">
                                             <b>Balance Due</b>
                                          </p>

                                       </td>
                                       <td style="text-align: right; padding: 10px;">

                                          <p style="color: #000; margin: 0; font-size: 18px; font-weight: 600;"><b>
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



                  <!--- body end-->
                  <!-- footer start-->


                  <sethtmlpagefooter name="ToxslSignature" value="on" show-this-page="1" />


                  <!-- footer end-->
               </table>
            </td>
         </tr>
      </table>
   </div>
   <!-- second pdf -->


   <pagebreak>
   <div style="background-color: #fff; overflow-x: auto;">

<table width="100%" cellpadding="0" cellspacing="0"
   style="margin: 30px auto;max-width: 100%;background:#fff;box-shadow: 2px 2px 20px 4px rgba(0, 0, 0, 0.07); padding:30px">
            <tr>
               <td align="center">
                  <table cellspacing="0" cellpadding="0" style="width: 100%; ">

                     <!--- header start-->
                     <tr>
                     <td style="padding:20px 10px 10px; " colspan="5">
                        <table style="width: 100%; border-bottom: 1px solid #ebebeb;">
                           <tr>
                              <?php if($model->company && $model->company == 'ToXSL') {?>
                              <td style="padding:0 0 10px;width:50%;text-align:left"  colspan="5" >
                                 <img src="<?= $this->theme->getUrl('img/pdf-img/toxsl_logo.svg')?>" alt="logo">
                              </td>
                              <?php } else if($model->company && $model->company == 'OZVID') {?>
                               <td style="padding:0 0 10px;width:50%;text-align:left"  colspan="5" >
                                 <img src="<?= $this->theme->getUrl('img/pdf-img/ozvid_logo.png')?>" alt="logo">
                              </td>
                              <?php }?>
                           </tr>
                        </table>
                     </td>
                  </tr>
                     <!--- header end-->

                     <!--- body start-->
                     <tr>
                    <td style="padding:10px 30px;" colspan="5" width="100%">
                     <table style=" border: 1px solid #ebebeb; width: 100%; border-spacing: 0;">
                       <?php  if($model->withdrawals) { ?>
                              <tr style="background: #edf1ff">

                              <td style="color: #000; text-transform:uppercase ; font-size: 20px; font-weight: 450; padding: 10px 10px;text-align: left;">
                                 <b>Payment Link</b>
                              </td>
                              </tr>
                              <tr>
                                 <td style="padding: 30px 15px; text-align: left;">
                                    <?php
                                    foreach ($model->withdrawals as $withdrawls) {
                                       ?>
                                       <p
                                          style="color: #888888; margin: 0; margin-top: 5px; margin-bottom: 0; ">
                                          <?= Html::a($withdrawls->payment_link, $withdrawls->payment_link); ?>
                                       </p>

                                       <?php
                                    } }
                                    ?>
                                 </td>
                              </tr>
                     
                     </table>
                    </td>
                     </tr>

                     <tr>
                        <td style="padding:0px 30px;" colspan="5" width="100%">
                           <table style="width: 100%; border-spacing: 0;">
                              <tr style="background: #edf1ff">

                                 <th
                                    style="color: #000; text-transform:uppercase ; font-size: 20px; font-weight: 450; padding: 10px 10px;text-align: left;">
                                 <b>Payment Options</b>
                                 </th>

                              </tr>
                             
                                    <?php
        foreach ($payment->transaction_type_id as $key => $value) {
            if ($value == Payment::TYPE_ONLINE_UPWORK) {
                ?>
                <?php if($entity) {?>
                              <tr>
                                 <td style="border: 1px solid #ebebeb; padding: 10px 0 20px;">
                                    <table style="width: 100%; border-spacing: 0; ">
<tr>
   <td
      style=" font-size: 19px; font-weight: 390; padding: 5px 10px; text-align: left; border-bottom: 1px solid #ebebeb;">
      <b> <?= $key +1?>. Online/Paypal</b>
   </td>
</tr>
<tr>
                                    <td style="padding: 10px; text-align: center;" >
                                       
                                     <?php
                echo '<hr>';
                $link = $model->getAbsoluteUrl('pay');
                $link1 = $entity->website . '/paypal/transaction/add?a='.$model->amount.'&c='. $model->currency.'&d='. $model . ''; ?>
                <a href="<?= $link1 ?>"><?= $link?></a>                <br>
                <br>
               <?php echo '<barcode code="' . $link1 . '" size="1.0" type="QR" error="M" class="barcode" />'; ?>
                                    </td>
                                 </tr>
                                    </table>
                                 </td>
                              </tr>
                              <?php } ?>
                              
                              <?php } else if ($value == Payment::TYPE_WIRETRANSFER) {
                                $banksQuery = $model->company->getBanks()->andWhere([
                                    'state_id' => Bank::STATE_ACTIVE,
                                    'type_id' => Bank::TYPE_WIRE
                                ]);
                                 ?>
                                 <tr>
                                 <td style="border: 1px solid #ebebeb; padding: 0px 0;">
                                    <table style="width: 100%; border-spacing: 0; ">
<tr>
   <td
      style=" font-size: 19px; font-weight: 390; padding: 8px 0; text-align: left; border-bottom: 1px solid #ebebeb;">
      <b> <?= $key +1  .'. '.$payment->getTransactionType($value)?></b>
   </td>
</tr>

<tr>
   <td style="color: #888888; margin: 0; margin-top: 5px; margin-bottom: 0; padding: 10px 20px; font-size: 8px; text-align: left;">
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
                                 <?php } else if ($value == Payment::TYPE_PAYPAL_PAYONEER) {
                                 $banksQuery = $model->company->getBanks()->andWhere([
                                    'state_id' => Bank::STATE_ACTIVE,
                                    'type_id' => Bank::TYPE_ACH
                                ]);
                                 ?>
                                 <tr>
                                 <td style="border: 1px solid #ebebeb; padding: 0px 0;">
                                    <table style="width: 100%; border-spacing: 0; ">
<tr>
   <td
      style="font-size: 19px; font-weight: 390; padding: 10px 5px; text-align: left; border-bottom: 1px solid #ebebeb;">
      <b> <?= $key +1  .'. '.$payment->getTransactionType($value)?></b>
   </td>
</tr>
<tr>
<td style="color: #888888; margin: 0; margin-top: 5px; margin-bottom: 0; padding: 10px 20px; font-size: 8px; text-align: left; border-bottom: 1px solid #ebebeb;">
 <?php  if($model->withdrawals) { 
     foreach ($model->withdrawals as $withdrawls) {
                                       ?>
                                       <p
                                          style="color: #888888; margin: 0; margin-top: 5px; margin-bottom: 0; font-size:12px;">
                                          <?= Html::a($withdrawls->payment_link, $withdrawls->payment_link); ?>
                                       </p>

                                       <?php
                                    } } ?>
</td>
</tr>
<tr>
   <td style="color: #888888; margin: 0; margin-top: 5px; margin-bottom: 0; padding: 10px 20px; font-size: 8px; text-align: left;">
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
</body>

</html>
