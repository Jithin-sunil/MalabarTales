<option>...Select...</option>
<?php
 include("../Connection/Connection.php");
 $sel = "select * from tbl_localplace where place_id=".$_GET["did"];
 $row = $Con->query($sel);
 while($data = $row->fetch_assoc())
 {
	 ?>
	 <option  value="<?php echo $data['localplace_id'] ?>"><?php echo $data['localplace_name']?></option> 
	 <?php
}
 ?>