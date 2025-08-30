<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Travelin - Travel Tour Booking HTML Templates</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/favicon.png') }}" />

    <!-- Bootstrap core CSS -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Custom CSS -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet" type="text/css" />

    <!-- Plugin CSS -->
    <link href="{{ asset('css/plugin.css') }}" rel="stylesheet" type="text/css" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('css/fontawesome.min.css') }}" />

    <!-- Line Icons -->
    <link rel="stylesheet" href="{{ asset('fonts/line-icons.css') }}" type="text/css" />

    <style>
        .banner {
            width: 100%;
            height: 100vh;
        }

        .banner-image {
            width: 100%;
            height: 100%;
            background: url("images/ddlj.png") no-repeat center center;
            background-size: cover;
        }

        .search-banner {
            background-image: url('images/beautiful-city-view.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .search-banner1{
               background-image: url('images/dubai-packages.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
.search-banner2 {
   background-image: url('images/shopping-bg.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat; 
}
        .container .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .container .item {
            background-color: #ffd700;
            padding: 20px;
            border-radius: 8px;
            font-size: 1.2em;
            font-weight: bold;
            color: #1e3a8a;
            transition: transform 0.3s ease;
            text-align: center;
        }

        .container .item:hover {
            transform: scale(1.1);
        }

        h1 {
            font-size: 2.5em;
            color: #ffd700;
            margin-bottom: 20px;
            text-transform: uppercase;
            text-align: center;
            padding: 10px;
            background-color: #1e3a8a;
            border-radius: 8px;
        }
        .ddl-package {
  background-image:url('images/dubai-packages.jpg'); /* dark blue */
  padding: 60px 20px;
  color: white;
  text-align: center;
}

.ddl-package .title {
  font-size: 32px;
  font-weight: 700;
  margin-bottom: 40px;
  color: #ffcc00; /* yellow */
  text-transform: uppercase;
  letter-spacing: 2px;
}

.ddl-package .title span {
  color: #fff;
}

.services-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 25px;
}

.service-card {
  background: #013366;
  border: 2px solid #ffcc00;
  border-radius: 12px;
  overflow: hidden;
  transition: transform 0.3s, box-shadow 0.3s;
}

.service-card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  /* display: block; */
}

.service-card p {
  margin: 12px 0;
  font-size: 18px;
  font-weight: 600;
  color: #ffcc00;
}

.service-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 8px 18px rgba(0, 0, 0, 0.4);
}

    </style>
</head>

<body class="home-eight">
    <!-- Preloader -->
    <div id="preloader">
        <div id="status"></div>
    </div>
    <!-- Preloader Ends -->

    <!-- header starts -->
    <header class="main_header_area" style="user-select: auto;">
        <!-- Navigation Bar -->
        <div class="header_menu" id="header_menu" style="user-select: auto;">
            <nav class="navbar navbar-default" style="user-select: auto;">
                <div class="container" style="user-select: auto;">
                    <div class="navbar-flex d-flex align-items-center justify-content-between w-100 pb-3 pt-3" style="user-select: auto;">
                        <!-- Brand and toggle get grouped for better mobile display -->
                        <div class="navbar-header" style="user-select: auto;">
                            <a class="navbar-brand" href="index.html" style="user-select: auto;">
                                <img src="images/ddlj-logo1.jpeg" alt="image" style="user-select: auto;">
                            </a>
                        </div>
                        <!-- Collect the nav links, forms, and other content for toggling -->
                        <div class="navbar-collapse1 d-flex align-items-center" id="bs-example-navbar-collapse-1" style="user-select: auto;">
                            <ul class="nav navbar-nav" id="responsive-menu" style="user-select: auto;">
                                <li class="active" style="user-select: auto;"><a href="#" style="user-select: auto;">Home</a></li>
                                <li style="user-select: auto;"><a href="#" style="user-select: auto;">About</a></li>
                                <li style="user-select: auto;"><a href="#" style="user-select: auto;">Banefit</a></li>
                                <li style="user-select: auto;"><a href="#" style="user-select: auto;">Package</a></li>
                                <li style="user-select: auto;"><a href="#" style="user-select: auto;">Contact</a></li>
                            </ul>
                        </div>
                        <!-- /.navbar-collapse -->
                        <!-- <div class="register-login d-flex align-items-center" style="user-select: auto;">
                            <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal" class="me-3" style="user-select: auto;"> <i class="icon-user" style="user-select: auto;"></i> Login/Register </a>
                            <a href="#" class="nir-btn white" style="user-select: auto;">Book Now</a>
                        </div> -->

                        <div id="slicknav-mobile" style="user-select: auto;"><div class="slicknav_menu" style="user-select: auto;"><a href="#" aria-haspopup="true" tabindex="0" class="slicknav_btn slicknav_collapsed" style="user-select: auto; outline: none;"><span class="slicknav_menutxt" style="user-select: auto;"></span><span class="slicknav_icon slicknav_no-text" style="user-select: auto;"><span class="slicknav_icon-bar" style="user-select: auto;"></span><span class="slicknav_icon-bar" style="user-select: auto;"></span><span class="slicknav_icon-bar" style="user-select: auto;"></span></span></a><ul class="slicknav_nav slicknav_hidden" role="menu" aria-hidden="true" style="display: none; user-select: auto;">
                            <li class="active" style="user-select: auto;"><a href="#" role="menuitem" tabindex="-1" style="user-select: auto;">Home</a></li>
                            <li style="user-select: auto;"><a href="#" role="menuitem" tabindex="-1" style="user-select: auto;">About</a></li>
                            <li style="user-select: auto;"><a href="#" role="menuitem" tabindex="-1" style="user-select: auto;">Banefit</a></li>
                            <li style="user-select: auto;"><a href="#" role="menuitem" tabindex="-1" style="user-select: auto;">Package</a></li>
                            <li style="user-select: auto;"><a href="#" role="menuitem" tabindex="-1" style="user-select: auto;">Contact</a></li>
                            <li class="search-main" style="user-select: auto;">
                                <a href="#search1" class="mt_search" role="menuitem" tabindex="-1" style="user-select: auto;"><svg class="svg-inline--fa fa-search fa-w-16" aria-hidden="true" focusable="false" data-prefix="fa" data-icon="search" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="" style="user-select: auto;"><path fill="currentColor" d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z" style="user-select: auto;"></path></svg></a>
                            </li>
                        </ul></div></div>
                    </div>
                </div>
                <!-- /.container-fluid -->
            </nav>
        </div>
        <!-- Navigation Bar Ends -->
    </header>
    <!-- header ends -->

    <!-- banner starts -->
    <section class="banner overflow-hidden">
        <div class="banner-main">
            <div class="banner-image">
                <div class="video-banner"></div>
            </div>
        </div>
    </section>
    <!-- banner ends -->

    <!-- top Destination starts -->
    <section class="discount-action pt-4" style="background-image: url(&quot;images/dubai-bg-removebg-preview.png&quot;); background-position: center center; user-select: auto;">
        <div class="section-shape section-shape1 top-inherit bottom-0" style="background-image: url(&quot;images/shape8.png&quot;); user-select: auto;"></div>
        <div class="container" style="user-select: auto;">
            <div class="call-banner rounded pt-10 pb-14" style="user-select: auto;">
                <div class="call-banner-inner w-75 mx-auto text-center px-5" style="user-select: auto;">
                    <div class="trend-content-main" style="user-select: auto;">
                        <div class="trend-content mb-5 pb-2 px-5" style="user-select: auto;">
                            <h2 style="user-select: auto;">
                                <a href="detail-fullwidth.html" style="user-select: auto;">Dear <span class="" style="user-select: auto; color:#f907f1;"> Dreamers</span></a>
                            </h2>
                            <p style="user-select: auto; color:black; text-align:justify; font-weight:600;">If visiting Dubai has always been your dream - and you're a true SRK fan - then the
                            DDLJ program (Dilwale Dubai Le Jayenge) is made just for you!</p>
                            <p style="user-select: auto; color:black;  text-align:justify; font-weight:600;">We’ve created a golden opportunity where anyone can turn their Dubai dream
                            into reality. With just a little extra effort, not only can you travel to Dubai for
                            FREE, but you can even earn money for shopping before you fly.</p>
                            <p style="user-select: auto; color:black;  text-align:justify; font-weight:600;">It’s simple, exciting, and truly rewarding. Join the DDLJ movement and let your
                            dream take off!</p>
                            <p style="user-select: auto; color:black;  text-align:justify; font-weight:600;">With love,<br> Team DDLJ<br><span style="color:red;">Dilwale Dubai Le Jayenge</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="white-overlay" style="user-select: auto;"></div>
    </section>
    <!-- top Destination ends -->

    <!-- about-us starts -->
    
    <!-- about-us ends -->

    <!-- Last Minute Deal Starts -->
   
    <!-- Last Minute Deal Ends -->

    <!-- Discount action starts -->
  
    <!-- Discount action Ends -->

    <!-- our teams starts -->
   
    <!-- our teams Ends -->

    <section class="why-choose-us pb-0" style="background-image: url(images/sticker.png)">
        <div class="container">
            <div class="row justify-content-center align-items-start">
                <div class="col-md-4">
                    <div class="d-flex flex-column gap-5">
                        <div class="feature-box fbox-one d-flex justify-content-start align-items-center flex-row-reverse gap-3 text-end bg-lblue mb-3 px-3 py-2">
                            <div class="feature-icon d-inline-flex p-3 bg-lblue2 white rounded-circle"><i class="fa fa-bell"></i></div>
                            <div>
                                <p style="text-align:left;"><span style="color:black;font-weight:500;">Dubai Dreams</span> - DDLJ is a smart and simple program designed to make your Dubai visit
                                    dreams affordable, achievable, and even free…</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 d-flex justify-content-center">
                    <img src="images/girl-1.png" alt="Traveler" class="traveler-img w-75" />
                </div>
                <div class="col-md-4">
                    <div class="d-flex flex-column gap-5">
                        <div class="feature-box d-flex justify-content-start align-items-center gap-3 bg-lgreen mt-3 px-3 py-2">
                            <div class="feature-icon d-inline-flex p-3 bg-lgreen2 white rounded-circle"><i class="fa fa-gift"></i></div>
                            <div>
                                <p style="text-align:left;"><span style="color:black;font-weight:500;">Dubai Dreams </span>- DDLJ is an immerging brand which represent – dreaming, loving, travelling, saving, earning, learning and posing like SRK..</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="trending pb-0 pt-4" style="background-color: rgb(253, 253, 253); user-select: auto;">
        <div class="container" style="user-select: auto;">
            <div class="trend-box" style="user-select: auto;">
                <div class="row" style="user-select: auto;">
                    <div class="col-lg-6 mb-4" style="user-select: auto;">
                        <div class="trend-full bg-white rounded box-shadow overflow-hidden" style="user-select: auto;">
                            <div class="row m-0" style="user-select: auto;">
                                <div class="col-lg-5 col-md-4 ps-0" style="user-select: auto;">
                                    <div class="trend-item2" style="user-select: auto;">
                                        <a href="#" style="background-image: url(&quot;images/earn1.jpg&quot;); user-select: auto;"></a>
                                        <div class="color-overlay" style="user-select: auto;"></div>
                                    </div>
                                </div>
                                <div class="col-lg-7 col-md-8" style="user-select: auto;">
                                    <div class="trend-content py-3 position-relative" style="user-select: auto;">
                                        <h5 class="theme mb-1" style="user-select: auto;"><i class="flaticon-location-pin" style="user-select: auto;"></i> WITH DD - EARN</h5>
                                        <div class="trend-meta border-b pb-2 mb-2" style="user-select: auto;">
                                            <div class="entry-author theme" style="user-select: auto;">
                                                <i class="icon-check" style="user-select: auto;"></i>
                                                <span style="user-select: auto; color:black;"> 9 Days Tours</span>
                                            </div>
                                            <div class="entry-author theme" style="user-select: auto;">
                                                <i class="icon-check" style="user-select: auto;"></i>
                                                <span style="user-select: auto; color:black;"> FREE DUBAI TRIP</span>
                                            </div>
                                            <div class="entry-author theme" style="user-select: auto;">
                                                <i class="icon-check" style="user-select: auto;"></i>
                                                <span style="user-select: auto; color:black;"> SHOPPING MONEY</span>
                                            </div>
                                            <div class="entry-author theme" style="user-select: auto;">
                                                <i class="icon-check" style="user-select: auto;"></i>
                                                <span style="user-select: auto; color:black;"> REGULAR REWRDS</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4" style="user-select: auto;">
                        <div class="trend-full bg-white rounded box-shadow overflow-hidden" style="user-select: auto;">
                            <div class="row m-0" style="user-select: auto;">
                                <div class="col-lg-5 col-md-4 ps-0" style="user-select: auto;">
                                    <div class="trend-item2" style="user-select: auto;">
                                        <a href="#" style="background-image: url(&quot;images/earn2.jpg&quot;); user-select: auto;"></a>
                                        <div class="color-overlay" style="user-select: auto;"></div>
                                    </div>
                                </div>
                                <div class="col-lg-7 col-md-8" style="user-select: auto;">
                                    <div class="trend-content py-3 position-relative" style="user-select: auto;">
                                        <h5 class="theme mb-1" style="user-select: auto;"><i class="flaticon-location-pin" style="user-select: auto;"></i>DREAM TRIP</h5>
                                        <div class="trend-meta border-b pb-2 mb-2" style="user-select: auto;">
                                            <div class="entry-author theme" style="user-select: auto;">
                                                <i class="icon-check" style="user-select: auto;"></i>
                                                <span style="user-select: auto; color:black;"> BOOK - DDLJ</span>
                                            </div>
                                            <div class="entry-author theme" style="user-select: auto;">
                                                <i class="icon-check" style="user-select: auto;"></i>
                                                <span style="user-select: auto; color:black;"> REFER - DDLJ</span>
                                            </div>
                                            <div class="entry-author theme" style="user-select: auto;">
                                                <i class="icon-check" style="user-select: auto;"></i>
                                                <span style="user-select: auto; color:black;"> GET - CASHBACK</span>
                                            </div>
                                            <div class="entry-author theme" style="user-select: auto;">
                                                <i class="icon-check" style="user-select: auto;"></i>
                                                <span style="user-select: auto; color:black;"> EARN - SHOPPING</span>
                                            </div>
                                            <div class="entry-author theme" style="user-select: auto;">
                                                <i class="icon-check" style="user-select: auto;"></i>
                                                <span style="user-select: auto; color:black;">FLY - FREE</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="about-us pb-0" style="user-select: auto;">
        <div class="section-shape section-shape1" style="background-image: url(&quot;images/shape8.png&quot;); user-select: auto;"></div>
        <div class="container" style="user-select: auto;">
            <div class="why-us" style="user-select: auto;">
                <div class="why-us-box" style="user-select: auto;">
                    <div class="row" style="user-select: auto;">
                        <div class="col-lg-6 col-md-6 col-sm-6 mb-4" style="user-select: auto;">
                            <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white" style="user-select: auto;">
                                <div class="why-us-content" style="user-select: auto;">
                                    <div class="why-us-icon mb-1" style="user-select: auto;">
                                        <i class="icon-directions theme" style="user-select: auto;"></i>
                                    </div>
                                    <h4 style="user-select: auto;"><a href="about.html" style="user-select: auto;">MISSION</a></h4>
                                    <p class="mb-2" style="user-select: auto;">To make travel to Dubai affordable and accessible for everyone by offering a unique referral-based
                                    program that allows individuals to earn their holiday through community sharing, inspiring and
                                    engagement.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 mb-4" style="user-select: auto;">
                            <div class="why-us-item p-5 pt-6 pb-6 border rounded bg-white" style="user-select: auto;">
                                <div class="why-us-content" style="user-select: auto;">
                                    <div class="why-us-icon mb-1" style="user-select: auto;">
                                        <i class="icon-compass theme" style="user-select: auto;"></i>
                                    </div>
                                    <h4 style="user-select: auto;"><a href="about.html" style="user-select: auto;">VISION</a></h4>
                                    <p class="mb-2" style="user-select: auto;">To become India’s most trusted
                                    and inspiring travel movement,
                                    helping millions turn their dream of
                                    visiting Dubai into reality—while
                                    building a strong network of
                                    ambassadors who grow, earn, and
                                    travel together.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="search-banner d-flex align-items-center pt-14 pb-10" style="user-select: auto;">
        <div class="container" style="user-select: auto;">
            <div class="search-banner-in" style="user-select: auto;">
                <div class="row align-items-center" style="user-select: auto;">
                    <div class="col-lg-6 pe-4 mb-4" style="user-select: auto;">
                        <div class="section-title mb-10 text-lg-start text-center" style="user-select: auto;">
                            <h1 class="text-uppercase white" style="user-select: auto;">EARN FREE <span class="theme1" style="user-select: auto;">DDLJ FOR YOU</span></h1>
                        </div>
                        <div class="trending-topic-main" style="user-select: auto;">
                            <ul class="nav nav-tabs nav-pills nav-fill bg-transparent mb-0" id="postsTab1" role="tablist" style="user-select: auto;">
                                <li class="nav-item" role="presentation" style="user-select: auto;">
                                    <button aria-selected="true" class="nav-link white active" data-bs-target="#tour" data-bs-toggle="tab" id="tour-tab" role="tab" type="button" fdprocessedid="8hfjbe" style="user-select: auto;">
                                        <i class="icon-umbrella fs-1 mb-1 d-block" style="user-select: auto;"></i> Tour
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation" style="user-select: auto;">
                                    <button aria-selected="false" class="nav-link white" data-bs-target="#flight" data-bs-toggle="tab" id="flight-tab" role="tab" type="button" fdprocessedid="m4wjdp" style="user-select: auto;">
                                        <i class="icon-plane fs-1 mb-1 d-block" style="user-select: auto;"></i> Flight
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation" style="user-select: auto;">
                                    <button aria-selected="false" class="nav-link white" data-bs-target="#hotel" data-bs-toggle="tab" id="hotel-tab" role="tab" type="button" fdprocessedid="hc0wxc" style="user-select: auto;">
                                        <i class="icon-home fs-1 d-block mb-1" style="user-select: auto;"></i> Hotel
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation" style="user-select: auto;">
                                    <button aria-selected="false" class="nav-link white" data-bs-target="#cruise" data-bs-toggle="tab" id="cruise-tab" role="tab" type="button" fdprocessedid="gn2lu2" style="user-select: auto;">
                                        <i class="icon-speedometer fs-1 mb-1 d-block" style="user-select: auto;"></i> Cruise
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-6 ps-4 mb-4" style="user-select: auto;">
                        <div class="search-banner-list" style="user-select: auto;">
                            <div class="search-banner-item d-flex align-items-center border-b mb-4 pb-4" style="user-select: auto;">
                                <span class="p-4 rounded bg-theme lh-base white fs-1" style="user-select: auto;">
                                    <svg class="svg-inline--fa fa-umbrella-beach fa-w-20" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="umbrella-beach" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" data-fa-i2svg="" style="user-select: auto;"><path fill="currentColor" d="M115.38 136.9l102.11 37.18c35.19-81.54 86.21-144.29 139-173.7-95.88-4.89-188.78 36.96-248.53 111.8-6.69 8.4-2.66 21.05 7.42 24.72zm132.25 48.16l238.48 86.83c35.76-121.38 18.7-231.66-42.63-253.98-7.4-2.7-15.13-4-23.09-4-58.02.01-128.27 69.17-172.76 171.15zM521.48 60.5c6.22 16.3 10.83 34.6 13.2 55.19 5.74 49.89-1.42 108.23-18.95 166.98l102.62 37.36c10.09 3.67 21.31-3.43 21.57-14.17 2.32-95.69-41.91-187.44-118.44-245.36zM560 447.98H321.06L386 269.5l-60.14-21.9-72.9 200.37H16c-8.84 0-16 7.16-16 16.01v32.01C0 504.83 7.16 512 16 512h544c8.84 0 16-7.17 16-16.01v-32.01c0-8.84-7.16-16-16-16z" style="user-select: auto;"></path></svg>
                                </span>
                                <div class="search-banner-item-ctn ms-4 w-75" style="user-select: auto;">
                                    <h3 class="theme1" style="user-select: auto;">STEP 1:</h3>
                                    <p class="mb-0 white" style="user-select: auto;">
                                        Register yourself as<span style="color:yellow;"> DDLJ Ambassador </span>and buy a DDLJ holiday voucher
                                    </p>
                                </div>
                            </div>

                            <div class="search-banner-item d-flex align-items-center border-b mb-4 pb-4" style="user-select: auto;">
                                <span class="p-4 rounded bg-theme lh-base white fs-1" style="user-select: auto;">
                                    <svg class="svg-inline--fa fa-luggage-cart fa-w-20" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="luggage-cart" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" data-fa-i2svg="" style="user-select: auto;"><path fill="currentColor" d="M224 320h32V96h-32c-17.67 0-32 14.33-32 32v160c0 17.67 14.33 32 32 32zm352-32V128c0-17.67-14.33-32-32-32h-32v224h32c17.67 0 32-14.33 32-32zm48 96H128V16c0-8.84-7.16-16-16-16H16C7.16 0 0 7.16 0 16v32c0 8.84 7.16 16 16 16h48v368c0 8.84 7.16 16 16 16h82.94c-1.79 5.03-2.94 10.36-2.94 16 0 26.51 21.49 48 48 48s48-21.49 48-48c0-5.64-1.15-10.97-2.94-16h197.88c-1.79 5.03-2.94 10.36-2.94 16 0 26.51 21.49 48 48 48s48-21.49 48-48c0-5.64-1.15-10.97-2.94-16H624c8.84 0 16-7.16 16-16v-32c0-8.84-7.16-16-16-16zM480 96V48c0-26.51-21.49-48-48-48h-96c-26.51 0-48 21.49-48 48v272h192V96zm-48 0h-96V48h96v48z" style="user-select: auto;"></path></svg>
                                </span>
                                <div class="search-banner-item-ctn ms-4 w-75" style="user-select: auto;">
                                    <h3 class="theme1" style="user-select: auto;">STEP 2:</h3>
                                    <p class="mb-0 white" style="user-select: auto;">
                                        Share the Dubai Dreams opportunity in your friend
                                        circle and help just 10 friends to sign up for DDLJ trip
                                    </p>
                                </div>
                            </div>
                            <div class="search-banner-item d-flex align-items-center" style="user-select: auto;">
                                <span class="p-4 rounded bg-theme lh-base white fs-1" style="user-select: auto;">
                                    <svg class="svg-inline--fa fa-briefcase fa-w-16" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="briefcase" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="" style="user-select: auto;"><path fill="currentColor" d="M320 336c0 8.84-7.16 16-16 16h-96c-8.84 0-16-7.16-16-16v-48H0v144c0 25.6 22.4 48 48 48h416c25.6 0 48-22.4 48-48V288H320v48zm144-208h-80V80c0-25.6-22.4-48-48-48H176c-25.6 0-48 22.4-48 48v48H48c-25.6 0-48 22.4-48 48v80h512v-80c0-25.6-22.4-48-48-48zm-144 0H192V96h128v32z" style="user-select: auto;"></path></svg>
                                </span>
                                <div class="search-banner-item-ctn ms-4 w-75" style="user-select: auto;">
                                    <h3 class="theme1" style="user-select: auto;">STEP 3: </h3>
                                    <p class="mb-0 white" style="user-select: auto;">
                                        You can earn<span style="color:yellow;"> 100% </span> cashback and your Dubai
                                        Dream trip become <span style="color:yellow;">FREE.</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dot-overlay" style="user-select: auto;"></div>
    </section>

    <div class="container">
        <h1 style="margin-top:40px;">DDLJ Package is Inclusive of 12 Services</h1>
        <div class="grid">
            <div class="item">7 Days Hotel Booking</div>
            <div class="item">Daily Buffet Breakfast</div>
            <div class="item">30 Days Dubai Visa</div>
            <div class="item">Dubai Airport Transfers</div>
            <div class="item">Burj Khalifa Ticket</div>
            <div class="item">Dubai Aquarium Ticket</div>
            <div class="item">Dubai Frame Ticket</div>
            <div class="item">Miracle Garden Ticket</div>
            <div class="item">Desert Safari Dinner</div>
            <div class="item">Cruise Tour Dinner</div>
            <div class="item">Dubai Dolphin Ticket</div>
            <div class="item">Palm Atlantis Visit</div>
        </div>
    </div>

    <!-- Faq starts-->
  <section class="ddl-package pb-40">
  <div class="container ">
    <h2 style="color:white;">DDLJ PACKAGE IS INCLUSIVE OF <span>12 SERVICES</span></h2>
    
    <div class="services-grid">
      <!-- 1 -->
      <div class="service-card">
        <img src="images/luxury.jpg" alt="Hotel Stay">
        <!-- <p>Hotel Stay</p> -->
      </div>
      <!-- 2 -->
      <div class="service-card">
        <img src="images/breakfast.jpg" alt="Breakfast">
        
      </div>
      <!-- 3 -->
      <div class="service-card">
        <img src="images/visa.jpg" alt="Visa">
       
      </div>
      <!-- 4 -->
      <div class="service-card">
        <img src="images/airport.jpg" alt="Airport Transfer">
       
      </div>
      <!-- 5 -->
      <div class="service-card">
        <img src="images/airport.jpg" alt="Burj Khalifa">
       
      </div>
      <!-- 6 -->
      <div class="service-card">
        <img src="images/aqurium.jpg" alt="Aquarium">
      
      </div>
      <!-- 7 -->
      <div class="service-card">
        <img src="images/frame.jpg" alt="Dubai Frame">
        
      </div>
      <!-- 8 -->
      <div class="service-card">
        <img src="images/miraclke.jpg" alt="Miracle Garden">
        
      </div>
      <!-- 9 -->
      <div class="service-card">
        <img src="images/Desert.jpg" alt="Desert Safari">
        
      </div>
      <!-- 10 -->
      <div class="service-card">
        <img src="images\cruise\cruim.jpg" alt="Cruise Dinner">
      
      </div>
      <!-- 11 -->
      <div class="service-card">
        <img src="images/dolphin.jpg" alt="Dolphin Show">
       
      </div>
      <!-- 12 -->
      <div class="service-card">
        <img src="images/palm.jpg" alt="Palm Island">
        
      </div>
    </div>
  </div>
</section>

    <!-- Faq Ends -->
<section class="search-banner1 d-flex align-items-center pt-14 pb-10" style="user-select: auto;">
        <div class="container" style="user-select: auto;">
            <div class="search-banner-in" style="user-select: auto;">
                <div class="row align-items-center" style="user-select: auto;">
                    <div class="section-title mb-10 text-lg-start text-center" style="user-select: auto;">
                            <h1 class="text-uppercase white" style="user-select: auto; background:none;">EARN FREE <span class="theme1" style="user-select: auto;"> DDLJ YOUR PARTNER</span></h1>
                        </div>
                    <div class="col-lg-12 ps-4 mb-4" style="user-select: auto;">
                        <div class="search-banner-list" style="user-select: auto;">
                            <div class="search-banner-item d-flex align-items-center border-b mb-4 pb-4" style="user-select: auto;">
                                <span class="p-4 rounded bg-theme lh-base white fs-1" style="user-select: auto;">
                                    <svg class="svg-inline--fa fa-umbrella-beach fa-w-20" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="umbrella-beach" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" data-fa-i2svg="" style="user-select: auto;"><path fill="currentColor" d="M115.38 136.9l102.11 37.18c35.19-81.54 86.21-144.29 139-173.7-95.88-4.89-188.78 36.96-248.53 111.8-6.69 8.4-2.66 21.05 7.42 24.72zm132.25 48.16l238.48 86.83c35.76-121.38 18.7-231.66-42.63-253.98-7.4-2.7-15.13-4-23.09-4-58.02.01-128.27 69.17-172.76 171.15zM521.48 60.5c6.22 16.3 10.83 34.6 13.2 55.19 5.74 49.89-1.42 108.23-18.95 166.98l102.62 37.36c10.09 3.67 21.31-3.43 21.57-14.17 2.32-95.69-41.91-187.44-118.44-245.36zM560 447.98H321.06L386 269.5l-60.14-21.9-72.9 200.37H16c-8.84 0-16 7.16-16 16.01v32.01C0 504.83 7.16 512 16 512h544c8.84 0 16-7.17 16-16.01v-32.01c0-8.84-7.16-16-16-16z" style="user-select: auto;"></path></svg>
                                </span>
                                <div class="search-banner-item-ctn ms-4 w-75" style="user-select: auto;">
                                    <h3 class="theme1" style="user-select: auto;">STEP 1:</h3>
                                    <p class="mb-0 white" style="user-select: auto;">
                                       Share or sell again DDLJ opportunity in your friend
circle and help just 10 more friends to sign up for DDLJ trip
                                    </p>
                                </div>
                            </div>

                            <div class="search-banner-item d-flex align-items-center border-b mb-4 pb-4" style="user-select: auto;">
                                <span class="p-4 rounded bg-theme lh-base white fs-1" style="user-select: auto;">
                                    <svg class="svg-inline--fa fa-luggage-cart fa-w-20" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="luggage-cart" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" data-fa-i2svg="" style="user-select: auto;"><path fill="currentColor" d="M224 320h32V96h-32c-17.67 0-32 14.33-32 32v160c0 17.67 14.33 32 32 32zm352-32V128c0-17.67-14.33-32-32-32h-32v224h32c17.67 0 32-14.33 32-32zm48 96H128V16c0-8.84-7.16-16-16-16H16C7.16 0 0 7.16 0 16v32c0 8.84 7.16 16 16 16h48v368c0 8.84 7.16 16 16 16h82.94c-1.79 5.03-2.94 10.36-2.94 16 0 26.51 21.49 48 48 48s48-21.49 48-48c0-5.64-1.15-10.97-2.94-16h197.88c-1.79 5.03-2.94 10.36-2.94 16 0 26.51 21.49 48 48 48s48-21.49 48-48c0-5.64-1.15-10.97-2.94-16H624c8.84 0 16-7.16 16-16v-32c0-8.84-7.16-16-16-16zM480 96V48c0-26.51-21.49-48-48-48h-96c-26.51 0-48 21.49-48 48v272h192V96zm-48 0h-96V48h96v48z" style="user-select: auto;"></path></svg>
                                </span>
                                <div class="search-banner-item-ctn ms-4 w-75" style="user-select: auto;">
                                    <h3 class="theme1" style="user-select: auto;">STEP 2:</h3>
                                    <p class="mb-0 white" style="user-select: auto;">
You can earn 1 more DDLJ voucher for your
partner, so their Dubai Dream trip also become FREE                                    </p>
                                </div>
                            </div>
                            <div class="search-banner-item d-flex align-items-center" style="user-select: auto;">
                                <span class="p-4 rounded bg-theme lh-base white fs-1" style="user-select: auto;">
                                    <svg class="svg-inline--fa fa-briefcase fa-w-16" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="briefcase" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="" style="user-select: auto;"><path fill="currentColor" d="M320 336c0 8.84-7.16 16-16 16h-96c-8.84 0-16-7.16-16-16v-48H0v144c0 25.6 22.4 48 48 48h416c25.6 0 48-22.4 48-48V288H320v48zm144-208h-80V80c0-25.6-22.4-48-48-48H176c-25.6 0-48 22.4-48 48v48H48c-25.6 0-48 22.4-48 48v80h512v-80c0-25.6-22.4-48-48-48zm-144 0H192V96h128v32z" style="user-select: auto;"></path></svg>
                                </span>
                                <div class="search-banner-item-ctn ms-4 w-75" style="user-select: auto;">
                                    <h3 class="theme1" style="user-select: auto;">Note: </h3>
                                    <p class="mb-0 white" style="user-select: auto;">
                                        Make you partner happy – they may be your
spouse, girl friend, friend, relative or business partner.
                                    </p><br><br><br>
                                     <h3 class="theme1" style="user-select: auto;">Start simple, travel smart, and earn big!</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dot-overlay" style="user-select: auto;"></div>
    </section>
    <!-- recent-articles starts -->
  <footer class="pt-10 pb-4" style="background-image: url(images/background_pattern.png)">
        <!-- Instagram starts -->
        <div class="insta-main pb-10">
<div class="container" style="user-select: auto;">
                <div class="insta-inner" style="user-select: auto;">
                    <div class="follow-button" style="user-select: auto;">
                        <h5 class="m-0 rounded" style="user-select: auto;"><svg class="svg-inline--fa fa-instagram fa-w-14" aria-hidden="true" focusable="false" data-prefix="fab" data-icon="instagram" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg="" style="user-select: auto;"><path fill="currentColor" d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z" style="user-select: auto;"></path></svg><!-- <i class="fab fa-instagram"></i> --> Follow on Instagram</h5>
                    </div>
                    <div class="row attract-slider slick-initialized slick-slider" style="user-select: auto;">
                        <div class="slick-list" style="user-select: auto;"><div class="slick-track" style="opacity: 1; width: 4316px; transform: translate3d(-2490px, 0px, 0px); user-select: auto; transition: transform 2000ms;"><div class="col-md-3 col-sm-6 slick-slide slick-cloned" data-slick-index="-8" id="" aria-hidden="true" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-4.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned" data-slick-index="-7" id="" aria-hidden="true" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-5.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned" data-slick-index="-6" id="" aria-hidden="true" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-1.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned" data-slick-index="-5" id="" aria-hidden="true" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-7.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned" data-slick-index="-4" id="" aria-hidden="true" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-8.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned" data-slick-index="-3" id="" aria-hidden="true" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-2.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned" data-slick-index="-2" id="" aria-hidden="true" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-6.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned" data-slick-index="-1" id="" aria-hidden="true" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-9.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide" data-slick-index="0" aria-hidden="true" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-3.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide" data-slick-index="1" aria-hidden="true" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-4.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide" data-slick-index="2" aria-hidden="true" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-5.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide" data-slick-index="3" aria-hidden="true" style="width: 166px; user-select: auto;" tabindex="-1">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-1.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide" data-slick-index="4" aria-hidden="true" style="width: 166px; user-select: auto;" tabindex="-1">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-7.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide" data-slick-index="5" aria-hidden="true" style="width: 166px; user-select: auto;" tabindex="-1">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-8.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide" data-slick-index="6" aria-hidden="true" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="0" style="user-select: auto;"><img src="images/insta/ins-2.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-current slick-active" data-slick-index="7" aria-hidden="false" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="0" style="user-select: auto;"><img src="images/insta/ins-6.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-active" data-slick-index="8" aria-hidden="false" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="0" style="user-select: auto;"><img src="images/insta/ins-9.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned slick-active" data-slick-index="9" id="" aria-hidden="false" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="0" style="user-select: auto;"><img src="images/insta/ins-3.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned slick-active" data-slick-index="10" id="" aria-hidden="false" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="0" style="user-select: auto;"><img src="images/insta/ins-4.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned slick-active" data-slick-index="11" id="" aria-hidden="false" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="0" style="user-select: auto;"><img src="images/insta/ins-5.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned slick-active" data-slick-index="12" id="" aria-hidden="false" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="0" style="user-select: auto;"><img src="images/insta/ins-1.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned slick-active" data-slick-index="13" id="" aria-hidden="false" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="0" style="user-select: auto;"><img src="images/insta/ins-7.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned slick-active" data-slick-index="14" id="" aria-hidden="false" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-8.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned" data-slick-index="15" id="" aria-hidden="true" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-2.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned" data-slick-index="16" id="" aria-hidden="true" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-6.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div><div class="col-md-3 col-sm-6 slick-slide slick-cloned" data-slick-index="17" id="" aria-hidden="true" tabindex="-1" style="width: 166px; user-select: auto;">
                            <div class="insta-image rounded" style="user-select: auto;">
                                <a href="gallery.html" tabindex="-1" style="user-select: auto;"><img src="images/insta/ins-9.jpg" alt="insta" style="user-select: auto;"></a>
                            </div>
                        </div></div></div>
                        
                        
                        
                        
                        
                        
                    </div>
                        
                    </div>
                </div>
            </div>
  </footer>


   
<section class="search-banner2 d-flex align-items-center pt-14 pb-10" style="user-select: auto; ">
        <div class="container" style="user-select: auto;">
            <div class="search-banner-in" style="user-select: auto;">
                <div class="row align-items-center" style="user-select: auto;">
                    <div class="section-title mb-10 text-lg-start text-center" style="user-select: auto;">
                            <h1 class="text-uppercase white" style="user-select: auto; background:none;">EARN FREE  <span class="theme1" style="user-select: auto;">SHOPPING FOR YOU</span></h1>
                        </div>
                    <div class="col-lg-12 ps-4 mb-4" style="user-select: auto;">
                        <div class="search-banner-list" style="user-select: auto;">
                            <div class="search-banner-item d-flex align-items-center border-b mb-4 pb-4" style="user-select: auto;">
                                <span class="p-4 rounded bg-theme lh-base white fs-1" style="user-select: auto;">
                                    <svg class="svg-inline--fa fa-umbrella-beach fa-w-20" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="umbrella-beach" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" data-fa-i2svg="" style="user-select: auto;"><path fill="currentColor" d="M115.38 136.9l102.11 37.18c35.19-81.54 86.21-144.29 139-173.7-95.88-4.89-188.78 36.96-248.53 111.8-6.69 8.4-2.66 21.05 7.42 24.72zm132.25 48.16l238.48 86.83c35.76-121.38 18.7-231.66-42.63-253.98-7.4-2.7-15.13-4-23.09-4-58.02.01-128.27 69.17-172.76 171.15zM521.48 60.5c6.22 16.3 10.83 34.6 13.2 55.19 5.74 49.89-1.42 108.23-18.95 166.98l102.62 37.36c10.09 3.67 21.31-3.43 21.57-14.17 2.32-95.69-41.91-187.44-118.44-245.36zM560 447.98H321.06L386 269.5l-60.14-21.9-72.9 200.37H16c-8.84 0-16 7.16-16 16.01v32.01C0 504.83 7.16 512 16 512h544c8.84 0 16-7.17 16-16.01v-32.01c0-8.84-7.16-16-16-16z" style="user-select: auto;"></path></svg>
                                </span>
                                <div class="search-banner-item-ctn ms-4 w-75" style="user-select: auto;">
                                    <h3 class="theme1" style="user-select: auto;">STEP 1:</h3>
                                    <p class="mb-0 white" style="user-select: auto;">
                                      Share or sell again DDLJ opportunity in your friend
circle and help just 10 more friends to sign up for DDLJ trip
                                    </p>
                                </div>
                            </div>

                            <div class="search-banner-item d-flex align-items-center border-b mb-4 pb-4" style="user-select: auto;">
                                <span class="p-4 rounded bg-theme lh-base white fs-1" style="user-select: auto;">
                                    <svg class="svg-inline--fa fa-luggage-cart fa-w-20" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="luggage-cart" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" data-fa-i2svg="" style="user-select: auto;"><path fill="currentColor" d="M224 320h32V96h-32c-17.67 0-32 14.33-32 32v160c0 17.67 14.33 32 32 32zm352-32V128c0-17.67-14.33-32-32-32h-32v224h32c17.67 0 32-14.33 32-32zm48 96H128V16c0-8.84-7.16-16-16-16H16C7.16 0 0 7.16 0 16v32c0 8.84 7.16 16 16 16h48v368c0 8.84 7.16 16 16 16h82.94c-1.79 5.03-2.94 10.36-2.94 16 0 26.51 21.49 48 48 48s48-21.49 48-48c0-5.64-1.15-10.97-2.94-16h197.88c-1.79 5.03-2.94 10.36-2.94 16 0 26.51 21.49 48 48 48s48-21.49 48-48c0-5.64-1.15-10.97-2.94-16H624c8.84 0 16-7.16 16-16v-32c0-8.84-7.16-16-16-16zM480 96V48c0-26.51-21.49-48-48-48h-96c-26.51 0-48 21.49-48 48v272h192V96zm-48 0h-96V48h96v48z" style="user-select: auto;"></path></svg>
                                </span>
                                <div class="search-banner-item-ctn ms-4 w-75" style="user-select: auto;">
                                    <h3 class="theme1" style="user-select: auto;">STEP 2:</h3>
                                    <p class="mb-0 white" style="user-select: auto;">
You can earn <span style="color:yellow;">1000 USD Shopping Voucher –</span> and
your shopping also become free                                  </p>
                                </div>
                            </div>
                            <div class="search-banner-item d-flex align-items-center" style="user-select: auto;">
                                <span class="p-4 rounded bg-theme lh-base white fs-1" style="user-select: auto;">
                                    <svg class="svg-inline--fa fa-briefcase fa-w-16" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="briefcase" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="" style="user-select: auto;"><path fill="currentColor" d="M320 336c0 8.84-7.16 16-16 16h-96c-8.84 0-16-7.16-16-16v-48H0v144c0 25.6 22.4 48 48 48h416c25.6 0 48-22.4 48-48V288H320v48zm144-208h-80V80c0-25.6-22.4-48-48-48H176c-25.6 0-48 22.4-48 48v48H48c-25.6 0-48 22.4-48 48v80h512v-80c0-25.6-22.4-48-48-48zm-144 0H192V96h128v32z" style="user-select: auto;"></path></svg>
                                </span>
                                <div class="search-banner-item-ctn ms-4 w-75" style="user-select: auto;">
                                    <h3 class="theme1" style="user-select: auto;">Note: </h3>
                                    <p class="mb-0 white" style="user-select: auto;">
                                        You will also get many discount vouchers to shop
for less in Dubai.
                                    </p><br><br><br>
                                     <h3 class="theme1" style="user-select: auto;">Start simple, travel smart, and earn big!now</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dot-overlay" style="user-select: auto;"></div>
    </section>

    <!-- recent-articles ends -->

    <section class="p-0" style="user-select: auto; margin-top:40px;">
      <div class="container" style="user-select: auto;">
        <div class="row offer-banner shadow-lg" style="user-select: auto;">
          <!-- Left Content -->
          <div class="col-md-6 d-flex align-items-center bg-map" style="user-select: auto;">
            <div class="offer-text w-100" style="user-select: auto;">
              <h2 class="fw-bold theme1 mb-4" style="user-select: auto; font-size:20px;">Anyone from any country can join
who can be: <span style="font-size:20px; font-weight:400; color:white  ">Dubai dreamers, SRK
fans, Travelers, Bloggers, Influencers,
Homemakers, Jobseekers and more.<br><br>No experience or investment needed -
just a desire to travel and connect</span></h2>

            </div>
          </div>

          <!-- Right Image -->
          <div class="col-md-6 p-0" style="user-select: auto;">
            <img src="images/dubai-packages.jpg" alt="Travel Deal" class="img-fluid w-100 h-100" style="object-fit: cover; user-select: auto;">
          </div>
        </div>
      </div>
    </section>

<!---------------------------------------------------------------------------->
<section class="about-us" style="background-image: url(&quot;images/shape4.png&quot;); background-position: center center; user-select: auto;">
      <div class="container" style="user-select: auto;">
        <!-- why us starts -->
        <div class="row align-items-center" style="user-select: auto;">
          <div class="col-lg-6 col-md-12" style="user-select: auto;">
            <div class="about_us__ot position-relative" style="user-select: auto;">
              <img src="images/travel-1.png" alt="Adventure Image" class="img-fluid rounded mt-3 w-90" style="user-select: auto;">
              <img src="images/cloud-1.png" class="cloud__png1" alt="" style="user-select: auto;">
              <img src="images/cloud-2.png" class="cloud__png2" alt="" style="user-select: auto;">
              <img src="images/cloud-3.png" class="cloud__png3" alt="" style="user-select: auto;">
            </div>
          </div>
          <div class="col-lg-6 col-md-12" style="user-select: auto;">
            <div class="d-flex flex-column" style="user-select: auto;">
              <!-- <h4 class="theme mb-0" style="user-select: auto;">About Us</h4> -->
              <h2 class="fw-bold" style="user-select: auto;">LITTLE MORE</h2>

              <p class="border-b mb-2 pb-2" style="user-select: auto; color:red;font-weight:500;">
               Your trip doesn’t end with just a visit to Dubai... it begins there. With Dubai
Dreams, your journey unfolds into so much more:
              </p>
 
               <p class="border-b" style="user-select: auto; ">
                                    <span style="font-weight:500; color:black;">• Live in Dubai –</span>We can assist you how to get settled in Dubai
              </p>

                 <p class="border-b" style="user-select: auto; ">
                <span style="font-weight:500; color:black;">• Study in Dubai  –</span>We can assist in choosing right universities, admission process,
study visa, accommodation and more.
              </p>

                 <p class="border-b" style="user-select: auto; ">
                                    <span style="font-weight:500; color:black;">• Invest in Dubai –</span>We can guide you where to invest and how to get Golden
visa against your investment. 
              </p>

                 <p class="border-b" style="user-select: auto; ">
                                    <span style="font-weight:500; color:black;">• Business in Duba –</span>We can assist you for expending or starting your new
business in Dubai from company formation, business setup to investor visa.
              </p>
             
             
            </div>
          </div>
        </div>

        <!-- why us ends -->
      </div>
      <div class="white-overlay" style="user-select: auto;"></div>
    </section>

<!----------------------------------------------------------------------------->



    <!-- footer starts -->
    <footer class="pt-10 pb-4" style="background-image: url(images/background_pattern.png)">
        <!-- Instagram starts -->
       
        <!-- Instagram ends -->
        <div class="footer-upper pb-4">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4 pe-4">
                        <div class="footer-about">
                            <img src="images/logo-white.png" alt="" />
                            <p class="mt-3 mb-3 white">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Odio suspendisse leo neque iaculis molestie sagittis maecenas aenean eget molestie
                                sagittis.
                            </p>
                            <ul>
                                <li class="white"><strong>PO Box:</strong> +47-252-254-2542</li>
                                <li class="white"><strong>Location:</strong> Collins Street, sydney, Australia</li>
                                <li class="white"><strong>Email:</strong> <a href="https://htmldesigntemplates.com/cdn-cgi/l/email-protection" class="__cf_email__" data-cfemail="e18a8d858ca39b882d2e8c8f85828e86c78a8684">[email&#160;protected]</a></li>
                                <li class="white"><strong>Website:</strong> www.Travelin.com</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-sm-12 mb-4">
                        <div class="footer-links">
                            <h3 class="white">Quick link</h3>
                            <ul>
                                <li><a href="about-us.html">About Us</a></li>
                                <li><a href="about-us.html">Delivery Information</a></li>
                                <li><a href="about-us.html">Privacy Policy</a></li>
                                <li><a href="about-us.html">Terms &amp; Conditions</a></li>
                                <li><a href="about-us.html">Customer Service</a></li>
                                <li><a href="#about-us.html">Return Policy</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-sm-12 mb-4">
                        <div class="footer-links">
                            <h3 class="white">Categories</h3>
                            <ul>
                                <li><a href="about-us.html">Travel</a></li>
                                <li><a href="about-us.html">Technology</a></li>
                                <li><a href="about-us.html">Lifestyle</a></li>
                                <li><a href="about-us.html">Destinations</a></li>
                                <li><a href="about-us.html">Entertainment</a></li>
                                <li><a href="about-us.html">Business</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                        <div class="footer-links">
                            <h3 class="white">Newsletter</h3>
                            <div class="newsletter-form">
                                <p class="mb-3">Jin our community of over 200,000 global readers who receives emails filled with news, promotions, and other good stuff.</p>
                                <form action="#" method="get" accept-charset="utf-8" class="border-0 d-flex align-items-center">
                                    <input type="text" placeholder="Email Address" />
                                    <button class="nir-btn ms-2">Subscribe</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-payment">
            <div class="container">
                <div class="row footer-pay align-items-center justify-content-between text-lg-start text-center">
                    <div class="col-lg-8 footer-payment-nav mb-4">
                        <ul class="">
                            <li class="me-2">We Support:</li>
                            <li class="me-2"><i class="fab fa-cc-mastercard fs-4"></i></li>
                            <li class="me-2"><i class="fab fa-cc-paypal fs-4"></i></li>
                            <li class="me-2"><i class="fab fa-cc-stripe fs-4"></i></li>
                            <li class="me-2"><i class="fab fa-cc-visa fs-4"></i></li>
                            <li class="me-2"><i class="fab fa-cc-discover fs-4"></i></li>
                        </ul>
                    </div>
                    <div class="col-lg-4 footer-payment-nav mb-4">
                        <ul class="d-flex align-items-center">
                            <li class="me-2 w-75">
                                <select class="niceSelect rounded">
                                    <option>English</option>
                                    <option>Chinese</option>
                                    <option>Russian</option>
                                    <option>Japanese</option>
                                    <option>Korean</option>
                                </select>
                            </li>
                            <li class="w-25">
                                <select class="niceSelect rounded">
                                    <option>$ USD</option>
                                    <option>$ AUD</option>
                                    <option>$ YEN</option>
                                    <option>$ IN</option>
                                    <option>$ NP</option>
                                </select>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-copyright">
            <div class="container">
                <div class="copyright-inner rounded p-3 d-md-flex align-items-center justify-content-between">
                    <div class="copyright-text">
                        <p class="m-0 white">2022 Travelin. All rights reserved.</p>
                    </div>
                    <div class="social-links">
                        <ul>
                            <li>
                                <a href="#"><i class="fab fa-facebook" aria-hidden="true"></i></a>
                            </li>
                            <li>
                                <a href="#"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                            </li>
                            <li>
                                <a href="#"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                            </li>
                            <li>
                                <a href="#"><i class="fab fa-linkedin" aria-hidden="true"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div id="particles-js"></div>
    </footer>
    <!-- footer ends -->

    <!-- Back to top start -->
    <div id="back-to-top">
        <a href="#"></a>
    </div>
    <!-- Back to top ends -->

    <!-- search popup -->
    <div id="search1">
        <button type="button" class="close">×</button>
        <form>
            <input type="search" value="" placeholder="type keyword(s) here" />
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    <!-- login registration modal -->
    <div class="modal fade log-reg" id="exampleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="post-tabs">
                        <ul class="nav nav-tabs nav-pills nav-fill" id="postsTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button
                                    aria-controls="login"
                                    aria-selected="false"
                                    class="nav-link active"
                                    data-bs-target="#login"
                                    data-bs-toggle="tab"
                                    id="login-tab"
                                    role="tab"
                                    type="button">
                                    Login
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button
                                    aria-controls="register"
                                    aria-selected="true"
                                    class="nav-link"
                                    data-bs-target="#register"
                                    data-bs-toggle="tab"
                                    id="register-tab"
                                    role="tab"
                                    type="button">
                                    Register
                                </button>
                            </li>
                        </ul>
                        <div class="tab-content blog-full" id="postsTabContent">
                            <div aria-labelledby="login-tab" class="tab-pane fade active show" id="login" role="tabpanel">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="blog-image rounded">
                                            <a href="#" style="background-image: url(images/trending/trending5.jpg)"></a>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <h4 class="text-center border-b pb-2">Login</h4>
                                        <div class="log-reg-button d-flex align-items-center justify-content-between">
                                            <button type="submit" class="btn btn-fb"><i class="fab fa-facebook"></i> Login with Facebook</button>
                                            <button type="submit" class="btn btn-google"><i class="fab fa-google"></i> Login with Google</button>
                                        </div>
                                        <hr class="log-reg-hr position-relative my-4 overflow-visible" />
                                        <form method="post" action="#" name="contactform" id="contactform">
                                            <div class="form-group mb-2">
                                                <input type="text" name="user_name" class="form-control" id="fname" placeholder="User Name or Email Address" />
                                            </div>
                                            <div class="form-group mb-2">
                                                <input type="password" name="password_name" class="form-control" id="lpass" placeholder="Password" />
                                            </div>
                                            <div class="form-group mb-2">
                                                <input type="checkbox" class="custom-control-input" id="exampleCheck" />
                                                <label class="custom-control-label mb-0" for="exampleCheck1">Remember me</label>
                                                <a class="float-end" href="#">Lost your password?</a>
                                            </div>
                                            <div class="comment-btn mb-2 pb-2 text-center border-b">
                                                <input type="submit" class="nir-btn w-100" id="submit" value="Login" />
                                            </div>
                                            <p class="text-center">Don't have an account? <a href="#" class="theme">Register</a></p>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div aria-labelledby="register-tab" class="tab-pane fade" id="register" role="tabpanel">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="blog-image rounded">
                                            <a href="#" style="background-image: url(images/trending/trending5.jpg)"></a>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <h4 class="text-center border-b pb-2">Register</h4>
                                        <div class="log-reg-button d-flex align-items-center justify-content-between">
                                            <button type="submit" class="btn btn-fb"><i class="fab fa-facebook"></i> Login with Facebook</button>
                                            <button type="submit" class="btn btn-google"><i class="fab fa-google"></i> Login with Google</button>
                                        </div>
                                        <hr class="log-reg-hr position-relative my-4 overflow-visible" />
                                        <form method="post" action="#" name="contactform1" id="contactform1">
                                            <div class="form-group mb-2">
                                                <input type="text" name="user_name" class="form-control" id="fname1" placeholder="User Name" />
                                            </div>
                                            <div class="form-group mb-2">
                                                <input type="text" name="user_name" class="form-control" id="femail" placeholder="Email Address" />
                                            </div>
                                            <div class="form-group mb-2">
                                                <input type="password" name="password_name" class="form-control" id="lpass1" placeholder="Password" />
                                            </div>
                                            <div class="form-group mb-2">
                                                <input type="password" name="password_name" class="form-control" id="lrepass" placeholder="Re-enter Password" />
                                            </div>
                                            <div class="form-group mb-2 d-flex">
                                                <input type="checkbox" class="custom-control-input" id="exampleCheck1" />
                                                <label class="custom-control-label mb-0 ms-1 lh-1" for="exampleCheck1">I have read and accept the Terms and Privacy Policy?</label>
                                            </div>
                                            <div class="comment-btn mb-2 pb-2 text-center border-b">
                                                <input type="submit" class="nir-btn w-100" id="submit1" value="Register" />
                                            </div>
                                            <p class="text-center">Already have an account? <a href="#" class="theme">Login</a></p>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- *Scripts* -->
    <script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="js/jquery-3.5.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/fontawesome.min.js"></script>
    <script src="js/particles.js"></script>
    <script src="js/particlerun.js"></script>
    <script src="js/plugin.js"></script>
    <script src="js/main.js"></script>
    <script src="js/custom-swiper2.js"></script>
    <script src="js/custom-nav.js"></script>
    <script>
        let startDate = localStorage.getItem("startDate");

        if (!startDate) {
            const now = new Date();
            localStorage.setItem("startDate", now.toISOString());
            startDate = now.toISOString();
        }

        const countDownDate = new Date(startDate);
        countDownDate.setDate(countDownDate.getDate() + 120);

        const countdownFunction = setInterval(function() {
            const now = new Date().getTime();
            const distance = countDownDate.getTime() - now;

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("days").innerText = days;
            document.getElementById("hours").innerText = hours;
            document.getElementById("minutes").innerText = minutes;
            document.getElementById("seconds").innerText = seconds;

            if (distance < 0) {
                clearInterval(countdownFunction);
                document.querySelector(".timer").innerHTML = "EXPIRED";
            }
        }, 1000);
    </script>
    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"version":"2024.11.0","token":"e2e296138d64407b8469055f5cbf0b42","r":1,"server_timing":{"name":{"cfCacheStatus":true,"cfEdge":true,"cfExtPri":true,"cfL4":true,"cfOrigin":true,"cfSpeedBrain":true},"location_startswith":null}}' crossorigin="anonymous"></script>
    <script>
        (function() {
            function c() {
                var b = a.contentDocument || a.contentWindow.document;
                if (b) {
                    var d = b.createElement('script');
                    d.innerHTML = "window.__CF$cv$params={r:'972c42561fe0531c',t:'MTc1NTgwMTYyOQ=='};var a=document.createElement('script');a.src='../../cdn-cgi/challenge-platform/h/b/scripts/jsd/4710d66e8fda/maind41d.js';document.getElementsByTagName('head')[0].appendChild(a);";
                    b.getElementsByTagName('head')[0].appendChild(d)
                }
            }
            if (document.body) {
                var a = document.createElement('iframe');
                a.height = 1;
                a.width = 1;
                a.style.position = 'absolute';
                a.style.top = 0;
                a.style.left = 0;
                a.style.border = 'none';
                a.style.visibility = 'hidden';
                document.body.appendChild(a);
                if ('loading' !== document.readyState) c();
                else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c);
                else {
                    var e = document.onreadystatechange || function() {};
                    document.onreadystatechange = function(b) {
                        e(b);
                        'loading' !== document.readyState && (document.onreadystatechange = e, c())
                    }
                }
            }
        })();
    </script>
</body>

</html>