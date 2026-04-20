<?php include_once('ini.inc.php');
include_once ('../s/dbconf.php');
include_once ('../s/dbconn.php');
include_once('function.php');?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title><?php echo  title_tab();?></title>
<link href="<?=$corp_link?>css/style.css" rel="stylesheet" type="text/css" />
<link href="<?=$corp_link?>css/tab-view.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="<?=$corp_link?>js/tab-view.js"></script>

<style>

.subsubsubmenu2{
	display: none;
	position: absolute;
	margin-left: 197px;
}

.subsubsubmenu:hover .subsubsubmenu2{
	display: block;
}




.subsubsubmenu3{
	display: none;
	position: absolute;
	margin-left: 197px;
}

.subsubsubmenu1:hover .subsubsubmenu3{
	display: block;
}


.subsubsubmenu4{
	display: none;
	position: absolute;
	margin-left: 197px;
}

.subsubsubmenu2:hover .subsubsubmenu4{
	display: block;
}


.subsubsubmenu5{
	display: none;
	position: absolute;
	margin-left: 197px;
}

.subsubsubmenu3:hover .subsubsubmenu5{
	display: block;
}
.subsubsubmenu4:hover .subsubsubmenu6  {
	display: block;
}
.subsubsubmenu4:hover .subsubsubmenu7  {
	display: block;
}
.subsubsubmenu6{
	display: none;
	position: absolute;
	margin-left: 197px;
}
.subsubsubmenu7{
	display: none;
	position: absolute;
	margin-left: 197px;
	margin-top:38px;
}
</style>


</head>
<body>
<?
$useragent = $_SERVER['HTTP_USER_AGENT'];
//echo $useragent;

