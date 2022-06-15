<?php
use yii\helpers\Html;

?>
<!DOCTYPE HTML>
<html>
   <head>
      <meta name="viewport"  content="width=device-width, initial-scale=1.0, maximum-scale=1.0;">
      <title>Certificate</title>
      <style type="text/css">
         @font-face {
         font-family:'Z003-MediumItalic';
         src: url(fonts/Z003-MediumItalic.ttf);
         }
         @font-face {
         font-family: 'RomandeADFStd-Italic';
         src: url(fonts/RomandeADFStd-Italic.ttf);
         }
         @font-face {
         font-family: 'NotoSerif-Italic';
         src: url(fonts/NotoSerif-Italic.ttf);
         }
      </style>
   </head>
   <body style="font-size: 15px;line-height: 24px;color:#212529;">
      <table width="100%" style="margin: auto;background-color: #fff;">
         <tbody>
            <tr>
               <td>
                  <table width="100%">
                     <tbody>
                        <tr>
                           <td style="padding: 10px;background-image:url('<?=$this->theme->getUrl('img/pdf-img/back.png')?>');background-size: cover;">
                              <table width="100%">
                                 <tbody>
                                    <tr>
                                       <td style="padding: 20px;background: #fff;">
                                          <table width="100%" style="background-color: #fff;border:2px solid #d0be1a;padding: 20px">
                                             <tbody>
                                                <!---------- logo tr start---------------->
                                                <tr>
                                                   <td>
                                                      <table width="100%">
                                                         <tbody>
                                                            <tr>
                                                               <td><img src="<?php

                                                            echo $this->theme->getUrl('img/pdf-img/10_years.svg')?>" width="90" alt="year logo"></td>
                                                               <td align="right"><img src="<?php

                                                            echo $this->theme->getUrl('img/pdf-img/toxsl_logo.svg')?>" alt="company logo"></td>
                                                            </tr>
                                                         </tbody>
                                                      </table>
                                                   </td>
                                                </tr>
                                                <!---------- logo tr end---------------->
                                                <!---------- body content tr start---------------->
                                                <tr>
                                                   <td align="center">
                                                    <?php
                                                    if (! empty($model->employee->profile_image)) {
                                                        echo Html::img($model->employee->user->getImageUrl(250), [
                                                            'class' => 'img-fluid',
                                                            'alt' => $model->employee->user,
                                                            'width' => '15%'
                                                        ]);
                                                    }
                                                    ?>
                                                      <p style="font-family: z003;color: #ff0000;text-align: center;font-size: 65px;margin: 0;"><?=$msg['title']?></p>
                                                      <br>
                                                      <br>
                                                      <br>
                                                      <table style="margin: auto">
                                                         <tbody>
                                                            <tr>
                                                               <td style="padding-right: 6px;">
                                                                  <p style="margin:0;height: 19px;font-size: 20px;color: #1a1a1a">Awarded On</p>
                                                               </td>
                                                               <td style="width: 200px;border-bottom: 2px solid #7f7d7e;font-size: 25px;color: #1a1a1a" align="center"><span style="color:#022a5e"><b><?=Yii::$app->formatter->asDate(isset($model) ? $model->created_on : $form->date, 'php:d M, Y')?></b></span>
                                                               </td>
                                                            </tr>
                                                         </tbody>
                                                      </table>
                                                      <br>
                                                      <br>
                                                      <table style="margin: auto">
                                                         <tbody>
                                                            <tr>
                                                               <td style="font-size: 20px;height: 19px;">
                                                                  <p style="margin:0;height: 19px;font-size: 20px;">To</p>
                                                               </td>
                                                               <td style="border-bottom: 2px solid #7f7d7e;width:400px;font-size: 25px;" align="center"><span style="color:#022a5e"><b><?=isset($model) ? $model->employee->full_name : $form->employee?></b></span></td>
                                                            </tr>
                                                         </tbody>
                                                      </table>
                                                      <br>
                                                      <br>
                                                      <table style="margin: auto">
                                                         <tbody>
                                                            <tr>
                                                               <td colspan="2">
                                                                  <p style="margin:0;font-size: 20px;">
                                                                     <?=$msg['msg']?>
                                                                  </p>
                                                               </td>
                                                            </tr>
                                                         </tbody>
                                                      </table>
                                                      <br>
                                                      <br>
                                                      <table style="margin: auto">
                                                         <tbody>
                                                            <tr>
                                                               <td colspan="2" align="center" style="width:450px;border-bottom: 2px solid #7f7d7e;font-size: 25px"><span style="color:#022a5e"><b><?=isset($model) ? $model->period : $form->period?></b></span>
                                                               </td>
                                                            </tr>
                                                         </tbody>
                                                      </table>
                                                      <br>
                                                      <br>
                                                      <table style="margin: auto">
                                                         <tbody>
                                                            <tr>
                                                               <td colspan="2"  align="center">
                                                                  <p style="font-size: 20px;margin: 0;height: 30px">We sincerely recognize and appreciate your outstanding contribution in making our company </p>
                                                                  <p style="font-size: 20px;margin:0">
                                                                     as successful as we are today.
                                                                  </p>
                                                               </td>
                                                            </tr>
                                                         </tbody>
                                                      </table>
                                                   </td>
                                                </tr>
                                                <!---------- body content tr end------------------>
                                                <!---------- footer content tr start------------------>
                                                <tr>
                                                   <td>
                                                      <br>
                                                      <br>
                                                      <br>
                                                      <br>
                                                      <table width="100%">
                                                         <tbody>
                                                            <tr>
                                                               <td>
                                                                  <table cellpadding="10">
                                                                     <tbody>
                                                                        <tr>
                                                                           <td><img src="<?php

                                                                        echo $this->theme->getUrl('img/pdf-img/iso9001.png')?> " alt="iso-9001"></td>
                                                                           <td><img src="<?php

                                                                        echo $this->theme->getUrl('img/pdf-img/iso27001.png')?>" alt="iso-27001"></td>
                                                                           <td><img src="<?php

                                                                        echo $this->theme->getUrl('img/pdf-img/nasscom.png')?>" alt="nasscom"></td>
                                                                           <td><img src="<?php

                                                                        echo $this->theme->getUrl('img/pdf-img/cii.png')?>" alt="cii"></td>
                                                                        </tr>
                                                                        <tr>
                                                                        </tr>
                                                                        <tr>
                                                                        </tr>
                                                                     </tbody>
                                                                  </table>
                                                               </td>
                                                               <td align="right">
                                                                  <p style="margin:0;font-size: 20px;color: #0083eb">Chief Executive Officer</p>
                                                               </td>
                                                            </tr>
                                                         </tbody>
                                                      </table>
                                                   </td>
                                                </tr>
                                                <!---------- footer content tr end------------------>
                                             </tbody>
                                          </table>
                                       </td>
                                    </tr>
                                 </tbody>
                              </table>
                           </td>
                        </tr>
                     </tbody>
                  </table>
               </td>
            </tr>
         </tbody>
      </table>
   </body>
</html>