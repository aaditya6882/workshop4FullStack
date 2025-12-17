<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Registration Form</title>
	<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f0f0f0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

form {
    background-color: #fff;
    padding: 20px 25px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    width: 300px;
}

label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 8px;
    margin-bottom: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

button[type="submit"] {
    width: 100%;
    padding: 10px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

button[type="submit"]:hover {
    background-color: #0056b3;
}

p {
    margin: 5px 0;
}

p[style*="color:red"] {
    color: red;
}

p[style*="color:green"] {
    color: green;
}
</style>
</head>
<body>
<?php  
$name="";
$email="";
$password="";
$confirmPassword="";
$errors = ["name"=>"", "email"=>"", "password"=>"", "cpassword"=>""];
$success="";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	if(empty($_POST["name"])){
		$errors["name"] = "Name is required";
	} else {
		$name = $_POST["name"];
	}
	if(empty($_POST["email"])){
		$errors["email"] = "Email is required";
	} else {
		$email = $_POST["email"];
	}
	if(empty($_POST["password"])){
		$errors["password"] = "Password is required";
	} else {
		$password = $_POST["password"];
		if(strlen($password) < 8){
			$errors["password"] = "Password must be at least 8 characters";
		}
		if(!preg_match('/[!@#$%^&*(),.?":{}|<]>/', $password)){
			$errors["password"] = "Password must contain at least one special character";
		}
	}
	if(empty($_POST["cpassword"])){
		$errors["cpassword"] = "Please confirm your password";
	} else {
		$confirmPassword = $_POST["cpassword"];
		if($password !== $confirmPassword){
			$errors["cpassword"] = "Passwords do not match";
		}
	}

	if(!array_filter($errors)){
		$jsonData = file_get_contents("users.json");
		$users = json_decode($jsonData, true);
		if(!is_array($users)) {
			$users = [];
		}
		foreach($users as $u){
			if($u["email"] === $email){
				$errors["email"] = "Email is already registered. Please use another email";
				break;
			}
		}

		if(!array_filter($errors)){
			$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
			$newUser = ["name"=>$name, "email"=>$email, "password"=>$hashedPassword];
			$users[] = $newUser;
			$write = file_put_contents("users.json", json_encode($users, JSON_PRETTY_PRINT));
			if($write !== false){
				$success = "User registered successfully!";
				$name = $email = $password = $confirmPassword = "";
			} else {
				$errors["email"] = "Error writing to users.json";
			}
		}
	}
}
?>
<p style="color:green;"><?= $success ?></p>
<form method="post">
	<label>Name:</label>
	<input type="text" name="name" value="<?= htmlspecialchars($name) ?>">	
	<p style="color:red;"><?= $errors["name"] ?></p>
	<label>Email:</label>
	<input type="email" name="email" value="<?= htmlspecialchars($email) ?>">
	<p style="color:red;"><?= $errors["email"] ?></p>
	<label>Password:</label>
	<input type="password" name="password" value="<?= htmlspecialchars($password) ?>">
	<p style="color:red;"><?= $errors["password"] ?></p>
	<label>Confirm Password:</label>
	<input type="password" name="cpassword" value="<?= htmlspecialchars($confirmPassword) ?>">
	<p style="color:red;"><?= $errors["cpassword"] ?></p>
	<button type="submit">Submit</button>
</form>
</body>
</html>
