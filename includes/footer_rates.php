<?php

global $wpdb;
$table= $wpdb->prefix .'footer';
$result= $wpdb->get_row("select * from $table");

?>
<div class="row">
	 <div class="col">
	  <h1>Footer Text</h1>
	  <form action="" method="POST">
	   	<textarea rows="20" cols="150"  name="footer_text" class="footer_text"><?php echo $result->text;?></textarea> 
	 <!--  	<input type="text" value="<?php echo $result->text;?>" name="footer_text"  class="footer_text" size="100"> -->
	   <button type="button" class="update_footer">Save</button>
	  </form>
	 </div>

</div>