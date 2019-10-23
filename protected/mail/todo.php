
<?= $this->render ( 'header.php' );?>

<!--body-->
    <tr>
        <td align="left" style="padding:20px 40px">
             <h3 style="margin: 0; font-weight: 700; font-size: 20px;" class="name">Hello Team</h3>
            <p style="text-align: left; margin-bottom: 8px;">Following is today's ToDo List
            </p>
          <table cellspacing="0" cellpadding="0" border="1"
			class="release_sheet">
			<thead>
				<tr>
					<th>Name</th>
					<th>Tasks</th>
				</tr>
			</thead>
			<tbody>
			
			<?php 
		    	  foreach($models as $user) {	 
		    ?>
			<tr>
     			<td><?php echo $user->full_name; ?></td>
     			<td><?php echo $user->getMyTasksFormatted(); ?></td>
  			</tr>
  			<?php } ?>
		
		</tbody>
		</table>
        </td>
   </tr>
 <!--body end-->
<?= $this->render ( 'footer.php' );?>
  
  