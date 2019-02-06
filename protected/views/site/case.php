<?php
use yii\widgets\ListView;
use yii\widgets\Pjax;
?>
<div class="blog container">
	<h2 class="title">Case Study</h2>
	<div class="row">
		<div class="blog-menu">
			<ul class="nav navbar-nav">
				<li class=" nav-item"><a href="#">Success
						stories</a></li>
				<li class=" nav-item"><a href="#">Case study</a></li>
				<li class="active nav-item"><a href="#">Technical</a></li>
				<li class=" nav-item"><a href="#">How to
						do?</a></li>
			</ul>
			<div id="blog-list"
				class="blog-list section col-md-9 col-sm-9 col-xs-12">
				<?php Pjax::begin(['id' => 'post_list']);?>	
				<?=ListView::widget(['dataProvider' => $dataProvider,'layout' => "\n\n{items}\n{pager}",'itemView' => '_postlist']);?>
				<?php Pjax::end();?>
			</div>
		</div>
		<aside id="blog-sidebar"
			class="blog-sidebar col-md-3 col-sm-4 col-xs-12 ">
			<section>
				<header>
					<h2>Recent Posts</h2>
				</header>
				<ul class="style">
				<?php Pjax::begin(['id' => 'post_list']);?>	
				<?=ListView::widget(['dataProvider' => $dataProvider,'layout' => "\n\n{items}\n{pager}",'itemView' => '_recentpostlist']);?>
				<?php Pjax::end();?>
				</ul>
			</section>
		</aside>
	</div>
</div>