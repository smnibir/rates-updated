<?php
global $wpdb;
$table= $wpdb->prefix .'indirect_rates';
$result= $wpdb->get_results("select * from $table");
foreach($result as $var){
      $purchase[$var->purchase_price]=$var;
          
     }

$apr_first = $purchase['10000-2499999']->rate;
$apr_second = $purchase['25000-4999999']->rate;
$apr_third = $purchase['50000-9999999']->rate;
$apr_four = $purchase['100000-19999999']->rate;
$apr_fifth = $purchase['200000-29999999']->rate;
$apr_six = $purchase['300000']->rate;
    

  $dlrString = "";
  $alignString = "left";
  $sizeString = "0.8em";

  $background = $_REQUEST["background"];
  $font = $_REQUEST["font"];
  $dlr = $_REQUEST["dlr"];
  $align = $_REQUEST["align"];
  $size = $_REQUEST["size"];

  if (empty($background)) {
    $background = "fff";
  }

  if (empty($font)) {
    $font = "Arial";
  }

  if (!empty($dlr)) {
    $dlrString = "?dlr=" . $dlr;
  }

  if (!empty($align)) {
    if ($align == "left") {
      $alignString = "left";
    }
  }

  if (!empty($size)) {
    if ($size == "s") {
      $sizeString = "0.65em";
    }
    else if ($size == "l") {
      $sizeString = "1em";
    }
  }
?>
<style>
#paymentCalculatorTable tbody tr td { font-size: 16px !important;padding: 5px;font-weight: 500;border:0;}
#paymentCalculatorTable tbody tr td input {padding: 0; border: 2px solid #333;line-height: 1.3;}
table#paymentCalculatorTable {margin: 0;}
.payment_heading {
    font-size: 20px;
    margin: 5px 0;
    font-weight: 700;
    text-align: left;
}
.calculator_page { width: 100%; max-width: 450px;/*margin: 0 auto;*/font-family:"Arial";}
.calculator_logo img {
    max-width: 256px;
    width: 100% !important;
  /*  margin: 0 auto !important;*/
    display: block;
}.cal_text {
    font-size: 10px;
    font-weight: 600;
    line-height: 1.3;
    text-align: left;
}.cal_contact {
    font-size: 19px;
    margin-bottom: 15px;
    line-height: 1.2;
    font-weight: 700;
    text-align: left;
}
.cal_btn button {
    font-size: 16px;
    font-weight: 500;
    padding: 11px 15px;
    background-image: linear-gradient(to bottom,#26bbf0,#2678f0);
}
.calculator_logo {
    line-height: 1;
     text-align: left;
}
.cal-btn {
    display: flex;
    align-items: left;
    justify-content: left;
}
@media(max-width: 767px){
  #paymentCalculatorTable tbody tr td input {
    width: 200px;
  }
}
</style>
<script>
var interestRate = "8.99";
var apr = "8.99";

function calculatePayment() {
    var loanAmount = document.getElementById("loanAmount").value;
    var loanTerm = document.getElementById("loanTerm").value;
    if ((loanAmount == null) || (loanAmount.length == 0) || (loanTerm == null) || (loanTerm.length == 0)) {
      document.getElementById("monthlyPayment").innerHTML = "0.00";
    }
    else if (loanAmount < 10000) {
      document.getElementById("monthlyPayment").innerHTML = "0.00";
    }
    else {
      loanAmount = Number(loanAmount.replace(/[^0-9.]/g, ""));
      loanTerm = Number(loanTerm.replace(/[^0-9.]/g, ""));
      interestRateFraction = interestRate / 1200;
      var monthlyPayment = loanAmount * interestRateFraction / (1 - (Math.pow(1/(1 + interestRateFraction), loanTerm)));
      document.getElementById("monthlyPayment").innerHTML = monthlyPayment.toFixed(2);
      //alert("loanAmount = " + loanAmount + ", loanTerm = " + loanTerm + ", interestRate = " + interestRate);
    }
}

