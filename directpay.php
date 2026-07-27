<?php

session_start();
require "connection.php";


if (isset($_SESSION["po"]["email"])) {
    $email = $_SESSION["po"]["email"];
    $total = $_SESSION["po"]["total"];
    $mobile = $_SESSION["po"]["mobile"];
    $id = $_SESSION["po"]["id"];

?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Directpay|easyfood</title>
        <link rel="stylesheet" href="bootstrap.css" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />

        <link rel="icon" href="resource/easy_food.png" />
    </head>


    <body>
        <div class=" container-fluid vh-100 d-flex justify-content-center ">
            <div class="row align-items-center">

                <div class="col-lg-1 d-none"></div>
                <div class="col-lg-10 col-12">

                    <div id="card_container"></div>
                </div>
                <div class="col-lg-1 d-none">

                    <span id="total"><?php echo $total ?></span>
                    <span id="email"><?php echo $email ?></span>
                    <span id="mobile"><?php echo $mobile ?></span>
                    <span id="id"><?php echo $id ?></span>
                    <span id="date"><?php echo $data["date"]; ?></span>

                </div>


            </div>
        </div>
        <script src="https://cdn.directpay.lk/dev/v1/directpayCardPayment.js?v=1"></script>
        <script>
            var total = document.getElementById("total").innerHTML;
            var email = document.getElementById("email").innerHTML;
            var mobile = document.getElementById("mobile").innerHTML;
            var id = document.getElementById("id").innerHTML;


            DirectPayCardPayment.init({
                container: 'card_container', //<div id="card_container"></div>
                merchantId: 'FE15292', //your merchant_id
                amount: total,
                refCode: id, //unique referance code form merchant
                currency: 'LKR',
                type: 'ONE_TIME_PAYMENT',
                customerEmail: email,
                customerMobile: mobile,
                description: 'foods', //product or service description
                debug: true,
                responseCallback: responseCallback,
                errorCallback: errorCallback,
                logo: 'https://test.com/directpay_logo.png',
                apiKey: '99a94cc1bff24fad9506e1275f3aa3fbc8b31bd1258e55ee8a7674649dc2e690'
            });

            //response callback.
            function responseCallback(result) {
                console.log("successCallback-Client", result);
                // alert(JSON.stringify(result));

                setTimeout(() => {
                    window.location = 'invoice.php';
                    alert("We Send Invoice to your email. Please Check!");
                    update();

                    function update() {

                        const success = "success";

                        var f = new FormData();
                        f.append("total", total);
                        f.append("success", success);
                        f.append("email", email);

                        var r = new XMLHttpRequest();

                       


                        r.open("POST", "updateOrdersProcess.php", true);
                        r.send(f);
                    }

                }, 5000);


            }

            //error callback
            function errorCallback(result) {
                console.log("successCallback-Client", result);
                alert(JSON.stringify(result));
            }
        </script>

    </body>

    </html>
<?php
} else {
}

?>