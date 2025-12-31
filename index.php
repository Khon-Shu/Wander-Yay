<?php
session_start();
require_once('config.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <!-- login page -->
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="x-icon" href="images/logo.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page</title>
    <link rel="stylesheet" type="text/css" href="css/login.css">
</head>
<body>
    <div>
        <?php
        if ( isset($_GET["success"])==1){ ?>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script type="text/javascript">
        $(function(){
            Swal.fire({
                'title': 'Successful',
                'text': 'Successfully registered.',
                'icon': 'success'
            });
        });
        </script>
        <?php } ?>

        
        <?php
            if(isset($_POST['create'])){
                $username=$_POST['username'];
                $password=$_POST['password']; 

                $sql="Select username, password, admin from login where username=:username";
                $stmt=$db->prepare($sql);
                $stmt->bindParam(":username",$username,PDO::PARAM_STR);
                $stmt->execute();
                $result=$stmt->fetchAll(PDO::FETCH_OBJ);
                
                if($stmt->rowCount()> 0){
                    if (password_verify($password, $result[0]->password)) {
                        if( $result[0]->admin == 0){   
                            $_SESSION['login']=$_POST['username'];
                            echo "<script>window.location.href='Home.php'</script>";
                        }elseif($result[0]->admin == 1){
                            $_SESSION['admin']=$_POST['username'];
                            echo "<script>window.location.href='adminPanel/admin.php'</script>";
                        }
                    }else{
                            echo "<script>alert('username or password incorrect')</script>";
                    }
                }else{
                    echo "<script>alert('Invalid username or password')</script>";
                }
            }
        ?>
    </div>

    <div class="container">
        <div class="loginbody">
            <form method="post">
                <h1>Login</h1>
                <div class="input_box">
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="input_box">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn" name="create">Login</button>

                <div class="register_link">
                    <p>Don't have an account?
                    <a href="signup.php">Register</a>
                    </p>
                </div>
            </form>       
        </div>
    </div>
</body>
</html>