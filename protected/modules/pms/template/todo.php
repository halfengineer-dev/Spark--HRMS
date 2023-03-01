<?php
use app\modules\pms\models\Task;
?>
<tr>
	<td style="padding: 20px 40px;">
		<h3 style="margin: 0; font-weight: 700; font-size: 20px;">Hello Team,</h3>
		<p>Today's ToDo List
		
		<p>
		<?php if(isset($total_time)){?>
			<b><?php echo Yii::t('app','Total Time')?>:</b> <?= \Yii::$app->formatter->asHours($total_time)?></p>
		<?php }?>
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
foreach ($query->each() as $user) {
    ?>
			<tr>
					<td><?php echo $user->full_name ." [ ".$user->isPresentToday()." ]"; ?></td>
					<td><?php echo Task::getMyTasksFormatted($user->id, true);?></td>
				</tr>
  			<?php } ?>
		</tbody>
			</tbody>
		</table>
	</td>
</tr>

