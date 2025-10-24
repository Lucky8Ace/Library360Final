<!DOCTYPE html>
<html class="wide wow-animation" lang="en">

<head>
  <title>Library|360</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width height=device-height initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <link rel="icon" href="images/favicon.ico" type="image/x-icon">
  <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Montserrat:300,300i,400,400i,500,600,700,800%7CPoppins:600">
  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" href="css/fonts.css">
  <link rel="stylesheet" href="css/style.css">
  <style>
    .ie-panel {
      display: none;
      background: #212121;
      padding: 10px 0;
      box-shadow: 3px 3px 5px 0 rgba(0, 0, 0, .3);
      clear: both;
      text-align: center;
      position: relative;
      z-index: 1;
    }

    html.ie-10 .ie-panel,
    html.lt-ie-10 .ie-panel {
      display: block;
    }
  </style>
</head>

<body>
  <div class="ie-panel"><a href="http://windows.microsoft.com/en-US/internet-explorer/"><img src="images/ie8-panel/warning_bar_0000_us.jpg" height="42" width="820" alt="You are using an outdated browser. For a faster, safer browsing experience, upgrade for free today."></a></div>
  <div class="preloader">
    <div class="preloader-inner">
      <div class="preloader-top">
        <div class="preloader-top-sun"><img src="images/preloader-default-90x73.png" alt="" width="90" height="73" />
        </div>
      </div>
    </div>
  </div>
  <div class="page">
    <!--Header Main Classic-->
    <!-- RD Navbar-->
    <div class="rd-navbar-wrap header-main-classic">
      <nav class="rd-navbar rd-navbar-modern" data-layout="rd-navbar-fixed" data-sm-layout="rd-navbar-fixed" data-md-layout="rd-navbar-fixed" data-md-device-layout="rd-navbar-fixed" data-lg-layout="rd-navbar-static" data-lg-device-layout="rd-navbar-fixed" data-xl-layout="rd-navbar-static" data-xl-device-layout="rd-navbar-static" data-lg-stick-up-offset="46px" data-xl-stick-up-offset="46px" data-xxl-stick-up-offset="46px" data-lg-stick-up="true" data-xl-stick-up="true" data-xxl-stick-up="true">
        <div class="rd-navbar-main-outer">
          <div class="rd-navbar-main">
            <!-- RD Navbar Panel-->
            <div class="rd-navbar-panel">
              <!-- RD Navbar Toggle-->
              <button class="rd-navbar-toggle" data-rd-navbar-toggle=".rd-navbar-nav-wrap"><span></span></button>
              <!-- RD Navbar Brand-->
              <div class="rd-navbar-brand"><a class="brand" href="index.html"><img class="brand-logo-dark" src="icons/main_logo.png" alt="" width="250" height="80" /><img class="brand-logo-light" src="icons/main_logo.png" alt="" width="118" height="30" /></a>
              </div>
            </div>
            <div class="rd-navbar-nav-wrap">
              <!-- RD Navbar Nav-->
              <ul class="rd-navbar-nav">

                <li class="rd-nav-item"><a class="rd-nav-link" href="#">Action</a>
                  <!-- RD Navbar Dropdown-->
                  <ul class="rd-menu rd-navbar-dropdown">
                    <li class="rd-dropdown-item"><a class="rd-dropdown-link" href="{{ route('search') }}">Search</a></li>
                    <li class="rd-dropdown-item"><a class="rd-dropdown-link" href="{{ route('Transaction') }}">Transaction</a></li>
                    <li class="rd-dropdown-item"><a class="rd-dropdown-link" href="movies-3.html">History</a></li>
                  </ul>
                </li>
                <li class="rd-nav-item"><a class="rd-nav-link" href="blog.html">Notifications</a>
                  <!-- RD Navbar Dropdown-->
                  <ul class="rd-menu rd-navbar-dropdown">
                    <li class="rd-dropdown-item">
                      <a class="rd-dropdown-link" href="blog-post.html">
                        <div class="notification-item">
                          <div class="notification-title">Overdue Book</div>
                          <div class="notification-text">
                            "The Great Adventure" is due for return in 2 days
                          </div>
                        </div>
                        <div class="notification-item">
                          <div class="notification-title">Return Reminder</div>
                          <div class="notification-text">
                            "Digital Dreams" should be returned by tomorrow
                          </div>
                        </div>
                        <div class="notification-item" style="border-left-color: #dc3545;">
                          <div class="notification-title">Late Return Warning</div>
                          <div class="notification-text">
                            "History of Tomorrow" is 3 days overdue!<br>
                            Penalty: &#8369;5 per day (Current: &#8369;15)
                          </div>
                        </div>
                      </a>
                    </li>
                  </ul>
                </li>
                <li class="rd-nav-item"><a class="rd-nav-link" href="#">My Account</a>
                  <!-- RD Navbar Megamenu-->
                 <ul class="rd-menu rd-navbar-megamenu">
  <li class="rd-megamenu-item">
    <p class="rd-megamenu-title">Account</p>
    <div class="rd-megamenu-block">

      <ul class="rd-megamenu-list" style="display: flex; align-items: center; gap: 10px;">
        @auth
          {{-- Profile Circle --}}
          <li class="rd-megamenu-list-item" style="list-style: none;">
            <div style="
              width: 45px;
              height: 45px;
              border-radius: 50%;
              background: linear-gradient(135deg, #006633, #ffd100);
              display: flex;
              align-items: center;
              justify-content: center;
              font-weight: 700;
              color: white;
              font-size: 20px;
              text-transform: uppercase;
              box-shadow: 0 2px 4px rgba(0,0,0,0.2);
            ">
              {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
          </li>

          {{-- User Info --}}
          <li class="rd-megamenu-list-item">
            <span class="rd-megamenu-list-text" style="font-weight: 600; color: #222;">
              Name: {{ Auth::user()->name }}
            </span><br>
            <span class="rd-megamenu-list-text" style="font-weight: 600; color: #222;">
              Email: {{ Auth::user()->email }}
            </span>
          </li>

        @else
          {{-- Guest Avatar --}}
          <li class="rd-megamenu-list-item" style="list-style: none;">
            <div style="
              width: 45px;
              height: 45px;
              border-radius: 50%;
              background: #ccc;
              display: flex;
              align-items: center;
              justify-content: center;
              font-weight: 700;
              color: #555;
              font-size: 20px;
            ">
              G
            </div>
          </li>
          <li class="rd-megamenu-list-item">
            <span class="rd-megamenu-list-text" style="font-weight: 600; color: #222;">Guest</span>
          </li>
        @endauth
      </ul>

      <ul class="rd-megamenu-list">
        <li class="rd-megamenu-list-item">
            <a class="rd-megamenu-list-link" href="{{ route('edits') }}">Edit Profile</a>
        </li>
        <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="signout.html">Sign Out</a></li>
        <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="userdata.html">User Data</a></li>
      </ul>

    </div>
  </li>
</ul>
                    <ul class="rd-menu rd-navbar-megamenu">
                    <li class="rd-megamenu-item">
                        <p class="rd-megamenu-title">Account</p>
                        <div class="rd-megamenu-block">

                        <ul class="rd-megamenu-list" style="display: flex; align-items: center; gap: 10px;">
                            @auth
                            {{-- Profile Circle --}}
                            <li class="rd-megamenu-list-item" style="list-style: none;">
                                <div style="
                                width: 45px;
                                height: 45px;
                                border-radius: 50%;
                                background: linear-gradient(135deg, #006633, #ffd100);
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-weight: 700;
                                color: white;
                                font-size: 20px;
                                text-transform: uppercase;
                                box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                                ">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            </li>

                            {{-- User Info --}}
                            <li class="rd-megamenu-list-item">
                                <span class="rd-megamenu-list-text" style="font-weight: 600; color: #222;">
                                Name: {{ Auth::user()->name }}
                                </span><br>
                                <span class="rd-megamenu-list-text" style="font-weight: 600; color: #222;">
                                Email: {{ Auth::user()->email }}
                                </span>
                            </li>

                            @else
                            {{-- Guest Avatar --}}
                            <li class="rd-megamenu-list-item" style="list-style: none;">
                                <div style="
                                width: 45px;
                                height: 45px;
                                border-radius: 50%;
                                background: #ccc;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                font-weight: 700;
                                color: #555;
                                font-size: 20px;
                                ">
                                G
                                </div>
                            </li>
                            <li class="rd-megamenu-list-item">
                                <span class="rd-megamenu-list-text" style="font-weight: 600; color: #222;">Guest</span>
                            </li>
                            @endauth
                        </ul>

                        <ul class="rd-megamenu-list">
                            <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="edit-profile.html">Edit Profile</a></li>
                            <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="signout.html">Sign Out</a></li>
                            <li class="rd-megamenu-list-item"><a class="rd-megamenu-list-link" href="userdata.html">User Data</a></li>
                        </ul>

                        </div>
                    </li>
                    </ul>

            </div>
            <!--RD Navbar Search-->
            <div class="rd-navbar-search">
              <button class="rd-navbar-search-toggle rd-navbar-fixed-element-2" data-rd-navbar-toggle=".rd-navbar-search"><span></span></button>
              <form class="rd-search rd-search-custom" action="search-results.html" data-search-live="rd-search-results-live" method="GET">
                <div class="form-wrap">
                  <label class="form-label" for="rd-navbar-search-form-input">Search</label>
                  <input class="rd-navbar-search-form-input form-input" id="rd-navbar-search-form-input" type="text" name="s" autocomplete="off" />
                  <div class="rd-search-results-live" id="rd-search-results-live"></div>
                </div>
                <button class="rd-search-form-submit fa-search" type="submit"></button>
              </form>
            </div>
          </div>
        </div>
      </nav>
    </div>
    <!-- FScreen-->
    <section class="section bg-custom-1 position-relative context-dark">
      <div class="swiper-container swiper-slider swiper-slider-1" data-loop="true" data-autoplay="50000" data-simulate-touch="false">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <div class="swiper-slide-caption main-section text-center text-md-start">
              <div class="container">
                <div class="row row-40 flex-column-reverse flex-md-row justify-content justify-content-lg-between">
                  <div class="col-md-6 col-lg-5 col-xl-6">
                    <ul class="list-movie-info" data-caption-animate="fadeIn" data-caption-delay="50">
                      <li>USA</li>
                      <li>Sep 30, 2021</li>
                      <li>Rating: 5,3\10</li>
                    </ul>

                    <!-- TEST -->

                    @if(empty($users))
                    <p>No users found in MongoDB</p>
                    @else
                    @foreach($users as $user)
                    <h1>
                      {{ (string) $user->_id }} - {{ $user->name }} ({{ $user->email }}) - Role: {{ $user->role }}
                    </h1>
                    @endforeach
                    @endif



                    <!-- TEST -->
                    <p class="block-9" data-caption-animate="fadeInUp" data-caption-delay="250">A young boy named Harry Potter discovers he's a wizard and attends Hogwarts School of Witchcraft and Wizardry, where he makes friends, learns magic, and battles the dark wizard Voldemort..</p>
                    <div class="text-center text-lg-start button-custom-offset"><a class="button button-custom" href="https://youtu.be/d5k9CILJivQ" data-lightgallery="item" data-caption-animate="fadeInUp" data-caption-delay="450"><span class="icon mdi mdi-play"></span>Read now</a></div>
                  </div>
                  <div class="col-md-6 col-lg-7 col-xl-5 onset-1">
                    <div class="slider-image onset-left-2">

                      <!--- FOR TESTING PURPOSES ONLY --->
                      <img

                        alt="Book Image"
                        width="422"
                        height="522" />
                      <!--- FOR TESTING PURPOSES ONLY --->


                      <div class="slider-image-title"><span>Fantasy</span></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="swiper-slide-caption main-section text-center text-md-start">
              <div class="container">
                <div class="row row-40 flex-column-reverse flex-md-row justify-content justify-content-lg-between">
                  <div class="col-md-6 col-lg-5 col-xl-6">
                    <ul class="list-movie-info" data-caption-animate="fadeIn" data-caption-delay="50">
                      <li>USA</li>
                      <li>Sep 29, 2021</li>
                      <li>Rating: 9,8\10</li>
                    </ul>
                    <h1 class="block-8" data-caption-animate="fadeInUp" data-caption-delay="100">The Sea Around Us</h1>
                    <p class="block-9" data-caption-animate="fadeInUp" data-caption-delay="250">The Sea Around Us is a nonfiction book by Rachel Carson that explores the science, mystery, and beauty of the oceans, revealing their powerful influence on Earth’s climate, life, and history..</p>
                    <div class="text-center text-lg-start button-custom-offset"><a class="button button-custom" href="https://youtu.be/d5k9CILJivQ" data-lightgallery="item" data-caption-animate="fadeInUp" data-caption-delay="450"><span class="icon mdi mdi-play"></span>Read now</a></div>
                  </div>
                  <div class="col-md-6 col-lg-7 col-xl-5 onset-1">
                    <div class="slider-image onset-left-2"><img src="icons/sea.jpg" alt="" width="422" height="522" />
                      <div class="slider-image-title"><span>Non-Fiction</span></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide">
            <div class="swiper-slide-caption main-section text-center text-md-start">
              <div class="container">
                <div class="row row-40 flex-column-reverse flex-md-row justify-content justify-content-lg-between">
                  <div class="col-md-6 col-lg-5 col-xl-6">
                    <ul class="list-movie-info" data-caption-animate="fadeIn" data-caption-delay="50">
                      <li>USA</li>
                      <li>mar 29, 2021</li>
                      <li>Rating: 7,5\10</li>
                    </ul>
                    <h1 class="block-8" data-caption-animate="fadeInUp" data-caption-delay="100">Dune</h1>
                    <p class="block-9" data-caption-animate="fadeInUp" data-caption-delay="250">Dune is a science fiction novel by Frank Herbert about a young noble, Paul Atreides, who rises to power on the desert planet Arrakis, where control of a valuable spice determines the fate of empires..</p>
                    <div class="text-center text-lg-start button-custom-offset"><a class="button button-custom" href="https://youtu.be/d5k9CILJivQ" data-lightgallery="item" data-caption-animate="fadeInUp" data-caption-delay="450"><span class="icon mdi mdi-play"></span>Read now</a></div>
                  </div>
                  <div class="col-md-6 col-lg-7 col-xl-5 onset-1">
                    <div class="slider-image onset-left-2"><img src="icons/dune.jpeg" alt="" width="422" height="522" />
                      <div class="slider-image-title"><span>Sci-Fi</span></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!--Swiper Pagination-->
        <div class="swiper-pagination"></div>
        <!--Swiper Navigation-->
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
      </div>
      <div class="figure-classic-pattern"></div>
      <div class="figure-classic-pattern v-2"></div>
      <div class="figure-classic-pattern v-3"></div>
    </section>
    <!--Popular Movies-->
    <section class="section section-lg bg-default">
      <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="100">
          <h2>Popular Books</h2>
          <p>Here are some of the most popular books that our users & viewers enjoy.</p>
        </div>
        <div class="owl-carousel owl-theme-1 wow fadeIn" data-items="1" data-sm-items="2" data-md-items="3" data-lg-items="3" data-xl-items="3" data-xxl-items="3" data-margin="15px" data-xxl-margin="40px" data-nav="true" data-dots="false" data-autoplay="true" data-wow-delay="100">
          <div class="item">
            <div class="box-nina">
              <div class="box-nina-media"><img src="icons/onyx.png" alt="" width="356" height="412" />
              </div>
              <div class="box-nina-text">
                <h4><a class="link-white" href="movie-page.html">Onyx Storm</a></h4>
                <div class="box-nina-info"><span class="icon mdi mdi-calendar-today"></span><span>2021, Drama</span></div>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="box-nina">
              <div class="box-nina-media"><img src="icons/emperor.jpg" alt="" width="356" height="412" />
              </div>
              <div class="box-nina-text">
                <h4><a class="link-white" href="movie-page.html">Emperor of Gladness</a></h4>
                <div class="box-nina-info"><span class="icon mdi mdi-calendar-today"></span><span>2021, Drama</span></div>
              </div>
              <div class="box-nina-badge">new</div>
            </div>
          </div>
          <div class="item">
            <div class="box-nina">
              <div class="box-nina-media"><img src="icons/ugly.jpg" alt="" width="356" height="412" />
              </div>
              <div class="box-nina-text">
                <h4><a class="link-white" href="movie-page.html">Beautiful Ugly</a></h4>
                <div class="box-nina-info"><span class="icon mdi mdi-calendar-today"></span><span>2021, Documentary, Sport</span></div>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="box-nina">
              <div class="box-nina-media"><img src="icons/kata.jpg" alt="" width="356" height="412" />
              </div>
              <div class="box-nina-text">
                <h4><a class="link-white" href="movie-page.html">Katabasis</a></h4>
                <div class="box-nina-info"><span class="icon mdi mdi-calendar-today"></span><span>2021, Action</span></div>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="box-nina">
              <div class="box-nina-media"><img src="icons/flesh.jpg" alt="" width="356" height="412" />
              </div>
              <div class="box-nina-text">
                <h4><a class="link-white" href="movie-page.html">Flesh</a></h4>
                <div class="box-nina-info"><span class="icon mdi mdi-calendar-today"></span><span>2021, Sci-fi</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--Trending TV Shows-->
    <section class="section section-lg bg-default">
      <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="300">
          <h2>New Books in the Shelf</h2>
          <p>Check out this new books.</p>
        </div>
        <div class="owl-carousel owl-theme-1 wow fadeIn" data-items="1" data-sm-items="2" data-md-items="3" data-lg-items="3" data-xl-items="3" data-xxl-items="3" data-margin="15px" data-xxl-margin="40px" data-nav="true" data-dots="false" data-autoplay="true" data-wow-delay="450">
          <div class="item">
            <div class="box-nina">
              <div class="box-nina-media"><img src="icons/deep.jpg" alt="" width="356" height="412" />
              </div>
              <div class="box-nina-text">
                <h4><a class="link-white" href="movie-page.html">Deep End</a></h4>
                <div class="box-nina-info"><span class="icon mdi mdi-calendar-today"></span><span>2021, Drama</span></div>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="box-nina">
              <div class="box-nina-media"><img src="icons/hunch.jpg" alt="" width="356" height="412" />
              </div>
              <div class="box-nina-text">
                <h4><a class="link-white" href="movie-page.html">Hunch</a></h4>
                <div class="box-nina-info"><span class="icon mdi mdi-calendar-today"></span><span>2021, Drama</span></div>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="box-nina">
              <div class="box-nina-media"><img src="icons/witch.jpg" alt="" width="356" height="412" />
              </div>
              <div class="box-nina-text">
                <h4><a class="link-white" href="movie-page.html">Witch For The Wayward Girls</a></h4>
                <div class="box-nina-info"><span class="icon mdi mdi-calendar-today"></span><span>2021, Action</span></div>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="box-nina">
              <div class="box-nina-media"><img src="icons/remember.jpg" alt="" width="356" height="412" />
              </div>
              <div class="box-nina-text">
                <h4><a class="link-white" href="movie-page.html">Say You'll Remember Me</a></h4>
                <div class="box-nina-info"><span class="icon mdi mdi-calendar-today"></span><span>2021, Adventures</span></div>
              </div>
            </div>
          </div>
          <div class="item">
            <div class="box-nina">
              <div class="box-nina-media"><img src="icons/woods.jpg" alt="" width="356" height="412" />
              </div>
              <div class="box-nina-text">
                <h4><a class="link-white" href="movie-page.html">Out Of The Woods</a></h4>
                <div class="box-nina-info"><span class="icon mdi mdi-calendar-today"></span><span>2021, Comedy</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--Popular Categories-->
    <section class="section section-lg bg-gray-900 context-dark">
      <div class="container">
        <div class="row row-50 flex-lg-row-reverse align-items-center justify-content-xl-between">
          <div class="col-lg-4 col-xl-5 col-xxl-4">
            <div class="block-7">
              <h2 class="wow fadeIn">Popular <br> Categories</h2>
              <p class="text-2 block-10 mt-md-20 mt-xxl-35 wow fadeIn" data-wow-delay=".025s">This are the Categories currently Trending with our readers</p><a class="button button-lg button-primary mt-md-20 mt-xxl-44 wow fadeIn" href="categories.html" data-wow-delay=".05s">view all</a>
            </div>
          </div>
          <div class="col-lg-8 col-xl-7">
            <div class="row row-30">
              <div class="col-sm-6 wow fadeIn"><a class="destination-1 context-dark" href="categories.html">
                  <figure class="destination-1-figure">
                    <div class="destination-1-image bg-image" style="background-image: url(icons/fireworks.jpeg);"></div>
                  </figure>
                  <div class="destination-1-caption">
                    <p class="heading-4 destination-1-title">Dramas</p>
                  </div>
                </a>
              </div>
              <div class="col-sm-6 wow fadeIn" data-wow-delay=".025s"><a class="destination-1 context-dark" href="categories.html">
                  <figure class="destination-1-figure">
                    <div class="destination-1-image bg-image" style="background-image: url(icons/sapiens.jpg);"></div>
                  </figure>
                  <div class="destination-1-caption">
                    <p class="heading-4 destination-1-title">Non-Fiction</p>
                  </div>
                </a>
              </div>
              <div class="col-sm-6 wow fadeIn" data-wow-delay=".025s"><a class="destination-1 context-dark" href="categories.html">
                  <figure class="destination-1-figure">
                    <div class="destination-1-image bg-image" style="background-image: url(icons/ghost.jpg);"></div>
                  </figure>
                  <div class="destination-1-caption">
                    <p class="heading-4 destination-1-title">Horror</p>
                  </div>
                </a>
              </div>
              <div class="col-sm-6 wow fadeIn" data-wow-delay=".05s"><a class="destination-1 context-dark" href="categories.html">
                  <figure class="destination-1-figure">
                    <div class="destination-1-image bg-image" style="background-image: url(icons/heir.png);"></div>
                  </figure>
                  <div class="destination-1-caption">
                    <p class="heading-4 destination-1-title">Sci-Fi &amp; Fantasy</p>
                  </div>
                </a>
              </div>
              <div class="col-sm-6 d-none d-lg-block"></div>
              <div class="col-sm-6 wow fadeIn" data-wow-delay=".075s"><a class="destination-1 context-dark" href="categories.html">
                  <figure class="destination-1-figure">
                    <div class="destination-1-image bg-image" style="background-image: url(icons/never.jpg);"></div>
                  </figure>
                  <div class="destination-1-caption">
                    <p class="heading-4 destination-1-title">Novel</p>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--Watch Anywhere-->
    <section class="section section-custom-2 bg-default">
      <div class="container">
        <div class="row row-40 row-60 justify-content-between">
          <div class="col-lg-5">
            <h5 class="wow fadeInUp" data-wow-delay=".025s">(OPEN SPACE FOR MORE STUFF)</h5>
            <h2 class="style-title-2 wow fadeInUp" data-wow-delay=".05s">Access Anywhere</h2>
            <h6 class="text-gray-500 font-weight-regular ls-2 wow fadeInUp" data-wow-delay=".075s">text space.</h6>
            <div class="button-wrap wow fadeInUp" data-wow-delay="1s"><a href="#"><img src="icons/vect.png" alt="" width="151" height="49" /></a><a href="#"><img src="icons/bookvec.png" alt="" width="153" height="49" /></a></div>
          </div>
          <div class="col-lg-7 parallax-scene-js">
            <div class="section-image-1"><img src="icons/manread.png" alt="" width="546" height="33" />
              <div class="section-image-decorative-1">
                <div class="layer" data-depth="-.25">
                  <div class="item"></div>
                </div>
              </div>
              <div class="section-image-decorative-2">
                <div class="layer" data-depth="+.25">
                  <div class="item"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- News-->
    <section class="section section-lg bg-gray-900 context-dark">
      <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay=".020s">
          <h3 class="font-sec font-weight-sbold">(FREE SPACE)</h3>
        </div>
        <div class="row row-30 offset-top-1">
          <div class="col-sm-6 col-lg-3 wow fadeIn">
            <!-- Post Creative-->
            <article class="post-creative"><a class="post-creative-image" href="blog-post.html" style="background-image: url(images/home-2-8.jpg);"></a>
              <div class="post-creative-main">
                <p class="post-creative-title"><a href="blog-post.html">Top 10 Books of This Summer</a></p>
                <time class="post-creative-time" datetime="2021">September 12, 2021</time>
              </div>
            </article>
          </div>
          <div class="col-sm-6 col-lg-3 wow fadeIn" data-wow-delay=".025s">
            <!-- Post Creative-->
            <article class="post-creative"><a class="post-creative-image" href="blog-post.html" style="background-image: url(images/home-2-9.jpg);"></a>
              <div class="post-creative-main">
                <p class="post-creative-title"><a href="blog-post.html">Top 10 books about Technology</a></p>
                <time class="post-creative-time" datetime="2021">September 13, 2021</time>
              </div>
            </article>
          </div>
          <div class="col-sm-6 col-lg-3 wow fadeIn" data-wow-delay=".05s">
            <!-- Post Creative-->
            <article class="post-creative"><a class="post-creative-image" href="blog-post.html" style="background-image: url(images/home-2-10.jpg);"></a>
              <div class="post-creative-main">
                <p class="post-creative-title"><a href="blog-post.html">Best Rated Books of the week?</a></p>
                <time class="post-creative-time" datetime="2021">September 14, 2021</time>
              </div>
            </article>
          </div>
          <div class="col-sm-6 col-lg-3 wow fadeIn" data-wow-delay=".075s">
            <!-- Post Creative-->
            <article class="post-creative"><a class="post-creative-image" href="blog-post.html" style="background-image: url(images/home-2-11.jpg);"></a>
              <div class="post-creative-main">
                <p class="post-creative-title"><a href="blog-post.html">Recommended books by our librarian</a></p>
                <time class="post-creative-time" datetime="2021">September 15, 2021</time>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>
    <!-- Page Footer-->
    <footer class="section footer-modern context-dark">
      <div class="footer-modern-main">
        <div class="container">
          <div class="row row-30 justify-content-lg-between">
            <div class="col-sm-5 col-md-3 col-lg-3">
              <p class="footer-modern-title">Useful Links</p>
              <div class="footer-modern-item-block">
                <ul class="list list-1">
                  <li><a href="about.html">About</a></li>
                  <li><a href="blog.html">News</a></li>
                  <li><a href="our-team.html">Team</a></li>
                  <li><a href="#">Library360</a></li>
                </ul>
              </div>
            </div>
            <div class="col-sm-7 col-md-5 col-lg-4">
              <p class="footer-modern-title">Categories</p>
              <div class="footer-modern-item-block" style="max-width: 300px;">
                <div class="row row-13">
                  <div class="col-6">
                    <ul class="list list-1">
                      <li><a href="categories.html">Non-Fiction</a></li>
                      <li><a href="categories.html">Horror</a></li>
                      <li><a href="categories.html">Fantasy</a></li>
                      <li><a href="categories.html">Sci-Fi</a></li>
                    </ul>
                  </div>
                  <div class="col-6">
                    <ul class="list list-1">
                      <li><a href="categories.html">Novel</a></li>
                      <li><a href="categories.html">Drama</a></li>
                      <li><a href="categories.html">Other</a></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4 col-lg-3">
              <p class="footer-modern-title">Get in Touch</p>
              <div class="footer-modern-item-block">
                <ul class="list list-1">
                  <li><a href="contact-us.html">Contact Us</a></li>
                  <li><a href="#">Customer Support</a></li>
                  <li><a href="#">FAQ</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="footer-modern-aside">
        <div class="container">
          <div class="footer-modern-aside-layout"><a class="brand" href="index.html"><img class="brand-logo-dark" src="images/logo-default-236x34.png" alt="" width="118" height="17" /><img class="brand-logo-light" src="images/logo-inverse-236x34.png" alt="" width="118" height="17" /></a>
            <p class="rights"><span>&copy;&nbsp; </span><span class="copyright-year"></span><span>&nbsp;</span><span>. All rights reserved.&nbsp;</span><a href="privacy-policy.html">Privacy Policy</a></p>
            <div>
              <div class="group group-sm"><a class="link-1 icon mdi mdi-instagram" href="#"></a><a class="link-1 icon mdi mdi-facebook" href="#"></a><a class="link-1 icon mdi mdi-youtube-play" href="#"></a></div>
            </div>
          </div>
        </div>
      </div>
    </footer>
  </div>
  <div class="snackbars" id="form-output-global"></div>
  <script src="js/core.min.js"></script>
  <script src="js/script.js"></script>
</body>

</html>
