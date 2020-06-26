
<style type="text/css">
		.table-plan
		{
			border-collapse: collapse;
			width: 100%;
		}
		.table-plan td,.table-plan th
		{
			padding:15px;
		}
	</style>

<font face="arial">
	<h2>Execution Plan</h2>
	<p><b><?php echo $project->title;?></b></p>
	<p><b>ProMIS Link: http://192.168.10.33/project/<?php echo $project->id;?>/<?php echo $project->title;?></b></p>
	<p><b>Purpose of the application: <br></b>
		In accordance with the given proposal, we need to deliver an android mobile application that
combines video and live streaming functionality with ecommerce capabilities. It will be a market
place where user can record/livestream videos for the products they wish to sell.
	</p>
	<span><b>Roles in the application:</b></span>
		<ul style="margin-top: 0">
			<li><b>User :</b>User can buy and sell products. Seller can record/livestream videos for the products they wish to sell. Products will be listed below the video along with their details. The buyer can view the videos and related product listing. They can simply order and pay for them. </li>
			<li><b>Admin :</b>Admin will be able to manage users and all the other components of the platform.</li>
		</ul>
	
	<span><b>Technology to be used :</b></span>
	<ul style="margin-top: 0">
		<li>Android: Java/Kotlin</li>
		<li>Backend: PHP7 (Yii2)</li>
		<li>Database: Mysql</li>
	</ul>
	<p><b>Risk Factor:</b> There are multiple third party APIs like  product delivery, live streaming, beauty filter and Rapyd payment gateway. </p>
	<p><b>Reusability:</b>  As per discussion with team leads, there is no reusability for this project.</p>
	<p><b>Team Members:</b></p>
	<table border="1" class="table-plan">
		<tr>
			<th>Project Coordinator</th>
			<th>Android Developer</th>
			<th>PHP Developer</th>
			<th>QA</th>
		</tr>
		<tr>
			<td>Rajat Sharma</td>
			<td>Tarun Kumar</td>
			<td>Rahul Singh & Shubham Kamboj</td>
			<td>Ashish Kumar</td>
		</tr>
	</table>
	<p><b>Modules with timeline will be as follows:</b></p>
	
	 <?php
    foreach ($milestones as $key => $milestone) {
        ?>
        
	<span><b>Module 1</b></span>
	<div><b><?php
        echo $milestone->title;
        ?></b></div>
	<div>&nbsp; &nbsp; <b>Timeline-</b>  <?php
        echo $milestone->estimated_time;
        ?> </div>
	<br />
	<div><b>Module 2</b></div>
	<ul style="margin: 0">
		<li><?php
        echo $milestone->title;
        ?></li>
		
		<div><b>Timeline-</b>  <?php
        echo $milestone->estimated_time;
        ?></div>
	</ul>
	<br />
	<div><b>Module 3</b></div>
	<ul style="margin: 0">
		<li>Seller- upload product, product listing</li>
		<li>Recorded video upload</li>
		<li>Live streaming</li>
		<div><b>Timeline-</b>  100 hours</div>
	</ul>
	<br />
	<div><b>Module 4</b></div>
	<ul style="margin: 0">
		<li>Hashtag</li>
		<li>Like/comment on videos/live streaming</li>
		<li>Affiliation</li>
		<li>Video Performance tracking</li>
		<li>Revenue tracking</li>
		<li>Ecommerce performance tracking</li>
		<div><b>Timeline-</b> 50 hours</div>
	</ul>
	<br />
	<div><b>Module 5</b></div>
	<ul style="margin: 0">
		<li>Delivery Management</li>
		<div><b>Timeline-</b>  50 hours</div>
	</ul>
	<br />
	<div><b>Module 6</b></div>
	<ul style="margin: 0">
		<li>Buyer: view products, search product, filter products</li>
		<li>Product cart / checkout</li>
		<li>Order summary</li>
		<div><b>Timeline-</b>  70 hours</div>
	</ul>
	<br />
	<div><b>Module 7</b></div>
	<ul style="margin: 0">
		<li>Payment Gateway integration</li>
		<li>Place Order / Cancel order / Refund</li>
		<li>Rate & Review</li>
		<li>My videos/My rating/My saved items</li>
		
		<div><b>Timeline-</b> 60 hours</div>
	</ul>
	<br />
	<div><b>Module 8</b><br />Testing/Bug Fixing/Change request from client<br><b> &nbsp; &nbsp;&nbsp; &nbsp;Timeline – </b> 20 hours</div>
	
	
	  <?php }?>
	  
	  
	<p><b>Total working hours-  <?php echo $project->total_time;?></b> hours</p>
	<p><b>Team Member’s Signatures:</b></p>
	<table width="100%" border="1" class="table-plan">
		<tr>
			<th>Project Incharge</th>
			<th>Android Developer</th>
			<th>PHP  Developer</th>
			<th>QA</th>
		</tr>
		<tr>
			<td>Rajat Sharma</td>
			<td>Tarun Kumar</td>
			<td>Rahul Singh & Shubham Kamboj</td>
			<td>Ashish Kumar</td>
		</tr>
	</table>
	<br />
	<br />
	<br />
	<p>- Rajat has done the knowledge transfer with business team.<br>
		- Meeting with the team has been done and starting this project.<br />
		- Rajat has taken the initial call with the client to clarify doubts.
	</p>
	<p><b>Reviewed and executed by Gagan Gupta</b></p>
</font>