if ($useragent)
{
	if (strchr($useragent, 'MSIE 9.0'))
	{
		$width = "39px";
		$margin_left1 = "425px";
		$margin_left2 = "115px";
		$margin_left4 = "251px";
	}else if (strchr($useragent, 'MSIE 10.0'))
	{
		$width = "38px";
		$margin_left1 = "425px";
		$margin_left2 = "115px";
		$margin_left3 = "634px";
		$margin_left4 = "251px";
	}else if (strchr($useragent, 'Windows NT 6.1; WOW64; Trident/7.0; rv:11.0'))
	{
		$width = "38px";
		$margin_left1 = "425px";
		$margin_left2 = "115px";
		$margin_left3 = "634px";
		$margin_left4 = "251px";
	}
	
	else if (strchr($useragent, 'Firefox'))
	{
		$width = "39px";
		$margin_left1 = "425px";
		$margin_left2 = "115px";
		$margin_left3 = "634px";
		$margin_left4 = "251px";
	}
	
	else if (strchr($useragent, 'Chrome'))
	{
		$width = "34px";
		$margin_left1 = "440px";
		$margin_left2 = "117px";
		$margin_left3 = "665px";
		$margin_left4 = "260px";
	} else if (strchr($useragent, 'MSIE 8.0'))
	{
		$width = "33px";
		$margin_left1 = "441px";
		$margin_left2 = "118px";
		$margin_left3 = "666px";
		$margin_left4 = "261px";
	}else if (strchr($useragent, 'MSIE 7.0'))
	{
		$width = "34px";
		$margin_left1 = "-381px";
		$margin_left2 = "-703px";
		$margin_left3 = "-156px";
		$margin_left4 = "-562px";
		$margin_left5 = "margin-left: 15px";
		$margin_left6 = "margin-left: 15px";
		$margin_left7 = "margin-left: 15px";
		$margin_left8 = "margin-left: 15px";
		$margin_left9 = "margin-left: 15px";
	}
}
?>
<div align="center">
    <div id="header">
   	  <div id="menu_holder" align="left">
        	<div id="logo" ><a href="<?=$corp_link?>index.php" target="_self"><img src="images/logo.png" width="140" height="157" border="0" align="left" /></a></div>
            <div id="menu">
            	<ul class="menu">
                	<li class="menu" style="display:inline;"><a href="<?=$corp_link?>index.php">Home</a></li>
                    <li class="menu" style="display:inline;"><a href="javascript:;">About Us</a>
                    <div class="submenu" style="margin-left: <?=$margin_left2?>;">
                    	<div class="submenu_title"><a href="<?=$corp_link?>profile.php">Corporate Profile</a></div>
                    	<div class="submenu_title"><a href="<?=$corp_link?>structure.php">Corporate Structure</a></div>
                    	<div class="submenu_title"><a href="<?=$corp_link?>bod.php">Board of Directors</a></div>
                    	<div class="submenu_title"><a href="<?=$corp_link?>docs/Corporate-Governance-Overview-Statement.pdf" target="_blank">Corporate Governance Statement</a></div>
                    	<div class="submenu_title"><a href="<?=$corp_link?>docs/Corporate-Governance-Report.pdf" target="_blank">Corporate Governance Report</a></div>
                    	<div class="submenu_title"><a href="javascript:;">Board Charter and Terms of Reference</a>
                    		<div class="subsubmenu" style="margin-top:  140px;<?=$margin_left7?>"><a href="<?=$ir_link?>docs/cg/RKIB-Board-Charter.pdf" target="_blank">Board Charter</a></div>
                    		<div class="subsubmenu" style="margin-top: 175px;<?=$margin_left8?>"><a href="<?=$ir_link?>docs/cg/RKIB-TOR-AC.pdf" target="_blank">Terms of Reference - AC</a></div>
                    		<div class="subsubmenu" style="margin-top: 210px;<?=$margin_left9?>"><a href="<?=$ir_link?>docs/cg/RKIB-TOR-NC.pdf" target="_blank">Terms of Reference - NC</a></div>
                    		<div class="subsubmenu" style="margin-top: 245px;<?=$margin_left10?>"><a href="<?=$ir_link?>docs/cg/RKIB-TOR-RC.pdf" target="_blank">Terms of Reference - RC</a></div>
                    	</div>
                    	<div class="submenu_title"><a href="<?=$ir_link?>docs/cg/RKIB-Code-of-Conducts-and-Ethics.pdf" target="_blank">Code of Conduct &amp; Ethics</a></div>
                    	<div class="submenu_title"><a href="<?=$ir_link?>docs/cg/RKIB-Policies-Governing-Board-of-Directors.pdf" target="_blank">Policies Governing the Board of Directors</a></div>
                    	<div class="submenu_title"><a href="<?=$ir_link?>docs/cg/RKIB-Fit-Proper-Policy.pdf" target="_blank">Fit &amp; Proper Policy</a></div>
                    	<div class="submenu_title"><a href="<?=$ir_link?>docs/cg/RKIB-ABAC.pdf" target="_blank">Anti Bribery and Anti Corruption Manual</a></div>
                    	<div class="submenu_title"><a href="<?=$ir_link?>docs/cg/RKIB-Whistle-Blowing-Policy.pdf" target="_blank">Whistle Blowing Policy</a></div>
                    </div>
                    </li>
                    <li class="menu" style="display:inline;"><a href="javascript:;">Our Products</a>
                     <div class="submenu" style="margin-left: <?=$margin_left4?>;">
                    	<div class="submenu_title"><a href="<?=$corp_link?>bedroom.php">Bedroom</a></div>
                    	<div class="submenu_title"><a href="<?=$corp_link?>living.php">Living Room</a></div>
                    	<div class="submenu_title"><a href="<?=$corp_link?>dining.php">Dining Set</a></div>
                    	<div class="submenu_title"><a href="<?=$corp_link?>others.php">Others</a></div>
                    </div>
                    </li>
                    <li class="menu" style="display:inline;"><a href="javascript:;">Investor Relations</a>
                    <div class="submenu" style="margin-left: <?=$margin_left1?>;">
                    	<div class="submenu_title"><a href="javascript:;">Financial Reports</a>
                    		<div class="subsubmenu" style="margin-top: 0px;"><a href="<?=$ir_link?>reports.php">Annual Reports</a></div>
                    		<div class="subsubmenu" style="margin-top: 34px;"><a href="<?=$ir_link?>quarterly.php">Quarterly Reports</a></div>
                    	</div>
                    	<div class="submenu_title"><a href="<?=$ir_link?>announcement.php">Company Announcements</a></div>
                    	<!-- <div class="submenu_title"><a href="<?=$ir_link?>docs/agm2017.pdf" target="_blank">Annual General Meeting</a></div> -->
                    	<div class="submenu_title"><a href="javascript:;">Annual General Meeting</a>
                    	<div class="subsubmenu subsubsubmenu" style="margin-top: 58px;"><a href="javascript:;" >2025</a>
                    			<div class="subsubsubmenu2" style=""><a href="<?=$ir_link?>docs/agm2025.pdf" target="_blank">AGM 2025 Minutes</a></div>
                    			<div class="subsubsubmenu2"  style="margin-top: 38px;"><a href="<?=$ir_link?>docs/mswg2025.pdf" target="_blank">Letter to MSWG</a></div> 
								<!-- <div class="subsubsubmenu2"><a href="<?=$ir_link?>docs/mswg2025.pdf" target="_blank">Letter to MSWG</a></div> -->
                    		</div>	
						<div class="subsubmenu subsubsubmenu" style="margin-top: 94px;"><a href="javascript:;" >2024</a>
                    			<div class="subsubsubmenu2" style=""><a href="<?=$ir_link?>docs/agm2024.pdf" target="_blank">AGM 2024 Minutes</a></div>
                    			<div class="subsubsubmenu2"  style="margin-top: 38px;"><a href="<?=$ir_link?>docs/mswg2024.pdf" target="_blank">Letter to MSWG</a></div>
                    		</div>
                    		<div class="subsubmenu subsubsubmenu" style="margin-top: 130px;"><a href="javascript:;" >2023</a>
                    			<div class="subsubsubmenu2" style=""><a href="<?=$ir_link?>docs/agm2023.pdf" target="_blank">AGM 2023 Minutes</a></div>
                    			<div class="subsubsubmenu2"  style="margin-top: 38px;"><a href="<?=$ir_link?>docs/mswg2023.pdf" target="_blank">Letter to MSWG</a></div>
                    		</div>
                    		<div class="subsubmenu subsubsubmenu" style="margin-top: 166px;"><a href="javascript:;" >2022</a>
                    			<div class="subsubsubmenu2" style=""><a href="<?=$ir_link?>docs/agm2022.pdf" target="_blank">AGM 2022 Minutes</a></div>
                    			<div class="subsubsubmenu2"  style="margin-top: 38px;"><a href="<?=$ir_link?>docs/mswg2022.pdf" target="_blank">Letter to MSWG</a></div>
                    		</div>
                    		<div class="subsubmenu subsubsubmenu" style="margin-top: 202px;"><a href="javascript:;" >2021</a>
                    			<div class="subsubsubmenu2" style=""><a href="<?=$ir_link?>docs/agm2021.pdf" target="_blank">AGM 2021 Minutes</a></div>
                    			<div class="subsubsubmenu2" style="margin-top: 38px;"><a href="<?=$ir_link?>docs/mswg2021.pdf" target="_blank">Letter to MSWG</a></div>
                    		</div>
                    		<div class="subsubmenu subsubsubmenu1" style="margin-top: 238px;"><a href="javascript:;" >2020</a>
                    			<div class="subsubsubmenu3" style=""><a href="<?=$ir_link?>docs/agm2020.pdf" target="_blank">AGM 2020 Minutes</a></div>
                    			<div class="subsubsubmenu3" style="margin-top: 38px;"><a href="<?=$ir_link?>docs/mswg2020.pdf" target="_blank">Letter to MSWG</a></div>
                    		</div>
                    		<div class="subsubmenu subsubsubmenu2" style="margin-top: 274px;"><a href="javascript:;" >2019</a>
                    			<div class="subsubsubmenu4" style=""><a href="<?=$ir_link?>docs/agm2019.pdf" target="_blank">AGM 2019 Minutes</a></div>
                    		</div>
                    		<div class="subsubmenu subsubsubmenu3" style="margin-top: 310px;"><a href="javascript:;" >2018</a>
                    			<div class="subsubsubmenu5" style=""><a href="<?=$ir_link?>docs/agm2018.pdf" target="_blank">AGM 2018 Minutes</a></div>
                    		</div>
                    		<div class="subsubmenu subsubsubmenu4" style="margin-top: 346px;"><a href="javascript:;" >2017</a>
                    			<div class="subsubsubmenu6" style=""><a href="<?=$ir_link?>docs/agm2017.pdf" target="_blank">AGM 2017 Minutes</a></div>
                    		</div>
                    		<!-- <div class="subsubmenu" style="margin-top: 94px;"><a href="<?=$ir_link?>docs/agm2019.pdf" target="_blank">AGM 2019 Minutes</a></div>
                    		<div class="subsubmenu" style="margin-top: 132px;"><a href="<?=$ir_link?>docs/agm2018.pdf" target="_blank">AGM 2018 Minutes</a></div>
                    		<div class="subsubmenu" style="margin-top: 170px;"><a href="<?=$ir_link?>docs/agm2017.pdf" target="_blank">AGM 2017 Minutes</a></div> -->
                    	</div>
                    	<div class="submenu_title"><a href="javascript:;">Extraordinary General Meeting</a> 
                    		<div class="subsubmenu subsubsubmenu4" style="margin-top: 113px;"><a href="javascript:;" >2022</a>
								<div class="subsubsubmenu6" style=""><a href="<?=$ir_link?>docs/egm2022.pdf" target="_blank">EGM 2022 Minutes</a></div>
                    		</div>
							<div class="subsubmenu subsubsubmenu4" style="margin-top: 149px;"><a href="javascript:;" >2021</a>
								<div class="subsubsubmenu6" style=""><a href="<?=$ir_link?>docs/Certified Extract of Minutes of EGM held on 26 Feb 2021 (For website).pdf" target="_blank">EGM 2021 Minutes</a></div>
                    			<div class="subsubsubmenu7" style=""><a href="<?=$ir_link?>docs/LTHB-Reply Letter-MSWG (260221).pdf" target="_blank">Letter to MSWG</a></div>
                    		</div> 
                    	</div>
                    	<div class="submenu_title"><a href="<?=$ir_link?>email.php">Email Alert</a></div>
                    	<div class="submenu_title"><a href="<?=$ir_link?>contact.php">IR Contact</a></div>
                    </div>
                    </li>
                    <li class="menu" style="display:inline;"><a href="javascript:;">Contact Us</a>
                    <div class="submenu" style="margin-left: <?=$margin_left3?>;">
                    	<div class="submenu_title"><a href="<?=$corp_link?>location.php">Location Map</a></div>
                    	<div class="submenu_title"><a href="<?=$corp_link?>inquiry.php">Inquiry form</a></div>
                    </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div id="breadcrumbs"><span style="padding-left:40px;"><strong>Rhong Khen</strong> :: <a href="index.php" style="color: #ffffff; text-decoration: none;"><em>Investor Relations</em></a> :: <?php echo title();?></span></div>
        
 <?php 
 if($_SERVER["HTTP_HOST"] == "ir.chartnexus.com"){ ?>
	<!-- Global site tag (gtag.js) - Google Analytics -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=UA-113142623-20"></script>
		<script>
		  window.dataLayer = window.dataLayer || [];
		  function gtag(){dataLayer.push(arguments);}
		  gtag('js', new Date());
		
		  gtag('config', 'UA-113142623-20');
		</script>
<?php }?>