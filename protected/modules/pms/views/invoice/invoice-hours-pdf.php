<!DOCTYPE html>
<html>

<head>
   <title>pdf</title>
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <style>
      @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700&display=swap');

      body {
         font-family: 'Roboto', sans-serif;
      }
   </style>
</head>

<body style="background-color:#fff;color: #202020;line-height: 24px;">

<?php $client = $model->client;?>

   <!-- first pdf -->
   <table width="100%" cellpadding="0" cellspacing="0"
      style="margin: 30px auto; max-width: 100%;background:#fff;box-shadow: 2px 2px 20px 4px rgba(0, 0, 0, 0.07);  ">
      <tr>
         <td align="center">
            <table cellspacing="0" cellpadding="0" style="width: 100%; ">
               <!--- header start-->

               <tr>
                  <td style="width: 100%; padding:0 0 20px; " colspan="5">
                     <table style="width: 100%; border-spacing: 0; border-bottom: 1px solid #ebebeb; ">
                        <tr>
                           <?php if($model->company == 'ToXSL') {?>
                              <td style="padding:0 0 10px;width:50%;text-align:left"  colspan="5" >
                                 <img src="<?= $this->theme->getUrl('img/pdf-img/toxsl_logo.svg')?>" alt="logo">
                              </td>
                              <?php } else {?>
                               <td style="padding:0 0 10px;width:50%;text-align:left"  colspan="5" >
                                 <img src="<?= $this->theme->getUrl('img/pdf-img/ozvid_logo.png')?>" alt="logo">
                              </td>
                              <?php }?>
                           <td style="padding:0px 0 20px; text-align: right;">
                              <a href="#0" style="text-decoration: none">
                                 <h1 style="font-size: 30px; margin: 0; color:#0079fe; font-weight: 500;"><b>INVOICE</b></h1>
                              </a>
                           </td>
                        </tr>

                     </table>
                  </td>

               </tr>

               <!--- header end-->

               <!--- body start-->

               <tr>

                  <td style="width: 100%; padding:0px 0px 20px;" colspan="5">
                     <table
                        style="width: 100%; border-spacing: 0; border-bottom: 1px solid #ebebeb; padding: 0 0 20px;">
                        <tr>
                           <td colspan="3" style="text-align: left;">
                              <h6 style="margin: 0; font-size: 22px; text-transform: uppercase; color:#0079fe;">Bill To :</h6>
                           </td>
                           <td colspan="2" style="text-align: right;">
                              <h6 style="margin: 0; font-size: 22px; text-transform: uppercase; color:#0079fe;">Bill From :</h6>
                           </td>
                        </tr>
                        <tr>
                           <td colspan="3" style="text-align: left; padding: 3px 0;">
                              <h5 style="font-size: 25px; margin: 0; color: #000; "><?= $client->name;?></h5>
                           </td>
                           <td colspan="2" style="text-align: right; padding: 3px 0;">
                              <p style="color: #000; margin: 0; font-weight: 600; font-size:18px;"><?php echo $model->company->legal_name?></p>
                           </td>
                        </tr>
                        <tr>
                           <td colspan="3" style="width:60%;text-align: left; padding: 3px 0;">
                              <p style="margin: 0;font-size:18px; color: #000;"><b><?= $client->company_name;?></b></p>
                           </td>
                           <td colspan="2" style="text-align: right; padding: 3px 0;" rowspan="3">
                              <p style="color: #000; margin: 0; font-weight: 400; font-size:18px;"><?php echo $model->company->address?>
                              </p>
                           </td>
                        </tr>
                        <tr>
                           <td colspan="3" style="text-align: left; padding: 3px 0;">
                              <p style="margin: 0;font-size:18px; color: #000;"><?= $client->address;?></p>
                           </td>
                           <td colspan="2" style="text-align: right;"> </td>
                        </tr>
                        <tr>
                           <td colspan="3" style="text-align: left; padding: 3px 0;">
                              <p style="margin: 0;font-size:18px; color: #000;"><b>Phone: </b><?=$client->phone?></p>
                           </td>
                           <td colspan="2" style="text-align: right;"> </td>
                        </tr>
                        <tr>
                           <td colspan="3" style="text-align: left; padding: 3px 0;">
                           </td>
                           <td colspan="2" style="text-align: right;">  <p style="margin: 0;font-size:22px; color: #000;">
                           <?php if (!empty($model->paid_on)) { ?>
                                 <b>Paid On: 	
                                   <?= \Yii::$app->formatter->asDate($model->paid_on, 'medium');  ?></b>
                                 <?php }  else { ?>
                                     <b>Pending</b>
                                <?php } ?>
                           </td>
                        </tr>
                     </table>
                  </td>
               </tr>
               
               <tr>
                  <td style="padding:10px 0 20px ;" colspan="5" width="100%">
                     <table
                        style="width: 100%; border-spacing: 0; border-bottom: 1px solid #ebebeb; padding-bottom: 30px;border-collapse: collapse;">
                        <tr style="background: #fff">
                           <th
                              style="text-transform:uppercase ;color: #000; font-size:18px; font-weight: 500; padding: 13px 15px; text-align: left;border: 1px solid #ebebeb;">
                             <b> Invoice No</b>
                           </th>
                           <th
                              style="text-transform:uppercase ;color: #000; font-size:18px; font-weight: 500; padding: 13px 15px; text-align: left; border: 1px solid #ebebeb;">
                              <b> Date</b>
                           </th>
