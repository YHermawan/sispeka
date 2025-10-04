<?php 
if (isset($_GET['aksi'])) {
  if ($_GET['aksi']=='login') {
    session_start();
    include 'assets/conn/config.php';

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM tbl_akun WHERE username ='$username' AND password ='$password'");
    $check = mysqli_num_rows ($query);

    if ($check > 0) {
      $data = mysqli_fetch_assoc($query);
      if ($data['level']=='admin') {
        $_SESSION['$username']=$username;
        header("location:admin/index.php");

      }
      }else{
        header("location:index.php?pesan=gagal");
    }
    }
  }
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    
    <!-- Google font -->

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="assets/js/login.js"></script>
    <link rel="stylesheet" href="assets/css/login.css">

    <title>Login</title>
    
  </head>
  <body>
    <div class="container">
      <?php 
      if (isset($_GET['pesan'])) {
        if ($_GET['pesan']=='gagal') {
          echo "<div style='margin-bottom:-1px'; class='alert alert-danger' role='alert'>Login gagal, silahkan cek username dan password</div>";
        }
      }
       ?>

    </div>

    <section class="login d-flex">
      <div class="login-left w-50 h-100">
        <div class="row justify-content-center align-items-center h-100">
        <div class="col-6">
          <div class="header">
            <h1>S I S P E K A</h1>
            <p>Employee Performance Appraisal System</p>
            </div>
            <form action="index.php?aksi=login" method="post" enctype="multipart/form-data">
            <div class="content1 mt-3">             
              <div class="user-login">
                <div class="fa-solid fa-user"></div>
              </div>
              <input id="login-username" type="text" placeholder="Enter Username" name="username">
            </div>
            <div class="content mt-3">             
              <div class="pass-lock">
                <div class="fa-solid fa-lock"></div>
              </div>
              <input type="password" name="password" placeholder="Enter Password">
              <span class="show-hide"><i class="fa-solid fa-eye"></i></span>
            </div>
            <a href="#" class="text-decoration-none text-center">Lupa Password?</a>
            <div class="d-grid">
            <button class="btn btn-primary btn-dark" type="submit" value="LOGIN">LOGIN</button>
            </div>
            </form>
            <!-- <input type="submit" class="btn btn-dark align-items-center" value="LOGIN"> -->
            
          </div>
        </div>
        
      </div>

      <div class="login-right w-50 h-100">
        <div id="carouselExampleControlsNoTouching" class="carousel slide" data-bs-touch="false" data-bs-interval="false">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="assets/img/appraisal.png" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
              <img src="#" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
              <img src="#" class="d-block w-100" alt="...">
              <div class="carousel-caption d-none d-md-block">
                <h5>First slide label</h5>
                <p>Some representative placeholder content for the first slide.</p>
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControlsNoTouching" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControlsNoTouching" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
          </section>

          <script>
            const password = document.querySelector("input");
            const btn_show = document.querySelector("i");
            btn_show.addEventListener("click", function(){
              if(password.type === "password") {
                password.type = "text";
                btn_show.classList.add("hide");
              } else {
                password.type = "password";
                btn_show.classList.remove("hide");
              }
            })
          </script>

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
  </body>
</html>