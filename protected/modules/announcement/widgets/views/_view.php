<?php
use yii\helpers\Url;
use app\modules\announcement\models\Category;

?>
<?php if ( $model->isVisible() ){ ?>
<li><div class="items">
<?php if($model->type_id != Category::TYPE_CRITICAL) {?>
	<button type="button" class="close announcement-btn" data-dismiss="alert" id="<?php echo $model->id?>"
		aria-hidden="true">
		<i class="fa fa-close"></i>
	</button>
		<?php } ?>
		<div class="menu-text">
		<i class="fa fa-check-circle append-icon text-success"></i>&nbsp;
			<?php echo $model->linkify()?>
		</div>
	</div></li>
	<?php }?>
<div class="clearfix"></div>
<script type="text/javascript">
	$(document).ready(function(){
		$(".announcement-btn").click(function(){
			var id = $(this).attr('id');
			if(!confirm("Do you really want to close this announcement ?"))
				return false;
			$.ajax({
				type: "GET",
				url:"<?php echo Url::toRoute(['/announcement/post/close'])?>/"+id,
			});
		});
	});
</script>




