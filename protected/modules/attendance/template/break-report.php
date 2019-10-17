<?php
   /* @var $this yii\web\View */
   /* @var $user common\models\User */
   ?>
<?= $this->render ( 'header.php' );?>
<?php $date = date("Y-m-d");?>
<tr>
   <td>
      <h3 style="margin: 0; font-weight: 700; font-size: 20px;">Hello</h3>
      <p style="text-align: left; margin-bottom: 8px;">Following is the Attendance Report of Day - <b><?php echo $date; ?></b>. </p>
   </td>
</tr>
<tr>
   <td>
      <table  cellspacing="0" cellpadding="0" border="1" class="release_sheet">
         <thead>
            <tr>
               <th>User</th>
               <th>Event Type</th>
               <th>Event Time</th>
               <th></th>
            </tr>
         </thead>
         <tbody>
            <?php 
               foreach($events as $event) {	 
               ?>
            <tr>
               <td><?php echo $event->user->full_name; ?></td>
               <td><?php echo $event->getType(); ?></td>
               <td><?php echo date('H:i a',strtotime($event->time)); ?></td>
            </tr>
            <?php } ?>
         </tbody>
      </table>
   </td>
</tr>
<?= $this->render ( 'footer.php' );?>