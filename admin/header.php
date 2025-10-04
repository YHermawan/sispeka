<?php
session_start();
include '../assets/conn/config.php';
include '../assets/conn/check.php';
?>


<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/header.css">
    <link rel="stylesheet" href="/css/chart.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    


    <title>E.P.A.S</title>
  </head>
  <body>
    
    <div class="sidebar">
        <div class="logo-details">
            <i class="fa-brands fa-elementor"></i>
            <span class="logo-name text-white">E.P.A.S</span>
        </div>
        <ul class="nav-links">
            <li>
                <a href="dashboard.html">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span class="link_name">Dashboard</span>
                </a>
                <ul class="sub-menu blank">
                    <li><a class="link_name" href="#">Dashboard</a></li>
                </ul>
            </li>
            <li>
                <a href="/pages/hrd/profile/profile.html">
                    <i class="fa-solid fa-user"></i>
                    <span class="link_name">Profile</span>
                </a>
                <ul class="sub-menu blank">
                    <li><a class="link_name" href="#">Profile</a></li>
                </ul>
            </li>
            <li>
                <div class="iocn-link">
                    <a href="/pages/hrd/employee/employee.html">
                        <i class="fa-solid fa-users"></i>
                        <span class="link_name">Employee</span>
                    </a>
                    <i class="fa-solid fa-chevron-down arrow"></i>
                </div>
                <ul class="sub-menu">
                    <li><a class="link_name" href="#">Employee</a></li>                    
                    <li><a href="../employee/daftarkaryawan/daftarkaryawan.php">Daftar Karyawan</a></li>
                    <li><a href="#">Kehadiran</a></li>
                    <li><a href="#">Penilaian</a></li>
                </ul>
            </li>
            <li>
                <div class="iocn-link">
                    <a href="/pages/hrd/project/project.html">
                        <i class="fa-solid fa-business-time"></i>
                        <span class="link_name">Project</span>
                    </a>
                    <i class="fa-solid fa-chevron-down arrow"></i>
                </div>
                <ul class="sub-menu">
                    <li><a class="link_name" href="#">Project</a></li>
                    <li><a href="#">Pemberkasan</a></li>
                    <li><a href="#">Alihmedia</a></li>
                </ul>
            </li>
            <li>
                <a href="/pages/hrd/setting/setting.html">
                    <i class="fa-solid fa-gears"></i>
                    <span class="link_name">Setting</span>
                </a>
                <ul class="sub-menu blank">
                    <li><a class="link_name" href="#">Setting</a></li>
                </ul>
            </li>
        </ul>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
          <a class="navbar-brand" href="#"><i class="fa-solid fa-grip-lines"></i></a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
            <form class="d-flex">
              <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
              <button class="btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
            <i class="fa-solid fa-bell" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Notifikasi"></i>
        <i class="fa-solid fa-envelope-open-text" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Pesan Masuk"></i>
        <i class="fa-solid fa-arrow-right-from-bracket" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Log Out"></i>
          </div>
        </div>
      </nav>

    <section class="home-section">
       <div class="container-fluid">
        <div class="col-md-10">
            <h3><i class="fa-solid fa-gauge-high me-2 mt-2"></i>Dashboard</h3><hr>
        </div>
       </div>

        <div class="main">
            <div class="cards">
                <div class="card">
                    <div class="card-content">
                        <div class="number">125</div>
                        <div class="card-name">Employee</div>
                    </div>
                    <div class="card-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <div class="card">
                    <div class="card-content">
                        <div class="number">7500</div>
                        <div class="card-name">Pemberkasan</div>
                    </div>
                    <div class="card-icon">
                        <i class="fa-solid fa-box-archive"></i>
                    </div>
                </div>
                <div class="card">
                    <div class="card-content">
                        <div class="number">7500</div>
                        <div class="card-name">Alihmedia</div>
                    </div>
                    <div class="card-icon">
                        <i class="fa-solid fa-laptop-file"></i>
                    </div>
                </div>
                <div class="card">
                    <div class="card-content">
                        <div class="number">0%</div>
                        <div class="card-name">Progress</div>
                    </div>
                    <div class="card-icon">
                        <i class="fa-solid fa-bars-progress"></i>
                    </div>
                </div>
        </div>          
        </div>

        <div class="contianer-fluid">
            <div class="row">
                <div class="col-sm-7 ms-2">
                  <div class="card">
                    <div class="card-body">
                      <h5 class="card-title">Earning (12 Months)</h5>
                      <div><canvas id="lineChart"></canvas></div>                 
                      <a href="#" class="btn btn-primary">Go somewhere</a>
                    </div>
                  </div>                  
                </div>
                
                <div class="col-sm-4">
                  <div class="card">
                    <div class="card-body">
                      <h5 class="card-title">Employees</h5>
                      <div><canvas id="myChart"></canvas></div>
                      <a href="#" class="btn btn-primary">Go somewhere</a>
                    </div>
                  </div>
                </div>
              </div>
        </div>
        
    </section>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="/js/chartline.js"></script>
    <script src="/js/chartdoughnut.js"></script>

    <script>
        let arrow = document.querySelectorAll(".arrow");
                for (var i = 0; i < arrow.length; i++) {
            arrow[i].addEventListener("click", (e)=>{
            let arrowParent = e.target.parentElement.parentElement;
            
            arrowParent.classList.toggle("showMenu");
            });
        }
        let sidebar = document.querySelector(".sidebar");
        let sidebarBtn = document.querySelector(".fa-grip-lines");
        console.log(sidebarBtn);   
        sidebarBtn.addEventListener("click", ()=>{
        sidebar.classList.toggle("close");
        })  ;            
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