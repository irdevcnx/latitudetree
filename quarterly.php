<?php include_once("header.php");?>
<div id="content_holder">
<p class="title_15px">Quarterly Reports</p>
	<script type="text/javascript">
		function changeContent(id){
			for(var i=2008; i<=2014; i++){
				if (i == id){
					document.getElementById(i).className = "visible";
					document.getElementById("yr"+i).className = "selected";
				}else {
					document.getElementById(i).className = "hide";
					document.getElementById("yr"+i).className = "";
				}
			}
										
		}
	</script>
	<style type="text/css">
	.visible {
		display: block;
	}
	
	.hide {
		display: none;
	}
	
	a.selected:link, a.selected:visited, a.selected:hover, a.selected:active {
		font-weight: bold;
		text-decoration: none;
	}
	</style>
	<a href="javascript:;" onclick="changeContent('2014')" id="yr2014" class="selected more" style="color: #44765A; padding-left: 4px;">2014</a>&nbsp;|&nbsp;<a href="javascript:;" onclick="changeContent('2013')" id="yr2013" class="selected more" style="color: #44765A; padding-left: 4px;">2013</a>&nbsp;|&nbsp;<a href="javascript:;" onclick="changeContent('2012')" id="yr2012" class="more" style="color: #44765A;">2012</a>&nbsp;|&nbsp;<a href="javascript:;" onclick="changeContent('2011')" id="yr2011" class="more" style="color: #44765A;">2011</a>&nbsp;|&nbsp;<a href="javascript:;" onclick="changeContent('2010')" id="yr2010" class="more" style="color: #44765A;">2010</a>&nbsp;|&nbsp;<a href="javascript:;" onclick="changeContent('2009')" id="yr2009" class="more" style="color: #44765A;">2009</a>&nbsp;|&nbsp;<a href="javascript:;" onclick="changeContent('2008')" id="yr2008" class="more" style="color: #44765A;">2008</a><br/><br/>
	
	<div id="2014" class="visible">
		<table width="100%" cellpadding="2" cellspacing="2" border="0">
			<tr>
				<th width="75%">Financial Period</th>
		        <th width="25%">Financial Statement</th>
		    </tr>
		    <tr>
		        <td colspan="2"><hr/></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 30 September 2013</td>
		        <td><a href="docs/q5_2013.pdf" class="more" target="_blank">Download PDF (290 KB)</a></td>
		    </tr>
		</table>
	</div>
	
	<div id="2013" class="hide">
		<table width="100%" cellpadding="2" cellspacing="2" border="0">
			<tr>
				<th width="75%">Financial Period</th>
		        <th width="25%">Financial Statement</th>
		    </tr>
		    <tr>
		        <td colspan="2"><hr/></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 30 June 2013</td>
		        <td><a href="docs/q4_2013.pdf" class="more" target="_blank">Download PDF (560 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 31 March 2013</td>
		        <td><a href="docs/q3_2013.pdf" class="more" target="_blank">Download PDF (359 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 31 December 2012</td>
		        <td><a href="docs/q2_2013.pdf" class="more" target="_blank">Download PDF (293 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 30 September 2012</td>
		        <td><a href="docs/q1_2013.pdf" class="more" target="_blank">Download PDF (587 KB)</a></td>
		    </tr>
		</table>
	</div>
	<div id="2012" class="hide">
		<table width="100%" cellpadding="2" cellspacing="2" border="0">
			<tr>
				<th width="75%">Financial Period</th>
		        <th width="25%">Financial Statement</th>
		    </tr>
		    <tr>
		        <td colspan="2"><hr/></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 30 June 2012</td>
		        <td><a href="docs/q4_2012.pdf" class="more" target="_blank">Download PDF (296 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 31 March 2012</td>
		        <td><a href="docs/q3_2012.pdf" class="more" target="_blank">Download PDF (590 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 31 December 2011</td>
		        <td><a href="docs/q2_2012.pdf" class="more" target="_blank">Download PDF (302 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 30 September 2011</td>
		        <td><a href="docs/q1_2012.pdf" class="more" target="_blank">Download PDF (280 KB)</a></td>
		    </tr>
		</table>
	</div>
	<div id="2011" class="hide">
		<table width="100%" cellpadding="2" cellspacing="2" border="0">
			<tr>
				<th width="75%">Financial Period</th>
		        <th width="25%">Financial Statement</th>
		    </tr>
		    <tr>
		        <td colspan="2"><hr/></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 30 June 2011</td>
		        <td><a href="docs/q4_2011.pdf" class="more" target="_blank">Download PDF (328 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 31 March 2011</td>
		        <td><a href="docs/q3_2011.pdf" class="more" target="_blank">Download PDF (398 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 31 December 2010</td>
		        <td><a href="docs/q2_2011.pdf" class="more" target="_blank">Download PDF (283 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 30 September 2010</td>
		        <td><a href="docs/q1_2011.pdf" class="more" target="_blank">Download PDF (207 KB)</a></td>
		    </tr>
		</table>
	</div>
	<div id="2010" class="hide">
		<table width="100%" cellpadding="2" cellspacing="2" border="0">
			<tr>
				<th width="75%">Financial Period</th>
		        <th width="25%">Financial Statement</th>
		    </tr>
		    <tr>
		        <td colspan="2"><hr/></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 30 June 2010</td>
		        <td><a href="docs/q4_2010.pdf" class="more" target="_blank">Download PDF (120 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 31 March 2010</td>
		        <td><a href="docs/q3_2010.pdf" class="more" target="_blank">Download PDF (452 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 31 December 2009</td>
		        <td><a href="docs/q2_2010.pdf" class="more" target="_blank">Download PDF (609 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 30 September 2009</td>
		        <td><a href="docs/q1_2010.pdf" class="more" target="_blank">Download PDF (567 KB)</a></td>
		    </tr>
		</table>
	</div>
	<div id="2009" class="hide">
		<table width="100%" cellpadding="2" cellspacing="2" border="0">
			<tr>
				<th width="75%">Financial Period</th>
		        <th width="25%">Financial Statement</th>
		    </tr>
		    <tr>
		        <td colspan="2"><hr/></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 30 June 2009</td>
		        <td><a href="docs/q4_2009.pdf" class="more" target="_blank">Download PDF (564 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 31 March 2009</td>
		        <td><a href="docs/q3_2009.pdf" class="more" target="_blank">Download PDF (566 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 31 December 2008</td>
		        <td><a href="docs/q2_2009.pdf" class="more" target="_blank">Download PDF (553 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 30 September 2008</td>
		        <td><a href="docs/q1_2009.pdf" class="more" target="_blank">Download PDF (503 KB)</a></td>
		    </tr>
		</table>
	</div>
	<div id="2008" class="hide">
		<table width="100%" cellpadding="2" cellspacing="2" border="0">
			<tr>
				<th width="75%">Financial Period</th>
		        <th width="25%">Financial Statement</th>
		    </tr>
		    <tr>
		        <td colspan="2"><hr/></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 30 June 2008</td>
		        <td><a href="docs/q4_2008.pdf" class="more" target="_blank">Download PDF (515 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 31 March 2008</td>
		        <td><a href="docs/q3_2008.pdf" class="more" target="_blank">Download PDF (516 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 31 December 2007</td>
		        <td><a href="docs/q2_2008.pdf" class="more" target="_blank">Download PDF (511 KB)</a></td>
		    </tr>
		    <tr>
		        <td>Quarterly Report for the financial period ended 30 September 2007</td>
		        <td><a href="docs/q1_2008.pdf" class="more" target="_blank">Download PDF (660 KB)</a></td>
		    </tr>
		</table>
	</div><br/>
</div>
<?php include_once("footer.php");?>