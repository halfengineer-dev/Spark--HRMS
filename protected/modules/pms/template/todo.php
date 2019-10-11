<?php
use app\modules\pms\models\Task;
?>

<?= $this->render ( 'header.php' );?>

<tr>
	<td><h4>Hello Team</h4>

		<p class="feedback">Following is today's ToDo List</p></td>
</tr>

<tr>
	<td>
		<table cellspacing="0" cellpadding="0" border="1"
			class="release_sheet">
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
  
  