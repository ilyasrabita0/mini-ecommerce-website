<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="signup_css.css">
</head>
<body>
    <?php
        include '../connexion.php';

        if (isset($_POST['valider'])) {
        $name     = trim($_POST['name']);
        $email    = trim($_POST['email']);
        $password = trim($_POST['password']);
        $phone    = trim($_POST['phone']);
        $city     = trim($_POST['city']);
        $role = trim($_POST['role']);

    if (!empty($name) && !empty($email) && !empty($password) && !empty($phone) && !empty($city) && !empty($role)) {

        $sql = "INSERT INTO users (name, email, password, phone, city,role)
        VALUES (?, ?, ?, ?, ?,?)";

        $requete = $pdo->prepare($sql);
        $requete->execute([$name,$email,$password,$phone,$city,$role]);

        header("Location:../login/login.php");

    } else {
        header("Location:signup.php?error=Please fill in all fields");
    }
}
?>

    <!-- Main Card Container centered like login.webp -->
    <div class="auth-card">
        <div class="form-container">
            <p class="subtitle">Please enter your details</p>
            <h1 class="title">Create account</h1>
            
            <!-- Form pointing to your signup processing script -->
            <form action="<?=$_SERVER['PHP_SELF']?>" method="POST">
                
                <!-- Full Name Input -->
                <div class="input-group">
                    <input type="text" name="name" placeholder="Full name" >
                </div>

                <!-- Email Address Input -->
                <div class="input-group">
                    <input type="email" name="email" placeholder="Email address" >
                </div>
                
                <!-- Password Input -->
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" >
                </div>

                <!-- Phone Number Input -->
                <div class="input-group">
                    <input type="tel" name="phone" placeholder="Phone number" >
                </div>

                <!-- City Input -->
                <div class="input-group">
                    <input type="text" name="city" placeholder="City" >
                </div>

                <!-- role Input -->
                <div class="input-group">
                    <select name="role" id="role">
                        <option value="customer">customer</option>
                        <option value="admin">admin</option>
                    </select>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="btn-primary" name="valider">Sign up</button>
            </form>
            
            <p class="switch-form-text">
                Already have an account? <a href="../login/login.php">Sign in</a>
            </p>
            <?php
                $error = $_GET['error']??"";
                if(isset($error)){
                    echo "<p class='error'>".$error."</p>";
                }
            ?>
        </div>
    </div>

</body>
</html>