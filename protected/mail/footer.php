<?php
use yii\helpers\Url;
?>

   <!-------------------footer start---------------------------->
              <tr>
               <td align="left" style="padding:10px 40px 20px 40px">
                <hr style="border-top:1px solid #d4dfef !important;border:0">
                  <p style="font-size:16px;margin-top: 10px;text-align:left;">Regards,
                    <br>
                  <?php echo \yii::$app->name?> Team</p>
               </td>
               <tr>
                  <td style="border-radius: 4px;border-top-left-radius: 0px;border-top-right-radius: 0px;" align="center" bgcolor="#1fae66">
                    <h3 style="color: #fff;margin: 0;font-size:16px;line-height: 24px;font-weight: normal">&copy; 2016-<?= date('Y') ?> <a href="<?php echo Yii::$app->urlManager->createAbsoluteUrl ( '/' )?>" style="color: #fff;" target="_blank"> <?php echo \yii::$app->name?> </a> | All Rights Reserved. <br>Powered By jiWeb Technologies LLP</h3>
                  </td>
               </tr>
               <!-------------------footer end---------------------------->

 </table>

         </td>
      </tr>
   </tbody>
</table>
</body>
</html>











