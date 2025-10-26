<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nawab Faizunnesa Choudhurani Hall</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali&display=swap" rel="stylesheet">


  <!-- Custom CSS -->
  <style>
    body {
      font-family: 'Segoe UI', 'Noto Sans Bengali', Tahoma, Geneva, Verdana, sans-serif;
      color: #333;
      margin-top: 130px;
    }
     @media (max-width: 768px) {
    body {
      padding-top: 6px; /* For mobile and tablets */
    }
  }
  .btn-outline-primary {
    border-color: #c5bbbbff; /* JnU maroon */
    color: #141313ff;
  }
  .btn-outline-primary:hover {
    background-color: #800000;
    color: #fff;
  }
    .navbar {
      background-color: #6d1142;
    }
    .navbar-brand, .nav-link {
      color: #fff !important;
      font-weight: 500;
    }
    .section-title {
      font-size: 2rem;
      font-weight: 600;
      margin-bottom: 1rem;
      color: #6d1142;
    }
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
      transition: transform 0.3s ease-in-out;
    }
    .card:hover {
      transform: translateY(-8px);
    }
    .notice-board {
      background: #fff;
      border: 2px solid #6d1142;
      border-radius: 10px;
      padding: 20px;
      max-height: 350px;
      overflow-y: auto;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
    }
    .notice-board ul {
      list-style: none;
      padding: 0;
    }
    .notice-board li {
      padding: 10px 0;
      border-bottom: 1px dashed #ccc;
    }
    .notice-board li:last-child {
      border-bottom: none;
    }
    .notice-date {
      font-size: 0.9rem;
      color: gray;
    }
    footer {
      background: #6d1142;
      color: white;
      padding: 30px 0;
    }
    .carousel-caption h1 {
      font-weight: 700;
    }
  </style>
</head>
<body>

<!-- Header + Navbar (Fixed Top) -->
<header class="fixed-top shadow-sm">
  <!-- Top Header -->
  <div class="bg-white border-bottom py-1">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between">
      <div class="d-flex align-items-center">
        <img src="<?php echo base_url('assets/images/jnu-logo.png'); ?>" 
             alt="JNU Logo" 
             class="img-fluid me-3" 
             style="height: 80px; width: 80px;">
        <div>
          <h5 class="mb-0 fw-bold" style="color: #6d1142;">Nawab Faizunnesa Choudhurani Hall</h5>
          <small class="text-black">Jagannath University, Dhaka-1100</small>
        </div>
      </div>
      <div class="text-md-end mt-2 mt-md-0">
  <a href="https://jnu.ac.bd/" target="_blank" 
     class="btn btn-sm btn-outline-primary fw-semibold px-3 py-1 rounded-pill">
    🌐 Official Website
  </a>
</div>
    </div>
  </div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">JnU Hall</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarNav" aria-controls="navbarNav" 
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link" href="<?= site_url('JnUHall/'); ?>">Home</a>
        </li>

  <!-- About nav item with hover dropdown -->
<li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle" href="#" 
     id="aboutDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    About
  </a>
  <ul class="dropdown-menu" aria-labelledby="aboutDropdown">
    <li><a class="dropdown-item" href="<?= site_url('JnUHall/about'); ?>">About JnU Hall</a></li>
    <li><a class="dropdown-item" href="<?= site_url('JnUHall/administration'); ?>">Administration</a></li>
    <li><a class="dropdown-item" href="<?= site_url('JnUHall/provost_list'); ?>">Provost list</a></li>
  </ul>
</li>


        <li class="nav-item">
          <a class="nav-link" href="<?= site_url('JnUHall/notices'); ?>">Notices</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= site_url('JnUHall/facilities'); ?>">Facilities</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= site_url('JnUHall/gallery'); ?>">Gallery</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= site_url('JnUHall/contact'); ?>">Contact</a>
        </li>

      </ul>
    </div>
  </div>
</nav>

</header>


