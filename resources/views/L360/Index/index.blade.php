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
    .box-nina-media a {
    display: block;
    transition: transform 0.3s ease;
        }

        .box-nina-media a:hover {
            transform: scale(1.05);
        }

        .box-nina-media img {
            transition: opacity 0.3s ease;
        }

        .box-nina-media a:hover img {
            opacity: 0.9;
        }



  </style>
</head>

<body>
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
                <li class="rd-dropdown-item">
                  <a class="rd-dropdown-link" href="{{ route('patron.history.my') }}">My Borrowing History</a>
                </li>
              </ul>
            </li>
            <li class="rd-nav-item">
              <a class="rd-nav-link" href="blog.html">Notifications</a>
              <ul class="rd-menu rd-navbar-dropdown">
                <li class="rd-dropdown-item">
                  <a class="rd-dropdown-link" href="blog-post.html">
                    <!-- STATIC NOTIFICATIONS WILL BE REPLACED -->
                    <div class="notification-item">...</div>
                    <div class="notification-item">...</div>
                    <div class="notification-item">...</div>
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
                                {{-- Profile Circle with Image --}}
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
                                    overflow: hidden;
                                    position: relative;
                                ">
                                    @if(Auth::user()->profile_picture)
                                    <!-- Use the route method that's working -->
                                    <img src="{{ route('user.profile.image') }}"
                                        alt="Profile Picture"
                                        style="width: 100%; height: 100%; object-fit: cover;"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div style="display: none; width: 100%; height: 100%; align-items: center; justify-content: center; background: linear-gradient(135deg, #006633, #ffd100); color: white; font-weight: 700; font-size: 20px;">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    @else
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    @endif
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
                      <li class="rd-megamenu-list-item">
                        <a class="rd-megamenu-list-link" href="/logout">Sign Out</a>
                      </li>
                    </ul>

                  </div>
                </li>
              </ul>
            </li>
          </ul>
        </div>
        <!--RD Navbar Search-->
        <div class="rd-navbar-search">
        </div>
      </div>
    </div>
  </nav>
</div>
    <!-- FScreen-->
