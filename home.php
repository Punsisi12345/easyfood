


<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>easyFoods</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resource/easy_food.png" />

</head>

<body style="overflow-x: hidden;">



    <div class="container-fluid vh-100 ">
        <div class="wattsapp-float" onclick="whatsapp();">
            <img class=" shadow-lg rounded-circle" src="resource/WhatsApp.svg.webp" width="50px"  />
        </div>
        <div class="row">

            <div class="col-12 ">

                <div class="row">

                    <div class="col-12">
                        <div class="row ">
                            <?php include "header.php"; ?>

                            <div class="col-12  d-flex justify-content-center mt-5 mb-5 ">
                                <div class="col-lg-8 col-12 shadow-lg">
                                    <div class="input-group input-group-lg">

                                        <!-- <input type="text" placeholder="Search for your favourite dish..." class="form-control" id="basic_search_txt" >
                                        <button class="input-group-text pointer1" id="inputGroup-sizing-lg" onclick="basicSearch(0);"><i class="bi bi-search fs-2 "></i></button> -->

                                        <input type="text" placeholder="Search Foods...." class="form-control" aria-label="Text input with dropdown button" id="basic_search_txt">

                                        <select class="form-select" style="max-width: 200px;" id="basic_search_select">
                                            <option value="0">All Categories</option>

                                            <?php

                                            

                                            $category_rs = Database::search("SELECT * FROM `category`");
                                            $category_num = $category_rs->num_rows;

                                            for ($x = 0; $x < $category_num; $x++) {
                                                $category_data = $category_rs->fetch_assoc();

                                            ?>

                                                <option value="<?php echo $category_data["id"]; ?>"><?php echo $category_data["name"]; ?></option>

                                            <?php

                                            }

                                            ?>

                                        </select>
                                        <button class="input-group-text pointer1" id="inputGroup-sizing-lg" onclick="basicSearch(0);"><i class="bi bi-search fs-2 "></i></button>


                                    </div>
                                </div>
                            </div>
                            <div class="col-12" id="basicSearchResult"></div>

                            <div class="col-lg-12 d-lg-block d-none d-flex justify-content-center">
                                <div class="col-12 shadow-lg  ">
                                    <div class="row d-flex justify-content-center ">
                                        <!-- carousel -->
                                        <div id="carouselExampleControls" class="carousel carousel-dark slide mb-5 mt-5" data-bs-ride="carousel">

                                            <div class="carousel-item active ">
                                                <div class=" d-flex justify-content-center">
                                                    <div class="card ">
                                                        <div class="image-wrapper mt-2">
                                                            <img src="resource/posters/poster-1.png" alt="...">
                                                        </div>
                                                        <div class="card-body">
                                                            <h5 class="card-title fw-bold ">Christmas Offer</h5>
                                                            <p class="card-text ">100% delivery free for the Christmas</p>
                                                            <a href="#" class="btn btn-success">Click Here</a>
                                                        </div>
                                                    </div>

                                                    <div class="card ">
                                                        <div class="image-wrapper mt-2">
                                                            <img src="resource/posters/kottu.png" alt="...">
                                                        </div>
                                                        <div class="card-body">
                                                            <h5 class="card-title fw-bold">Today's Special</h5>
                                                            <p class="card-text">Spicy Ckicken Kottu with discount</p>
                                                            <a href="#" class="btn btn-success">Click Here</a>
                                                        </div>
                                                    </div>






                                                </div>
                                            </div>
                                            <div class="carousel-item">
                                                <div class="cards-wrapper d-flex justify-content-center">
                                                    <div class="card">
                                                        <div class="image-wrapper mt-2">
                                                            <img src="resource/posters/banner.png" alt="...">
                                                        </div>
                                                        <div class="card-body">
                                                            <h5 class="card-title fw-bold">Today's Special Breakfast</h5>
                                                            <p class="card-text">15% off today</p>
                                                            <a href="#" class="btn btn-success">Click Here</a>
                                                        </div>
                                                    </div>
                                                    <div class="card">
                                                        <div class="image-wrapper mt-2">
                                                            <img src="resource/posters/poster-2.png" alt="...">
                                                        </div>
                                                        <div class="card-body">
                                                            <h5 class="card-title fw-bold">Diliver With Us</h5>
                                                            <p class="card-text">if you interested please click the button</p>
                                                            <a href="#" class="btn btn-success">Click Here</a>
                                                        </div>
                                                    </div>


                                                </div>
                                            </div>

                                            <button class="carousel-control-prev " style="width: 20px; margin-left:160px;" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                <span class="visually-hidden">Previous</span>
                                            </button>
                                            <button class="carousel-control-next" style="width: 20px; margin-right: 160px;" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                <span class="visually-hidden">Next</span>
                                            </button>

                                        </div>
                                        <!-- carousel -->
                                    </div>
                                </div>
                            </div>


                            


                            <div class="col-12 ">
                                <div class="row d-flex justify-content-center m-1">

                                    <div class="col-lg-3 col-8 shadow-lg p-2 m-3 rounded-5 text-center bg-light ">
                                        <span class=" fw-bold fs-2">Food Selection</span>
                                    </div>

                                    <div class="col-lg-11 col-12 mb-3 mt-3">
                                        <div class="row">
                                            <div class="col-lg-4 col-12 " style="overflow: hidden;">

                                                <div class="row">
                                                    <div class="col-12  pic1 d-flex justify-content-center align-items-center " onclick="sriLankan();" id="sriLankan">
                                                        <small class="text-white fw-bold">Sri Lankan Foods</small>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-lg-8 col-12 " style="overflow: hidden;">
                                                <div class="row">
                                                    <div class="col-12  pic2 d-flex justify-content-center align-items-center " onclick="indian();" id="indian">
                                                        <small class="text-white fw-bold">Indian Foods</small>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-12  " style="overflow: hidden;">
                                                <div class="row">
                                                    
                                                    <div class="col-12 pic3 d-flex justify-content-center align-items-center " onclick="china();" id="china">
                                                        <small class="text-white fw-bold">Chinese Foods</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-12  " style="overflow: hidden;">
                                                <div class="row">
                                                    <div class="col-12 bg-danger pic4 d-flex justify-content-center align-items-center " onclick="pizza();">
                                                        <small class="text-white fw-bold">Pizza</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4 col-12 " style="overflow: hidden;">
                                                <div class="row">
                                                    <div class="col-12 bg-danger pic5 d-flex justify-content-center align-items-center " onclick="cakes();">
                                                        <small class="text-white fw-bold">Cakes & Desserts</small>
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
            </div>

            <div class="col-12 d-flex justify-content-center ">
                <div class="row">
                    <div class="col-12  mb-3 mt-5 ">
                        <span class="fs-1 fw-bold fst-normal co-1">Our Services</span>
                    </div>
                </div>
            </div>



            <div class="col-12 mb-5">
                <div class="row d-flex justify-content-center">
                    <div class="col-8  mt-5 rounded-5">
                        <div class="col-12 text-center mt-3">
                            <span class="fs-1 fw-bold">Food orders are delivered daily from</span>

                            <div class="col-12 mt-2">
                                <div class="row justify-content-center">
                                    <div class="col-5">
                                        <span class="fs-3">9.00 A.M.</span>-
                                        <img src="resource/icons8-delivery-time-80.png" alt="">-
                                        <span class="fs-3">9.00 P.M.</span>
                                    </div>
                                    <div class="col-12 text-center">
                                        <span class=" fw-bold fs-5">Orders placed after 10.30 p.m. will be delivered the following day.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12 col-12 mt-5 mb-4 ">
                        <div class="row justify-content-center">
                            <div class="col-lg-3 col-12  text-center shadow-lg mx-5 rounded-5 bg-light">
                                <div class="row d-flex justify-content-center">
                                    <div class="col-12 cooimg "></div>
                                    <span class="fw-bold fs-3 co-1">Safety</span><br>
                                    <div class="col-10">
                                        <span class="fs-5">Stringent protocols are followed in food preparation and handling</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-12  text-center shadow-lg mx-5 rounded-5 bg-light">
                                <div class="row d-flex justify-content-center">
                                    <div class="col-12 car"></div>
                                    <span class="fw-bold fs-3 co-1">Personalised Delivery</span><br>
                                    <div class="col-10">
                                        <span class="fs-5">Deliveries are made by registered members</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-12  text-center shadow-lg mx-5 rounded-5 bg-light">
                                <div class="row d-flex justify-content-center">
                                    <div class="col-12 star "></div>
                                    <span class="fw-bold fs-3 co-1">Quality</span><br>
                                    <div class="col-10">
                                        <span class="fs-5">Super quality and service</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12  mt-3">
                <div class="row">
                    <div class="col-lg-6 col-12  d-flex align-items-center  shadow-lg   ">
                        <div class="row justify-content-center">
                            <div class="col-10 ">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col-12 ">
                                                <span class="dtext">Deliver with</span>
                                                <span class=" fs-1 co-1">easyFoods.</span>
                                            </div>

                                            <div class="col-12 mt-3 mb-3">
                                                <span class=" fs-4">No boss. Flexible schedule. Quick pay.
                                                    Now you can make money by delivering food orders that people crave using the easyFood—all while exploring your city.</span>
                                            </div>

                                            <div class="col-12 mt-4 mb-5">
                                                <div class="row">
                                                    <div class="col-6 d-flex justify-content-end">
                                                        <a href="diliver_signup.php" class="btn btn-dark">Sign up to deliver</a>
                                                    </div>
                                                    <div class="col-6 d-flex justify-content-start">
                                                        <a href="diliver_signin.php" class="btn btn-outline-success">Already have an account? Sign In</a>
                                                    </div>
                                                </div>

                                            </div>



                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                    <div class="col-lg-6 d-lg-block d-none">
                        <div class="row">
                            <div class=" col-12 dimage">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include "footer.php"; ?>
        </div>

    </div>
    </div>


    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>