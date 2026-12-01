<!DOCTYPE html>
<html xmlns="www.w3.org/1999/XHTML">
<head>
    <title>Log In Page</title>
    <link rel="stylesheet" href="css/Style.css">
    <script src="js/StudentLoginValid.js"></script>
</head>
<body>
    <?php include 'php/header.php'; ?>
    <br/><br/>
    <div class="card">
        <h1> Login </h1>
        <form action="php/StLoginProcess.php" method="POST" onsubmit="return ValidateForm()">
            Enter Your ID: 
            <input type="text" name="ID" id="ID"/> <br/><br/>
            Enter Your Password: 
            <input type="Password" name="Password" id="Password"/><br/><br/>
            <span style="font-size: smaller;">Don't have an account ? </span> <a href="StudentSignUp.php" target="_blank" class="button" style="font-size: smaller;"> Sign up</a><br/><br/>
            <input type="Submit" name="Login" value="Login" class="submit"/> <br/><br/>
            
        </form>    
    </div> 

    <?php include 'php/footer.php'; ?>
</body>
</html>