<!-- FScreen-->
<section class="section bg-custom-1 position-relative context-dark">
    <div class="swiper-container swiper-slider swiper-slider-1" data-loop="true" data-autoplay="50000" data-simulate-touch="false">
        <div class="swiper-wrapper">
            @php
                use App\Models\BookLiv;
                use App\Models\RatingComment;

                $featuredBooks = BookLiv::take(3)->get();

                // Get all ratings for these books
                $bookTitles = $featuredBooks->pluck('title')->toArray();
                $allRatings = RatingComment::whereIn('book_title', $bookTitles)->get();
            @endphp

            @if($featuredBooks->isEmpty())
                <!-- Fallback content -->
                <div class="swiper-slide">
                    <div class="swiper-slide-caption main-section text-center text-md-start">
                        <div class="container">
                            <div class="row row-40 flex-column-reverse flex-md-row justify-content justify-content-lg-between">
                                <div class="col-md-6 col-lg-5 col-xl-6">
                                    <h1 class="block-8">No Books Found</h1>
                                    <p class="block-9">Please check your database connection.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                @foreach($featuredBooks as $book)
                @php
                    // Get ratings for this specific book
                    $bookRatings = $allRatings->where('book_title', $book->title);

                    // Calculate average rating
                    if ($bookRatings->isNotEmpty()) {
                        $averageRating = number_format($bookRatings->avg('rating'), 1);
                        $ratingCount = $bookRatings->count();
                    } else {
                        $averageRating = number_format(mt_rand(70, 95) / 10, 1);
                        $ratingCount = 0;
                    }

                    // Image handling
                    $coverImage = $book->cover_image;
                    if (!$coverImage) {
                        $coverImage = asset('icons/default-book.jpg');
                    } elseif (str_starts_with($coverImage, 'http')) {
                        // Keep as is
                    } elseif (str_contains($coverImage, 'storage')) {
                        $filename = basename($coverImage);
                        $coverImage = asset('storage/book_covers/' . $filename);
                    } else {
                        $coverImage = asset('storage/book_covers/' . $coverImage);
                    }
                @endphp

               <div class="swiper-slide">
                        <div class="swiper-slide-caption main-section text-center text-md-start">
                            <div class="container">
                                <div class="row row-40 flex-column-reverse flex-md-row justify-content justify-content-lg-between">
                                    <div class="col-md-6 col-lg-5 col-xl-6">
                                        <ul class="list-movie-info" data-caption-animate="fadeIn" data-caption-delay="50">
                                            <li>{{ $book->language ? strtoupper($book->language) : 'Unknown' }}</li>
                                            <li>{{ $book->year ?? 'Unknown Year' }}</li>
                                            <li>
                                                @if($ratingCount > 0)
                                                    Rating: {{ $averageRating }}\10
                                                    <small>({{ $ratingCount }} reviews)</small>
                                                @else
                                                    Rating: N/A
                                                @endif
                                            </li>
                                        </ul>
                                        <h1 class="block-8" data-caption-animate="fadeInUp" data-caption-delay="100">{{ $book->title }}</h1>
                                        <p class="block-9" data-caption-animate="fadeInUp" data-caption-delay="250">{{ $book->description ?? 'No description available.' }}</p>
                                        <div class="text-center text-lg-start button-custom-offset">
                                            <a class="button button-custom" href="/BookHigh/{{ urlencode($book->title) }}" data-caption-animate="fadeInUp" data-caption-delay="450">
                                                <span class="icon mdi mdi-play"></span>Read now
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-7 col-xl-5 onset-1">
                                        <a href="/BookHigh/{{ urlencode($book->title) }}">
                                            <div class="slider-image onset-left-2">
                                                <img src="{{ $coverImage }}"
                                                    alt="{{ $book->title }}"
                                                    width="422"
                                                    height="522"
                                                    onerror="this.src='{{ asset('icons/default-book.jpg') }}'" />
                                                <div class="slider-image-title">
                                                    <span>{{ $book->genre ?? 'General' }}</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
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
    <!-- Popular Books -->
<section class="section section-lg bg-default">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="100">
            <h2>Popular Books</h2>
            <p>Here are some of the most popular books that our users & viewers enjoy.</p>
        </div>

        @php
            use App\Http\Controllers\HomeController;
            $popularBooks = (new HomeController())->popularBooks();
        @endphp

        <div class="owl-carousel owl-theme-1 wow fadeIn" data-items="1" data-sm-items="2" data-md-items="3" data-lg-items="3" data-xl-items="3" data-xxl-items="3" data-margin="15px" data-xxl-margin="40px" data-nav="true" data-dots="false" data-autoplay="true" data-wow-delay="100">
            @foreach($popularBooks as $book)
            @php
                // Image handling
                $coverImage = $book->cover_image;
                if (!$coverImage) {
                    $coverImage = asset('icons/default-book.jpg');
                } elseif (str_starts_with($coverImage, 'http')) {
                    // Keep as is
                } elseif (str_contains($coverImage, 'storage')) {
                    $filename = basename($coverImage);
                    $coverImage = asset('storage/book_covers/' . $filename);
                } else {
                    $coverImage = asset('storage/book_covers/' . $coverImage);
                }
            @endphp

         <div class="item">
                <div class="box-nina">
                    <a class="link-white" href="/BookHigh/{{ urlencode($book->title) }}">
                        <div class="box-nina-media">
                            <img src="{{ $coverImage }}" alt="{{ $book->title }}" width="356" height="412" />
                        </div>
                    </a>
                    <div class="box-nina-text">
                        <h4><a class="link-white" href="/BookHigh/{{ urlencode($book->title) }}">{{ $book->title }}</a></h4>
                        <div class="box-nina-info">
                            <span class="icon mdi mdi-calendar-today"></span>
                            <span>{{ $book->year ?? 'Unknown Year' }}, {{ $book->genre ?? 'General' }}</span>
                        </div>
                        <div class="box-nina-rating" style="margin-top: 8px;">
                            <span class="icon mdi mdi-star" style="color: #ffd700;"></span>
                            <span>{{ number_format($book->average_rating, 1) }}\10
                                <small>({{ $book->rating_count }} reviews)</small>
                            </span>
                        </div>
                    </div>
                    @if($book->average_rating >= 4.5)
                        <div class="box-nina-badge">top rated</div>
                    @elseif($book->average_rating >= 3.5)
                        <div class="box-nina-badge">highly rated</div>
                    @elseif($book->rating_count >= 10)
                        <div class="box-nina-badge">popular</div>
                    @endif
                </div>
            </div>
            @endforeach

            @if($popularBooks->isEmpty())
                <!-- Fallback content if no qualified books found -->
                <div class="item">
                    <div class="box-nina">
                        <div class="box-nina-media">
                            <img src="{{ asset('icons/default-book.jpg') }}" alt="No Qualified Books" width="356" height="412" />
                        </div>
                        <div class="box-nina-text">
                            <h4><a class="link-white" href="#">Discover Our Collection</a></h4>
                            <div class="box-nina-info">
                                <span class="icon mdi mdi-calendar-today"></span>
                                <span>Rate books to see popular picks here!</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
    <!--Trending TV Shows-->
   <!-- New Books in the Shelf -->
