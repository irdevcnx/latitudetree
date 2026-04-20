<?php include_once("header.php");?>
<div id="content_holder">
<p class="title_15px">Dining Set</p>
<?php $products = array(
			array("file"=>"images/dining/2.HVT876 Din.jpg"),
			array("file"=>"images/dining/7.HVTOLI-CO.jpg"),
			array("file"=>"images/dining/8.SRM110 Din.jpg")
		);
?>
<?foreach($products as $file){?>
<div style="float: left; width: 200px; height: 200px;">
<img src="<?=$file["file"]?>" width="150" height="108" /><br/><a href="<?=$file["file"]?>" rel="lightbox[dining]" title="Dining Set">Click to enlarge</a>
</div>
<? }?>
</div>
<?php include_once("footer.php");?>