<?php if(isset( $model->gst)){?>
                           <th
                              style="text-transform:uppercase ;color: #000; font-size:18px; font-weight: 500; padding: 13px 15px; text-align: left;border: 1px solid #ebebeb;">
                             <b> GST</b>
                           </th>
                           <?php }?>

<?php if(isset( $model->type)){?>
                           <th
                              style="text-transform:uppercase ;color: #000; font-size:18px; font-weight: 500; padding: 13px 15px; text-align: left;border: 1px solid #ebebeb;">
                              <b>Type</b>
                           </th>
                           <?php }?>
                           <?php if(isset( $model->transaction)){?>
                           <th
                              style="text-transform:uppercase ;color: #000; font-size:18px; font-weight: 500; padding: 13px 15px;text-align: left;border: 1px solid #ebebeb;">
                             <b> Transaction No</b>
                           </th>
                           <?php }?>
                        </tr>
                        <tr>
                           <td
                              style=" font-size:18px; font-weight: 400; padding: 13px 15px; text-align: left; border: 1px solid #ebebeb;">
                              <?= $model->code?>
                           </td>
                           <td
                              style=" font-size:18px; font-weight: 400; padding: 13px 15px; text-align: left; border: 1px solid #ebebeb;">
                              <?= \Yii::$app->formatter->asDate($model->invoiced_on, 'medium');?>
                           </td>
