<?php
include 'config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$query = new Database();
$event = $query->getById('events', $id);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= $event ? htmlspecialchars($event['title']) : 'Event Details' ?></title>
  <meta name="description" content="Event details and information">
  <meta name="keywords" content="events, news, details">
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
    .event-not-found {
      min-height: 50vh;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      background-color: #f8f9fa;
      padding: 40px 20px;
      border-radius: 10px;
    }

    .event-not-found h3 {
      font-size: 28px;
      color: #dc3545;
      margin-bottom: 15px;
    }

    .event-not-found p {
      font-size: 18px;
      color: #6c757d;
      margin-bottom: 20px;
    }

    .event-banner {
      width: 100%;
      height: auto;
      max-height: 500px;
      object-fit: cover;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      margin-bottom: 30px;
    }

    .event-info-box {
      background: #f8f9fa;
      padding: 25px;
      border-radius: 10px;
      margin-bottom: 30px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .event-info-box h3 {
      font-size: 24px;
      margin-bottom: 20px;
      color: #333;
      font-weight: 600;
    }

    .event-info-box ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .event-info-box ul li {
      padding: 10px 0;
      border-bottom: 1px solid #e0e0e0;
      display: flex;
      align-items: center;
    }

    .event-info-box ul li:last-child {
      border-bottom: none;
    }

    .event-info-box ul li strong {
      min-width: 120px;
      color: #555;
      font-weight: 600;
    }

    .event-info-box ul li i {
      margin-right: 10px;
      color: #007bff;
      font-size: 18px;
    }

    .event-content {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      line-height: 1.8;
      font-size: 16px;
      color: #444;
    }

    .event-content h2 {
      font-size: 28px;
      margin-bottom: 20px;
      color: #333;
      font-weight: 600;
    }

    .event-content p {
      white-space: pre-line;
      margin-bottom: 15px;
    }

    .back-button {
      margin-bottom: 20px;
    }

    .back-button a {
      display: inline-flex;
      align-items: center;
      padding: 10px 20px;
      background: #007bff;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      transition: background 0.3s;
    }

    .back-button a:hover {
      background: #0056b3;
    }

    .back-button a i {
      margin-right: 8px;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
      .event-banner {
        max-height: 300px;
        margin-bottom: 20px;
      }

      .event-info-box {
        padding: 20px;
        margin-bottom: 20px;
      }

      .event-info-box h3 {
        font-size: 20px;
      }

      .event-info-box ul li {
        flex-direction: column;
        align-items: flex-start;
      }

      .event-info-box ul li strong {
        min-width: auto;
        margin-bottom: 5px;
      }

      .event-content {
        padding: 20px;
      }

      .event-content h2 {
        font-size: 24px;
      }

      .event-content {
        font-size: 15px;
      }
    }

    @media (max-width: 576px) {
      .event-banner {
        max-height: 250px;
        border-radius: 5px;
      }

      .event-info-box {
        padding: 15px;
      }

      .event-content {
        padding: 15px;
      }

      .event-not-found {
        padding: 30px 15px;
      }

      .event-not-found h3 {
        font-size: 22px;
      }

      .event-not-found p {
        font-size: 16px;
      }
    }
  </style>
</head>

<body class="portfolio-details-page">

  <?php include 'includes/header.php'; ?>

  <main class="main">
    
    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="container">
        <nav class="breadcrumbs">
          <ol>
            <li><a href="./">Home</a></li>
            <li><a href="event.php">Events</a></li>
            <li class="current">Event Details</li>
          </ol>
        </nav>
        <h1>Event Details</h1>
      </div>
    </div><!-- End Page Title -->

    <!-- Event Details Section -->
    <section id="event-details" class="portfolio-details section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        
        <?php if ($event): ?>
          
          <!-- Back Button -->
          <div class="back-button" data-aos="fade-up">
            <a href="event.php">
              <i class="fas fa-arrow-left"></i> Back to Events
            </a>
          </div>

          <div class="row gy-4">
            
            <!-- Left Column - Banner Image -->
            <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
              <!-- Event Title -->
              <h2 class="mb-4" style="font-size: 32px; font-weight: 700; color: #333;">
                <?= htmlspecialchars($event['title']) ?>
              </h2>
              
              <?php if (!empty($event['image_url'])): ?>
                <img src="assets/img/events/<?= htmlspecialchars($event['image_url']) ?>" 
                     class="event-banner" 
                     alt="<?= htmlspecialchars($event['title']) ?>">
              <?php else: ?>
                <img src="assets/img/events/default-event.jpg" 
                     class="event-banner" 
                     alt="Default Event Image">
              <?php endif; ?>
              
              <!-- Event Content -->
              <div class="event-content">
                <h2>Event Details</h2>
                <p><?= htmlspecialchars($event['content']) ?></p>
              </div>
            </div>

            <!-- Right Column - Event Info -->
            <div class="col-lg-4">
              <div class="event-info-box" data-aos="fade-up" data-aos-delay="300">
                <h3>Event Information</h3>
                <ul>
                  <li>
                    <i class="fas fa-calendar-alt"></i>
                    <strong>Posted Date:</strong> 
                    <span><?= date('d F Y', strtotime($event['posted_date'])) ?></span>
                  </li>
                  <li>
                    <i class="fas fa-clock"></i>
                    <strong>Time:</strong> 
                    <span><?= date('H:i', strtotime($event['posted_date'])) ?></span>
                  </li>
                  <li>
                    <i class="fas fa-user-circle"></i>
                    <strong>Published:</strong> 
                    <span><?= date('d M Y', strtotime($event['created_at'])) ?></span>
                  </li>
                </ul>
              </div>
            </div>

          </div>
          
        <?php else: ?>
          
          <!-- Event Not Found -->
          <div class="event-not-found">
            <div>
              <h3><i class="fas fa-exclamation-triangle"></i> Event not found</h3>
              <p>The event you are looking for does not exist or has been removed.</p>
              <a href="event.php" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Back to Events
              </a>
            </div>
          </div>
          
        <?php endif; ?>
        
      </div>
    </section><!-- /Event Details Section -->

  </main>

  <?php include 'includes/footer.php'; ?>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="fas fa-arrow-up"></i>
  </a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>
