<?php 
  require_once 'controllers/database.php';
  $services = $pdo->query("SELECT * FROM services")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Tables / Data - I.S.P - Sécurité Professionnelle</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/logo-isp.svg" rel="icon">
  <link href="assets/img/logo-isp.svg" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">


</head>

<body>

  <?php include_once 'Partials/navbar.php' ?>
  <?php include_once 'Partials/sidebar.php' ?>


  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Nos services</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index">Accueil</a></li>
          <!-- <li class="breadcrumb-item">Nos Services</li> -->
          <li class="breadcrumb-item active">Nos services</li>
        </ol>
      </nav>
    </div>

    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <!-- <h5 class="card-title">Datatables</h5> -->
              <!-- <p>Add lightweight datatables to your project with using the <a href="https://github.com/fiduswriter/Simple-DataTables" target="_blank">Simple DataTables</a> library. Just add <code>.datatable</code> class name to any table you wish to conver to a datatable. Check for <a href="https://fiduswriter.github.io/simple-datatables/demos/" target="_blank">more examples</a>.</p> -->

              <!-- Table with stripped rows -->
              <table class="table datatable">
                <thead>
                  <tr>
                    <th>
                      <b>S</b>ervices
                    </th>
                    <th>Description</th>
                    <th>Prix (MGA)</th>
                    <th>Catégorie</th>
                    <th data-type="date" data-format="YYYY-DD-MM h:i:s">Créer le</th>
                    <!-- <th>Explication</th> -->
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($services as $s): ?>
                    <tr>
                      <td><img src="../<?= htmlspecialchars($s['image_url']) ?>" alt="<?= htmlspecialchars($s['title']) ?>" id="services-img" style="width: 30px;height: 30px;clip-path:circle()"> <?= htmlspecialchars($s['title']) ?></td>
                      <td><?= htmlspecialchars($s['subtitle']) ?></td>
                      <td><?= htmlspecialchars($s['price']) ?> / <?= htmlspecialchars($s['price_unit']) ?></td>
                      <td class="text-capitalize"><?= htmlspecialchars($s['category']) ?></td>
                      <td><?= htmlspecialchars($s['created_at']) ?></td>
                      <!-- <td class="text-justify"><?= $s['description'] ?>%</td> -->
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>


            </div>
          </div>

        </div>
      </div>
    </section>

  </main>

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>I.S.P Sécurité Professionnelle</span></strong>. Tous droits réservés
    </div>
  </footer>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>