<?php if(isset( $model->gst)){?>
                           <td
                              style=" font-size:18px; font-weight: 400; padding: 13px 15px; text-align: left; border: 1px solid #ebebeb;">
                              <?= $model->gst?>
                           </td>
<?php }?>
<?php if(isset( $model->type)){?>
                           <td
                              style=" font-size:18px; font-weight: 400; padding: 13px 15px; text-align: left; border: 1px solid #ebebeb;">
                             <?= $model->type?>
                           </td>
                           <?php }?>
                           <?php if(isset( $model->transaction)){?>
                           <td
                              style=" font-size:18px; font-weight: 400; padding: 13px 15px; text-align: left; border: 1px solid #ebebeb;">
                              <?= $model->transaction?>
                           </td>
                           <?php }?>
                        </tr>

                     </table>
                  </td>
               </tr>

               <tr>
                  <td style="padding:15px 0;" colspan="5" width="100%">
                     <table
                        style="width: 100%; border-spacing: 0;  border: 1px solid #ebebeb; padding-bottom: 0px; border-collapse: collapse;">
                      
                        <tr>
                           <td colspan="4" >
                              <table style="width: 100%; border-spacing: 0;  border: 1px solid #ebebeb; padding-bottom: 0px; border-collapse: collapse;">
                              <tr style="background: #fff">
                           <th
                              style="text-transform:uppercase ;color: #000; font-size:18px; font-weight: 500; padding:  15px; text-align: left; border: 1px solid #ebebeb;">
                             <b> #</b>
                           </th>
                           <th
                              style="text-transform:uppercase ;color: #000; font-size:18px; font-weight: 500; padding: 15px;text-align: left;border: 1px solid #ebebeb;">
                            <b>  Item & Description</b>
                           </th>
                           <th
                              style="text-transform:uppercase ;color: #000; font-size:18px; font-weight: 500; padding:  15px; text-align: left;border: 1px solid #ebebeb;">
                            <b>  Amount</b>
                           </th>
                        </tr>
                        <tr>
                           <td
                              style=" font-size:18px; font-weight: 400; padding: 15px; text-align: left; border: 1px solid #ebebeb;">
                              1
                           </td>
                           <td
                              style=" font-size:18px; font-weight: 400; padding: 15px; text-align: left; border: 1px solid #ebebeb;">
                              <p style="margin: 0;"> <?php echo $model->project; ?>
                           </td>

                           <td
                              style=" font-size:18px; font-weight: 400; padding: 15px; text-align: left; border: 1px solid #ebebeb;">
                              <?= $model->amountCurrency?>
                           </td>
                        </tr>
                              </table>
                           </td>
                        </tr>

                        <tr>

                           <td style="padding:15px 30px; " colspan="4">
         <table style="width: 100%; border-spacing: 0; border-collapse: collapse; padding: 20px 0">
            <tr>
               <td style="padding:10px 0 20px;">
               <h6 style="margin: 0; font-size:20px; text-align: center; padding-bottom: 10px;">Total Working
                                 Hours:
                                 <?php echo $model->milestone->getTotalActualTime() ?></h6>
               </td>
            </tr>
         </table>
         <?php
         foreach ($team as $id => $member) {
             $userTime = $model->milestone->getTasks()
             ->andWhere([
                 'assign_to_id' => $id
             ])
             ->sum('actual_time');
             $msg['member'][] = $member;
             $msg['time'][] = \Yii::$app->formatter->asHours($userTime);
         }
         ?>
                              <table style="width: 100%; border-spacing: 0; border: 1px solid #ebebeb; border-collapse: collapse; padding: 20px 0">
         
                                 <tr style="background: #fff">
                                    <th style="padding: 13px 15px;color: #000; font-size:18px; font-weight: 600;border: 1px solid #ebebeb; text-transform:uppercase ;"><b>Team Member</b></th>
                                    <th style="padding: 13px 15px;color: #000; font-size:18px; font-weight: 600;border: 1px solid #ebebeb; text-transform:uppercase ;"><b>Working Hours</b></th>
                                 </tr>
                                 <?php 
                                 
                                 
                                 for ($i = 0; $i < count($team); $i ++) { ?>
                                 <tr>
                                    <td
                                       style="padding: 13px 15px; font-size:18px; font-weight: 400;  border: 1px solid #ebebeb;">
                                       <?= $msg['member'][$i]?></td>
                                    <td
                                       style="padding: 13px 15px; font-size:18px; font-weight: 500;  border: 1px solid #ebebeb; text-align: center;">
                                       <?= $msg['time'][$i]?>
                                    </td>
                                 </tr>
                                 <?php }?>
                              </table>
         
                           </td>
                          
                     
                        </tr>
                           <tr>
                              <td colspan="2"></td>
                           <td colspan="2" style="text-align: right;padding:20px 30px; " >
                                    
                                          <table style="width: 100%; border-spacing: 0; border: 1px solid #ebebeb; padding: 20px;">
                                                <tr>
                                                   <td style="text-align: left;  padding:8px 10px;">
                                                      <p style="color: #000; margin: 0; font-size:18px;">Sub Total :</p>
            
                                                   </td>
                                                   <td style="text-align: right; padding:8px 10px;">
                                                      <p style="color: #000; margin: 0; font-size:18px;"> <?= $model->amountCurrency ?>
                                                </p>
                                       
                                             </td>
                                          </tr>
                                          <?php if (isset($model->gst)) { ?>
                                             <tr>
                                                <td style="text-align: left;padding:8px 10px;">
                                                   <p style="color: #000; margin: 0;font-size:18px;">GST (
                                                      <?= $model->gst . '%' ?>):
                                                   </p>
                                                </td>
                                                <td style="text-align: right; padding:8px 10px;">
                                                   <p style="color: #000; margin: 0; font-size:18px; ">
                                                      <?php echo $model->getTaxAmount(); ?>
                                                   </p>
                                                </td>
                                             </tr>
                                          <?php } ?>
                                       
                                          <tr style="background: #e2f1ff;">
                                             <td style="text-align: left; padding:12px 10px;">
                                       
                                                <p style="color: #000; margin: 0; font-size: 20px; font-weight: 500;">
                                                   <b>Total Due</b>
                                                </p>
                                       
                                             </td>
                                             <td style="text-align: right; padding: 12px 10px;">
                                       
                                                <p style="color: #000; margin: 0; font-size: 20px; font-weight: 600;">
                                                <b> <?php echo $model->getAmountWithTax(); ?></b>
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

               <!-- footer end-->
            </table>
         </td>
      </tr>
   </table>

</body>

</html>