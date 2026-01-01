<?php
include 'config.php';

// Create a new Database instance
$query = new Database();

// Fetch events from the database
$events = $query->select('events', '*', 'ORDER BY posted_date DESC');
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Events & News</title>
  <meta name="description" content="Latest events and news">
  <meta name="keywords" content="events, news, updates">
  <link href="favicon.ico" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
  <style>
    .event-card {
      transition: transform 0.3s ease;
      height: 100%;
    }
    .event-card:hover {
      transform: translateY(-5px);
    }
    .event-image {
      height: 250px;
      object-fit: cover;
      width: 100%;
    }
    .event-date {
      background: #0342F9;
      color: white;
      font-weight: 600;
      font-size: 0.9rem;
      padding: 8px 15px;
      border-radius: 20px;
      display: inline-block;
    }
    .event-content {
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-overflow: ellipsis;
    }
  </style>
</head>

<body class="portfolio-page">

  <?php include 'includes/header.php'; ?>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="container">
        <nav class="breadcrumbs">
          <ol>
            <li><a href="./">Home</a></li>
            <li class="current">Events & News</li>
          </ol>
        </nav>
        <h1>Events & News</h1>
      </div>
    </div><!-- End Page Title -->

    <!-- Events Section -->
    <section id="events" class="portfolio section">
      <div class="container">
        
        <?php if (empty($events)): ?>
          <div class="alert alert-info text-center">
            <h4>Belum ada event atau berita yang dipublikasikan.</h4>
          </div>
        <?php else: ?>
          <div class="row gy-4" data-aos="fade-up" data-aos-delay="200">
            <?php foreach ($events as $event): ?>
              <div class="col-lg-4 col-md-6">
                <div class="card event-card shadow-sm">
                  <?php if (!empty($event['image_url'])): ?>
                    <img src="assets/img/events/<?= htmlspecialchars($event['image_url']) ?>" 
                         class="card-img-top event-image" 
                         alt="<?= htmlspecialchars($event['title']) ?>">
                  <?php else: ?>
                    <img src="assets/img/events/default-event.jpg" 
                         class="card-img-top event-image" 
                         alt="Default Event Image">
                  <?php endif; ?>
                  
                  <div class="card-body">
                    <p class="event-date mb-2">
                      <i class="fas fa-calendar-alt"></i> 
                      <?= date('d F Y', strtotime($event['posted_date'])) ?>
                    </p>
                    <h5 class="card-title">
                      <?= htmlspecialchars($event['title']) ?>
                    </h5>
                    <p class="card-text event-content">
                      <?= htmlspecialchars($event['content']) ?>
                    </p>
                    <a href="event-details.php?id=<?= $event['id'] ?>" class="btn btn-primary btn-sm">
                      Read More <i class="fas fa-arrow-right"></i>
                    </a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div><!-- End Row -->
        <?php endif; ?>

      </div>
    </section><!-- /Events Section -->

  </main>

  <?php include 'includes/footer.php'; ?>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="fas fa-arrow-up"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>