function testLoanAmount() {
  var loanAmount = document.getElementById("loanAmount").value;
  loanAmount = (loanAmount.replace(/[^0-9.]/g, ""));
  //alert("loanAmount="+loanAmount);
   
if ((loanAmount != null) && (loanAmount.length > 0)) {
    if ((loanAmount >= 10000) && (loanAmount < 25000)) {
      setLoanTerm("84");
      var rate='<?php echo $apr_first;?>';
      setInterestRate(rate);
     // setInterestRate("9.5");
    }
    else if ((loanAmount >= 25000) && (loanAmount < 50000)) {
      setLoanTerm("96");
      var rate='<?php echo $apr_second;?>';
       setInterestRate(rate);
      //setInterestRate("7.99");
    }
    else if ((loanAmount >= 50000) && (loanAmount < 100000)) {
      setLoanTerm("120");
        var rate='<?php echo $apr_third;?>';
       setInterestRate(rate);
      //setInterestRate("7.99");
    }
    else if ((loanAmount >= 100000) && (loanAmount < 200000)) {
      setLoanTerm("144");
        var rate='<?php echo $apr_four;?>';
       setInterestRate(rate);
      //setInterestRate("7.99");
    }
    else if ((loanAmount >= 200000) && (loanAmount < 300000)) {
      setLoanTerm("180");
        var rate='<?php echo $apr_fifth;?>';
       setInterestRate(rate);
       //setInterestRate("7.99");
    }   
    else if (loanAmount >= 300000) {
      setLoanTerm("180");
        var rate='<?php echo $apr_six;?>';
       setInterestRate(rate);
     // setInterestRate("7.99");
    }
    else {
      var rate='<?php echo $apr_first;?>';
       setInterestRate(rate);
      //setInterestRate("9.5");
    }
  }
  calculatePayment();
}

function setLoanTerm(newLoanTerm) {
  document.getElementById("loanTerm").value = newLoanTerm;
}

function setInterestRate(newInterestRate) {
  console.log(newInterestRate);
  interestRate = newInterestRate;
}
</script>


<div class="calculator_page"align="<?php echo($alignString) ?>">
<p class="payment_heading">Payment Calculator</p>

<table id="paymentCalculatorTable" border="0">
  <tr><td style="font-size:1.25rem">Loan Amount ($)</td><td align="right"><input type="text" id="loanAmount" name="loan" data-attr="" onkeyup="testLoanAmount()" onblur="testLoanAmount()" style="font-size:1.25rem"></td></tr>
  <tr><td style="font-size:1.25rem;padding-right:40px">Term (months)</td><td align="right"><input type="text" id="loanTerm" name="months" onkeyup="calculatePayment()" onblur="calculatePayment()" value="144" style="font-size:1.25rem"></td></tr>
  <tr><td colspan="2" align="<?php echo($alignString) ?>"></tr>
</table>
<p class="payment_heading" >Lowest Monthly Payment: <span class="paymentAmount">$</span><span id="monthlyPayment" class="paymentAmount">0.00</span></p>

<br/>
<div class="cal-btn">
  <a href="https://www.woodsidecredit.com/apply<?php echo $dlrString ?>" class="cal_btn"><button>Apply Now</button></a>&nbsp;&nbsp;or&nbsp;&nbsp;
  <a href="https://www.woodsidecredit.com/quick-quote<?php echo $dlrString ?>" class="cal_btn"><button>Learn More</button></a>
</div><br>
<div class="calculator_logo"align="<?php echo($alignString) ?>"><img src="https://www.woodsidecredit.com/wp-content/uploads/2011/07/Woodside-Credit-Logo-New.png" style="width:20rem" alt="Woodside Credit Logo"><br/><br/></div>

<div class="cal_contact">Contact Woodside Credit for more information: <br/>800-717-5180 | www.woodsidecredit.com</div>
<!-- <div style="font-size:0.85rem;margin-top:20px;max-width:30rem">Example Payments:
Monthly payment of $495.46 based on a purchase price of $50,000.00 with 20% down and 8.48% APR financing for 120 months. Monthly payment of $881.30 based on a purchase price of $100,000.00 with 20% down and 8.35% APR financing for 144 months. Monthly payment of $1,556.06 based on a purchase price of $200,000.00 with 20% down and 8.29% APR financing for 180 months. Rates and terms are subject to change. TT&L may also be financed. Not all applicants will qualify.</div>
 -->
<div class="cal_text">
Monthly payment of $511.49 based on a purchase price of $50,000 with 20% down and 9.22% APR financing for 120 months. Monthly payment of $914.47 based on a purchase price of $100,000 with 20% down and 9.09% APR financing for 144 months. Monthly payment of $1,625.88 based on a purchase price of $200,000 with 20% down and 9.03% APR financing for 180 months. Rate with optional AutoPay (ACH Debit) discount. AutoPay discount is only available prior to loan funding. Rates without AutoPay discount are 0.50% higher. Best rates are available for credit scores of 700 and above. TT&L may also be financed. Not all applicants will qualify. Rates and terms are subject to change without notice.
</div>
</div>

