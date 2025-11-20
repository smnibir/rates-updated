<?php 
global $wpdb;
$table= $wpdb->prefix .'indirect_rates';
$sql = "SELECT * FROM $table";
$results = $wpdb->get_results($sql);
?>

<h2>InDirect Rates</h2>

<table class="rates">
  <tr>
    <th>Loan Term</th>
    <th>Rates(%)</th>
    <th>Purchase Price</th>
    <th>Payment Factor</th>
    <th>Action</th>
  </tr>
  <?php  foreach( $results as $result ){ ?>
  <tr>
    <td><?php echo $result->loan_term;?></td>
    <td><input type="number" size="20" class="rates" name="rates" value="<?php echo $result->rate;?>">%</td>
    <td><?php echo $result->purchase_price;?></td>
    <input type="hidden" name="purchase_price" class="purchase_price" value="<?php echo $result->purchase_price;?>" />
    <td><input type="text" class="payment_factor" name="payment_factor" value="<?php echo $result->payment_factor;?>"></td>
    <td><button class="update" data-table="<?php echo $table; ?>" data-id="<?php echo $result->id;?>" >Update</button></td>
  </tr>
  <?php } ?>
</table>

</body>
</html>

