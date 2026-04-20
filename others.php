<?php include_once("header.php");?>
<div id="content_holder">
<p class="title_15px">Others</p>
<?php $products = array(
			array("file"=>"images/others/1.HVT450 Office.jpg"),
			array("file"=>"images/others/5.HVT2889.jpg"),
			array("file"=>"images/others/9.TOSCANA TV.jpg")
		);
?>
<?foreach($products as $file){?>
<div style="float: left; width: 200px; height: 200px;">
<img src="<?=$file["file"]?>" width="150" height="108" /><br/><a href="<?=$file["file"]?>" rel="lightbox[others]">Click to enlarge</a>
</div>
<? }?>
</div>
<?php include_once("footer.php");?>