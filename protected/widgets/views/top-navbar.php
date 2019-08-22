<?php
use yii\helpers\Html;
use yii\helpers\StringHelper;
?>
	<div class="pull-left">
							  
							
											<span id="timer-run" class="d-flex">
						<?php

   
						if ($time != null) {
                ?>
				
									 	<div class="left-data"><?php echo $time['link'];?></div>

						<input type="hidden" id="model-id"
						value="<?php echo $time['id']; ?>"><a class="search-submit"
						id="stop-btn"> <i class="fa fa-stop"></i>
					</a> 
										
							<?php 	}else{ ?>
									  <div class="left-data  text-center">
							<a href="" class="font12">Timer not Running</a>
						</div>	
						    <?php }?>							
									</span>
							
						
							  </div>