<?php 
include "language.php";
$msg = '';
if (isset($_SESSION['message'])) {
    echo '<div class="custom-alert">' . $_SESSION['message'] . '</div>';
    unset($_SESSION['message']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    <title>Nestopia</title>
    <link rel="shortcut icon" href="./imgs/sofa.favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">    
    <link rel="stylesheet" href="./Css/all.min.css">
    <link rel="stylesheet" href="./Css/bootstrap.min.css">
    <link rel="stylesheet" href="./Css/style.css">

</head>
<body>

  <?php echo $msg; ?>

    <header>

          <!-- Home -->
           <section id="home">
            <div class="home">             
                <div class="home1">
                     <!-- navbar -->
                <div class="nav">
                    <nav class="navbar navbar-expand-lg"> 
                         <div class="container-fluid">
                             <a class="navbar-brand" href="home.php"><h2 class="logo mt-1 fs-2" style="margin-left: 9px;"> NESTOPIA </h2> </a>
                             <button class="navbar-toggler bg-warning" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                             <span class="navbar-toggler-icon"></span>
                             </button> 
                         <div class="collapse navbar-collapse" style="margin-left: 200px;" id="navbarSupportedContent">
                             <ul class="navbar-nav mb-lg-0">
                                 <li class="nav-item">
                                 <a class="nav-link active" aria-current="page" href="./home.php"> <?php echo $lang['home']; ?></a>
                                  </li>
                                 <li class="nav-item">
                                  <a class="nav-link" href="#about"> <?php echo $lang['about']; ?></a>
                                  </li>
                                  <li class="nav-item">
                                    <a class="nav-link" href="./products.php"> <?php echo $lang['products']; ?></a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="./contact us.php"> <?php echo $lang['contact']; ?></a>
                                        </li>
                                     <li class="nav-item">
                                         <a class="nav-link" href="server/server.php"><?php echo $lang['logout']; ?></a>
                                     </li>
                                     <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <?php echo $lang['language']; ?>
                                        </a>
                                     <ul class="dropdown-menu" aria-labelledby="languageDropdown">
                                         <li><a class="dropdown-item" href="?lang=en">English</a></li>
                                         <li><a class="dropdown-item" href="?lang=ar">العربية</a></li>
                                      </ul>
                                          </li>

                              </ul>
                         </div>
                         </div>
                     </nav>
                </div>    
                    <div class="home2 d-flex justify-content-center mt-2">
                        <h2 style="width: 70%; font-size: 50px; margin-top: 8%; font-family:Georgia, 'Times New Roman', Times, serif;"> <?php echo $lang['elevate']; ?> <br> </h2>
                    </div>
                  <a href="./products.php" class="text-decoration-none">
                    <button class="mt-2 border border-secondary btn btn-outline-muted btn-dark text-light"> <?php echo $lang['explore']; ?> </button>
                  </a>
                </div>
            </div>
           </section>

         <!--Sec1: Slider-->
         <section>
         <div class="container">
            <h3 class="my-5"> <?php echo $lang['discover']; ?> </h3>
            <div class="row mb-5">
              <div class="col-md-12">
                <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>
                    <div class="carousel-inner">
                      <div class="carousel-item active mb-4">
                        <img src="./imgs/2.jpg" class="d-block w-100" alt="Living Room">
                      </div>
                      <div class="carousel-item mb-4">
                        <img src="./imgs/3.jpg" class="d-block w-100" alt="BedRoom">
                      </div>
                      <div class="carousel-item mb-4">
                        <img src="./imgs/4.jpg" class="d-block w-100" alt="Kitchen">
                      </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                      <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                      <span class="carousel-control-next-icon" aria-hidden="true"></span>
                      <span class="visually-hidden">Next</span>
                    </button>
                  </div>
              </div>
            </div>
          </div>
        </section>

          <!-- Sec2: Shop Now -->
           <section>
          <div class=" shop container">
            <h3 class="my-5 text-end"> <?php echo $lang['enjoy']; ?> </h3>
            <div class="row">
              <div class="col-md-4">
                <div class="card border-0">
                  <img src="./imgs/5.avif" class="card-img-top rounded-4 custom-hover" alt="Serenity Sofa">
                  <div class="card-body">
                    <h5 class="card-title"><?php echo $lang['serenity-sofa']; ?></h5>
                  </div>
                </div>
                </div>
                <div class="col-md-4">
                  <div class="card border-0">
                    <img src="./imgs/6.avif" class="card-img-top rounded-4 custom-hover" alt="Parsons Chair">
                    <div class="card-body">
                      <h5 class="card-title"><?php echo $lang['parsons-chair']; ?></h5>
                    </div>
                  </div>
              </div>
              <div class="col-md-4">
                <div class="card border-0">
                  <img src="./imgs/7.avif" class="card-img-top rounded-4 custom-hover" alt="Tranquil Bedframe">
                  <div class="card-body">
                    <h5 class="card-title"><?php echo $lang['tranquil-bedframe']; ?></h5>
                  </div>
                </div>
              </div>            
            </div>
            <div class="col-12 text-center">
           <a href="./products.html" class="text-decoration-none">
            <button class="mt-3 mb-5 border border-secondary btn btn-outline-muted btn-dark text-light"> <?php echo $lang['shop_collections']; ?>  </button>
          </a> </div>
         </div>
          </section>

          <!-- Sec3: About -->
           <section id="about">
            <div class="about container">
              <div class="row mb-5">
                <div class="col-md-6">
                  <h1> <?php echo $lang['transform']; ?> </h1>
                </div>
                <div class="col-md-6">
                  <p class="mt-5 fs-4"> <?php echo $lang['p-about1']; ?> </p>
                  
                  <p class=" pt-2 fs-4"> <?php echo $lang['p-about2']; ?> </p>
                </div>
              </div>
            </div>
           </section>

           <!-- Sec4: creative ideas -->
           <section>
            <div class=" shop container">
              <h3 class="my-5 text-end fs-1"> <?php echo $lang['creative']; ?></h3>
              <div class="row mb-5">
                <div class="col-md-3">
                  <div class="card border-0">
                    <img src="./imgs/8.avif" class="card-img-top rounded-circle custom-hover mb-5" alt="Chair">
                  </div>
                  </div>
                  <div class="col-md-3">
                    <div class="card border-0">
                      <img src="./imgs/9.avif" class="card-img-top rounded-circle custom-hover mb-5" alt="Mirror">
                    </div>
                </div>
                <div class="col-md-3">
                  <div class="card border-0">
                    <img src="./imgs/10.avif" class="card-img-top rounded-circle custom-hover mb-5" alt="BedRoom">
                  </div>
                </div> 
                <div class="col-md-3">
                  <div class="card border-0">
                    <img src="./imgs/11.avif" class="card-img-top rounded-circle custom-hover mb-5" alt="Decoration">
                  </div>
                </div>            
              </div>
           </div>
            </section>

            <!-- Our Customers -->
             <section>
              <div class="container">
                <h3 class="mt-5 fs-1"> <?php echo $lang['faq']; ?> </h3>
                <div class="row">
                  <div class="col-md-6">
                  <img src="./imgs/12.avif" class="w-75 rounded-4 mt-3 mb-5 img-fluid shadow-lg" alt="...">
                  </div>
                  <div class="col-md-6">
                    <div class="accordion accordion-flush my-5" id="accordionFlushExample">
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingOne">
                          <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                            <?php echo $lang['q1']; ?>
                          </button>
                        </h2>
                        <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                          <div class="accordion-body"> <?php echo $lang['q1-an']; ?> </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingTwo">
                          <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                            <?php echo $lang['q2']; ?>
                          </button>
                        </h2>
                        <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                          <div class="accordion-body"> <?php echo $lang['q2-an']; ?> </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingThree">
                          <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                            <?php echo $lang['q3']; ?>
                          </button>
                        </h2>
                        <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                          <div class="accordion-body"> <?php echo $lang['q3-an']; ?> </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingThree">
                          <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                            <?php echo $lang['q4']; ?>
                          </button>
                        </h2>
                        <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                          <div class="accordion-body"> <?php echo $lang['q4-an']; ?> </div>
                        </div>
                      </div>
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingThree">
                          <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                            <?php echo $lang['q5']; ?>
                          </button>
                        </h2>
                        <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                          <div class="accordion-body"> <?php echo $lang['q5-an']; ?> </div>
                        </div>
                      </div>
                    </div>                  
                  </div>
                </div>
              </div>
             </section>
    </header>
    

    
    <!-- Footer -->
<footer id="footer" class="bg-dark text-white pt-5 pb-1">
  <div class="container text-center text-center">
    <div class="row">
      <div class="col-md-4 col-lg-4 mx-auto mb-1 pb-3">
        <a href="./contact us.php" class="text-decoration-none fw-bold text-uppercase text-white fs-4 my-2 text-outline-warning"> <?php echo $lang['contact_footer']; ?> </a>       
        <p><i class="fas fa-home me-2 pt-4"></i> <?php echo $lang['address-footer']; ?></p>
          <p><i class="fas fa-envelope me-2"></i> Nestopia@gmail.com</p>
        <p><i class="fas fa-phone me-2"></i> +123 456 7890</p>
      </div> 
      
      <div class="d-flex justify-content-between my-1">
        <p>&copy; <?php echo $lang['inc-company']; ?></p>
        <ul class="custom-icon list-unstyled d-flex">
          <a href="https://www.facebook.com/?locale=ar_AR" target="_blank" class="text-white mx-2"><i class="fab fa-facebook-f fa-2x"></i></a>
            <a href="https://x.com/?lang=ar" target="_blank" class="text-white mx-2"><i class="fab fa-twitter fa-2x"></i></a>
            <a href="https://www.instagram.com/" target="_blank" class="text-white mx-2"><i class="fab fa-instagram fa-2x"></i></a>
        </ul>
      </div>
    </div>
  </div>
  </footer>

    <script src="./Js/bootstrap.bundle.min.js"> </script>
    <script>
    setTimeout(function () {
        const alert = document.querySelector('.custom-alert');
        if (alert) {
            alert.classList.add('fade-out');
            setTimeout(() => {
                alert.remove(); 
            }, 1000); 
        }
    }, 7000);
</script>

</body>
</html>
