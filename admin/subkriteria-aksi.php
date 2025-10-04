<?php
require '../assets/conn/config.php';
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    

    <title>Subkriteria</title>
  </head>
  <body>
    
    <div class="sidebar">
        <div class="logo-details">
            <i class="fa-brands fa-elementor"></i>
            <span class="logo-name text-white">E.P.A.S</span>
        </div>
        <ul class="nav-links">
            <li>
                <a href="../../dashboard/dashboard.html">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span class="link_name">Dashboard</span>
                </a>
                <ul class="sub-menu blank">
                    <li><a class="link_name" href="dashboard.php">Dashboard</a></li>
                </ul>
            </li>
            <li>
                <a href="alternatif.php">
                    <i class="fa-solid fa-user"></i>
                    <span class="link_name">Penilaian</span>
                </a>
                <ul class="sub-menu blank">
                    <li><a class="link_name" href="alternatif.php">Penilaian</a></li>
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
        <a href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket" type='button' data-bs-toggle="tooltip" data-bs-placement="bottom" title="Log Out"></i></a></div>
        </div>
      </nav>
      
    <section class="home-section">      
       <div class="container-fluid">
        <div class="col-md-10 mt-2">
       
        <!-- tabs -->
        <ul class="nav nav-tabs">
  <li class="nav-item">
    <a class="nav-link" aria-current="page" href="alternatif.php">Alternatif</a>
  </li>
  <li class="nav-item">
    <a class="nav-link active" href="kriteria.php">Kriteria</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="nilai.php">Nilai</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="topsis.php">Topsis</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="#">Hasil Analisa</a>
  </li>
</ul>
        </div>
       </div>
       
       <?php 
    if (isset($_GET['aksi'])) {
    if ($_GET['aksi']=='tambah') { ?>
    <div class="container-fluid">
        <div class="row">
            <ol class="breadcrumb mt-2 ms-2"><h4>SUBKRITERIA/TAMBAH DATA</h4></ol>
        </div>
       </div>
       <div class="panel panel-container">
        <div class="bootstrap-table ms-2">
            <form action="subkriteria-proses.php?proses=simpan" method="post" 
            enctype="multipart/form-data">
            <input type="hidden" name="id_kriteria" value="<?php echo $_GET['id_kriteria'] ?>">
                <div class="form-group">
                    <label>Nama Subkriteria</label>
                    <input type="text" name="nama_subkriteria" class="form-control" placeholder="nama subkriteria">
                </div>
                <div class="form-group">
                    <label>Nilai Subkriteria</label>
                    <input type="number" name="nilai_subkriteria" class="form-control" placeholder="0">
                </div>

                <div class="modal-footer">
                    <a href="subkriteria.php?id_kriteria=<?php echo $_GET['id_kriteria'] ?>" class="btn btn-primary">BATAL</a>
                    <input type="submit" class="btn btn-success" value="SIMPAN">
                </div>
            </form>
        </div>
       </div>
    <?php }elseif ($_GET['aksi']=='ubah') { ?>
        <div class="container-fluid">
        <div class="row">
            <ol class="breadcrumb"><h3>SUBKRITERIA/UBAH DATA</h3></ol>
        </div>
       </div>
       <div class="panel panel-container">
        <div class="bootstrap-table">
            <?php $data = mysqli_query($conn, "SELECT * FROM tbl_subkriteria WHERE id_subkriteria='".$_GET['id_subkriteria']."'");
            while ($a=mysqli_fetch_array($data)) { ?>

            <form action="subkriteria-proses.php?proses=ubah" method="post" enctype="multipart/form-data">

                <input type="hidden" name="id_kriteria" value="<?php echo $a['id_kriteria']; 
                ?>">
                <input type="hidden" name="id_subkriteria" value="<?php echo $a['id_subkriteria']; 
                ?>">

                <div class="form-group">
                    <label for="">Nama Subkriteria</label>
                    <input type="text" name="nama_subkriteria" class="form-control"
                    value="<?php echo $a['nama_subkriteria']; ?>">
                </div>
                <div class="form-group">
                    <label for="">Nilai Subkriteria</label>
                    <input type="number" name="nilai_subkriteria" class="form-control"
                    value="<?php echo $a['nama_subkriteria']; ?>">
                </div>

                <div class="modal-footer">
                    <a href="subkriteria.php?id_kriteria=<?php echo $_GET['id_kriteria'] ?>" class="btn btn-primary">BATAL</a>
                    <input type="submit" class="btn btn-success" value="UBAH">
                </div>
            </form>
            <?php } ?>
        </div>
       </div>       
       <?php } } ?>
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