
<?php 
include('config.php'); 
?>



<form method="post" action="">
<input type="text" name="cname" />
<input type="submit" name="add" value="Add Company"/>
<input type="submit" name="show" value="Show all companies" />
</form>


<?php

if(isset($_POST['add'])){
	$q = "INSERT INTO insurancecompany(cname) VALUES ('$_POST[cname]')";
	$result = mysqli_query($conn, $q);
	echo mysqli_affected_rows($conn) . " rows affected";
}elseif(isset($_POST['show'])){
	$q = "select * from insurancecompany";
	$res = mysqli_query($conn, $q);
	echo "<table>";
	echo "<tr><th>Company Name</th></tr>";
	while(($row = mysqli_fetch_assoc($res))){
		echo "<tr>";
		echo "<td>$row[cname]</td>";
		echo "</tr>";
	}
	echo "</table>";
}
mysqli_close($conn);

?>