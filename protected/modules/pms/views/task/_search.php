<?php
use yii\helpers\Url;

?>
<div class="row ">
	<div class="col-12">

		<div class="ps-5 mb-2 mic-info">
			<div class="row">
				<div class="col-md-12">
					<div class="d-flex align-items-center">
						<p><?= $model->getTasksByTitle();?>
			<a
								href="<?= Url::toRoute(['/pms/task/create','id' => $model->id,'project_id' => $project_id,'m' => $m])?>"
								class="ms-1 btn btn-warning btn-sm" title="Clone"><i
								class="fa fa-clone"></i> Clone </a>
						</p>
					</div>
				</div>
			</div>

		</div>
	</div>
</div>