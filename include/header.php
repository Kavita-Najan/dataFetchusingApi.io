<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online-shopping</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><img class="w-25" src="./img/site-logo.jpg" alt=""></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-between" id="navbarSupportedContent">
      <ul class="navbar-nav auto mb-2 mb-lg-0 W-50">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">MEN</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">WOMEN</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">KIDS</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">BEAUTY</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">GENZ</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">STUDIO</a>
        </li>
        <!-- <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li> -->
    </ul>
      <form class="d-flex W-25" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
        <div class="nav-icons d-flex justify-content-around align-items-center w-25 ">
            <div class="nav-icon-profile "><i class="fa-regular fa-user"></i><strong class="ms-2">Profile</strong></div>
            <div class="nav-icon-wishlist"><i class="fa-regular fa-heart"></i><strong class="ms-2">Wishlist</strong></div>
            <div class="nav-icon-bags"><i class="fa-solid fa-bag-shopping"></i><strong class="ms-2">Bag</strong></div>
   </div>      
      </div>
    </div>
  </div>
</nav>

<!--slider imgage-->

<!-- <div id="carouselExample" class="carousel slide">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/slider1.webp" class="d-block w-100" alt="slider1">
    </div>
    <div class="carousel-item">
      <img src="img/slider2.webp" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/slider4.webp" class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div> -->


<div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active" data-bs-interval="4000">
      <img src="img/slider1.webp" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item" data-bs-interval="4000">
      <img src="img/slider2.webp" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/slider4.webp" class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

