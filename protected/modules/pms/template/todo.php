<?php
use app\modules\pms\models\Task;
?>

<?= $this->render ( 'header.php' );?>

<tr>
	<td><h3 style="margin: 0; font-weight: 700; font-size: 20px;">Hello Team,</h3>
			<p>Following is today's ToDo List</p></td>
</tr>

<tr>
	<td>
		<table cellspacing="0" cellpadding="0" border="1"
			class="release_sheet" width="100%">
			<thead>
				<tr>
					<th>Name</th>
					<th>Tasks</th>
				</tr>
			</thead>
			<tbody>
				<tbody>
			<?php 
		    	  foreach($models as $user) {	 
		    ?>
			<tr>
     			<td><?php echo $user->full_name; ?></td>
     			<td><?php echo Task::getMyTasksFormatted($user->id);?></td>
  			</tr>
  			<?php } ?>
		</tbody>
		</tbody>
		</table>
	</td>
</tr>
<?= $this->render ( 'footer.php' );?>
  
  