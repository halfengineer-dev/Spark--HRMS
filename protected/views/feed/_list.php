<li class="list-group-item">
	<div class="row  mr0">
		<div class="pull-left">
			<div class="comment-image">
				<img
					src="https://p.w3layouts.com/demos/minimal_admin_panel/web/images/in.jpg"
					class="img-circle img-responsive" alt="" />
			</div>
		</div>
		<div class="rightcoment">
			<div class="mic-info activity"><?= $model->content;?></div>
			<div class="mic-info"><?= ($model->createdBy != null) ?  "By " . $model->createdBy->linkify() : ''?> 
			<?= Yii::$app->formatter->asRelativeTime($model->created_on, 'now');?></div>
		</div>
	</div>
</li>