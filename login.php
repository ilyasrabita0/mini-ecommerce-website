<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="login_css.css">
</head>
<body>
    <?php 
        require '../connexion.php';
        if (isset($_POST['valider'])){
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);
            if(empty($email) or empty($password)){
                header("Location:login.php?error=Please fill in all fields");
            }
            else {
                try {
                    $requete = $pdo->prepare("select * from users where email= ? and password= ?");
                    $requete->execute([$email,$password]);
                    $user = $requete->fetch();
                    if ($user) {
                            session_start();
                            $_SESSION['id']   = $user['id'];
                            $_SESSION['name'] = $user['name'];
                            $_SESSION['role'] = $user['role'];
                            if($user['role']=="customer"){
                                header("Location: ../homepage.php");
                            }else{
                                header("Location: ../dashboard.php");
                            }
                            exit;
                    } else {
                        header("Location:?error=Invalid email or password");
                    }

                } catch (PDOException $e) {
                    echo "An error occurred: " . $e->getMessage();
                }
            }
        }
?>
    <div class="auth-card">
        <div class="form-container">
            <p class="subtitle">Please enter your details</p>
            <h1 class="title">Welcome back</h1>
            
            <form action="<?=$_SERVER['PHP_SELF']?>" method="POST">
                <!-- Email Input -->
                <div class="input-group">
                    <input type="email" name="email" placeholder="Email address" >
                </div>
                
                <!-- Password Input -->
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" >
                </div>
                
                <!-- Sign In Button -->
                <button type="submit" class="btn-primary" name="valider">Sign in</button>
            </form>
            
            <p class="switch-form-text">
                Don't have an account? <a href="../signup/signup.php">Sign up</a>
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