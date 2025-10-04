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
    

    <title>Topsis</title>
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
        <div class="col-md-10 mt-2">
        <ul class="nav nav-tabs">
  <li class="nav-item">
    <a class="nav-link" aria-current="page" href="alternatif.php">Alternatif</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="kriteria.php">Kriteria</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="nilai.php">Nilai</a>
  </li>
  <li class="nav-item">
    <a class="nav-link active" href="topsis.php">Topsis</a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="hasil.php">Hasil Analisa</a>
  </li>
</ul>
        </div>
       </div>
        <h4 class="ms-2">Nilai Keputusan</h4>
        <div class="table-responsive">
            <table class="table table-hover table-striped ms-2">
                <thead class="table-dark text-center">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Nama Karyawan</th>
                        <?php
                        $query = mysqli_query($conn,"SELECT * FROM tbl_kriteria");
                        while ($b=mysqli_fetch_array($query)) {
                            echo "<th class='text-center'>$b[nama_kriteria]</th>";
                        }?>
                        
                    </tr>                    
                </thead>
                <tbody>
                    <?php 
                    $data = mysqli_query($conn, "SELECT * FROM tbl_alternatif ORDER BY id_alternatif");
                    $no = 1; 
                    while ($a=mysqli_fetch_array($data)) {                       
                        $nomor = $no++;
                        $id_alternatif = $a['id_alternatif'];
                        $nama_alternatif = $a['nama_alternatif'];
                        ?>
                    <tr>
                        <td class="text-center"><?php echo $nomor ?></td>
                        <td class="text-center"><?php echo $nama_alternatif ?></td>

                        <?php 
                        $query1 = mysqli_query($conn,"SELECT a.nama_subkriteria as nama_sub FROM
                        tbl_subkriteria a, tbl_nilai b WHERE b.id_alternatif='$id_alternatif' AND a.id_subkriteria=b.id_subkriteria ORDER BY b.id_kriteria");
                        while ($result=mysqli_fetch_array($query1)) {
                            echo "<td class='text-center'>$result[nama_sub]</td>";
                        }
                        ?>
                       
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <h4 class="ms-2 mt-2">Konversi Nilai Keputusan</h4>
        <div class="table-responsive">
            <table class="table table-hover table-striped ms-2">
                <thead class="table-dark text-center">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Nama Karyawan</th>
                        <?php
                        $query = mysqli_query($conn,"SELECT * FROM tbl_kriteria");
                        while ($b=mysqli_fetch_array($query)) {
                            echo "<th class='text-center'>$b[nama_kriteria]</th>";
                        }?>
                        
                    </tr>                    
                </thead>
                <tbody>
                    <?php 
                    $data = mysqli_query($conn, "SELECT * FROM tbl_alternatif ORDER BY id_alternatif");
                    $no = 1; 
                    while ($a=mysqli_fetch_array($data)) {                       
                        $nomor = $no++;
                        $id_alternatif = $a['id_alternatif'];
                        $nama_alternatif = $a['nama_alternatif'];
                        ?>
                    <tr>
                        <td class="text-center"><?php echo $nomor ?></td>
                        <td class="text-center"><?php echo $nama_alternatif ?></td>

                        <?php 
                        $query1 = mysqli_query($conn,"SELECT a.nilai_subkriteria as nama_sub FROM
                        tbl_subkriteria a, tbl_nilai b WHERE b.id_alternatif='$id_alternatif' AND a.id_subkriteria=b.id_subkriteria ORDER BY b.id_kriteria");
                        while ($result=mysqli_fetch_array($query1)) {
                            echo "<td class='text-center'>$result[nama_sub]</td>";
                        }
                        ?>
                       
                    </tr>
                    <?php } ?>
                </tbody>
                <tr>
                    <td colspan="2">Hasil Pangkat</td>
                    <?php 
                    $data = mysqli_query($conn,"SELECT * FROM tbl_kriteria ORDER BY id_kriteria");
                    while ($a=mysqli_fetch_array($data)) {
                        $sum_pangkat = 0;
                        $id_kriteria = $a['id_kriteria'];

                        $query = mysqli_query($conn,"SELECT s.nilai_subkriteria as nama_sub FROM
                        tbl_subkriteria s, tbl_nilai kp, tbl_kriteria k WHERE kp.id_kriteria='".$id_kriteria."' 
                        AND s.id_subkriteria=kp.id_subkriteria AND 
                        k.id_kriteria=kp.id_kriteria ORDER BY kp.id_kriteria");
                        while ($result=mysqli_fetch_array($query)) {
                            //pangkatkan setiap nilai kriteria, lalu jumlahkan
                            $hsl_pangkat = pow($result['nama_sub'], 2);
                            $sum_pangkat += $hsl_pangkat; 
                        }

                        echo "<td class='text-center'><b>$sum_pangkat</b><?td>";    
                    } ?>
                </tr>
                <tr>
                    <td colspan="2">Hasil Akar</td>

                    <?php 
                    $data = mysqli_query($conn,"SELECT * FROM tbl_kriteria ORDER BY id_kriteria");
                    while ($a=mysqli_fetch_array($data)) {
                        $round = 0;
                        $hsl_akar = 0;
                        $sum_pangkat = 0;
                        $id_kriteria = $a['id_kriteria'];

                        $query = mysqli_query($conn,"SELECT s.nilai_subkriteria as nama_sub FROM
                        tbl_subkriteria s, tbl_nilai kp, tbl_kriteria k WHERE kp.id_kriteria='".$id_kriteria."' 
                        AND s.id_subkriteria=kp.id_subkriteria AND 
                        k.id_kriteria=kp.id_kriteria ORDER BY kp.id_kriteria");
                        while ($result=mysqli_fetch_array($query)) {
                            //pangkatkan setiap nilai kriteria, lalu jumlahkan
                            $hsl_pangkat = pow($result['nama_sub'], 2);
                            $sum_pangkat += $hsl_pangkat;
                             //akarkan setiap jumlah dari nilai pangkat
                             $hsl_akar = sqrt($sum_pangkat);
                             $round = number_format($hsl_akar,4);
                        }

                        echo "<td class='text-center'><b>$round</b><?td>";
                        //ambil nilai akar kemudian simpan ke dalam table kriteria
                        mysqli_query($conn,"UPDATE tbl_kriteria set akar_kriteria='".$hsl_akar."' WHERE id_kriteria='".$id_kriteria."'");    
                    } ?>
                </tr>
            </table>
        </div>

        <h4 class="ms-2 mt-2">Normalisasi Matriks</h4>
        <div class="table-responsive">
            <table class="table table-hover table-striped ms-2">
                <thead class="table-dark text-center">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Nama Karyawan</th>
                        <?php
                        $query = mysqli_query($conn,"SELECT * FROM tbl_kriteria");
                        while ($b=mysqli_fetch_array($query)) {
                            echo "<th class='text-center'>$b[nama_kriteria]</th>";
                        }?>
                        
                    </tr>                    
                </thead>
                <tbody>
                    <?php 
                    $data = mysqli_query($conn,"SELECT * FROM tbl_alternatif ORDER BY id_alternatif");
                    $no = 1; 
                    while ($a=mysqli_fetch_array($data)) {                       
                        $nomor = $no++;
                        $id_alternatif = $a['id_alternatif'];
                        $nama_alternatif = $a['nama_alternatif'];
                        ?>
                    <tr>
                        <td class="text-center"><?php echo $nomor ?></td>
                        <td class="text-center"><?php echo $nama_alternatif ?></td>

                        <?php 
                        $query = mysqli_query($conn,"SELECT s.nilai_subkriteria as nama_sub, n.id_kriteria as id_kriteria FROM
                        tbl_subkriteria s, tbl_nilai n, tbl_kriteria k WHERE n.id_alternatif='".$id_alternatif."' AND
                        n.id_kriteria=k.id_kriteria AND n.id_subkriteria=s.id_subkriteria 
                        ORDER BY n.id_kriteria");
                        while ($result=mysqli_fetch_array($query)) {
                            //panggil nilai akar
                            $query1 = mysqli_query($conn,"SELECT akar_kriteria as akar FROM
                            tbl_kriteria WHERE id_kriteria='".$result['id_kriteria']."'
                            ORDER BY id_kriteria");                            
                            $result1 = mysqli_fetch_array($query1);
                            //normalisasikan matrik dengan nilai data
                            $nm_matriks = $result['nama_sub']/$result1['akar'];
                            $round = number_format($nm_matriks,4);

                            echo "<td class='text-center'>$round</td>";
                        }
                        ?>
                       
                    </tr>
                    <?php } ?>
                </tbody>
                <tr>
                    <td colspan="2">N.Bobot</td>
                    <?php 
                    $data = mysqli_query ($conn,"SELECT * FROM tbl_kriteria ORDER BY id_kriteria");
                    while ($a=mysqli_fetch_array($data)) {
                        //panggil jumlah keseluruhan bobot
                        $query = mysqli_query($conn,"SELECT sum(bobot_kriteria) as sum_bobot FROM tbl_kriteria");
                        $result = mysqli_fetch_array($query);
                        //normalisasikan bobot kriteria
                        $nm_bobot = $a['bobot_kriteria']/$result['sum_bobot'];
                        $round = $nm_bobot;

                        echo "<td class='text-center'><b>$round</b></td>";
                    }
                    ?>
                    
                </tr>
            </table>
        </div>

        <h4 class="ms-2 mt-2">Normalisasi Bobot</h4>
        <div class="table-responsive">
            <table class="table table-hover table-striped ms-2">
                <thead class="table-dark text-center">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Nama Karyawan</th>
                        <?php
                        $query = mysqli_query($conn,"SELECT * FROM tbl_kriteria");
                        while ($b=mysqli_fetch_array($query)) {
                            echo "<th class='text-center'>$b[nama_kriteria]</th>";
                        }?>
                        
                    </tr>                    
                </thead>
                <tbody>
                    <?php 
                    $data = mysqli_query($conn, "SELECT * FROM tbl_alternatif ORDER BY id_alternatif");
                    $no = 1; 
                    while ($a=mysqli_fetch_array($data)) {                       
                        $nomor = $no++;
                        $id_alternatif = $a['id_alternatif'];
                        $nama_alternatif = $a['nama_alternatif'];
                        ?>
                    <tr>
                        <td class="text-center"><?php echo $nomor ?></td>
                        <td class="text-center"><?php echo $nama_alternatif ?></td>

                        <?php 
                        $query = mysqli_query($conn,"SELECT s.nilai_subkriteria as nama_sub, 
                        n.id_kriteria as id_kriteria FROM tbl_subkriteria s, tbl_nilai n,
                        tbl_kriteria k WHERE n.id_alternatif='".$id_alternatif."' AND
                        n.id_kriteria=k.id_kriteria AND n.id_subkriteria=s.id_subkriteria 
                        ORDER BY n.id_kriteria");
                        while ($result=mysqli_fetch_array($query)) {
                            //panggil nilai akar
                            $query1 = mysqli_query($conn,"SELECT akar_kriteria as akar FROM
                            tbl_kriteria WHERE id_kriteria='".$result['id_kriteria']."'
                            ORDER BY id_kriteria");                            
                            $result1 = mysqli_fetch_array($query1);
                            //normalisasikan matrik dengan nilai data
                            $nm_matriks = $result['nama_sub']/$result1['akar'];

                            //panggil nilai bobot
                            $query2 = mysqli_query($conn,"SELECT bobot_kriteria FROM
                            tbl_kriteria WHERE id_kriteria='".$result['id_kriteria']."'
                            ORDER BY id_kriteria");                            
                            $result2 = mysqli_fetch_array($query2);
                            //panggil nilai jumlah bobot
                            $query3 = mysqli_query($conn,"SELECT sum(bobot_kriteria) as sum_bobot 
                            FROM tbl_kriteria");
                            $result3 = mysqli_fetch_array($query3);
                            //normalisasikan bobot kriteria
                            $nm_bobot = $result2['bobot_kriteria']/$result3['sum_bobot'];
                            $valbobot = $nm_matriks*$nm_bobot;
                            $round = number_format($valbobot,4);
                            echo "<td class='text-center'>$round</td>";
                            //ambil hasil perkalian bobot dan masukan ke dalam tabel nilai
                            mysqli_query($conn,"UPDATE tbl_nilai set normalisasi='".$valbobot."'
                            WHERE id_kriteria='".$result['id_kriteria']."' AND id_alternatif=
                            '".$a['id_alternatif']."'");
                        }
                        ?>
                       
                    </tr>
                    <?php } ?>
                </tbody>
                <tr>
                    <td colspan="2">Max</td>
                    <?php 
                    $data = mysqli_query($conn, "SELECT * FROM tbl_kriteria ORDER BY id_kriteria");
                    while ($a=mysqli_fetch_array($data)) {
                        $id_kriteria=$a['id_kriteria'];
                        //tentukan nilai max pada hasil normalisasi bobot
                        $query = mysqli_query($conn,"SELECT max(normalisasi)as max_nm FROM tbl_nilai
                        WHERE id_kriteria='".$id_kriteria."' ORDER BY id_kriteria");
                        $result = mysqli_fetch_array($query);
                        $max_bobot = number_format($result['max_nm'], 4);

                        echo "<td class='text-center'><b>$max_bobot</b></td>";
                    }
                    ?>                                        
                </tr>

                <tr>
                    <td colspan="2">Min</td>
                    <?php 
                    $data = mysqli_query($conn, "SELECT * FROM tbl_kriteria ORDER BY id_kriteria");
                    while ($a=mysqli_fetch_array($data)) {
                        $id_kriteria=$a['id_kriteria'];
                        //tentukan nilai max pada hasil normalisasi bobot
                        $query = mysqli_query($conn,"SELECT min(normalisasi) as min_nm FROM tbl_nilai
                        WHERE id_kriteria='".$id_kriteria."' ORDER BY id_kriteria");
                        $result = mysqli_fetch_array($query);
                        $min_bobot = number_format($result['min_nm'], 4);

                        echo "<td class='text-center'><b>$min_bobot</b></td>";
                    }
                    ?>
                                        
                </tr>
            </table>
        </div>

        <h4 class="ms-2 mt-2">D+</h4>
        <div class="table-responsive">
            <table class="table table-hover table-striped ms-2">
                <thead class="table-dark text-center">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Nama Karyawan</th>
                        <?php
                        $query = mysqli_query($conn,"SELECT * FROM tbl_kriteria");
                        while ($b=mysqli_fetch_array($query)) {
                            echo "<th class='text-center'>$b[nama_kriteria]</th>";
                        }?>
                        <th class="text-center">D+</th>
                        
                    </tr>                    
                </thead>
                <tbody>
                    <?php 
                    $data = mysqli_query($conn, "SELECT * FROM tbl_alternatif ORDER BY id_alternatif");
                    $no = 1; 
                    while ($a=mysqli_fetch_array($data)) { 
                        $round_d_max = 0;
                        $akar_d_max = 0;
                        $nilai_d_max =0;                      
                        $nomor = $no++;
                        $id_alternatif = $a['id_alternatif'];
                        $nama_alternatif = $a['nama_alternatif'];
                        ?>
                    <tr>
                        <td class="text-center"><?php echo $nomor ?></td>
                        <td class="text-center"><?php echo $nama_alternatif ?></td>

                        <?php 
                        $query = mysqli_query($conn,"SELECT s.nilai_subkriteria as nama_sub, 
                        n.id_kriteria as id_kriteria FROM tbl_subkriteria s, tbl_nilai n,
                        tbl_kriteria k WHERE n.id_alternatif='".$id_alternatif."' AND
                        n.id_kriteria=k.id_kriteria AND n.id_subkriteria=s.id_subkriteria 
                        ORDER BY n.id_kriteria");
                        while ($result=mysqli_fetch_array($query)) {
                            //panggil nilai akar
                            $query1 = mysqli_query($conn,"SELECT akar_kriteria as akar FROM
                            tbl_kriteria WHERE id_kriteria='".$result['id_kriteria']."'
                            ORDER BY id_kriteria");                            
                            $result1 = mysqli_fetch_array($query1);
                            //normalisasikan matrik dengan nilai data
                            $nm_matriks = $result['nama_sub']/$result1['akar'];

                            //panggil nilai bobot
                            $query2 = mysqli_query($conn,"SELECT bobot_kriteria FROM
                            tbl_kriteria WHERE id_kriteria='".$result['id_kriteria']."'
                            ORDER BY id_kriteria");                            
                            $result2 = mysqli_fetch_array($query2);
                            //panggil nilai jumlah bobot
                            $query3 = mysqli_query($conn,"SELECT sum(bobot_kriteria) as sum_bobot 
                            FROM tbl_kriteria");
                            $result3 = mysqli_fetch_array($query3);
                            //normalisasikan bobot kriteria
                            $nm_bobot = $result2['bobot_kriteria']/$result3['sum_bobot'];
                            $valbobot = $nm_matriks*$nm_bobot;
                            //panggil nilai max pada hasil normalisasi bobot
                            $query4 = mysqli_query($conn,"SELECT max(normalisasi) as max_nm FROM
                            tbl_nilai WHERE id_kriteria='".$result['id_kriteria']."' 
                            ORDER BY id_kriteria");
                            $result4 = mysqli_fetch_array($query4);
                            $max_bobot = $result4['max_nm'];
                            //set nilai D+
                            $nn_d_max = pow(($valbobot-$max_bobot), 2);
                            $round_max = number_format($nn_d_max,4);
                            $nilai_d_max += $nn_d_max;
                            $akar_d_max = sqrt($nilai_d_max);
                            $round_d_max = number_format($akar_d_max,4);

                            echo "<td class='text-center'>$round_max</td>";                            
                        }
                        echo "<td class='text-center'>$round_d_max</td>";
                        //ambil nilai D+ kemudian masukan dan simpan dalam tbl_alternatif
                        mysqli_query($conn,"UPDATE tbl_alternatif set dmax='".$akar_d_max."'
                        WHERE id_alternatif='".$a['id_alternatif']."'");
                        ?>
                       
                    </tr>
                    <?php } ?>
                </tbody>             
            </table>
        </div>

        <h4 class="ms-2 mt-2">D-</h4>
        <div class="table-responsive">
            <table class="table table-hover table-striped ms-2">
                <thead class="table-dark text-center">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Nama Karyawan</th>
                        <?php
                        $query = mysqli_query($conn,"SELECT * FROM tbl_kriteria");
                        while ($b=mysqli_fetch_array($query)) {
                            echo "<th class='text-center'>$b[nama_kriteria]</th>";
                        }?>
                        <th class="text-center">D-</th>
                        
                    </tr>                    
                </thead>
                <tbody>
                    <?php 
                    $data = mysqli_query($conn, "SELECT * FROM tbl_alternatif ORDER BY id_alternatif");
                    $no = 1; 
                    while ($a=mysqli_fetch_array($data)) { 
                        $round_d_min = 0;
                        $akar_d_min = 0;
                        $nilai_d_min =0;                      
                        $nomor = $no++;
                        $id_alternatif = $a['id_alternatif'];
                        $nama_alternatif = $a['nama_alternatif'];
                        ?>
                    <tr>
                        <td class="text-center"><?php echo $nomor ?></td>
                        <td class="text-center"><?php echo $nama_alternatif ?></td>

                        <?php 
                        $query = mysqli_query($conn,"SELECT s.nilai_subkriteria as nama_sub, 
                        n.id_kriteria as id_kriteria FROM tbl_subkriteria s, tbl_nilai n,
                        tbl_kriteria k WHERE n.id_alternatif='".$id_alternatif."' AND
                        n.id_kriteria=k.id_kriteria AND n.id_subkriteria=s.id_subkriteria 
                        ORDER BY n.id_kriteria");
                        while ($result=mysqli_fetch_array($query)) {
                            //panggil nilai akar
                            $query1 = mysqli_query($conn,"SELECT akar_kriteria as akar FROM
                            tbl_kriteria WHERE id_kriteria='".$result['id_kriteria']."'
                            ORDER BY id_kriteria");                            
                            $result1 = mysqli_fetch_array($query1);
                            //normalisasikan matrik dengan nilai data
                            $nm_matriks = $result['nama_sub']/$result1['akar'];

                            //panggil nilai bobot
                            $query2 = mysqli_query($conn,"SELECT bobot_kriteria FROM
                            tbl_kriteria WHERE id_kriteria='".$result['id_kriteria']."'
                            ORDER BY id_kriteria");                            
                            $result2 = mysqli_fetch_array($query2);
                            //panggil nilai jumlah bobot
                            $query3 = mysqli_query($conn,"SELECT sum(bobot_kriteria) as sum_bobot 
                            FROM tbl_kriteria");
                            $result3 = mysqli_fetch_array($query3);
                            //normalisasikan bobot kriteria
                            $nm_bobot = $result2['bobot_kriteria']/$result3['sum_bobot'];
                            $valbobot = $nm_matriks*$nm_bobot;
                            //panggil nilai max pada hasil normalisasi bobot
                            $query4 = mysqli_query($conn,"SELECT min(normalisasi) as min_nm FROM
                            tbl_nilai WHERE id_kriteria='".$result['id_kriteria']."' 
                            ORDER BY id_kriteria");
                            $result4 = mysqli_fetch_array($query4);
                            $min_bobot = $result4['min_nm'];
                            //set nilai D-
                            $nn_d_min = pow(($valbobot-$min_bobot), 2);
                            $round_min = number_format($nn_d_min,4);
                            $nilai_d_min += $nn_d_min;
                            $akar_d_min = sqrt($nilai_d_min);
                            $round_d_min = number_format($akar_d_min,4);
                            echo "<td class='text-center'>$round_min</td>";                            
                        }
                        echo "<td class='text-center'>$round_d_min</td>";
                        //ambil nilai D+ kemudian masukan dan simpan dalam tbl_alternatif
                        mysqli_query($conn,"UPDATE tbl_alternatif set dmin='".$akar_d_min."'
                        WHERE id_alternatif='".$a['id_alternatif']."'");
                        ?>
                       
                    </tr>
                    <?php } ?>
                </tbody>             
            </table>
        </div>

        <?php 
        //set nilai Vi
        $data = mysqli_query($conn,"SELECT * FROM tbl_alternatif ORDER BY id_alternatif");
        while ($a = mysqli_fetch_array($data)) {
            $dmax = $a['dmax'];
            $dmin = $a['dmin'];
            $nilai_topsis = $dmin/($dmin+$dmax);
            //ambil hasil akhir, kemudian masukan dan simpan ke dalam tbl_alternatif sebagai nilai topsis
            mysqli_query($conn,"UPDATE tbl_alternatif set nilai_topsis='".$nilai_topsis."' WHERE
            id_alternatif='".$a['id_alternatif']."'");
        }
        //set ranking
        $data1 = mysqli_query($conn,"SELECT * FROM tbl_alternatif ORDER BY nilai_topsis DESC");
        $rank = 1;
        while ($a1 = mysqli_fetch_array($data1)) {
            $nilai_topsis = $dmin/($dmin+$dmax);
            //ambil hasil akhir, kemudian masukan dan simpan ke dalam tbl_alternatif sebagai rangking
            mysqli_query($conn,"UPDATE tbl_alternatif set ranking='".$rank."' WHERE
            id_alternatif='".$a1['id_alternatif']."'");
            $rank++;
        }
        ?>
        <h4 class="ms-2">Ranking</h4>
        <div class="table-responsive">
                    <table class="table table-hover table-striped ms-2">
                        <thead class="table-dark text-center">
                            <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Nama Karyawan</th>
                                <th class="text-center">Nilai Topsis</th>
                                <th class="text-center">Ranking</th>
                            </tr>                    
                        </thead>
                        <tbody>
                            <?php 
                            $data = mysqli_query($conn, "SELECT * FROM tbl_alternatif ORDER BY id_alternatif");
                            $no = 1; 
                            while ($a=mysqli_fetch_array($data)) { ?>
                            <tr>
                                <td class="text-center"><?php echo $no++ ?></td>
                                <td class="text-center"><?php echo $a['nama_alternatif'] ?></td>
                                <td class="text-center"><?php echo number_format($a['nilai_topsis'], 4) ?></td>
                                <td class="text-center"><?php echo $a['ranking'] ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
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