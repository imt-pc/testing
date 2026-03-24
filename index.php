<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<script src="https://accounts.google.com/gsi/client" async defer></script>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Auth System</title>
<link rel="stylesheet" href="design.css">
</head>
<body>

<div class="auth-container">

    <!-- LEFT IMAGE PANEL -->
    <div class="left-panel">
        <!-- 🔁 CHANGE THIS IMAGE -->
        <img src="VID.gif" alt="cover">

        <div class="overlay-text">
        </div>
    </div>

    <!-- RIGHT FORM PANEL -->
    <div class="right-panel">

        <h1>Create an account</h1>
        <p class="subtitle">Already have an account? <a href="login.php">Log in</a></p>

        <form action="auth.php" method="POST">
            <input type="hidden" name="action" value="register">

            <div class="name-row">
                <input type="text" name="firstname" placeholder="First name" required>
                <input type="text" name="lastname" placeholder="Last name" required>
            </div>

            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Enter your password" required>

            <div class="checkbox-container">
             <input type="checkbox" id="terms" required>
             <label for="terms">
               I agree to the <a href="#">Terms & Conditions</a>
            </label>
            </div>
            
            <button type="submit" class="primary-btn">Create account</button>
            <div class="socials">
    
            <!-- GOOGLE -->
            <div id="g_id_onload"
            data-client_id="576921749743-1jk22i8sne5vjvdtnfn8p3bib66cd3sg.apps.googleusercontent.com"
            data-callback="handleCredentialResponse">
            </div>

            <div class="g_id_signin"
                data-type="standard"
                data-size="large"
                data-theme="outline"
                data-width="100%">
            </div>

                <!-- FACEBOOK -->
            <button type="button" class="facebook-btn" onclick="fbLogin()">
                Continue with Facebook
            </button>
</div>
        </form>

    </div>

</div>
<script>
    
window.fbAsyncInit = function() {
    FB.init({
        appId      : '2681414338892565',
        cookie     : true,
        xfbml      : true,
        version    : 'v19.0'
    });
};

(function(d, s, id){
    var js, fjs = d.getElementsByTagName(s)[0];
    if (d.getElementById(id)) return;
    js = d.createElement(s); js.id = id;
    js.src = "https://connect.facebook.net/en_US/sdk.js";
    fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));
</script>

<script>
function fbLogin() {
    FB.login(function(response) {
        if (response.authResponse) {

            FB.api('/me', {fields: 'name,email'}, function(user) {

                fetch("facebook_auth.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify(user)
                })
                .then(res => res.text())
                .then(() => {
                    window.location.href = "index.php";
                });

            });

        } else {
            alert("Facebook login failed");
        }
    }, {scope: 'email'});
}
</script>

</body>
</html>