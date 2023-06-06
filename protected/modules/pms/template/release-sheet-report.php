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
						<th>S.No.</th>
						<th>Projects</th>
						<th>Manager</th>
						<th>Platform</th>
						<th>Project State</th>
						<th>Task Count</th>
						<th>Merge Count</th>
						<th>Last Release</th>
						<th>Work Done</th>
						<th>State</th>
						<th>Comment</th>
						<th>Extra</th>
					</tr>
				</thead>
				<tbody>
		    <?php
    $total = 0;
    foreach ($query->each() as $key => $item) {
        $total += $item->getReleaseTime();
        if ($item->type_id == 0) {
            $class = null;
            $type = "Medium";
        } else {
            $class = "class='critical'";
            $type = "Critical";
        }
        ?>
			<tr <?php echo $class; ?>>
						<td style="vertical-align: top"><?php echo ($key+1); ?></td>
						<td style="vertical-align: top"><?php echo $item->project->linkify(null, true); ?></td>
						<td style="vertical-align: top"><?php echo $item->project->manager->linkify(null, true) . '[' .$item->project->manager->getIsPresent(false) . ']';?></td>

						<td style="word-break: break-all; vertical-align: top"><?php echo $item->platform;?></td>
						<td style="word-break: break-all; vertical-align: top"><?php echo $item->project->state;?></td>

						<td style="vertical-align: top"><?php
        echo $item->getProjectTasksQuery()->count();

        ?></td>

						<td style="vertical-align: top"><?php
        echo $item->project->getUnapprovedGitMergesCount();

        ?></td>

						<td style="vertical-align: top"><?php
        echo $item->getLastRelease();

        ?></td>
						<td style="vertical-align: top"><?php
        echo $item->getReleaseTime();

        ?></td>
						<td style="vertical-align: top"><?php
        echo $item->state;

        ?></td>
						<td style="vertical-align: top"><?php
        echo $item->comment;

        ?></td>
						<td style="vertical-align: top"></td>
					</tr>
					<?php }?>
				</tbody>
			</table>
			Total work : <?php echo $total; ?>
		</div>
	</td>
</tr>

