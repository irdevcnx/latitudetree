<?php include_once("header.php");?>
<div id="content_holder">
<p class="title_15px">Our Products</p>
	<div id="tabView1">
		<div class="dhtmlgoodies_aTab" id="bedroom"><?php include("bedroom.html")?></div>
		<div class="dhtmlgoodies_aTab" id="living"><?php include("living_room.html")?></div>
		<div class="dhtmlgoodies_aTab" id="dining"><?php include("dining.html")?></div>
		<div class="dhtmlgoodies_aTab" id="others"><?php include("others.html")?></div>
	</div>
	<script type="text/javascript">initTabs('tabView1',Array('Bedroom','Living Room','Dining Set','Others'),0,100+"%",100+"%");</script>
</div>
<?php include_once("footer.php");?>