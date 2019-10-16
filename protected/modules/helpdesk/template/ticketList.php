<?php include 'header.php';?>


<!--body-->
    <tr>
        <td align="left" style="padding:20px 20px 0px 20px">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;"><?php echo "Hello" ?>,</h3>
            <p style="text-align: left; margin-bottom: 8px;"><?php echo "List of tickets not considered yet." ?>
            </p>
        
         </td>
   </tr>
 <!--body end-->


<tr>
   <td align="left">
        <table align="center" width="100%" border="1" cellspacing="0" cellpadding="5px" class="table-bordered">
        <tr align="center">
             <th class="subheading centertxt" width="15%">Ticket</th>
             <th class="subheading centertxt" width="15%">Created On</th>
             <th class="subheading centertxt" width="15%">Created By</th>
             <th class="subheading centertxt" width="15%">Assigned To</th>
          </tr>
          <?php 
			$tasks = $tickets;
		    	  foreach($tasks as $task) {
		    ?>
 <tr align="center">
       <td class="centertxt"><?php echo $task->linkify() . '&nbsp' . '[' . $task->getState() . ']';?></td>
      <td class="centertxt"><?php echo $task->created_on;?></td>
     <td class="centertxt"><?php echo $task->createdBy;?></td>
      <td class="centertxt"><?php echo $task->assignTo;?></td>
 </tr>   
          <?php } ?>
          
          		
		</table>
	</td>
</tr>

<?php include 'footer.php';?>
          
