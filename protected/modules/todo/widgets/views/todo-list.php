<?php
use yii\helpers\Html;
use app\components\TActiveForm;
use app\modules\todo\models\Task;
use yii\helpers\Url;
use yii\helpers\StringHelper;
use app\models\User;
?>
<div class="row">
	<div class="col-md-6">
			<div class="events-side panel">
		<header class="panel-heading head-border">Add TODO </header>
		<div class="panel-body">
<?php
 if(Yii::$app->controller->id=="task" && Yii::$app->controller->action->id=="add"){
     $action = 'task/add';
 }else{
     $action ='/todo/task/add-from-widget';
 }
 
$form = TActiveForm::begin([
    'id' => 'task-form',
    'action' => [
        $action
    ],
    'options' => [
        'method' => 'post',
        'class' => 'row'
    ]
]);

echo $form->errorSummary($model);
?>
	<div class="col-md-12">
		 <?php echo $form->field($model, 'title')->textInput(['placeholder'=>'Enter Title','maxlength' => 255, 'autocomplete' => 'off'])->label(false) ?>
	 </div>
	<div class="col-md-6">
		 <?php echo $form->field($model, 'category_id')->dropDownList($model->getCategoryOptions(), ['prompt' => 'Select Category'])->label(false) ?>
	</div>
	
	<div class="col-md-6">
        <?php
        echo $form->field($model, 'end_date')
            ->widget(yii\jui\DatePicker::class, [
            'options' => [
                'placeholder' => 'Select End Date',
                'class' => 'form-control',
                'autocomplete' => 'off'
            ],
        ])
            ->label(false)?>
	</div>
			<div class="col-md-6">
				<div class="form-group">
					<div class="bottom-admin-button btn-space-bottom text-right">
               			 <?= Html::submitButton( Yii::t('app', 'Save'), ['id'=> 'task-form-submit','class' => 'btn btn-success mt-0']) ?>
            		</div>
			   </div>
			</div>

<?php TActiveForm::end(); ?>
</div>
</div>
		
	</div>
	<div class="col-md-6">
	<div class="panel">

<header class="panel-heading head-border">TODO </header>
<div class="panel-body">
<ul class="list-unstyled">
<?php foreach($task as $data){
    if($data->state_id==Task::STATE_DONE){
        $class="strike-through";
        $checked = 'checked';
    }else{
        $class="";
        $checked = '';
    }
    ?>
<li id="todo_<?=$data->id?>" class="<?=$class?>">
	<div class="list-view-inner d-flex">
		<span class="todo-checkbox" data-id="<?=$data->id?>"> 
			<input class="todo-task" type="checkbox" data-id="<?=$data->id?>" value="" <?=$checked?>>
		</span>
		<span class="inline events-sidebar"> <span class="name"> <?php echo StringHelper::truncateWords($data->linkify(), 25); ?></span>
			<div class="menu-info">
				<span class="text-muted"></span> <a><?php echo Html::encode($data->category->title);?></a>
				<span class="menu-date"><?php echo "(".Yii::$app->formatter->asDate($data->end_date).")";?></span>
			</div>
		</span>
		<span class="action"> 
			<a class="task-delete" data-id="<?=$data->id?>" >
				<span class="fa fa-trash btn btn-danger"></span>
			</a>
	    </span>
	</div>
</li>
<?php } ?>
</ul>
 
      <a class="see-more text-center center-block" href="<?php if(!User::isAdmin()){ 
          echo Url::toRoute(['/todo/task/my']);
      }
      else{
          echo Url::toRoute(['/todo/task']);
      }?>">See More <i class="fa fa-angle-double-right"></i></a>

		</div>
	</div>
	</div>
</div>

<script>
$('.todo-task').click(function() {
       if(this.checked){
           var state = "<?= Task::STATE_DONE?>";
       }else{
    	   var state = "<?= Task::STATE_ACTIVE?>";
       }       
       var dataID =$(this).attr('data-id');
            $.ajax({
                type: "POST",
               url: '<?php echo Url::toRoute(['/todo/task/change-state'])?>',
                data : { id : dataID, state : state }, 
                success: function(data) {
                	var checkBox = $(this).data("id");
                    if(data=="<?= Task::STATE_DONE?>"){
                    	 $("#todo_"+dataID).addClass('strike-through');
                   }else{
                	   $("#todo_"+dataID).removeClass('strike-through');
                       }
                },
            });
      });


$('.task-delete').click(function() {
	var dataID =$(this).attr('data-id');
	deleteItem(); 
	function deleteItem() {
	    if (confirm("Do you really want to delete?")) {
            $.ajax({
             type: "POST",
              url: '<?php echo Url::toRoute(['/todo/task/ajax-delete'])?>',
              data : { id : dataID}, 
              success: function(data) {
            if(data==true){
           	 $("#todo_"+dataID).hide();
                }
            },
		 });
	    }
	    return false;
	}
});
</script>
