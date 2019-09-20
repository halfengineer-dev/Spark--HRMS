<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td><h4>Hi</h4>

		<p class="feedback">Please review the release sheet:</p></td>
</tr>

<tr>
	<td>
		<table cellspacing="0" cellpadding="0" border="1"
			class="release_sheet">
			<thead>
				<tr>
					<th>Projects</th>
					<th>Manager</th>
					<th>Priority</th>
					<th>Platform</th>
					<th>Project Tasks</th>
				</tr>
			</thead>
			<tbody>
		    <?php
    $items = $model->releaseSheetItems;
    foreach ($items as $item) {
        if ($item->type_id == 0) {
            $class = null;
            $type = "Medium";
        } else {
            $class = "class='critical'";
            $type = "Critical";
        }
        ?>
			<tr <?php echo $class; ?>>
					<td><?php echo $item->project->linkify(); ?></td>
					<td><?php echo $item->project->manager->linkify();?></td>
					<td><?php echo $type;?></td>
					<td><?php echo $item->getPlatform();?></td>
					<td><?php
        echo $item->getProjectTasks($item->project_id, $item->platform_id);

        ?></td>
				</tr>
  			<?php  } ?>
		</tbody>
		</table>
	</td>
</tr>

<?= $this->render ( 'footer.php' );?>
  