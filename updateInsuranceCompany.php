
<?php 
include('config.php'); 
//include('head.php'); 
?>



<form method="post" action="">
<select name='company'>
<?php
$q = "select * from insurancecompany";
$results = mysqli_query($conn, $q);
while($row = mysqli_fetch_assoc($results)){
	echo "<option value=$row[cid]>";
	echo $row['cname'];
	echo "</option>";
}

?>
</select>
<input type="text" name="cn" />
<input type="submit" name="u" value="Update Company"/>
<input type="submit" name="show" value="Show all companies" />
</form>


<?php

if(isset($_POST['u'])){
	$q = "update insurancecompany set cname = '$_POST[cn]' where cid = '$_POST[company]'";
	$results = mysqli_query($conn, $q);
	if(mysqli_affected_rows($conn) > 0)
		echo "1 row has been updated successfully!!!!!!";	
}

if(isset($_POST['show'])){
	$q = "select * from insurancecompany";
	$results = mysqli_query($conn, $q);
	echo "<table>";
	while($row = mysqli_fetch_assoc($results)){
		echo "<tr><td>";
		echo $row['cname'];
		echo "</td></tr>";
	}
	echo "</table>";
}
?>