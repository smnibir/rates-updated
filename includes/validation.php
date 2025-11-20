<?php

if(!isset($_REQUEST['first-name']) && !isset($_REQUEST['last-name']) && !isset($_REQUEST['your-email']) 
	&& !isset($_REQUEST['your-phone']) ){
	wp_redirect("/quick-quote/",302);
    exit();

}
//  ini_set('display_errors', 0);
// ini_set('display_startup_errors', 0);
// error_reporting(E_ALL);
 function checkAdultInfo($text){
  $text = strtolower($text);
  if (strpos($text, 'sex') !== false) {
    return true;
  }
  if (strpos($text, 'dating') !== false) {
    return true;
  }
  if (strpos($text, 'Antivirus') !== false) {
    return true;
  }
  if(!ctype_alpha(str_replace(' ', '', $text))){
    return true;
  }
  return false;
}
function checkAdultInfoTextarea($text){
  $text = strtolower($text);
  if (strpos($text, 'sex') !== false) {
    return true;
  }
  if (strpos($text, 'dating') !== false) {
    return true;
  }
  if (strpos($text, 'Antivirus') !== false) {
    return true;
  }
  $reg_exUrl = "/(http|https|ftp|ftps)\:\/\/[a-zA-Z0-9\-\.]+\.[a-zA-Z]{2,3}(\/\S*)?/";
  if(preg_match($reg_exUrl, $text)) {
    return true;
  } 
  
  return false;
}
if(isset($_POST) && $_POST !=""){
if(isset($_REQUEST["dlr"])){
$requestDealer = $_REQUEST["dlr"];	
}
if(isset($_SESSION["woodside-referral"])){
$dlr = $_SESSION["woodside-referral"];
}
	

	if (!empty($requestDealer)) {
		$_SESSION["woodside-referral"] = $requestDealer;
		$dlr = $requestDealer;
	}

	if (empty($dlr)) {
	  $dlr = "444";
	}

	$error = array();
	$firstName = sanitize_text_field($_REQUEST["first-name"]);
	if($firstName == ''){
	  $error[] = 'First name is required.';
	}else{ 
	  if(checkAdultInfo($firstName)){
		$error[] = 'First name is infected.';
	  }
	} 


	$lastName = sanitize_text_field($_REQUEST["last-name"]);
	if($lastName == ''){
	  $error[] = 'Last name is required.';
	}else{
	  if(checkAdultInfo($firstName)){
		$error[] = 'Last name is infected.';
	  }
	}
	$yourName = $firstName ." " .$lastName;

	$yourEmail = '';
	if(is_email($_REQUEST["your-email"])){
	  $yourEmail = sanitize_email($_REQUEST["your-email"]);
	}else{
	  $error[] = 'Email is not valid!';
	}

	$yourPhone = trim($_REQUEST["your-phone"]);
	$autoYear = trim($_REQUEST["auto-year"]);
	$autoMake = $_REQUEST["auto-make"];
	$autoModel = $_REQUEST["auto-model"];
	$gclid = $_REQUEST["gclid"];

	if(!is_numeric($autoYear) && $autoYear != ''){
	  $error[] = 'Auto Year is not valid!'; 
	}
	if(isset($_REQUEST['purchase-price']) && $_REQUEST['purchase-price'] != ""){
		$purchasePrice = trim($_REQUEST["purchase-price"]);
		$downPayment = trim($_REQUEST["down-payment"]);
		$loanAmount = trim($_REQUEST["loan-amount"]);
		if(!is_numeric($purchasePrice) && $purchasePrice != ''){
		  $error[] = 'Purchase Price is not valid!';  
		 }
		if(!is_numeric($downPayment) && $downPayment != ''){
		  $error[] = 'Down Payment is not valid!';
		}
		if(!is_numeric($loanAmount) && $loanAmount != ''){
		  $error[] = 'Loan Amount is not valid!';
		}
	}
  
	$yourComments = sanitize_textarea_field($_REQUEST["your-comments"]);
	$referral = sanitize_textarea_field($_REQUEST["referral"]);

	if(checkAdultInfoTextarea($yourComments)){
	  $error[] = 'infected';
	}
	if(checkAdultInfoTextarea($referral)){
	  $error[] = 'infected';
	}
    global $wpdb; 
    $table= $wpdb->prefix .'direct_rates';
     $result= $wpdb->get_results("select * from $table");
     $purchase=[];
     foreach($result as $var){
     	$purchase[$var->purchase_price]=$var;
          
     }
    //echo'<pre>'; print_r($purchase); echo'<pre>';
    $monthlyPayment = "";
	$moneyFactor = 0;
	$months = 0;
	$downPaymentPercent = 0;
	$lead_source= $_REQUEST["lead-source"];
	 if(!empty($purchasePrice)&&!empty($downPayment)&&!empty($loanAmount)) {
	  $purchasePriceNumber = intval($purchasePrice);
	  $downPaymentNumber = intval($downPayment);
	  $loanAmountNumber = intval($loanAmount);

	  if ($purchasePriceNumber > 0 && $purchasePriceNumber < 25000) {
	  	$apr = $purchase['10000-2499999']->rate;
	  	$moneyFactor =$purchase['10000-2499999']->payment_factor;
		// $apr = 8.25;
		// $moneyFactor = 0.015711;
		$months = 84;
	  }
	  else if ($purchasePriceNumber >= 25000 && $purchasePriceNumber < 50000) {
	  	$apr = $purchase['25000-4999999']->rate;
	  	$moneyFactor =$purchase['25000-4999999']->payment_factor;
		// $apr = 6.99;
		// $moneyFactor = 0.013629;
		$months = 96;
	  }
	  else if ($purchasePriceNumber >= 50000 && $purchasePriceNumber < 100000) {
	  	$apr = $purchase['50000-9999999']->rate;
	  	$moneyFactor =$purchase['50000-9999999']->payment_factor;
		// $apr = 6.75;
		// $moneyFactor = 0.011482;
		$months = 120;
	  }
	  else if ($purchasePriceNumber >= 100000 && $purchasePriceNumber < 200000) {
	  	
	  	$apr = $purchase['100000-19999999']->rate;
	  	$moneyFactor =$purchase['100000-19999999']->payment_factor;
		// $apr = 6.75;
		// $moneyFactor = 0.010151;
		$months = 144;
	  }
	  else if ($purchasePriceNumber >= 200000 && $purchasePriceNumber < 300000) {
	  	$apr = $purchase['200000-29999999']->rate;
	  	$moneyFactor =$purchase['200000-29999999']->payment_factor;
		// $apr = 6.75;
		// $moneyFactor = 0.008849;
		$months = 180;
	  }
	  else if ($purchasePriceNumber >= 300000) {
	  	$apr = $purchase['300000']->rate;
	  	$moneyFactor =$purchase['300000']->payment_factor;
		//$apr = 6.75;  
		//$moneyFactor = 0.008849;
		$months = 180;
	  }
        $adjustedLoanAmount = $loanAmount + 395; // Add $395 to the loan amount
        $monthlyPayment = "$" . number_format($adjustedLoanAmount * $moneyFactor, 2);
        $monthlyPaymentForJson = number_format($adjustedLoanAmount * $moneyFactor, 2);

// 	 $monthlyPayment = "$" . number_format($loanAmount * $moneyFactor, 2);
// 	 $monthlyPaymentForJson =  number_format($loanAmount * $moneyFactor, 2);
	 $purchasePrice = "$".$purchasePriceNumber;
	 $purchasePriceForJson = $purchasePriceNumber;
	 $downPayment = "$".$downPaymentNumber;
	 $downPaymentForJson = $downPaymentNumber;
	 $loanAmount = "$".$loanAmountNumber;
	 $loanAmountForJson = $loanAmountNumber;
    }
	else {
	  $monthlyPayment = "N/A";

	  if(empty($purchasePrice)) {$purchasePrice = "Not specified.";} else {$purchasePrice = "$".$purchasePrice;}
	  if(empty($downPayment)) {$downPayment = "Not specified.";} else {$downPayment = "$".$downPayment;}
	  if(empty($loanAmount)) {$loanAmount = "Not specified.";} else {$loanAmount = "$".$loanAmount;}
	}
	if(empty($autoYear)) $autoYear = "Not specified.";
	if(empty($autoMake)) $autoMake = "Not specified.";
	if(empty($autoModel)) $autoModel = "Not specified.";
	 echo "<div class='custom-validation' style='display:none;'>Purchase Price: <strong>".$purchasePrice."</strong><br/>";
	echo "Down Payment: <strong>".$downPayment."</strong><br/>";
	echo "Loan Amount Requested: <strong>".$loanAmount."</strong>";
	echo "<br/><br/>";
	echo "<h3>Your Estimated Monthly Payment is</h3>";
	echo '<div class="esitmate_price"style="font-size:56px;color:#26bbf0;font-weight:bold;margin-top:30px;margin-bottom:20px;">'.$monthlyPayment.'</div>';
	echo "<span class='term_year'>". $months." months</span><br/>Shorter terms available upon request.<br/><br/></div>";
	echo '<script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script><script type="text/javascript">$(document).ready(function() {$.post("https://www.woodsidecredit.com/subscribe/process.php", { email:"'. $yourEmail .'", fullname:"'. $yourName .'" }) });</script>';

	$defiURLQA   = 'https://woodsidecredit.qa.defisolutions.com/Integrator/SubmitApplication?authtoken=202a54cc19634fe1abc71880739f8f16';
	$defiURLProd = 'https://woodsidecredit.defisolutions.com/Integrator/SubmitApplication?authtoken=2213c7a0afa944468cf4c5a017e90334';
	$defiURL = $defiURLProd;

   $defiReferral = $referral;
    if (empty($defiReferral)) {
  $defiReferral = "444";
}

$defiXml = '<woodsidelead><firstname>'. $firstName .'</firstname><lastname>'. $lastName .'</lastname><streetno>4041</streetno><Streetname>MacArthur Blvd</Streetname><city>Newport Beach</city><state>CA</state><zipcd>92660</zipcd><dob>01/01/1960</dob><clientdealerid>'. $dlr .'</clientdealerid><email>'. $yourEmail .'</email><phone>'. $yourPhone .'</phone><vehicleyear>'. $autoYear .'</vehicleyear><vehiclemake>'. $autoMake .'</vehiclemake><vehiclemodel>'. $autoModel .'</vehiclemodel><saleprice>'. $purchasePrice .'</saleprice><downpayment>'. $downPayment .'</downpayment><amountfinanced>'. $loanAmount .'</amountfinanced><MonthlyPayment>'. $monthlyPayment .'</MonthlyPayment><SourceSystemCode>QUICKQUOTE</SourceSystemCode><quickquote>Yes</quickquote></woodsidelead>';
$url = $defiURL;


$emailRecipientCustomer = $yourEmail;
$emailSubject = "Quick quote requested from Woodside Credit";

$emailMessage = '<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">   
    <title>Woodside Credit Quick Quote</title>
  <style>
    @import url("https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap");
    *{box-sizing:border-box;}
    html,body{font-family: "Poppins", sans-serif;}
    table{ border-collapse: collapse; max-width:600px; magin:0 auto; border:0; margin:0 auto;}  
  </style>
  </head>
  <body>
  <table>
  <thead>
    <tr><th><a href="#"><img src="https://images.woodsidecredit.com/wp-content/uploads/2021/07/Artboard-1.png"></a></th></tr>
  </thead>
  <tbody>
  <tr><td style="font-size: 45px;color: #1f4394; font-weight: 600; padding:10px 0 0px 0px;">Estimated Payment: '. $monthlyPayment .'</td></tr>
  <tr><td style="font-size: 20px;color: #1f4394; font-weight: 500; padding:0;">
  <p style="margin:5px 0;">Custom quote for '.$firstName.' '.$lastName.'</p>

  <p style="margin:5px 0;">Email: '. $yourEmail .'</p>
  <p style="margin:5px 0;">Phone: '. $yourPhone .'</p>

  <p style="margin:20px 0 5px 0px;">Purchase Price: '.$purchasePrice.'</p>
  <p style="margin:5px 0;">Down Payment: '.$downPayment.'</p>
  <p style="margin:5px 0;">Loan Amount: '.$loanAmount.'</p>

  <p style="margin:20px 0 5px 0px;">Year: '.$autoYear.'</p>
  <p style="margin:5px 0;">Make: '.$autoMake.'</p>
  <p style="margin:5px 0;">Model: '.$autoModel.'</p>

  <p style="margin:20px 0 5px 0px;">Comments: '. $yourComments .'</p>
  <p style="margin:5px 0;">Referral Source: '. $referral .'</p>
  
  </td></tr>
  
  <tr>
  <td colspan="2" style="font-size: 45px;color: #1f4394; font-weight: 600; padding:10px 0 0px 0px;">Ready to Move Forward?</td>
  </tr>
  <tr><td><a href="tel:800-717-5180" style="width:50%; padding:10px; display:inline-block;"><img src="https://images.woodsidecredit.com/wp-content/uploads/2021/07/Artboard-3_1.png" style="max-width:100%; display:block;"></a><a href="https://woodsidecredit.com/apply/" style="width:50%; padding:10px;  display:inline-block;"><img src="https://images.woodsidecredit.com/wp-content/uploads/2021/07/Artboard-3.png" style="max-width:100%; display:block;"></a></td></tr>
  <tr>
  <td>
  <img src="https://images.woodsidecredit.com/wp-content/uploads/2021/07/Artboard-2.png" style="display:block;">
  <img src="https://images.woodsidecredit.com/wp-content/uploads/2021/07/Artboard-2_1.png" style="display:block;">
  <img src="https://images.woodsidecredit.com/wp-content/uploads/2021/07/Artboard-4.png" style="display:block;">
  </td>
  </tr>
  <tr>
  <td style="background:#1f4394; color:#fff; padding:10px; font-size:14px; text-align:center;">
  895 Dove Street Suite 100 | Newport Beach, CA 92660 | 800-717-5180 | info@woodsidecredit.com
  <div style="clear:both;font-size:9px">
  DLR: '.$dlr.'
  </div>
 </td>
  </tr>
  <tr> <td>
  <div style="padding-top:10px;">
 Monthly payment of $511.49 based on a purchase price of $50,000 with 20% down and 9.22% APR financing for 120 months. Monthly payment of $914.47 based on a purchase price of $100,000 with 20% down and 9.09% APR financing for 144 months. Monthly payment of $1,625.88 based on a purchase price of $200,000 with 20% down and 9.03% APR financing for 180 months. Rate with optional AutoPay (ACH Debit) discount. AutoPay discount is only available prior to loan funding. Rates without AutoPay discount are 0.50% higher. Best rates are available for credit scores of 700 and above. TT&L may also be financed. Not all applicants will qualify. Rates and terms are subject to change without notice.
  </div>
  <div> <a href="https://manage.kmail-lists.com/subscriptions/unsubscribe?cy=UYVAyv" style="text-align: center;" target="_blank">UNSUBSCRIBE</a></div>
 </td></tr>
  </tbody>
  
  </table>
 
  </body>
</html>';

// $headers = "MIME-Version: 1.0" . "\r\n";
// $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
// $headers .= 'From: info@woodsidecredit.com' . "\r\n";

// mail($emailRecipientCustomer,$emailSubject,$emailMessage,$headers);


// mail("avarela@woodsidecredit.com",$emailSubject,$emailMessage,$headers);
// mail("jeff@woodsidecredit.com",$emailSubject,$emailMessage,$headers);
// mail("kbley@woodsidecredit.com",$emailSubject,$emailMessage,$headers);
// mail("mshatzen@woodsidecredit.com",$emailSubject,$emailMessage,$headers);
// mail("zelda@woodsidecredit.com",$emailSubject,$emailMessage,$headers);
// mail("skirwan@woodsidecredit.com",$emailSubject,$emailMessage,$headers);
// mail("danny@woodsidecredit.com",$emailSubject,$emailMessage,$headers);
// mail("chase@woodsidecredit.com",$emailSubject,$emailMessage,$headers);
// mail("dcashion@woodsidecredit.com",$emailSubject,$emailMessage,$headers);
// mail("asamii@woodsidecredit.com",$emailSubject,$emailMessage,$headers);
// mail("rramos@woodsidecredit.com",$emailSubject,$emailMessage,$headers);
// mail("xdapal@woodsidecredit.com",$emailSubject,$emailMessage,$headers);
// mail("cadam@woodsidecredit.com",$emailSubject,$emailMessage,$headers);




// Set the headers

$headers = array('Content-Type: text/html; charset=UTF-8');
$headers[] = 'From: info@woodsidecredit.com';

// First, send email to the customer

if (!empty($emailRecipientCustomer)) {
    wp_mail($emailRecipientCustomer, $emailSubject, $emailMessage, $headers);
}

// List of internal recipients
$internalRecipients = array(
    "avarela@woodsidecredit.com",
    "jeff@woodsidecredit.com",
    "kbley@woodsidecredit.com",
    "mshatzen@woodsidecredit.com",
    "zelda@woodsidecredit.com",
    "skirwan@woodsidecredit.com",
    "danny@woodsidecredit.com",
    "chase@woodsidecredit.com",
    "dcashion@woodsidecredit.com",
    "asamii@woodsidecredit.com",
    "rramos@woodsidecredit.com",
    "xdapal@woodsidecredit.com",
    "cadam@woodsidecredit.com",
    "nibir@webgrowth.io"
);

// Send email to internal recipients
foreach ($internalRecipients as $recipient) {
    wp_mail($recipient, $emailSubject, $emailMessage, $headers);
}
	//custom_table
    global $wpdb;
    $table_name = $wpdb->prefix . 'form_entries';
    
    $wpdb->insert(
        $table_name,
        array(
            'first_name' => $firstName,
            'last_name' => $lastName,
            'your_email' => $yourEmail,
            'your_phone' => $yourPhone,
            'auto_year' => $autoYear,
            'auto_make' => $autoMake,
            'auto_model' => $autoModel,
            'purchase_price' => $purchasePrice,
            'down_payment' => $downPayment,
            'loan_amount' => $loanAmount,
            'your_comments' => $yourComments,
            'referral' => $referral,
            'submission_date' => current_time('mysql'),
        )
    );

require('restRequest.php');

$leadData = [
  'oid'                  => '00D6g0000081eSq',
  'retURL'               => 'http://',
  'first_name'           => $firstName,
  'last_name'            => $lastName,
  'email'                => $yourEmail,
  'phone'                => $yourPhone,
  '00N6g00000Rcjjw'      => $autoYear,
  '00N6g00000Rcjk1'      => $autoMake,
  '00N6g00000Rcjj4'      => $autoModel,
  '00N6g00000RcjkB'      => $purchasePriceForJson,
  '00N6g00000RcjkG'      => $downPaymentForJson,
  '00N6g00000RcjkL'      => $loanAmountForJson,
  '00N6g00000Rcjkz'      => $referral,
  '00N6g00000RcjkV'      => $monthlyPaymentForJson,
  '00N6g00000Rcjls'      => $yourComments,
  'lead_source'          => $lead_source,
  '00N6g00000TYaN9'      => $dlr,
    '00NVU000002UyIY'      => $gclid,
  'debugEmail' => 'nibir@webgrowth.io',
];

if (!function_exists('curl_init')){
 die('Sorry cURL is not installed!');
}

$url = "https://webto.salesforce.com/servlet/servlet.WebToLead?encoding=UTF-8";

$query_string = "";
foreach($leadData as $key=>$value) { $query_string .= $key.'='.$value.'&'; }

$string = str_replace(' ', '-', $leadData['phone']); 
$string = str_replace('-', '', $string); 
$phone  = preg_replace('/[^0-9\-]/', '', $string); 

$arr    = str_split($phone);
$sign   = '+';
$firstLatter = reset($arr);

if($firstLatter != $sign) {
  $leadData['phone'] = '+'.$phone;
} else {
  $leadData['phone'] = $phone;
}
$postLeadData= http_build_query($leadData);
$ch = curl_init();

//Set the url, number of POST vars, POST data
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, count($leadData));
curl_setopt($ch, CURLOPT_POSTFIELDS, $postLeadData);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, FALSE);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);

$result = curl_exec($ch);
curl_close($ch);


} 
?>
<script>
	jQuery(document).ready(function() {
      var price = jQuery(".esitmate_price").text();
      jQuery(".ei_price").html(price);
      var term=jQuery(".term_year").text();
       jQuery(".ei_term").html(term);
  });
  document.getElementById('quoteButton').disabled = true;
</script>


