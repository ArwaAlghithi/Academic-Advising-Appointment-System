<!DOCTYPE html>
<html xmlns="www.w3.org/1999/XHTML">
<head>
    <title>Sign Up Page</title>
    <link rel="stylesheet" href="css/Style.css">
    <script src="js/StudentSignUpValid.js"></script>
</head>
<body>
    <?php include 'php/header.php'; ?>
    <br/><br/>
    <div class="card">
    <h1>Sign Up</h1>
    <form action="php/StSignupProcess.php" method="POST" onsubmit="return ValidateForm()"> 
        Enter Your Full Name: 
        <input type="text" name="name" id="name"/> <br/><br/>
        Enter Your ID: 
        <input type="text" name="ID" id="ID"/> <br/><br/>
        Enter Your Email: 
        <input type="Email" name="email" id="email"/> <br/><br/>
        Enter Your Phone Number: 
        <input type="text" name="number" id="number"/> <br/><br/>
        Enter Your Password: 
        <input type="Password" name="Password" id="Password"/><br/><br/>
        <input type="Submit" name="submit" class="submit"/> <br/><br/>
        Already have an account ? <a href="StudentPage.php" target="_blank" class="button"> Login</a> 
    </form>
</div>

    <?php include 'php/footer.php'; ?>

</body>
</html>