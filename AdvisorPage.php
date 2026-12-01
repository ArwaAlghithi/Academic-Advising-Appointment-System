<!DOCTYPE html>
<html xmlns="www.w3.org/1999/XHTML">
<head>
    <title>Log In Page</title>
    <link rel="stylesheet" href="css/Style.css">
    <script src="js/AdvisorLoginValid.js"></script>
</head>
<body>
    <?php include 'php/header.php'; ?>
    <br/><br/>
    <div class="card">
        <h1>Advisor Login Page</h1>
        <form action="php/AdLoginProcess.php" method="POST" onsubmit="return ValidateForm()">
            Enter Your Email: 
            <input type="email" name="email" id="email"/> <br/><br/>
            Enter Your Password: 
            <input type="Password" name="Password" id="Password"/><br/><br/>
            <input type="Submit" name="submit" value="Log In" class="submit"/> <br/><br/>
            Don't have an account ? <a href="AdvisorSignUp.php" target="_blank" class="button"> Sign up</a> </br></br> 
            
        </form>
    </div>


    <?php include 'php/footer.php'; ?>

</body>
</html>