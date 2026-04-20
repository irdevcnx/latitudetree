<?php
$captcha;
if(isset($_POST['g-recaptcha-response'])){
    $captcha=$_POST['g-recaptcha-response'];
}
if(!$captcha){
    echo "<script type='text/javascript'>alert('Please check the the captcha form.');window.history.go(-1);</script>";
    exit;
}
$secretKey = "6LdskrUUAAAAALSu4iU62PJmDkTMzuRomLeLVn5D";
$ip = $_SERVER['REMOTE_ADDR'];
// post request to server
$url = 'https://www.google.com/recaptcha/api/siteverify?secret=' . urlencode($secretKey) .  '&response=' . urlencode($captcha);
$response = file_get_contents($url);
$responseKeys = json_decode($response,true);
// should return JSON with success as true
if($responseKeys["success"]) {
    echo '<script type="text/javascript">alert("Your particulars have been sent successfully! Thank you");window.location = "inquiry.php"</script>';
} else {
    echo "<script type='text/javascript'>alert('You are spammer !');window.history.go(-1);</script>";
}
?>

<?php include_once("header.php");?>
<div id="content_holder">
<p class="title_15px">Inquiry Form</p>
<?php 
	$title = $_POST['title'];
	$company = $_POST['company'];
	$nama = $_POST['nama'];
	$position = $_POST['position'];
	$address = $_POST['address'];
	$city = $_POST['city'];
	$state = $_POST['state'];
	$postal = $_POST['postcode'];
	$country = $_POST['country'];
	$tel = $_POST['tel'];
	$fax = $_POST['fax'];
	$mail = $_POST['mail'];
	$nature_enquiry = $_POST['nature_of_enq'];
	$enquiry = $_POST['enquiry'];
	
	$headers .= "Reply-To: IRCNX <sender@ir.chartnexus.com>\r\n";
	$headers .= "Return-Path: IRCNX <sender@ir.chartnexus.com>\r\n";
	$headers .= "From: IRCNX <sender@ir.chartnexus.com>\r\n";
	$headers .= "Bcc: IRCNX <mizakamelia@gmail.com>\r\n";
		
		$subject="Product Enquiries";
			
		$emailBody= "\nTitle: $title\nCompany Name: $company \nName: $nama \nPosition in Company: $position\nAddress: $address\nCity: $city\nProvince / State: $state\nPostal / Zip: $postal\nCountry: $country\nTel No: $tel\nEmail: $mail\nFax No: $fax\nNature of Enquiry: $nature_enquiry\nEnquiry: $enquiry";

		//$sent = mail('zaibidaha@sunway.com.my', $subject, $emailBody, $headers);
		//$sent = @mail('chennee@chartnexus.com', $subject, $emailBody, $headers);
		//$sent = @mail('esther@lattree.com', $subject, $emailBody, $headers);
		$sent = cnxsendmail('joeson@lattree.com', $subject, $emailBody, $headers);
// 		$sent = cnxsendmail('ahmad.kamelia@chartnexus.com', $subject, $emailBody, $headers);
// 		$sent = mail('michael@chartnexus.com', $subject, $emailBody, $headers);
		
		function cnxsendmail($receiverMail, $subject, $content, $isHtmlMail){
		    
		    $url = "http://cnmail.chartnexus.com:9192/util/emailv2.php?apikey=12345678abc&to=".urlencode($receiverMail)."&subject=".urlencode($subject)."&message=".urlencode($content)."&html_email=".urlencode($isHtmlMail);
		    $contents = file_get_contents($url);
		    return $contents;
		    
		}
?>
<p>&nbsp;</p>
<a href="javascript:history.back();" class="more">Back</a>
</div>
<?php include_once("footer.php");?>