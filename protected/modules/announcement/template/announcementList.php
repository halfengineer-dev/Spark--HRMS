<?php include 'header.php';?>
<!--body-->
    <tr>
        <td align="left" style="padding:20px;">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;"><?php echo "Hello" . " " . $user->full_name . "!" ?>,</h3>
            <p style="text-align: left; margin-bottom: 8px;"><?php echo "Please check the new announcement on ProMIS.ONE." ?></p>
         
             <p><strong>Title :</strong> <?php echo  $model->linkify(); ?></p>
               <p><strong style="float: left">Description :</strong>  &nbsp;<?php echo $model->content; ?></p>
        
         </td>
   </tr>
 <!--body end-->
<?= $this->render ( 'footer.php' );?>