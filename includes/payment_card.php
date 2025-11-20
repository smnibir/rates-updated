<?php
// ini_set('display_errors', 0);
// ini_set('display_startup_errors', 0);
// error_reporting(E_ALL);
global $wpdb; 

if(isset($_REQUEST['direct-indirect']) && $_REQUEST['direct-indirect'] != ""){
$directIndirect = $_REQUEST["direct-indirect"];

$yearMakeModel = $_REQUEST["year-make-model"];
if (empty($yearMakeModel)) $yearMakeModel = "&nbsp;";
$purchasePrice = $_REQUEST["sale-price"];
$downPaymentPercent = $_REQUEST["down-payment"];
$dealerName = $_REQUEST["dealer-name"];
$dealerPhone = $_REQUEST["dealer-phone"];

$isDirect = true;
if ($directIndirect == "indirect") {
  $isDirect = false;
}

if (empty($dealerName)) {
  $dealerName = "Woodside Credit";
}

if (empty($dealerPhone)) {
  $dealerPhone = "800-717-5180";
}

$purchasePrice = str_replace(array('.00'), '' , $purchasePrice);
$purchasePrice = str_replace(array(',', '$'), '' , $purchasePrice);
$downPaymentPercent = str_replace(array('%', '.00'), '' , $downPaymentPercent);

$monthlyPayment = "";
$moneyFactor = 0;
$months = 0;

if(empty($purchasePrice)||empty($downPaymentPercent)) {

  echo ('<script type="text/javascript">document.location="/payment-card/"</script>');
  exit();
}

$purchasePriceNumber = intval($purchasePrice);
$downPaymentNumber = intval($purchasePriceNumber * ($downPaymentPercent / 100)); 
$loanAmountNumber = $purchasePriceNumber - $downPaymentNumber; 
$apr = "9.75";
    
    if($directIndirect == "direct"){
      $table= $wpdb->prefix ."direct_rates";
      $result= $wpdb->get_results("select * from $table");
    }else{
       $table= $wpdb->prefix .'indirect_rates';
       $result= $wpdb->get_results("select * from $table");
    }
    $purchase=[];
    foreach($result as $var){$purchase[$var->purchase_price]=$var;}
    if ($purchasePriceNumber > 0 && $purchasePriceNumber < 25000) {
        $apr = $purchase['10000-2499999']->rate;
        $moneyFactor =$purchase['10000-2499999']->payment_factor;
      // if ($isDirect) {
      //   $apr = 9.75;
      //   $moneyFactor = 0.01647;
      // }
      // else {
      //   $apr = 9.5;
      //   $moneyFactor = 0.01634;
      // }
      $months = 84;
    }
    else if ($purchasePriceNumber >= 25000 && $purchasePriceNumber < 50000) {
      $apr = $purchase['25000-4999999']->rate;
      $moneyFactor =$purchase['25000-4999999']->payment_factor;
      // if ($isDirect) {
      //   $apr = 8.5;
      //   $moneyFactor = 0.01439;
      // }
      // else {
      //   $apr = 8.25;
      //   $moneyFactor = 0.01426;       
      // }
      $months = 96;
    }
    else if ($purchasePriceNumber >= 50000 && $purchasePriceNumber < 100000) {
      $apr = $purchase['50000-9999999']->rate;
      $moneyFactor =$purchase['50000-9999999']->payment_factor;
      // if ($isDirect) {
      //   $apr = 8.25;
      //   $moneyFactor = 0.01226;
      // }
      // else {
      //   $apr = 7.99;
      //   $moneyFactor = 0.01213;        
      // }
      $months = 120;
    }
    else if ($purchasePriceNumber >= 100000 && $purchasePriceNumber < 200000) {
      $apr = $purchase['100000-19999999']->rate;
    
      $moneyFactor =$purchase['100000-19999999']->payment_factor;
      // if ($isDirect) {
      //   $apr = 8.25;
      //   $moneyFactor = 0.01096;
      // }
      // else {
      //   $apr = 8.25;
      //   $moneyFactor = 0.01096;        
      // }
      $months = 144;
    }
    else if ($purchasePriceNumber >= 200000 && $purchasePriceNumber < 300000) {
      $apr = $purchase['200000-29999999']->rate;
      $moneyFactor =$purchase['200000-29999999']->payment_factor;
      // if ($isDirect) {
      //   $apr = 8.25;
      //   $moneyFactor = 0.00970;
      // }
      // else {
      //   $apr = 8.25;
      //   $moneyFactor = 0.00970;        
      // }
      $months = 180;
    }
    else if ($purchasePriceNumber >= 300000) {
     $apr = $purchase['300000']->rate;
     $moneyFactor =$purchase['300000']->payment_factor;
      // if ($isDirect) {
      //   $apr = 8.25;
      //   $moneyFactor = 0.00970;
      // }
      // else {
      //   $apr = 7.99;
      //   $moneyFactor = 0.00955;        
      // }
      $months = 180;
    }

$monthlyPayment = "$" . number_format($loanAmountNumber * $moneyFactor, 2);
$purchasePrice = "$". number_format($purchasePriceNumber, 2);
$downPayment = "$".$downPaymentNumber;
$loanAmount = "$".$loanAmountNumber;

//echo '<script>alert("Purchase price: '.$purchasePriceNumber.', Down Payment: '.$downPaymentNumber.', Loan Amount: '.$loanAmountNumber.'");</script>';

echo '<html><head><link rel="stylesheet" type="text/css" media="all" href="https://www.woodsidecredit.com/wp-content/themes/theme2085/style.css"></head>
<body style="background:none;font-family:\'Lucida Sans Unicode\';padding:30px">';
echo '<div align="center">';
echo '<h3 style="font-size:42px;margin-bottom:0px">OWN THIS CAR FOR ONLY</h3>';
echo '';
echo '<div style="font-size:85px;line-height:1.8;color:#1B3F95;font-weight:bold;margin-top:0px;margin-bottom:0px;">'.strip_tags($monthlyPayment).'</div>';
echo '<div style="margin-left: 500px;font-size: 26px;margin-top: -50px;">per month<sup>*</sup></div>';
echo '<h3 style="font-size:32px;font-weight:bold;margin-bottom:0px;margin-top:0px">'.strip_tags($yearMakeModel).'</h3>';
echo '<div style="font-size:26px">Sale Price: <strong>'.strip_tags($purchasePrice).'</strong> with a '.strip_tags($downPaymentPercent).'% Down Payment</div>';
echo '<br/>';
echo '<div align="center"><img src="https://www.woodsidecredit.com/wp-content/uploads/2011/07/Woodside-Credit-Logo-New.png" style="width:495px" alt="Woodside Credit Logo"></div>';
echo '<div style="line-height:2.3;font-size:26px;margin-top:-26px;color: #999999;margin-left: 152px;margin-bottom:10px;">Lowest Payments in America<p style="font-size:20px; margin: 0px;color:#999999">www.woodsidecredit.com</p></div>';
echo '<div style="margin-top:15px;font-size:24px;font-weight:bold">Contact '.strip_tags($dealerName).' for more information: <br/>'.strip_tags($dealerPhone)  .'</div>';
echo '<div style="font-size:13px">*Loan approval and payments based OAC. Estimated payment amounts are based on a '. strip_tags($months). ' month term, '. $apr. '% APR, and '. strip_tags($downPaymentPercent). '% down payment</div>';
echo '<div style="font-size:11px">(Woodside Credit will also finance tax, title and license; not included in example).</div></div></body></html>';
}else{
  echo ('<script type="text/javascript">document.location="/payment-card/"</script>');
  exit();
}
?>