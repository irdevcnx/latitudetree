<?
$useragent = $_SERVER['HTTP_USER_AGENT'];if (strchr($useragent, 'MSIE 7.0'))
{
	$realignfooter="padding-top:15px;";
	$realignfooter2="padding-top:15px;";
	}?>
<div id="quicklinks_holder">
	<table width="95%" border="0" align="center">
		<tr>
			<td align="left" valign="top" width="280" style="<?=$realignfooter2?>"><p
					class="quicklink_title">Latest Annual Report</p>
				<table width="95%" border="0" cellpadding="0" cellspacing="0">
					<tr>
						<td width="16%"><img src="<?=$ir_link?>images/ar_2024.png" width="110"
							height="132" border="0" align="left" /></td>
						<td width="84%"><p
								style="font-size: 15px; color: #ffffff; font-weight: bold;">
								&nbsp;2024 Annual Report<br /> <img src="images/pdf_icon.png"
									width="32" height="32" align="absmiddle" />&nbsp;<a
									href="<?=$ir_link?>docs/ar2024.pdf" target="_blank"
									class="qlinks">Download PDF</a>
							</p></td>
					</tr>
				</table>
			</td>
			<td align="center" valign="top"><img
				src="images/quicklink_divider.png" width="1" height="220" /></td>
			<td align="center" valign="top" width="380" style="<?=$realignfooter2?>">
				<table width="86%" border="0" cellpadding="0" cellspacing="0"
					align="center">
					<tr>
						<td colspan="2" align="left" valign="top"><p>
								<span class="quicklink_title">Our Products</span><br /> Click on
								the categories to know more about our products
							</p></td>
					</tr>
					<tr>
						<td width="16%" valign="top"><img src="images/living_room-2.png"
							width="131" height="143" /></td>
						<td width="84%" align="left" valign="top">
							<ul style="color: #FBB03B; list-style-type: disc;">
								<li><a href="bedroom.php" class="qlinks">Bedroom</a></li>
								<li><a href="living.php" class="qlinks">Living Room</a></li>
								<li><a href="dining.php" class="qlinks">Dining Set</a></li>
								<li><a href="others.php" class="qlinks">Others</a></li>
							</ul>
						</td>
					</tr>
				</table>
			</td>
			<td align="center" valign="top"><img
				src="images/quicklink_divider.png" width="1" height="220" /></td>
			<td align="center" valign="top" style="<?=$realignfooter2?>"><iframe
					width="100%" height="222" frameborder="0" ALLOWTRANSPARENCY="true"
					scrolling="no" src="<?=$ir_link?>mail_alerts.php"></iframe></td>
		</tr>
	</table>
</div>
<div id="disclaimer">
	<div style="width: 850px; float: left;">
		<p align="left">
			Copyright &copy;
			<?php echo date('Y');?>
			Rhong Khen International Berhad(302829-W) | All Right Reserved | <a
				href="<?=$ir_link?>termsofuse.php"
				style="color: #666666; text-decoration: none;">Terms of Website Use</a>
		</p>
		<p align="left">
			<?php include_once('../s/disclaimer.php');?>
		</p>
	</div>

	<div style="width: 170px; float: right;">
		<p align="right">
			Designed by:&nbsp;<img
				src="http://ir.irchartnexus.com:81/s/images/irchartnexus.png"
				width="91" border="0" align="absmiddle" />
		</p>
	</div>
</div>
</div>
</div>
<?php 
if($_SERVER['HTTP_HOST'] == "www.lattree.com" || $_SERVER['HTTP_HOST'] == "lattree.com")
{
	include 'web_analytic_tracking_code.php';
}
?>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-113142623-23"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-113142623-23');
</script>
</body>
</html>
