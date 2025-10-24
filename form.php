<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <title>Document</title>
	<link rel="stylesheet" href="style.css">
</head>

<?php
	include('conn.php');
	if (isset($_POST['submit'])) {
		$name=$_POST['name'];
		$email=$_POST['email'];
		$password=$_POST['password'];
		$role=$_POST['role'];
		$insert="INSERT INTO users VALUES ('','$name','$email','$password','$role')";
		$sql=mysqli_query($conn,$insert);
		if (!$sql) {
			echo "Error:".mysqli_error($conn);
		}
		else {
			echo"inserted successfully";
		}
	}
	?>
<body>
    

    <div class="container" id="container">
        <div class="form-container sign-up-container">
            <form action="" method="post">
                <h1>Create Account</h1>
                <div class="social-container">
                    <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                   
                    <a href="#" class="social"><i class="fab fa-linkedin-in"></i></a>
                </div>
                <input type="text" placeholder="Name" name="name"  />
                <input type="email" placeholder="Email" name="email" />
                <input type="password" placeholder="Password" name ="password" />
				<select name="role" id="">
					<option value="option 1" disabled>select role</option>
					<option value="student" >student</option>
					<option value="teacher" >teacher</option>
				</select>
                <button type="submit" name="submit">Sign Up</button>
            </form>
        </div>
		<?php
                

				include 'conn.php';
				if(isset($_POST['login'])){
					$email=$_POST['email'];
					$password=$_POST['password'];
					$select="SELECT * FROM users WHERE email='$email' AND password='$password'";
					$query=mysqli_query($conn,$select);
					$user=mysqli_fetch_assoc($query);
					if ($user) {
						$_SESSION['id']=$user['id'];
						$_SESSION['role']=$role['role'];
					
					if ($user['role']=='admin') {
						header("location:admin.php");
					}
					else if($user['role']=='student'){
						header('location:student.php');
					}
					else if($user['role']=='teacher'){
						header('location:teacher.php');
					}
					
					
					else {
						echo "invalid user";
					}
				}
				}?>
        <div class="form-container sign-in-container">
            <form action="#" method="post">
				
				 
                 <h1>Sign in</h1>
                 <div class="social-container">
                    <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                    
                    <a href="#" class="social"><i class="fab fa-linkedin-i n"></i></a>
                </div>
                <span>or use your account</span>
                <input type="email" placeholder="Email" name="email"/>
                <input type="password" placeholder="Password" name="password" />
                <a href="#">Forgot your password?</a>
                <button type="submit" name ="login">Sign In</button>
            </form>
        </div>
        <div class="overlay-container"> 
             <div class="overlay">
                <div class="over lay-panel overlay-left">
                    <h1>Welcome Back!</h1>
                     <p>To keep connected with us please login with your personal info</p>
                    <button class="ghost" id="signIn">Sign In</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>Hello, Fri end!</h1>
                     <p>Enter your personal details and start journey with us</p>
                    <button class="ghost" id="signUp">Sign Up</button>
                </div>
            </div>
        </div> 
		 
    </div>
    <div>
			<footer>
				<p style="color:white; font-weight 700px;">copyright:&copy; legend group4</p>
			</footer>
		</div>
    

    <script> 
        const signUpButton = document.getElementById('signUp');
const signInButton = document.getElementById('signIn'); 
const container = document.getElementById('container');

signUpButton.addEventListener('click', () => {
	container.classList.add("right-panel-active"); 
}); 

signInButton.addEventListener('click', () => {
	container.classList.remove("right-panel-active");
});
    </script>
    </body>
</html>                                                        