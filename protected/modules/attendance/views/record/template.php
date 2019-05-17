<?php
use app\components\TActiveForm;
use app\modules\attendance\models\LeaveRequest;
use yii\helpers\Html;
use yii\helpers\Url;
?>
<?php

  $form = TActiveForm::begin([
        'layout' => 'horizontal',
        'id'	=> 'template-form',
        'method' => 'GET',
    ]);
    
    echo $form->field($model, 'day')->widget(yii\jui\DatePicker::class,
        [
            'options' => [ 'class' => 'form-control' ],
            'clientOptions' =>
            [
                'changeMonth' => true,'changeYear' => true ] ])->label('Date');   
            
            echo Html::button ( 'OK',[
                'class' => 'btn-success btn btn-sm',
                'id' => 'mark-btn',
                'name' => 'ok',
                'type' => 'submit'
            ] );
            
            ?>
             <?php TActiveForm::end(); ?>
        <a href="<?php echo Url::toRoute(['download-pdf','date'=>$date])?>" class="btn vd_btn btn-xs text-success vd_bg-green pull-right"> <i class="fa fa-download append-icon text-success"></i> PDF </a>
	<div><h4 class="text-center" style="text-align:center;"><strong><u>Attendance Sheet</u></strong></h4></div>
	<div id="page">
	
		<table align="center" width="100%" border="1" cellspacing="0" cellpadding="5px" class="table-bordered">
			<tr bgcolor="#ccc">
				<td colspan="6" width="100%" style="text-align:center;"><b> <?php echo $company_name; ?> </b></td>
			</tr>
			<tr bgcolor="#ccc">
				<td colspan="6" width="100%" style="text-align:center;"><b>Date : <?php echo date('d F Y',strtotime($date)) ." ( ". date('l',strtotime($date))." )";?></b></td>
			</tr>
			<tr align="center">
				<td class="subheading centertxt" width="15%">User ID</td>
				<td class="subheading centertxt" width="30%">Name</td>
				<td class="subheading centertxt" width="15%">Time In</td>
				<td class="subheading centertxt" width="15%">Signature</td>
				<td class="subheading centertxt" width="15%">Time Out</td>
				<td class="subheading centertxt" width="15%">Signature</td>
			</tr>
			<?php foreach($users as $user) {
			    if($user->role_id != 0){
				  	$leave_request = LeaveRequest::isOnLeave($user->id, $date);
				  	
				  	if($leave_request != null){
				  		if($leave_request->is_halfday == 0 && $leave_request->is_shortleave == 0){
				  			$leave = '<small class="lesshour">On Leave</span>';
				  		}
				  		elseif($leave_request->is_halfday == 1){
				  			$leave = '<small class="lesshour">On HalfDay</span>';
				  		}
				  		elseif($leave_request->is_shortleave == 1){
				  			$leave = '<small class="lesshour">On ShortLeave</span>';
				  		}
				  	}else{
				  		$leave = null;
				  	}
			?>
			<tr align="center">
				<td class="centertxt"><?php echo $user->id; ?></td>
				<td class="centertxt"><?php echo $user->full_name; ?></td>
				<td class="centertxt"><?php echo $leave; ?></td>
				<td class="centertxt"><?php echo $leave; ?></td>
				<td class="centertxt"><?php echo $leave; ?></td>
				<td class="centertxt"><?php echo $leave; ?></td>
			</tr>
			<?php } } 
			
		 
			?>
		</table>
	
	</div>

