<!DOCTYPE html>
<html>
<?php 
include('head.php'); 
include('config.php'); 
?>
<body>
<?php
$flag = 0;

function checkPasswords($str1, $str2){
	if($str1==$str2)
		return 1;
	return 2;
}

if(isset($_POST['s'])){
	global $flag;
	$flag = checkPasswords($_POST['psw'], $_POST['psw-repeat']);
	if($flag == 1){
		
		$q = "INSERT INTO `profile` (`pname`, `nid`, `phone`, `email`, `dob`, `insurance`, `notes`) VALUES ('$_POST[name]', '$_POST[nid]', '$_POST[phone]', '$_POST[email]', '$_POST[dob]', '$_POST[ins]', '$_POST[notes]');";
		$results = mysqli_query($conn, $q);
		
		$pass = md5($_POST['psw']);
		
		$q = "insert into login(email, password, md5password) values ('$_POST[email]', '$_POST[psw]', '$pass' )";
		$results = mysqli_query($conn, $q);
		}
}
?>
<form method="post" action="">
  <div class="container">
    <h1>Register</h1>
    <p>Please fill in this form to create an account.</p>
    <hr>

	<label for="name"><b>Name</b></label>
    <input type="text" placeholder="Enter Name" name="name" id="name" required>
	
	<label for="nid"><b>National ID</b></label>
    <input type="text" placeholder="Enter National ID" name="nid" id="nid" required>
	
	<label for="phone"><b>Phone</b></label>
    <input type="text" placeholder="Enter Phone No." name="phone" id="phone" required>
	
	<label for="dob"><b>Date of Birth</b></label>
    <input type="date" placeholder="Enter Birth Date" name="dob" id="dob" required>
	<br/><br/>
	<label for="email"><b>Email</b></label>
    <input type="text" placeholder="Enter Email" name="email" id="email" required>

	<?php if($flag==2) echo "Passwords do not match"; ?>
    <label for="psw"><b>Password</b></label>
    <input type="password" placeholder="Enter Password" name="psw" id="psw" required>

	<?php if($flag==2) echo "Passwords do not match"; ?>
    <label for="psw-repeat"><b>Repeat Password</b></label>
    <input type="password" placeholder="Repeat Password" name="psw-repeat" id="psw-repeat" required>
	
	<br/><br/>
	<label for="ins"><b>Insurance Company</b></label>
    <select name="ins" id="ins">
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
	<br/><br/>
	
	<label for="notes"><b>Notes</b></label><br/>
    <textarea cols="80" rows="10" placeholder="Enter Your Notes" name="notes" id="notes"></textarea>
	
    <hr>
    <p>By creating an account you agree to our <a href="#">Terms & Privacy</a>.</p>

    <button type="submit" class="registerbtn" name="s">Register</button>
  </div>
  
  <div class="container signin">
    <p>Already have an account? <a href="login.php">Sign in</a>.</p>
  </div>
</form>

</body>
</html>
