<?php

/* @var $this yii\web\View */
?>
<tr>
	<td>
		<h3 style="margin: 0; font-weight: 700; font-size: 20px;">Hi,</h3>
		<p>Please review the release sheet:</p>
	</td>
</tr>

<tr>
	<td>
		<div style="min-height: 0.01%; overflow-x: auto;">
			<table cellspacing="0" cellpadding="0" border="1"
				class="release_sheet">
				<thead>
					<tr>
						<th width="20%">Project</th>
						<th width="10%">Manager</th>
						<th width="10%">Priority</th>
						<th width="10%">Platform</th>
						<th width="50%">Project Tasks</th>
					</tr>
				</thead>
				<tbody>
		    <?php

        if ($item->type_id == 0) {
            $class = null;
            $type = "Medium";
        } else {
            $class = "class='critical'";
            $type = "Critical";
        }
        ?>
			<tr <?php echo $class; ?>>
						<td style="vertical-align: top"><?php echo $item->project->linkify(null, true); ?></td>
						<td style="vertical-align: top"><?php echo $item->project->manager->linkify(null, true);?></td>
						<td style="vertical-align: top"><?php echo $type;?></td>
						<td style="word-break: break-all; vertical-align: top"><?php echo $item->platform;?></td>
						<td style="vertical-align: top"><?php
                        echo $item->getProjectTasks();

        ?></td>
					</tr>
		</tbody>
			</table>
		</div>
	</td>
</tr>

