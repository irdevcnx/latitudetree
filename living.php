<?php include_once("header.php");?>
<div id="content_holder">
<p class="title_15px">Living Room</p>
<?php $products = array(
			array("file"=>"images/living/3.HVT1185.jpg")
		);
?>
<?foreach($products as $file){?>
<div style="float: left; width: 200px; height: 200px;">
<img src="<?=$file["file"]?>" width="150" height="108" /><br/><a href="<?=$file["file"]?>" rel="lightbox[living]" title="Living Room">Click to enlarge</a>
</div>
<? }?>
</div>
<?php include_once("footer.php");?>