<section class="section section-lg bg-default">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="300">
            <h2>New Books in the Shelf</h2>
            <p>Check out our newest additions to the library collection.</p>
        </div>

        @php
            // Direct database call - no use statements
            try {
                $newBooks = \App\Models\BookLiv::orderBy('_id', 'desc')->take(10)->get();
            } catch (\Exception $e) {
                $newBooks = collect();
            }
        @endphp

        <div class="owl-carousel owl-theme-1 wow fadeIn" data-items="1" data-sm-items="2" data-md-items="3" data-lg-items="3" data-xl-items="3" data-xxl-items="3" data-margin="15px" data-xxl-margin="40px" data-nav="true" data-dots="false" data-autoplay="true" data-wow-delay="450">
            @foreach($newBooks as $book)
            @php
                // Image handling (same as before)
                $coverImage = $book->cover_image;
                if (!$coverImage) {
                    $coverImage = asset('icons/default-book.jpg');
                } elseif (str_starts_with($coverImage, 'http')) {
                    // Keep as is
                } elseif (str_contains($coverImage, 'storage')) {
                    $filename = basename($coverImage);
                    $coverImage = asset('storage/book_covers/' . $filename);
                } else {
                    $coverImage = asset('storage/book_covers/' . $coverImage);
                }
            @endphp

            <div class="item">
                <div class="box-nina">
                    <a class="link-white" href="/BookHigh/{{ urlencode($book->title) }}">
                        <div class="box-nina-media">
                            <img src="{{ $coverImage }}" alt="{{ $book->title }}" width="356" height="412" />
                        </div>
                    </a>
                    <div class="box-nina-text">
                        <h4><a class="link-white" href="/BookHigh/{{ urlencode($book->title) }}">{{ $book->title }}</a></h4>
                        <div class="box-nina-info">
                            <span class="icon mdi mdi-calendar-today"></span>
                            <span>{{ $book->year ?? 'Unknown Year' }}, {{ $book->genre ?? 'General' }}</span>
                        </div>
                        @if($book->author)
                        <div class="box-nina-author" style="margin-top: 5px; font-size: 0.9em; color: #ccc;">
                            <span class="icon mdi mdi-account"></span>
                            <span>{{ $book->author }}</span>
                        </div>
                        @endif
                    </div>
                    <div class="box-nina-badge">new</div>
                </div>
            </div>
            @endforeach

            @if($newBooks->isEmpty())
                <div class="item">
                    <div class="box-nina">
                        <div class="box-nina-media">
                            <img src="{{ asset('icons/default-book.jpg') }}" alt="No New Books" width="356" height="412" />
                        </div>
                        <div class="box-nina-text">
                            <h4><a class="link-white" href="#">More Books Coming Soon</a></h4>
                            <div class="box-nina-info">
                                <span class="icon mdi mdi-calendar-today"></span>
                                <span>New additions arriving regularly</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
    <section class="section section-lg bg-gray-900 context-dark">
    <div class="container">
        <div class="row row-50 flex-lg-row-reverse align-items-center justify-content-xl-between">
            <div class="col-lg-4 col-xl-5 col-xxl-4">
                <div class="block-7">
                    <h2 class="wow fadeIn">Popular <br> Categories</h2>
                    <p class="text-2 block-10 mt-md-20 mt-xxl-35 wow fadeIn" data-wow-delay=".025s">These are the categories currently trending with our readers</p>
                    <a class="button button-lg button-primary mt-md-20 mt-xxl-44 wow fadeIn" href="categories.html" data-wow-delay=".05s">view all</a>
                </div>
            </div>
            <div class="col-lg-8 col-xl-7">
                @php
                    try {
                        $popularCategories = (new \App\Http\Controllers\HomeController())->popularCategories();
                    } catch (\Exception $e) {
                        $popularCategories = collect();
                    }

                    // Fallback images for categories
                    $categoryImages = [
                        'Fiction' => 'icons/fireworks.jpeg',
                        'Non-Fiction' => 'icons/sapiens.jpg',
                        'Horror' => 'icons/ghost.jpg',
                        'Science Fiction' => 'icons/heir.png',
                        'Fantasy' => 'icons/heir.png',
                        'Mystery' => 'icons/never.jpg',
                        'Romance' => 'icons/fireworks.jpeg',
                        'Thriller' => 'icons/ghost.jpg',
                        'Biography' => 'icons/sapiens.jpg',
                        'History' => 'icons/sapiens.jpg',
                        'default' => 'icons/never.jpg'
                    ];
                @endphp

                <div class="row row-30">
                    @foreach($popularCategories as $index => $category)
                    @php
                        $genre = $category['genre'];
                        $image = $categoryImages[$genre] ?? $categoryImages['default'];
                        $delay = match($index) {
                            0 => '',
                            1 => '.025s',
                            2 => '.025s',
                            3 => '.05s',
                            4 => '.075s',
                            default => '.1s'
                        };
                    @endphp

                    <div class="col-sm-6 wow fadeIn" data-wow-delay="{{ $delay }}">
                        <a class="destination-1 context-dark" href="/categories/{{ strtolower(str_replace(' ', '-', $genre)) }}">
                            <figure class="destination-1-figure">
                                <div class="destination-1-image bg-image" style="background-image: url({{ $image }});"></div>
                            </figure>
                            <div class="destination-1-caption">
                                <p class="heading-4 destination-1-title">{{ $genre }}</p>
                                <div class="destination-1-stats" style="font-size: 0.8em; margin-top: 5px; opacity: 0.8;">
                                    ⭐ {{ number_format($category['average_rating'], 1) }} • {{ $category['total_ratings'] }} reviews
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach

                    @if($popularCategories->isEmpty())
                        <!-- Fallback categories if no data -->
                        <div class="col-sm-6 wow fadeIn">
                            <a class="destination-1 context-dark" href="categories.html">
                                <figure class="destination-1-figure">
                                    <div class="destination-1-image bg-image" style="background-image: url(icons/fireworks.jpeg);"></div>
                                </figure>
                                <div class="destination-1-caption">
                                    <p class="heading-4 destination-1-title">Fiction</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6 wow fadeIn" data-wow-delay=".025s">
                            <a class="destination-1 context-dark" href="categories.html">
                                <figure class="destination-1-figure">
                                    <div class="destination-1-image bg-image" style="background-image: url(icons/sapiens.jpg);"></div>
                                </figure>
                                <div class="destination-1-caption">
                                    <p class="heading-4 destination-1-title">Non-Fiction</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6 wow fadeIn" data-wow-delay=".025s">
                            <a class="destination-1 context-dark" href="categories.html">
                                <figure class="destination-1-figure">
                                    <div class="destination-1-image bg-image" style="background-image: url(icons/ghost.jpg);"></div>
                                </figure>
                                <div class="destination-1-caption">
                                    <p class="heading-4 destination-1-title">Horror</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6 wow fadeIn" data-wow-delay=".05s">
                            <a class="destination-1 context-dark" href="categories.html">
                                <figure class="destination-1-figure">
                                    <div class="destination-1-image bg-image" style="background-image: url(icons/heir.png);"></div>
                                </figure>
                                <div class="destination-1-caption">
                                    <p class="heading-4 destination-1-title">Sci-Fi & Fantasy</p>
                                </div>
                            </a>
                        </div>
                    @endif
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
            <h5 class="wow fadeInUp" data-wow-delay=".025s">Access our Catalogs online</h5>
            <h2 class="style-title-2 wow fadeInUp" data-wow-delay=".05s">Read Anywhere</h2>
            <h6 class="text-gray-500 font-weight-regular ls-2 wow fadeInUp" data-wow-delay=".075s">Anytime.</h6>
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
  <script>
