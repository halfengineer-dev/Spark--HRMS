<?php

/* @var $this yii\web\View */
/* @var $user common\models\User */
?>
<?= $this->render ( 'header.php' );?>
<tr>
	<td>
		<h3 style="margin: 0; font-weight: 700; font-size: 20px;">Hi,</h3>
		<p>Please review the release sheet:</p></td>
</tr>

<tr>
	<td>
		<div style="min-height: 0.01%; overflow-x: auto;">
		<table cellspacing="0" cellpadding="0" border="1"
			class="release_sheet" width="100%" style="max-width: 100%;">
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
					<td style="vertical-align: top"><?php echo $item->project->linkify(); ?></td>
					<td style="vertical-align: top"><?php echo $item->project->manager->linkify();?></td>
					<td style="vertical-align: top"><?php echo $type;?></td>
					<td style="word-break: break-all;"><?php echo $item->getPlatform();?></td>
					<td style="vertical-align: top"><?php
        echo $item->getProjectTasks($item->project_id, $item->platform_id);

        ?></td>
				</tr>
  			<?php  } ?>
		</tbody>
		</table>
	</div>
	</td>
</tr>

<?= $this->render ( 'footer.php' );?>
  