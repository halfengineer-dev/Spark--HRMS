<?php include 'header.php';?>
<tr>
	<td align="left"
		style="font-family: Lato, sans-serif; padding-top: 30px; padding-bottom: 0; color: #333333;"><h3
			style="margin: 0; font-weight: 500; font-size: 19px;">
			 <?php echo "Hello" ?></h3></td>
</tr>

<tr>

	<td align="left">
		<p
			style="font-size: 14px; padding: 0 0px 23px; border-bottom: 1px solid #ececec; text-align: left; color: #666; margin-bottom: 8px;">
		     <?php echo "List of tickets not considered yet." ?></p>
	</td>
</tr>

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
          
          		</tbody>
		</table>
	</td>
</tr>

<?php include 'footer.php';?>
          
