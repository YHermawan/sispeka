<?php
include '../assets/conn/config.php';
$getJabatan = mysqli_query($conn, "SELECT * FROM jabatan");

if( isset($_POST["submit"]) ) {

  // ambil data
  $nama = $_POST["nama"];
  $id_karyawan = $_POST["id_karyawan"];
  $jabatan_karyawan = $_POST['jabatan'];
  $bagian = $_POST['bagian'];
  $penempatan = $_POST['penempatan'];

  // query insert data
  $query = "INSERT INTO daftar_karyawan (id, nama, id_karyawan, jabatan_karyawan, bagian, penempatan)
  VALUES
  ('', '$nama', '$id_karyawan', '$jabatan_karyawan', '$bagian', '$penempatan')";
  mysqli_query ($conn, $query);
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
    <link rel="stylesheet" href="../assets/css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="../assets/js/tambah.js"></script>

    <title>Tambah Data Karyawan</title>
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
                    <li><a class="link_name" href="../../dashboard/dashboard.html">Dashboard</a></li>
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
                    <li><a href="#">Daftar Karyawan</a></li>
                    <li><a href="#">Kehadiran</a></li>
                    <li><a href="/pages/hrd/employee/Penilaian.html">Penilaian</a></li>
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
        <a href="#"><i class="fa-solid fa-bell" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Notifikasi"></i></a>
        <a href="#"><i class="fa-solid fa-envelope-open-text" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Pesan Masuk"></i></a>
        <a href="logout.php"><i class="fa-solid fa-arrow-right-from-bracket" type="button" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-target="#Logout" title="Log Out"></i></a>
          </div>
        </div>
      </nav>

    <section class="home-section">

    <form method="post" class="tambah needs-validation ms-2 mt-1" novalidate>
    <div class="form-floating mb-1">
  <input type="text" class="form-control" name="nama" id="nama" placeholder="Nama Karyawan" autofocus required>
  <label for="floatingInput">Nama</label>
</div>
<div class="form-floating mb-1">
  <input type="text" class="form-control" name="id_karyawan" id="id_karyawan" placeholder="id Karyawan" required>
  <label for="floatingPassword">NIP</label>
</div>
<div class="row g-1">
<div class="col-md">
    <div class="form-floating" method="post">
      <select name="jabatan" id="jabatan" class="form-select" onchange="getBagian()" required>
        <option value="">-pilih jabatan-</option>
        <?php while ($jabatan = mysqli_fetch_assoc($getJabatan)) { ?>
          <option value="<?php echo $jabatan['id'] ?>"><?php echo $jabatan['jabatan_karyawan'] ?></option>
          <?php } ?>
      </select>
      <label for="floatingSelectGrid">Jabatan</label>
    </div>
</div>
  <div class="col-md">
    <div class="form-floating">
      <select class="form-select" name="bagian" id="bagian" required>
      <option value="">-pilih bagian-</option>
      </select>
      <label for="floatingSelectGrid">Bagian</label>
    </div>
  </div>
  <div class="col-md">
    <div class="form-floating" >
      <select class="form-select" name="penempatan" id="penempatan" required>
        <option value="">-pilih penempatan-</option>
        <option value="1">Matraman</option>
        <option value="2">Menara Radius Prawiro</option>
        <option value="3">Soemitro</option>
        <option value="4">Wisma Mulia 2</option>
      </select>
      <label for="floatingSelectGrid">Penempatan</label>
    </div>
</div>
    </div>
    <div class="tombol mt-5">        
    <button type="submit" name="submit" class="btn btn-primary btn-sm">Simpan</button>
    <a class="btn btn-secondary btn-sm" href="daftarkaryawan.php" role="button" >Kembali</a>
    </div>
    </form>

    
              
    </section>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
      var alertPlaceholder = document.getElementById('liveAlertPlaceholder')
var alertTrigger = document.getElementById('liveAlertBtn')

function alert(message, type) {
  var wrapper = document.createElement('div')
  wrapper.innerHTML = '<div class="alert alert-' + type + ' alert-dismissible" role="alert">' + message + '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'

  alertPlaceholder.append(wrapper)
}

if (alertTrigger) {
  alertTrigger.addEventListener('click', function () {
    alert('Nice, you triggered this alert message!', 'success')
  })
}
    </script>

    <script>
      // Example starter JavaScript for disabling form submissions if there are invalid fields
(() => {
  'use strict'

  // Fetch all the forms we want to apply custom Bootstrap validation styles to
  const forms = document.querySelectorAll('.needs-validation')

  // Loop over them and prevent submission
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }

      form.classList.add('was-validated')
    }, false)
  })
})()
    </script>


    <script>
      function getBagian() {
        let jabatan_id = $('#jabatan').val();
        
        $.ajax({
          type: 'POST',
          url: 'backend.php',
          data: {
            jabatan_id : jabatan_id,
            function_name : 'getBagian'
          },
          beforeSend: function() {
            $('#bagian').empty()
            $('#bagian').append(
              '<option value="">-pilih bagian-</option>'              
            )

          },
          success: function(response) {
            let data = JSON.parse(response)
            
            for(let i=0; i<data.length; i++) {
              $('#bagian').append(
                '<option value="'+ data[i].id +'">'+data[i].pilih_bagian+'</option>'
              )
            }
          }
        })
      }
    </script>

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