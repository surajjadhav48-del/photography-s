<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="https://fonts.googleapis.com/
  css?family=Josefin+San&display=swap" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#">Suraj Photography and Studio </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item active">
        <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="about.php">About</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="contact.php">Contacts</a>
      </li>

    </ul>
    <form class="form-inline my-2 my-lg-0">
      <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
      <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
    </form>
  </div>
</nav>
<div id="demo" class="carousel slide" data-ride="carousel">
  <ul class="carousel-indicators">
    <li data-target="#demo" data-slide-to="0" class="active"></li>
    <li data-target="#demo" data-slide-to="1"></li>
    <li data-target="#demo" data-slide-to="2"></li>
  </ul>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/cc1.jpg" alt="Los Angeles" width="1100" height="500">
      <div class="carousel-caption">
        <h3>Capturing Moments, Creating Memories</h3>
        <p>Every click tells a story. Let your moments live forever.</p>
      </div>   
    </div>
    <div class="carousel-item">
      <img src="images/cc2.jpg" alt="Chicago" width="1100" height="500">
      <div class="carousel-caption">
        <h3>Art Through the Lens</h3>
        <p>Transforming ordinary scenes into extraordinary photographs.</p>
      </div>   
    </div>
    <div class="carousel-item">
      <img src="images/cc3.jpg" alt="New York" width="1100" height="500">
      <div class="carousel-caption">
        <h2>Your Story, Our Vision</h2>
        <p>Professional photography that reflects your unique journey.</p>
      </div>   
    </div>
  </div>
  <a class="carousel-control-prev" href="#demo" data-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </a>
  <a class="carousel-control-next" href="#demo" data-slide="next">
    <span class="carousel-control-next-icon"></span>
  </a>
</div>

<section class="my-5">
<div class="py-5">
     <h2 class="text-section text-center">About Us</h2>
</div>
<div class="container-fluid">
<div class="row">
    <div class="col-lg-6 col-md-6 col-12">
        <img src="images/cc4.jpeg"  class="img-fluid aboutimg">
    </div>
    <div class="col-lg-6 col-md-6 col-12 text-section text-center">
  <h2 class="title">Professional Photographer</h2>
  <p class="description">
    I am <strong>Suraj</strong>, a professional photographer with a passion for 
    capturing timeless moments and transforming them into powerful stories. 
    My work blends <em>creativity, detail, and emotion</em> to deliver images 
    that speak louder than words.
  </p>
  <a href="about.php" class="btn-custom">Check More</a>
</div>

</div>

</div>

</section>
<section class="my-5">
<div class="py-5">
     <h2 class="text-section text-center">Contact Us</h2>
</div>

<div class="w-50 m-auto">
    <form action="https://formspree.io/f/mldpbygn" method="post">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="user" autocomplete="off" class="form-control">
        </div>
        <div class="form-group">
            <label>Email Id</label>
            <input type="text" name="email" autocomplete="off" class="form-control">
        </div>
        <div class="form-group">
            <label>Mobile</label>
            <input type="text" name="mobile" autocomplete="off" class="form-control">
        </div>
        <div class="form-group">
            <label>Comments</label>
            <textarea class="form-control" name="comments">
            </textarea>
        </div>
          <button type="submit" class="btn btn-success">Submit</button>

    </form>


</div>

</section>


<footer>
<p class="p-3 bg-dark text-white text-center">
    surajjadhav48@gmail.com
</p>

</footer>










   <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>   
</body>
</html>