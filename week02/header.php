<?php
// week02/header.php

$current = basename($_SERVER['PHP_SELF']);
function nav_active($file) {
    global $current;
    return $current === $file ? ' active' : '';
}
?>

<!-- Navigation-->
        <nav class="navbar navbar-expand-lg bg-secondary text-uppercase fixed-top" id="mainNav">
            <div class="container">
              <a class="navbar-brand" href="index.html">矮袋鼠的學習歷程</a>
              <button class="navbar-toggler text-uppercase font-weight-bold bg-primary text-white rounded" 
                      type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive"
                      aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                Menu
                <i class="fas fa-bars"></i>
              </button>
              <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav nav-underline me-auto">
                <li class="nav-item">
                    <a class="nav-link<?=nav_active('homepage.php')?>" aria-current="page" href="homepage.php">首頁</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?=nav_active('intro.php')?>" href="intro.php">個人簡介</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?=nav_active('introduce2.php')?>" href="introduce2.php">簡歷</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link<?=nav_active('web.php')?>" href="web.php">進階Web程式設計</a>
                </li>
                </ul>
              </div>
            </div>
          </nav>
          
          
        