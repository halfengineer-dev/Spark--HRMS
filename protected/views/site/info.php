<?php

/* @var $this yii\web\View */
/*
 * $this->title = 'About';
 * $this->params ['breadcrumbs'] [] = $this->title;
 */
?>

<div class="wrapper">
    <div class="card">
    	<div class="card-body">	
    		<h1>System Info</h1>
    	</div>
    </div>
	<div class="card">
			<div class="card-body">
			
				<ul class="nav nav-tabs" role="tablist">
					<li class="nav-item d-inline-block w-auto"><a class="nav-link active" data-bs-toggle="tab"
						href="#general">General</a></li>
					<li class="nav-item d-inline-block w-auto"><a class="nav-link" data-bs-toggle="tab"
						href="#technical">Technical</a></li>
				</ul>
				<!-- Tab panes -->
				<div class="tab-content">
					<div id="general" class="container tab-pane active">
						<br>
            				<?php
                            echo \app\components\TDetailView::widget([
                                'model' => $model['Generic'],
                                'options' => [
                                    'class' => 'table table-bordered'
                                ]
                            ]);
                            ?>
                        			</div>
                        					<div id="technical" class="container tab-pane fade">
                        						<br>
                        <?php
                        echo $model['Technical'];
                        ?>
                        			</div>
				</div>
			</div>
		</div>

</div>