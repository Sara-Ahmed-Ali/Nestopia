<?php
include "language.php";

$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">    <link rel="stylesheet" href="./Css/all.min.css">
    <link rel="stylesheet" href="./Css/all.min.css">
    <link rel="stylesheet" href="./Css/bootstrap.min.css">
    <link rel="stylesheet" href="./Css/style.css">
</head>
<body>

     <!-- navbar -->
     <div class="nav">
        <nav class="navbar navbar-expand-lg me-0" style="background-color: rgb(250, 188, 113); width: 100%;">
             <div class="container-fluid">
                 <a class="navbar-brand" href="./home.php"><h2 class="logo mt-1 pe-5 fs-2" style="margin-left: 9px;"> NESTOPIA </h2> </a>
                 <button class="navbar-toggler bg-warning" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                 <span class="navbar-toggler-icon"></span>
                 </button>
             <div class="collapse navbar-collapse" style="margin-left: 160px;" id="navbarSupportedContent">
                 <ul class="navbar-nav mb-lg-0"> 
                     <li class="nav-item">
                     <a class="nav-link active" aria-current="page" href="./home.php"> <?php echo $lang['home']; ?></a>
                      </li>
                     <li class="nav-item">
                      <a class="nav-link" href="home.php#about"> <?php echo $lang['about']; ?></a>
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
    
    <header>     

      <!-- Cart icon -->
         <a href="cart.php" class="btn btn-dark position-fixed" style="bottom: 20px; right: 20px; z-index: 1100;">
             <?php echo $lang['cart2']; ?> <span id="cart-count" class="badge bg-danger" style="font-size:15px;"><?php echo $cart_count; ?></span> <br>
             <span class="ms-2"><?php echo $lang['show-cart']; ?></span>
         </a>

        <!-- Products -->
         <section>
            <div class="container" style="margin-left: 8%; margin-top: 5%;">
              <h3 class="text-center pb-4"> <?php echo $lang['all-products']; ?> </h3>
              <div class="row">
                <div class="col-md-3">
                  <div class="card border-0">
                    <a href="#sofas">
                    <img src="./imgs/13.avif" class="card-img-top rounded-4 custom-hover" alt="Sofa">
                    </a>
                    <div class="card-body text-center">
                      <a href="#sofas">
                        <button type="button" class="btn btn-dark text-light border-0 btn btn-outline-warning mb-2"><?php echo $lang['sofa']; ?></button>
                        </a>
                    </div>
                  </div>
                  </div>
                  <div class="col-md-3">
                    <div class="card border-0">
                      <a href="#chairs">
                      <img src="./imgs/14.avif" class="card-img-top rounded-4 custom-hover"  style="height: 349px; width: 260px" alt="chair">
                      </a>
                      <div class="card-body text-center">
                        <a href="#chairs">
                          <button type="button" class="btn btn-dark text-light border-0 btn btn-outline-warning mb-2"><?php echo $lang['table&chair']; ?></button>
                          </a>
                      </div>
                    </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0">
                          <a href="#beds">
                          <img src="./imgs/15.avif" class="card-img-top rounded-4 custom-hover"  style="height: 349px; width: 270px;" alt="bed">
                          </a>
                          <div class="card-body text-center">
                            <a href="#beds">
                              <button type="button" class="btn btn-dark text-light border-0 btn btn-outline-warning mb-2"><?php echo $lang['bed']; ?></button>
                              </a>
                          </div>
                        </div>
                        </div>   
                     <div class="col-md-3">
                         <div class="card border-0">
                          <a href="#kids">
                            <img src="./imgs/16.webp" class="card-img-top rounded-4 custom-hover"  style="height: 349px; width: 290px;" alt="kids">
                            <div class="card-body text-center">
                            <a href="#kids">
                             <button type="button" class="btn btn-dark text-light border-0 btn btn-outline-warning mb-2"><?php echo $lang['kids']; ?></button>
                            </a>
                            </div>
                        </div>
                    </div>           
              </div>
           </div>
        </section>

        <!-- Sofas -->
        <section>
            <div class="container" id="sofas" style="margin-left: 8%; margin-top: 6%; margin-bottom: 5%;">
              <h3 class="my-5 text-center pb-4" > <?php echo $lang['sofa']; ?>  </h3>
              <div class="row">
                <div class="col-md-3">
                  <div class="card border-0">
                    <img src="./imgs/17.webp" class="card-img-top rounded-4 custom-hover" alt="Fabric Sofa">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $lang['s1']; ?></h5>
                        <p> <?php echo $lang['s1-d']; ?> </p>
                        <p class="border border-5 text-center px-1"> EGP 8,999 </p>           
                        <div class="text-center">
                            <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(1)"><?php echo $lang['add-cart']; ?></button>
                             </div>
                    </div>
                  </div>
                  </div>
                  <div class="col-md-3">
                    <div class="card border-0">
                      <img src="./imgs/18.avif" class="card-img-top rounded-4 custom-hover" alt="Leather & Coated">
                      <div class="card-body">
                        <h5 class="card-title"><?php echo $lang['s2']; ?></h5>
                        <p> <?php echo $lang['s2-d']; ?> </p>
                        <p class="border border-5 text-center px-1"> EGP 79,995 </p>
                        <div class="text-center">
                                <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(2)"><?php echo $lang['add-cart']; ?></button>
                                 </div>
                      </div>
                    </div>
                </div>
                <div class="col-md-3">
                  <div class="card border-0">
                    <img src="./imgs/19.avif" class="card-img-top rounded-4 custom-hover" alt="Sofa-beds">
                    <div class="card-body">
                      <h5 class="card-title"><?php echo $lang['s3']; ?></h5>
                      <p> <?php echo $lang['s3-d']; ?> </p>
                      <p class="border border-5 text-center px-1"> EGP 89,285 </p>
                      <div class="text-center">
                            <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(3)"><?php echo $lang['add-cart']; ?></button>
                            </div>
                    </div>
                  </div>
                </div>  
                <div class="col-md-3">
                    <div class="card border-0">
                      <img src="./imgs/20.avif" class="card-img-top rounded-4 custom-hover" alt="Modular sofa">
                      <div class="card-body">
                        <h5 class="card-title"><?php echo $lang['s4']; ?></h5>
                        <p> <?php echo $lang['s4-d']; ?></p>
                        <p class="border border-5 text-center px-1"> EGP 124,485 </p>
                        <div class="text-center">
                                <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(4)"><?php echo $lang['add-cart']; ?></button>
                                </div>
                      </div>
                    </div>
                  </div>          
              </div>
           </div>
            </section>

        <!-- Chairs -->
        <section>
            <div class="container" id="chairs" style="margin-left: 8%; margin-top: 6%; margin-bottom: 5%;">
              <h3 class="my-5 text-center pb-4" > <?php echo $lang['table&chair']; ?>  </h3>
              <div class="row">
                <div class="col-md-3">
                  <div class="card border-0">
                    <img src="./imgs/21.avif" class="card-img-top rounded-4 custom-hover" alt="Dining Sets">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $lang['t1']; ?></h5>
                        <p> <?php echo $lang['t1-d']; ?> </p>
                        <p class="border border-5 text-center px-1"> EGP 66,965 </p>
                        <div class="text-center">
                                <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(5)"><?php echo $lang['add-cart']; ?></button>
                                 </div>
                    </div>
                  </div>
                  </div>
                  <div class="col-md-3">
                    <div class="card border-0">
                      <img src="./imgs/22.avif" class="card-img-top rounded-4 custom-hover" style="height: 261px;" alt="Armchairs">
                      <div class="card-body">
                        <h5 class="card-title"><?php echo $lang['t2']; ?></h5>
                        <p> <?php echo $lang['t2-d']; ?> </p>
                        <p class="border border-5 text-center px-1"> EGP 19,995 </p>
                        <div class="text-center">
                                <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(6)"><?php echo $lang['add-cart']; ?></button>
                                 </div>
                      </div>
                    </div>
                </div>
                <div class="col-md-3">
                  <div class="card border-0">
                    <img src="./imgs/23.avif" class="card-img-top rounded-4 custom-hover" alt="Office chairs">
                    <div class="card-body">
                      <h5 class="card-title"><?php echo $lang['t3']; ?></h5>
                      <p> <?php echo $lang['t3-d']; ?> </p>
                      <p class="border border-5 text-center px-1"> EGP 13,495 </p>
                      <div class="text-center">
                            <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(7)"><?php echo $lang['add-cart']; ?></button>
                             </div>
                    </div>
                  </div>
                </div>  
                <div class="col-md-3">
                    <div class="card border-0">
                      <img src="./imgs/24.avif" class="card-img-top rounded-4 custom-hover" alt="Modular sofa">
                      <div class="card-body">
                        <h5 class="card-title"><?php echo $lang['t4']; ?> </h5>
                        <p> <?php echo $lang['t4-d']; ?> </p>
                        <p class="border border-5 text-center px-1"> EGP 12,495 </p>
                        <div class="text-center">
                                <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(8)"><?php echo $lang['add-cart']; ?></button>
                                </div>
                      </div>
                    </div>
                  </div>          
              </div>
           </div>
            </section>

        <!-- Beds -->
        <section>
            <div class="container" id="beds" style="margin-left: 8%; margin-top: 6%; margin-bottom: 5%;">
              <h3 class="my-5 text-center pb-4" > <?php echo $lang['bed']; ?>  </h3>
              <div class="row">
                <div class="col-md-3">
                    <div class="card border-0">
                      <img src="./imgs/27.avif" class="card-img-top rounded-4 custom-hover" style="height: 261px;" alt="Guest bed">
                      <div class="card-body">
                        <h5 class="card-title"><?php echo $lang['b1']; ?> </h5>
                        <p> <?php echo $lang['b1-d']; ?> </p>
                        <p class="border border-5 text-center px-1"> EGP 14,995 </p>
                        <div class="text-center">
                                <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(9)"><?php echo $lang['add-cart']; ?></button>
                                 </div>
                      </div>
                    </div>
                </div>
                <div class="col-md-3">
                  <div class="card border-0">
                    <img src="./imgs/25.avif" class="card-img-top rounded-4 custom-hover" alt="Bed with storage">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $lang['b2']; ?></h5>
                        <p> <?php echo $lang['b2-d']; ?> </p>
                        <p class="border border-5 text-center px-1"> EGP 35,995 </p>
                        <div class="text-center">
                                <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(10)"><?php echo $lang['add-cart']; ?></button>
                                </div>
                    </div>
                  </div>
                  </div>
                <div class="col-md-3">
                  <div class="card border-0">
                    <img src="./imgs/28.avif" class="card-img-top rounded-4 custom-hover" alt="Bunk bed">
                    <div class="card-body">
                      <h5 class="card-title"><?php echo $lang['b3']; ?></h5>
                      <p> <?php echo $lang['b3-d']; ?></p>
                      <p class="border border-5 text-center px-1"> EGP 20,995 </p>
                      <div class="text-center">
                            <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(11)"><?php echo $lang['add-cart']; ?></button>
                             </div>
                    </div>
                  </div>
                </div>  
                <div class="col-md-3">
                    <div class="card border-0">
                      <img src="./imgs/26.avif" class="card-img-top rounded-4 custom-hover" alt="Upholstered bed">
                      <div class="card-body">
                        <h5 class="card-title"><?php echo $lang['b4']; ?> </h5>
                        <p> <?php echo $lang['b4-d']; ?> </p>
                        <p class="border border-5 text-center px-1"> EGP 24,995 </p>
                        <div class="text-center">
                                <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(12)"><?php echo $lang['add-cart']; ?></button>
                                 </div>
                      </div>
                    </div>
                  </div>          
              </div>
           </div>
            </section>

        <!-- Kids -->
        <section>
            <div class="container" id="kids" style="margin-left: 8%; margin-top: 6%; margin-bottom: 5%;">
              <h3 class="my-5 text-center pb-4" > <?php echo $lang['kids2']; ?>  </h3>
              <div class="row">
                <div class="col-md-3">
                    <div class="card border-0">
                      <img src="./imgs/29.avif" class="card-img-top rounded-4 custom-hover" style="height: 261px;" alt="Kids bed">
                      <div class="card-body">
                        <h5 class="card-title"><?php echo $lang['k1']; ?></h5>
                        <p> <?php echo $lang['k1-d']; ?> </p>
                        <p class="border border-5 text-center px-1"> EGP 14,695 </p>
                        <div class="text-center">
                                <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(13)"><?php echo $lang['add-cart']; ?></button>
                             </div>
                      </div>
                    </div>
                </div>
                <div class="col-md-3">
                  <div class="card border-0">
                    <img src="./imgs/30.avif" class="card-img-top rounded-4 custom-hover" alt="Kids chair">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $lang['k2']; ?></h5>
                        <p> <?php echo $lang['k2-d']; ?> </p>
                        <p class="border border-5 text-center px-1"> EGP 1,000 </p>
                        <div class="text-center">
                                <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(14)"><?php echo $lang['add-cart']; ?></button>
                                 </div>
                    </div>
                  </div>
                  </div>
                <div class="col-md-3">
                  <div class="card border-0">
                    <img src="./imgs/31.avif" class="card-img-top rounded-4 custom-hover" alt="Kids benches">
                    <div class="card-body">
                      <h5 class="card-title"><?php echo $lang['k3']; ?></h5>
                      <p> <?php echo $lang['k3-d']; ?> </p>
                      <p class="border border-5 text-center px-1"> EGP 1,000 </p>
                      <div class="text-center">
                            <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(15)"><?php echo $lang['add-cart']; ?></button>
                             </div>
                    </div>
                  </div>
                </div>  
                <div class="col-md-3">
                    <div class="card border-0">
                      <img src="./imgs/32.avif" class="card-img-top rounded-4 custom-hover" alt="Study furniture">
                      <div class="card-body">
                        <h5 class="card-title"><?php echo $lang['k4']; ?> </h5>
                        <p> <?php echo $lang['k4-d']; ?> </p>
                        <p class="border border-5 text-center px-1"> EGP 6,995</p>
                        <div class="text-center">
                                <button type="button" class="btn btn-warning text-dark border-0 btn btn-outline-muted mb-2 add-to-cart" onclick="addToCart(16)"><?php echo $lang['add-cart']; ?></button>
                                </div>
                      </div>
                    </div>
                  </div>          
              </div>
           </div>
            </section>

     <!-- Toast Notification -->
          <div class="position-fixed bottom-0 start-0 p-5" style="z-index: 9999">
           <div id="cartToast" class="toast align-items-center text-bg-success border-0" role="alert">
            <div class="d-flex">
              <div class="toast-body"><?php echo $lang['notification']; ?></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
          </div>
          </div>

    </header>

<!-- Footer -->
<footer id="footer" class="bg-dark text-white pt-5 pb-1" style="width: 100%;">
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
     let cartCount = 0;

        function addToCart(productId) {
         cartCount++;
         document.getElementById('cart-count').innerText = cartCount;

        let toastEl = document.getElementById('cartToast');
        let toast = new bootstrap.Toast(toastEl);
        toast.show();

        fetch("add-to-cart.php", {
           method: "POST",
           headers: {
            "Content-Type": "application/x-www-form-urlencoded"
          },
           body: "id=" + productId
       });
}

</script>

</body>
</html>