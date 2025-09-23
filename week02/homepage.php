<!DOCTYPE html>
<html lang="en">
    <head>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Freelancer - Start Bootstrap Theme</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Lato:400,700,400italic,700italic" rel="stylesheet" type="text/css" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
    </head>
    <body id="page-top">
        <?php
        echo 'test';
           include('header.php');
         ?> 
        <!-- Masthead-->
        <h1 class="masthead-heading text-uppercase mb-0"></h1>
            <div class="container d-flex align-items-center flex-column">
                <!-- Icon Divider-->
                <div class="divider-custom divider-light">
                    <div class="divider-custom-line"></div>
                    <div class="divider-custom-icon"><i class="fas fa-star"></i></div>
                    <div class="divider-custom-line"></div>
                </div>
                <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                      <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
                      <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
                      <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
                    </div>
                    <div class="carousel-inner">
                      <div class="carousel-item active">
                        <img src="image1.jpg" class="d-block w-100" alt="第一張圖片">
                        <div class="carousel-caption d-none d-md-block">
                          <h5>human friend</h5>
                        </div>
                      </div>
                      <div class="carousel-item">
                        <img src="image2.jpg" class="d-block w-100" alt="第二張圖片">
                        <div class="carousel-caption d-none d-md-block">
                          <h5>quokka</h5>
                        </div>
                      </div>
                      <div class="carousel-item">
                        <img src="image3.jpg" class="d-block w-100" alt="第三張圖片">
                        <div class="carousel-caption d-none d-md-block">
                          <h5>quokka hometowm</h5>
                        </div>
                      </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
                      <span class="carousel-control-prev-icon"></span>
                      <span class="visually-hidden">上一張</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
                      <span class="carousel-control-next-icon"></span>
                      <span class="visually-hidden">下一張</span>
                    </button>
                  </div>
            </div>
        <!-- </header> -->
        <!-- Portfolio Section-->
        <section class="page-section bg-light" id="learning">
            <div class="container">
              <h2 class="page-section-heading text-center text-uppercase text-secondary mb-5">學習歷程</h2>
              <div class="row">
                <!-- 左側主要文章內容 -->
                <div class="col-md-8">
                  <div class="card mb-4">
                    <div class="card-body">
                      <h2 class="card-title">TITLE HEADING</h2>
                      <h5 class="card-subtitle mb-3 text-muted">Title description, Dec 7, 2017</h5>
                      <div class="bg-secondary text-white d-flex justify-content-center align-items-center mb-3" style="height:200px;">Image</div>
                      <p class="card-text">Some text..</p>
                      <p class="card-text">Sunt in culpa qui officia deserunt mollit anim id est laborum...</p>
                    </div>
                  </div>
                  <div class="card mb-4">
                    <div class="card-body">
                      <h2 class="card-title">TITLE HEADING</h2>
                      <h5 class="card-subtitle mb-3 text-muted">Title description, Sep 2, 2017</h5>
                      <div class="bg-secondary text-white d-flex justify-content-center align-items-center mb-3" style="height:200px;">Image</div>
                      <p class="card-text">Some text..</p>
                      <p class="card-text">Sunt in culpa qui officia deserunt mollit anim id est laborum...</p>
                    </div>
                  </div>
                </div>
          
                <!-- 右側個人資訊卡 -->
                <div class="col-md-4">
                  <div class="card mb-4">
                    <img src="ben.jpg" class="card-img-top" alt="Ben Wu">
                    <div class="card-body">
                      <h2 class="card-title">吳濟聰</h2>
                    </div>
                  </div>
                  <div class="card">
                    <div class="card-body">
                      <h3 class="card-title">聯絡方式</h3>
                      <ul class="list-unstyled">
                        <li>Email：benwu@im.fju.edu.tw</li>
                        <li>電話：02-29053938</li>
                        <li>個人網站：<a href="https://sites.google.com/view/jitsungwu/" target="_blank">吳濟聰老師簡介</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <!-- * *                               SB Forms JS                               * *-->
        <!-- * * Activate your form at https://startbootstrap.com/solution/contact-forms * *-->
        <!-- * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * * *-->
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
    </body>
</html>
