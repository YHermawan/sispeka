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
    

    <title>Nilai</title>
  </head>
  <body>
    
    <div class="sidebar">
        <div class="logo-details">
            <i class="fa-brands fa-elementor"></i>
            <span class="logo-name text-white">E.P.A.S</span>
        </div>
        <ul class="nav-links">
            <li>
                <a href="index.php">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span class="link_name">Dashboard</span>
                </a>
                <ul class="sub-menu blank">
                    <li><a class="link_name" href="index.php">Dashboard</a></li>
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
        <div class="col-md-10">
            <h3><i class="fa-solid fa-address-book me-2 mt-2"></i>Penilaian</h3><hr>
        </div>
       </div>
       <?php 
    if (isset($_GET['aksi'])) {
    if ($_GET['aksi']=='tambah') { ?>
       <div class="panel panel-container">
       <div class="row">
        <ol class="breadcrumb"><h3 class="ms-4">NILAI/TAMBAH DATA</h3></ol>
        </div>
        <div class="bootstrap-table">
            <form action="nilai-proses.php?proses=simpan" method="post" enctype="multipart/form-data">
                <div class="form-group">

                    <label class="ms-2">Nama Karyawan</label>
                    <select class="form-control" name="id_alternatif">
                        <option selected disabled>Pilih</option>
                        <?php 
                        $query = mysqli_query($conn,"SELECT * FROM tbl_alternatif ORDER BY id_alternatif");
                        while ($result=mysqli_fetch_array($query)) {
                            echo "<option value='$result[id_alternatif]'>$result[nama_alternatif] </option>";
                        } ?>
                    </select>
                </div>

                <?php 
                $query1 = mysqli_query($conn,"SELECT * FROM tbl_kriteria ORDER BY id_kriteria");
                while ($result1=mysqli_fetch_array($query1)) {
                    $id_kriteria=$result1['id_kriteria'];
                    $nama_kriteria=$result1['nama_kriteria'];

                    echo "
                    <div class='form-group'>
                    <label>".$nama_kriteria."</label>
                    <select name=".$id_kriteria." class='form-control'>";

                    $query2 = mysqli_query($conn,"SELECT * FROM tbl_subkriteria WHERE id_kriteria='$id_kriteria' ORDER BY nilai_subkriteria DESC");
                    while ($result2=mysqli_fetch_array($query2)) {

                        echo "
                        <option selected value=".$result2['id_subkriteria'].">".$result2['nama_subkriteria']." - ".$result2['nilai_subkriteria']."</option>";
                    }
                    echo "</select></div>";
                }
                    ?>

                <div class="modal-footer">
                    <a href="nilai.php" class="btn btn-primary">BATAL</a>
                    <input type="submit" class="btn btn-success" value="SIMPAN">
                </div>
            </form>
        </div>
       </div>

    <?php }elseif ($_GET['aksi']=='ubah') { ?>

        <div class="container-fluid">
        <div class="row">
            <ol class="breadcrumb"><h3>NILAI/UBAH DATA</h3></ol>
        </div>
       </div>
       <div class="panel panel-container">
        <div class="bootstrap-table">
            
            <form action="nilai-proses.php?proses=ubah" method="post" enctype="multipart/form-data">                
                              
                <div class="form-group">
                    <label for="">Nama Karyawan</label>
                    <?php 
                    $id_alternatif =$_GET['id_alternatif'];
                    $query3 = mysqli_query($conn,"SELECT * FROM tbl_alternatif WHERE id_alternatif='".$id_alternatif."'");
                    $result3=mysqli_fetch_array($query3); ?>
                    <select class="form-control" name="id_alternatif">
                        <option selected value="<?php echo $result3['id_alternatif'] ?>"><?php 
                        echo $result3['nama_alternatif'] ?></option>
                        <?php 
                        $query = mysqli_query($conn,"SELECT * FROM tbl_alternatif ORDER BY id_alternatif");
                        while ($result=mysqli_fetch_array($query)) {
                            echo "<option value='$result[id_alternatif]'>$result[nama_alternatif]
                            </option>";
                        } ?>
                    </select>
                </div>

                <?php 
                $query1 = mysqli_query($conn,"SELECT * FROM tbl_kriteria ORDER BY id_kriteria");
                while ($result1=mysqli_fetch_array($query1)) {
                    $id_kriteria=$result1['id_kriteria'];
                    $nama_kriteria=$result1['nama_kriteria'];
                    $id_alternatif =$_GET['id_alternatif'];

                    $query4 = mysqli_query($conn,"SELECT * FROM tbl_nilai WHERE id_kriteria='".$id_kriteria."' AND id_alternatif='".$id_alternatif."'");
                    $result4 = mysqli_fetch_array($query4);
                    $id_sub = $result4['id_subkriteria'];

                    echo "
                    <div class='form-group'>
                    <label>".$nama_kriteria."</label>
                    <select name=".$id_kriteria." class='form-control'>";

                    $query2 = mysqli_query ($conn,"SELECT * FROM tbl_subkriteria WHERE id_kriteria='$id_kriteria'
                    ORDER BY nilai_subkriteria DESC");
                    while ($result2=mysqli_fetch_array($query2)) {

                        if ($result2['id_subkriteria']==$id_sub) {
                            echo "
                            <option selected value=".$result2['id_subkriteria'].">".$result2['nama_subkriteria']." - ".$result2['nilai_subkriteria']." </option>";
                        }else{
                            echo "
                            <option value=".$result2['id_subkriteria'].">".$result2['nama_subkriteria']." - ".$result2['nilai_subkriteria']. "</option>";
                        }
                    }
                    echo "</select></div>";
                }
                    ?>

                <div class="modal-footer">
                    <a href="nilai.php" class="btn btn-primary">BATAL</a>
                    <input type="submit" class="btn btn-success" value="UBAH">
                </div>
            </form>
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