<?php include_once("header.php");?>
<div id="content_holder">
<p class="title_15px">Bedroom</p>
<?php $products = array(
			array("file"=>"images/bedroom/4.HVT1672-2.jpg","title"=>"Bedroom"),
			array("file"=>"images/bedroom/6.HVT4782 MB.jpg","title"=>"Bedroom"),
			array("file"=>"images/bedroom/10.TOSCANA.jpg","title"=>"Bedroom"),
			array("file"=>"images/bedroom/11.VABA_598007702_3000.jpg","title"=>"Bedroom")
		);
?>
<?foreach($products as $file){?>
<div style="float: left; width: 200px; height: 200px;">
<img src="<?=$file["file"]?>" width="150" height="108" /><br/><a href="<?=$file["file"]?>" rel="lightbox[bedroom]" title="Bedroom">Click to enlarge</a>
</div>
<? }?>
</div>
<?php include_once("footer.php");?>