<?php
if(preg_match("/^.*irchartnexus\.com.*$/",$_SERVER["HTTP_HOST"]))
	{	
		$host = explode(".", $_SERVER["HTTP_HOST"]);
		if(count($host) == 3)
		{
			//for DEV & UAT
			include($_SERVER["DOCUMENT_ROOT"]."/../html/s/ircnx.php");
		}
		else
		{
			include($_SERVER["DOCUMENT_ROOT"]."/../../irchart/public_html/s/ircnx.php");
		}
		
	}
	else 
	{
		$ir_link = "http://ir2.chartnexus.com";
		$co_link = "http://www.rkibhd.com";
	}
	
	$ir_link .= "/rki/";
	$co_link .= "/";

if($_SERVER["HTTP_HOST"] == "localhost")
{
	$co_link = "http://localhost";
}

$corp_link = $co_link;

function curPageURL() {
	$pageURL = 'http';
 	
	if ($_SERVER["HTTPS"] == "on") {$pageURL .= "s";}
	
	$pageURL .= "://";
 
	if ($_SERVER["SERVER_PORT"] != "80") {
  		$pageURL .= $_SERVER["SERVER_NAME"].":".$_SERVER["SERVER_PORT"].$_SERVER["REQUEST_URI"];
 	} else {
  		$pageURL .= $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
 	}
 	
 	return $pageURL;
}

function title_tab() {

	$cur_url = curPageURL();


	if(strchr($cur_url,"index.php")=="index.php" || strchr($cur_url,".php")==""){
		echo 'Rhong Khen International Berhad - Home';
	}

	else if(strpos($cur_url,"profile.php")!=0){
		echo "Rhong Khen International Berhad - Corporate Profile";
	}
	
	else if(strpos($cur_url,"structure.php")!=0){
		echo "Rhong Khen International Berhad - Corporate Structure";
	}
	
	else if(strpos($cur_url,"bod.php")!=0){
		echo "Rhong Khen International Berhad - Board of Directors";
	}
	
	else if(strpos($cur_url,"bedroom.php")!=0){
		echo "Rhong Khen International Berhad - Bedroom";
	}
	
	else if(strpos($cur_url,"living.php")!=0){
		echo "Rhong Khen International Berhad - Living Room";
	}
	
	else if(strpos($cur_url,"dining.php")!=0){
		echo "Rhong Khen International Berhad - Dining Set";
	}
	
	else if(strpos($cur_url,"others.php")!=0){
		echo "Rhong Khen International Berhad - Others";
	}
	
	else if(strpos($cur_url,"location.php")!=0){
		echo "Rhong Khen International Berhad - Location Map";
	}
	
	else if(strpos($cur_url,"inquiry.php")!=0){
		echo "Rhong Khen International Berhad - Enquiry Form";
	}
	
	else if(strpos($cur_url,"termsofuse.php")!=0){
		echo "Rhong Khen International Berhad - Terms of use";
	}
	
	
	else if(strpos($cur_url,"reports.php")!=0){
		echo "Rhong Khen International Berhad - Annual Reports";
	}
	
	else if(strpos($cur_url,"quarterly.php")!=0){
		echo "Rhong Khen International Berhad - Quarterly Reports";
	}
	
	else if(strpos($cur_url,"announcement.php")!=0 || strpos($cur_url,"onenew.php")!=0 || strpos($cur_url,"readnews.php")!=0){
		echo "Rhong Khen International Berhad - Company Announcements";
	}
	
	else if(strpos($cur_url,"email.php")!=0){
		echo "Rhong Khen International Berhad - Email Alert";
	}
	
	else if(strpos($cur_url,"contact.php")!=0){
		echo "Rhong Khen International Berhad - IR Contact";
	}
	
	else if(strpos($cur_url,"unsubscribe.php")!=0){
		echo "Rhong Khen International Berhad - Unsubscribe Email Alert";
	}

	else{
		echo $cur_url;
	}
}

function title() {

	$cur_url = curPageURL();
	
		if(strchr($cur_url,"index.php")=="index.php" || strchr($cur_url,".php")==""){
			echo "<em>Home</em>";	
		} 
			
		else if(strpos($cur_url,"profile.php")!=0){
			echo "<em>About Us</em> :: <em>Corporate Profile</em>";
	   	}
	   	
		else if(strpos($cur_url,"structure.php")!=0){
			echo "<em>About Us</em> :: <em>Corporate Structure</em>";
	   	}
	   	
		else if(strpos($cur_url,"bod.php")!=0){
			echo "<em>About Us</em> :: <em>Board of Directors</em>";
	   	}
		
		else if(strpos($cur_url,"bedroom.php") !=0){
			echo "<em>Our Products</em> :: <em>Bedroom</em>";
	   	}
	   	
		else if(strpos($cur_url,"living.php")!=0){
			echo "<em>Our Products</em> :: <em>Living Room</em>";
	   	}
	   	
		else if(strpos($cur_url,"dining.php")!=0){
			echo "<em>Our Products</em> :: <em>Dining Set</em>";
	   	}
		
		else if(strpos($cur_url,"others.php")!=0){
			echo "<em>Our Products</em> :: <em>Others</em>";
	   	}
	   	
		else if(strpos($cur_url,"termsofuse.php")!=0){
			echo "<em>Terms of Website Use</em>";
	   	}
		
		else if(strpos($cur_url,"location.php")!=0){
			echo "<em>Contact Us</em> :: <em>Location Map</em>";
	   	}
		
		else if(strpos($cur_url,"inquiry.php")!=0){
			echo "<em>Contact Us</em> :: <em>Enquiry Form</em>";
	   	}
}
?>