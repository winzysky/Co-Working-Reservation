<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- BS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    <!-- Fontawesome -->
    <script src="https://kit.fontawesome.com/160ad623c3.js" crossorigin="anonymous"></script>
    <!-- Swal2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Jquery -->
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <!-- slickjs -->
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <!-- css -->
    <link rel="stylesheet" href="lobby.css?v=<?php echo time();?>">
    <title>lobby</title>
</head>



<body class=''>
    <nav style='background: #FF6E30;' class='fixed-top text-white d-flex justify-content-between align-items-center shadow w-100'>
        <div style='letter-spacing: 2px;' class='fs-1 fw-bold ms-4 mb-1'>KMITL</div>
        <div class="dropdown me-2">
            <button style='background: black;' class="btn dropdown-toggle text-white" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa-solid fa-gear fs-5 mt-1"></i>
            </button>
            <ul class="dropdown-menu">
                <li class='text-center'><a class="dropdown-item" href="verify.php">Verify</a></li>
                <li class='text-center'><a class="dropdown-item" href="cancel1.php">Cancel</a></li>
                <!-- <li><a class="dropdown-item" href="iadmin.php">admin only</a></li> -->
            </ul>
        </div>
    </nav>
    <div style='width: 320px; margin-top: 15%; background: #fac582;' class=" text-center font-eng fs-2 fw-bold text-white mx-auto rounded-pill p-1">
        Co-working Reservation
    </div>
    <!-- Swiper JS -->
    <div class="slideshow mt-4">
        <div class="items">
            <img src="img/ad1.jpg">
        </div>
        <div class="items">
            <img src="img/ad2.jpg">
        </div>
        <!-- <div class="items">
            <img src="https://images.unsplash.com/photo-1455587734955-081b22074882?q=80&w=1920&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D">
        </div>
        <div class="items">
            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D">
        </div>
        <div class="items">
            <img src="https://plus.unsplash.com/premium_photo-1678286769762-b6291545d818?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D">
        </div> -->
    </div>
    

    <div class="table_menu fs-4 text-center mt-5 fw-bold">Table size</div>
    
    <nav style="border: none; height: 24px;" class="table_menu nav nav-tabs w-75 mx-auto mt-4 d-flex justify-content-around">
        <div class="nav-item nav-link rounded fs-4" data-bs-toggle="tab" href="#large" style="outline: none; border: none; outline: none;">Large</div>
        <div class="nav-item nav-link rounded fs-4 active" data-bs-toggle="tab" href="#small" style="outline: none; border: none; outline: none;">Small</div>
    </nav>

    

    <div class='tab-content mt-4'>
        <div id='large' class='tab-pane'>
            <div class='container'>
                <div class='row'>
                    <div class='col-sm-6 py-3'>
                        <div class='card mx-auto p-2' style='width: 65%;'>
                            <img style='height: 200px;'  class='card-img-top rounded' src='img/large01.jpg'>
                            <h5 class='card-title mt-2 text-center'>Table A</h5>
                            <form action='selectdate.php' method='POST' class="d-flex flex-column">
                                <input type='hidden' name='table' value='A'>
                                <input type='submit' value='Check Tables' class='btn fs-5 py-1 text-white checkbox' style='background: #fac582;'>
                            </form>
                          </div>
                    </div>
                    <div class='col-sm-6 py-3'>
                        <div class='card mx-auto p-2' style='width: 65%;'>
                            <img style='height: 200px;'  class='rounded' src='img/large05.jpg'>
                            <h5 class='card-title mt-2 text-center'>Table B</h5>
                            <form action='selectdate.php' method='POST' class="d-flex flex-column">
                                <input type='hidden' name='table' value='B'>
                                <input type='submit' value='Check Tables' class='btn fs-5 py-1 text-white checkbox' style='background: #fac582;'>
                            </form>
                          </div>
                    </div>
                    <div class='col-sm-6 py-3'>
                        <div class='card mx-auto p-2' style='width: 65%;'>
                            <img style='height: 200px;'  class='card-img-top rounded' src='img/large03.jpg'>
                            <h5 class='card-title mt-2 text-center'>Table C</h5>
                            <form action='selectdate.php' method='POST' class="d-flex flex-column">
                                <input type='hidden' name='table' value='C'>
                                <input type='submit' value='Check Tables' class='btn fs-5 py-1 text-white checkbox' style='background: #fac582;'>
                            </form>
                          </div>
                    </div>
                    <div class='col-sm-6 py-3'>
                        <div class='card mx-auto p-2' style='width: 65%;'>
                            <img style='height: 200px;'  class='card-img-top rounded' src='img/large05.jpg'>
                            <h5 class='card-title mt-2 text-center'>Table D</h5>
                            <form action='selectdate.php' method='POST' class="d-flex flex-column">
                                <input type='hidden' name='table' value='D'>
                                <input type='submit' value='Check Tables' class='btn fs-5 py-1 text-white checkbox' style='background: #fac582;'>
                            </form>
                        </div>
                    </div>
                    
                </div>
            </div>

        </div>

        <!-- Small -->
        <div id="small" class="tab-pane active">
            <div class="container">
                <div class='col-sm-6 py-3'>
                    <div class='card mx-auto p-2' style='width: 65%;'>
                        <img style='height: 200px;'  class='card-img-top rounded' src='img/small01.jpg'>
                        <h5 class='card-title mt-2 text-center'>Table F</h5>
                        <form action='selectdate.php' method='POST' class="d-flex flex-column">
                            <input type='hidden' name='table' value='F'>
                            <input type='submit' value='Check Tables' class='btn fs-5 py-1 text-white checkbox' style='background: #fac582;'>
                        </form>
                    </div>
                </div>
                <div class='col-sm-6 py-3'>
                    <div class='card mx-auto p-2' style='width: 65%;'>
                        <img style='height: 200px;'  class='card-img-top rounded' src='img/small02.jpg'>
                        <h5 class='card-title mt-2 text-center'>Table G</h5>
                        <form action='selectdate.php' method='POST' class="d-flex flex-column">
                            <input type='hidden' name='table' value='G'>
                            <input type='submit' value='Check Tables' class='btn fs-5 py-1 text-white checkbox' style='background: #fac582;'>
                        </form>
                    </div>
                </div>
                <div class='col-sm-6 py-3'>
                    <div class='card mx-auto p-2' style='width: 65%;'>
                        <img style='height: 200px; transform: scaleX(-1);'  class='card-img-top rounded' src='img/small03.jpg'>
                        <h5 class='card-title mt-2 text-center'>Table H</h5>
                        <form action='selectdate.php' method='POST' class="d-flex flex-column">
                            <input type='hidden' name='table' value='H'>
                            <input type='submit' value='Check Tables' class='btn fs-5 py-1 text-white checkbox' style='background: #fac582;'>
                        </form>
                    </div>
                </div>
                <div class='col-sm-6 py-3'>
                    <div class='card mx-auto p-2' style='width: 65%;'>
                        <img style='height: 200px;'  class='card-img-top rounded' src='img/small04.jpg'>
                        <h5 class='card-title mt-2 text-center'>Table I</h5>
                        <form action='selectdate.php' method='POST' class="d-flex flex-column">
                            <input type='hidden' name='table' value='I'>
                            <input type='submit' value='Check Tables' class='btn fs-5 py-1 text-white checkbox' style='background: #fac582;'>
                        </form>
                    </div>
                </div>
            </div>
        </div>


    </div>
   
    <script>
        $(document).ready(function() {

            $('.slideshow').slick({
                dots: true,
                autoplay: true,
                autoplaySpeed: 2000, //2 sec
            });
            $('.slideshow .slick-prev').html(`<i class="fa-solid fa-chevron-left"></i>`);
            $('.slideshow .slick-next').html(`<i class="fa-solid fa-chevron-right"></i>`);
            $('.slideshow .slick-dots li').html(``);

            // Not active
            $(".nav-item").css("background","none");
            $(".nav-item").css("color","#FF6E30");
            // active
            $(".nav-item.active").css("background","#FF6E30");
            $(".nav-item.active").css("color","white");

           

            // nav item onclick
            $('.nav-item').on('click', function() {
                // not active
                $(".nav-item").css("background","none");
                $(".nav-item").css("color","#FF6E30");

                // active
                $(".nav-item.active").css("background","#FF6E30");
                $(".nav-item.active").css("color","white");
            });
        })
    </script>
    
</body>
</html>