document.addEventListener('DOMContentLoaded', function() {
    // Fetch books from Laravel API
    fetch('/api/featured-books')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status);
            }
            return response.json();
        })
        .then(books => {
            const sliderContainer = document.getElementById('books-slider');

            console.log('Books received:', books); // Debug log

            if (!books || books.length === 0) {
                sliderContainer.innerHTML = `
                    <div class="swiper-slide">
                        <div class="swiper-slide-caption main-section text-center text-md-start">
                            <div class="container">
                                <div class="row row-40 flex-column-reverse flex-md-row justify-content justify-content-lg-between">
                                    <div class="col-md-6 col-lg-5 col-xl-6">
                                        <ul class="list-movie-info" data-caption-animate="fadeIn" data-caption-delay="50">
                                            <li>No Books</li>
                                            <li>Please add books</li>
                                        </ul>
                                        <h1 class="block-8" data-caption-animate="fadeInUp" data-caption-delay="100">Welcome to Our Library</h1>
                                        <p class="block-9" data-caption-animate="fadeInUp" data-caption-delay="250">No books found in the database. Please add some books to see them here.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                return;
            }

            // Create slides for each book
            sliderContainer.innerHTML = books.map((book, index) => `
                <div class="swiper-slide">
                    <div class="swiper-slide-caption main-section text-center text-md-start">
                        <div class="container">
                            <div class="row row-40 flex-column-reverse flex-md-row justify-content justify-content-lg-between">
                                <div class="col-md-6 col-lg-5 col-xl-6">
                                    <ul class="list-movie-info" data-caption-animate="fadeIn" data-caption-delay="50">
                                        <li>${book.language ? book.language.toUpperCase() : 'Unknown'}</li>
                                        <li>${formatYear(book.year)}</li>
                                        <li>Rating: ${generateRating()}</li>
                                    </ul>
                                    <h1 class="block-8" data-caption-animate="fadeInUp" data-caption-delay="100">${escapeHtml(book.title)}</h1>
                                    <p class="block-9" data-caption-animate="fadeInUp" data-caption-delay="250">${escapeHtml(book.description || 'No description available.')}</p>
                                    <div class="text-center text-lg-start button-custom-offset">
                                        <a class="button button-custom" href="/book/${book.id}" data-caption-animate="fadeInUp" data-caption-delay="450">
                                            <span class="icon mdi mdi-play"></span>Read now
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-7 col-xl-5 onset-1">
                                    <div class="slider-image onset-left-2">
                                        <img src="${book.cover_image}"
                                             alt="${escapeHtml(book.title)}"
                                             width="422"
                                             height="522"
                                             onerror="this.src='/icons/default-book.jpg'" />
                                        <div class="slider-image-title"><span>${formatGenre(book.genre)}</span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');

            // Reinitialize Swiper after content is loaded
            if (typeof Swiper !== 'undefined') {
                setTimeout(() => {
                    new Swiper('.swiper-slider-1', {
                        loop: true,
                        autoplay: {
                            delay: 5000,
                        },
                        simulateTouch: false,
                        pagination: {
                            el: '.swiper-pagination',
                            clickable: true,
                        },
                        navigation: {
                            nextEl: '.swiper-button-next',
                            prevEl: '.swiper-button-prev',
                        },
                    });
                }, 100);
            }
        })
        .catch(error => {
            console.error('Error loading books:', error);
            const sliderContainer = document.getElementById('books-slider');
            sliderContainer.innerHTML = `
                <div class="swiper-slide">
                    <div class="swiper-slide-caption main-section text-center text-md-start">
                        <div class="container">
                            <div class="row row-40 flex-column-reverse flex-md-row justify-content justify-content-lg-between">
                                <div class="col-md-6 col-lg-5 col-xl-6">
                                    <ul class="list-movie-info" data-caption-animate="fadeIn" data-caption-delay="50">
                                        <li>Error</li>
                                        <li>API Issue</li>
                                    </ul>
                                    <h1 class="block-8" data-caption-animate="fadeInUp" data-caption-delay="100">Unable to Load Books</h1>
                                    <p class="block-9" data-caption-animate="fadeInUp" data-caption-delay="250">Error: ${error.message}. Check if Laravel server is running.</p>
                                    <div class="text-center text-lg-start button-custom-offset">
                                        <button class="button button-custom" onclick="location.reload()" data-caption-animate="fadeInUp" data-caption-delay="450">
                                            <span class="icon mdi mdi-refresh"></span>Retry
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });

    // Helper functions
    function formatYear(year) {
        if (!year) return 'Unknown Date';
        try {
            const date = new Date();
            date.setFullYear(parseInt(year));
            return date.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
        } catch (e) {
            return year;
        }
    }

    function formatGenre(genre) {
        if (!genre) return 'General';
        if (Array.isArray(genre)) {
            return genre[0] || 'General';
        }
        if (typeof genre === 'string' && genre.includes(',')) {
            return genre.split(',')[0].trim();
        }
        return genre;
    }

    function generateRating() {
        const rating = (Math.random() * 4 + 5).toFixed(1);
        return `${rating}\\10`;
    }

    function escapeHtml(unsafe) {
        if (unsafe === null || unsafe === undefined) return '';
        return String(unsafe)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }
});

//NOTIFICATIONSSSSS
class NotificationManager {
    constructor() {
        this.notificationEndpoint = '/notifications';
        this.countEndpoint = '/notifications/count';
        this.pollingInterval = 300000; // 5 minutes
        this.notificationContainer = null;
        this.badgeElement = null;
        this.init();
    }

    init() {
        this.setupDOM();
        this.loadNotifications();
        this.startPolling();
        this.setupEventListeners();
    }

    setupDOM() {
        // SPECIFICALLY target the Notifications dropdown, not any dropdown
        const notificationsNavItem = document.querySelector('a[href="blog.html"]').closest('.rd-nav-item');
        this.notificationContainer = notificationsNavItem.querySelector('.rd-menu.rd-navbar-dropdown');

        // Find or create badge element
        this.badgeElement = document.querySelector('.notification-badge');
        if (!this.badgeElement) {
            this.createBadgeElement();
        }
    }

    createBadgeElement() {
        const notificationsLink = document.querySelector('a[href="blog.html"]');
        if (notificationsLink) {
            const badge = document.createElement('span');
            badge.className = 'notification-badge';
            badge.style.cssText = `
                position: absolute;
                top: -5px;
                right: -5px;
                background: #dc3545;
                color: white;
                border-radius: 50%;
                width: 18px;
                height: 18px;
                font-size: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
            `;
            notificationsLink.style.position = 'relative';
            notificationsLink.appendChild(badge);
            this.badgeElement = badge;
        }
    }

    async loadNotifications() {
        try {
            const response = await fetch(this.notificationEndpoint, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            const data = await response.json();

            if (data.success) {
                this.renderNotifications(data.notifications);
                this.updateBadge(data.count);
                this.showBrowserNotifications(data.notifications);
            } else {
                console.error('Failed to load notifications:', data.message);
                this.renderError();
            }
        } catch (error) {
            console.error('Error loading notifications:', error);
            this.renderError();
        }
    }

    renderNotifications(notifications) {
        if (!this.notificationContainer) {
            console.error('Notification container not found');
            return;
        }

        const notificationLink = this.notificationContainer.querySelector('.rd-dropdown-link');
        if (!notificationLink) {
            console.error('Notification link not found in container');
            return;
        }

        let html = '';

        if (notifications.length === 0) {
            html = `
                <div class="notification-item">
                    <div class="notification-title">No Notifications</div>
                    <div class="notification-text">
                        You're all caught up! No due or overdue books.
                    </div>
                </div>
            `;
        } else {
            notifications.forEach(notification => {
                html += this.generateNotificationHTML(notification);
            });
        }

        notificationLink.innerHTML = html;
    }

    generateNotificationHTML(notification) {
        let message = '';

        if (notification.type === 'overdue') {
            message = `
                "${notification.book_title}" is ${notification.days_overdue} days overdue!<br>
                Penalty: ${notification.currency}${notification.penalty} per day (Current: ${notification.currency}${notification.penalty})
            `;
        } else if (notification.type === 'due_soon') {
            if (notification.days_until_due === 1) {
                message = `"${notification.book_title}" should be returned by tomorrow`;
            } else {
                message = `"${notification.book_title}" is due for return in ${notification.days_until_due} days`;
            }
        }

        return `
            <div class="notification-item" style="${notification.style || ''}">
                <div class="notification-title">${notification.title}</div>
                <div class="notification-text">${message}</div>
            </div>
        `;
    }

    renderError() {
        if (!this.notificationContainer) return;

        const notificationLink = this.notificationContainer.querySelector('.rd-dropdown-link');
        if (!notificationLink) return;

        notificationLink.innerHTML = `
            <div class="notification-item">
                <div class="notification-title">Error</div>
                <div class="notification-text">
                    Unable to load notifications. Please try again later.
                </div>
            </div>
        `;
    }

    updateBadge(count) {
        if (this.badgeElement) {
            if (count > 0) {
                this.badgeElement.textContent = count > 9 ? '9+' : count;
                this.badgeElement.style.display = 'flex';
            } else {
                this.badgeElement.style.display = 'none';
            }
        }
    }

    showBrowserNotifications(notifications) {
        if (!("Notification" in window)) return;

        if (Notification.permission === "default") {
            Notification.requestPermission();
        }

        notifications.forEach(notification => {
            if (notification.type === 'overdue' && Notification.permission === "granted") {
                new Notification(notification.title, {
                    body: `"${notification.book_title}" is ${notification.days_overdue} days overdue! Penalty: ${notification.currency}${notification.penalty}`,
                    icon: '/images/logo.png',
                    tag: `overdue-${notification.book_title}`
                });
            }
        });
    }

    startPolling() {
        setInterval(() => {
            this.loadNotifications();
        }, this.pollingInterval);
    }

    setupEventListeners() {
        const notificationsLink = document.querySelector('a[href="blog.html"]');
        if (notificationsLink) {
            notificationsLink.addEventListener('click', (e) => {
                setTimeout(() => {
                    this.loadNotifications();
                }, 100);
            });
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Wait a bit to ensure the DOM is fully ready
    setTimeout(() => {
        new NotificationManager();
    }, 100);
});
</script>
  <script src="js/core.min.js"></script>
  <script src="js/script.js"></script>
</body>

</html>
