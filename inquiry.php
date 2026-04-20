<?php include_once("header.php");?>
<div id="content_holder">
<p class="title_15px">Enquiry Form</p>
<p>We welcome all product enquiries, as well as any suggestions or comments you may have.</p>
<form name="myform" action="inquiryProcess.php" method="post">
<table width="100%" cellpadding="2" cellspacing="2" border="0">
	<tr>
		<td>Title</td>
		<td width="2%">:</td>
		<td><input type="radio" value="Mr" name="title">Mr<input type="radio" value="Mrs" name="title">Mrs<input type="radio" value="Miss" name="title">Miss<input type="radio" value="Dr" name="title">Dr</td>
	</tr>
	<tr>
		<td>Company Name</td>
		<td>:</td>
		<td><input type="text" maxlength="50" size="40" name="company"></td>
	</tr>
	<tr>
		<td>Name *</td>
		<td>:</td>
		<td><input type="text" maxlength="50" size="40" name="nama"></td>
	</tr>
	<tr>
		<td>Position in Company</td>
		<td>:</td>
		<td><input type="text" maxlength="50" size="40" name="position"></td>
	</tr>
	<tr>
		<td colspan="3"><hr/></td>
	</tr>
	<tr>
		<td valign="top">Address</td>
		<td valign="top">:</td>
		<td valign="top"><textarea rows="5" cols="29" name="address"></textarea></td>
	</tr>
	<tr>
		<td>City</td>
		<td>:</td>
		<td><input type="text" maxlength="30" size="40" name="city"></td>
	</tr>
	<tr>
		<td>Province / State</td>
		<td>:</td>
		<td><input type="text" maxlength="30" size="40" name="state"></td>
	</tr>
	<tr>
		<td>Postal / Zip</td>
		<td>:</td>
		<td><input type="text" maxlength="10" size="40" name="postcode"></td>
	</tr>
	<tr>
		<td>Country *</td>
		<td>:</td>
		<td>
			<select name="country">
            <option value="000">------------ Choose a Country ----------- </option>
            <option value="Argentina">Argentina</option>
            <option value="Australia">Australia</option>
            <option value="Austria">Austria</option>
            <option value="Bangladesh">Bangladesh</option>
            <option value="Barbados">Barbados</option>
            <option value="Belgium">Belgium</option>
            <option value="Bermuda">Bermuda</option>
            <option value="Brazil">Brazil</option>
            <option value="Brunei">Brunei Darussalam</option>
            <option value="Cambodia">Cambodia</option>
            <option value="Canada">Canada</option>
            <option value="Chile">Chile</option>
            <option value="China">China (PRC)</option>
            <option value="Colombia">Colombia</option>
            <option value="Croatia">Croatia</option>
            <option value="Cyprus">Cyprus</option>
            <option value="Czech">Czech Repulic</option>
            <option value="Denmark">Denmark</option>
            <option value="Dominican">Dominican Republic</option>
            <option value="Egypt">Egypt</option>
            <option value="Finland">Finland</option>
            <option value="France">France</option>
            <option value="Germany">Germany</option>
            <option value="Greece">Greece</option>
            <option value="Hong Kong">Hong Kong</option>
            <option value="Hungary">Hungary</option>
            <option value="Iceland">Iceland</option>
            <option value="India">India</option>
            <option value="Indonesia">Indonesia</option>
            <option value="Iran">Iran</option>
            <option value="Iraq">Iraq</option>
            <option value="Ireland">Ireland</option>
            <option value="Israel">Israel</option>
            <option value="Italy">Italy</option>
            <option value="Japan">Japan</option>
            <option value="Jordan">Jordan</option>
            <option value="Kuwait">Kuwait</option>
            <option value="Laos">Laos</option>
            <option value="Lebanon">Lebanon</option>
            <option value="Liberia">Liberia</option>
            <option value="Libya">Libya</option>
            <option value="Macau">Macau</option>
            <option value="Malaysia">Malaysia</option>
            <option value="Malta">Malta</option>
            <option value="Mexico">Mexico</option>
            <option value="Myanmar">Myanmar</option>
            <option value="Nepal">Nepal</option>
            <option value="Netherlands">Netherlands</option>
            <option value="New Zealand">New Zealand</option>
            <option value="Norway">Norway</option>
            <option value="Pakistan">Pakistan</option>
            <option value="Peru">Peru</option>
            <option value="Philippines">Philippines</option>
            <option value="Poland">Poland</option>
            <option value="Portugal">Portugal</option>
           	<option value="Romania">Romania</option>
            <option value="Russia">Russia</option>
            <option value="Saudi Arabia">Saudi Arabia</option>
            <option value="Singapore">Singapore</option>
            <option value="Slovenia">Slovenia</option>
            <option value="South Africa">South Africa</option>
            <option value="South Korea">South Korea</option>
            <option value="Spain">Spain</option>
            <option value="Sri Lanka">Sri Lanka</option>
            <option value="Sweden">Sweden</option>
            <option value="Switzerland">Switzerland</option>
            <option value="Taiwan">Taiwan</option>
            <option value="Thailand">Thailand</option>
            <option value="Turkey">Turkey</option>
            <option value="United Arab Emirates">United Arab Emirates</option>
            <option value="England">United Kingdom</option>
            <option value="USA">United States America</option>
            <option value="Venezuela">Venezuela</option>
            <option value="Vietnam">Vietnam</option>
            <option value="Yemen">Yemen</option>
            <option value="Not Listed">Not Listed</option>
         	</select>
         </td>
	</tr>
	<tr>
		<td colspan="3"><hr/></td>
	</tr>
	<tr>
		<td>Telephone No *</td>
		<td>:</td>
		<td><input type="text" maxlength="20" size="40" name="tel"></td>
	</tr>
	<tr>
		<td>Fax No *</td>
		<td>:</td>
		<td><input type="text" maxlength="20" size="40" name="fax"></td>
	</tr>
	<tr>
		<td>Email *</td>
		<td>:</td>
		<td><input type="text" size="40" name="mail"></td>
	</tr>
	<tr>
		<td>Nature of Enquiry</td>
		<td>:</td>
		<td>
		<select name="nature_of_enq">
	        <option value="">---------------- Select One ----------------</option>
	        <option value="General Enquiry">General Enquiry</option>
	        <option value="Local Quote">Local Quote</option>
	        <option value="Export Quote">Export Quote</option>
	        <option value="Seeking Agency">Seeking Agency</option>
	  <!--  <option value="label_nature_of_enq">Offering Agency</option> -->
        </select>
       </td>
	</tr>
	<tr>
		<td valign="top">Enquiry</td>
		<td valign="top">:</td>
		<td valign="top"><textarea id="Enquiry:" rows="12" cols="29" name="enquiry"></textarea></td>
	</tr>
	
	<tr>
		<td colspan="2"></td>
		<td><div class="g-recaptcha" data-sitekey="6LdskrUUAAAAAArAoNZmhkx7vcs404S4xAngxuzx"></div></td>
	</tr>
	<tr>
		<td colspan="2"></td>
		<td><input type="submit" value="Submit" name="Submit"><input type="reset" value="Reset" name="Reset"></td>
	</tr>
</table>
<p>* This field must be filled.</p>
</form>
<script language="JavaScript" type="text/javascript" src="js/gen_validatorv4.js"></script>
<script type="text/javascript">
var frmvalidator = new Validator("myform");
frmvalidator.addValidation("nama","req","Please enter your name");
frmvalidator.addValidation("country","dontselect=000");
frmvalidator.addValidation("tel","req","Please enter your tel number.");
frmvalidator.addValidation("tel","numeric","Invalid number.");
frmvalidator.addValidation("fax","req","Please enter your fax number.");
frmvalidator.addValidation("fax","numeric","Invalid number.");
frmvalidator.addValidation("mail","req","Please enter your email address");
frmvalidator.addValidation("mail","email","Invalid email.");
</script>
</div>
<?php include_once("footer.php");?>

<script src='https://www.google.com/recaptcha/api.js' async defer></script>