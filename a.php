<!-- modal -->
<div class="modal" tabindex="-1" id="modal1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Check Out Process</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <div class="col-12 d-flex justify-content-center">
                    <div class="col-11">
                        <div class="row">
                            <div class="col-12 d-flex justify-content-center">
                                <div class="col-10 mt-3 mb-3">
                                    <div class="progress" role="progressbar" aria-label="Animated striped example" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" id="pro" style="width: 25%">25%</div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-12" style="width:100%; height:200px;" id="d1">

                                <div class="col-12 text-center mb-5">
                                    <span class="fs-5 fw-bold">Customer Details</span>
                                </div>

                                <div class="col-12">
                                    <?php

                                    $d_rs = Database::search("SELECT * FROM `users` WHERE `email`='" . $email . "' ");

                                    $user = $d_rs->fetch_assoc();

                                    ?>
                                    <div class="row">
                                        <div class="col-lg-6  g-2">
                                            <label class=" text-success">First Name</label>
                                            <input type="text" class="form-control " value="<?php echo $user["fname"] ?>" id="fn" disabled />
                                        </div>

                                        <div class="col-lg-6  g-2">
                                            <label class=" text-success">Last Name</label>
                                            <input type="text" class="form-control " value="<?php echo $user["lname"] ?>" id="ln" disabled />
                                        </div>

                                        <div class="col-lg-6  g-2">
                                            <label class=" text-success">Email</label>
                                            <input type="text" class="form-control " value="<?php echo $user["email"] ?>" id="email" disabled />
                                        </div>

                                        <div class="col-lg-6  g-2">
                                            <label class=" text-success">Phone Number</label>
                                            <input type="text" class="form-control " value="<?php echo $user["mobile"] ?>" id="p" disabled />
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="col-12  visually-hidden" style="width:100%; height:200px;" id="d2">

                                <div class="col-12 text-center mb-5">
                                    <span class="fs-5 fw-bold">Location Details</span>
                                </div>

                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-lg-6 g-2">
                                            <label class=" text-success">Delivery Address</label>
                                            <input type="text" class="form-control " id="da" placeholder="enter your address.." />
                                        </div>

                                        <div class="col-lg-6  g-2">
                                            <label class=" text-success">City</label>
                                            <select class=" form-select" id="city">

                                                <option value="0">Select City</option>
                                                <?php

                                                $rs = Database::search("SELECT * FROM `city`");
                                                $n = $rs->num_rows;

                                                for ($x = 0; $x < $n; $x++) {
                                                    $d = $rs->fetch_assoc();

                                                ?>

                                                    <option value="<?php echo $d["id"]; ?>"><?php echo $d["city_name"]; ?></option>

                                                <?php

                                                }

                                                ?>
                                            </select>

                                        </div>
                                    </div>

                                </div>
                                <div class="col-12 mt-3 d-flex justify-content-end">
                                    <button class="btn btn-primary" onclick="showButton();">Set Location</button>
                                </div>
                            </div>
                            <div class="col-12  visually-hidden" style="width:100%; height:200px;" id="d3">

                                <div class="col-11">
                                    <div class="col-12 text-center mb-1">
                                        <span class="fs-5 fw-bold">Order Details</span>
                                    </div>


                                    <hr class="co-1" />
                                    <div class="col-12">
                                        <div class="row">
                                            <div class="col-6">
                                                <span class="fs-6 fw-bold">Cost for Items</span>
                                            </div>
                                            <div class="col-6 text-end">
                                                <span class=" fw-bold">Rs: <?php echo $itemPrice ?>.00</span>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-12 mt-1 mb-2">
                                        <div class="row">
                                            <div class="col-6">
                                                <span class="fs-6 fw-bold">Delivery Cost</span>
                                            </div>
                                            <div class="col-6 text-end">

                                                <span class=" fw-bold">Rs: <?php echo $shipTotal ?>.00 </span>
                                            </div>


                                        </div>

                                    </div>
                                    <hr class="co-1" />

                                    <div class="col-12 mt-3 mb-2">
                                        <div class="row">
                                            <div class="col-6">
                                                <span class="fs-3 fw-bold">Total</span>
                                            </div>
                                            <div class="col-6 text-end">

                                                <span class="fs-3 fw-bold">Rs: </span><span class=" fs-3 fw-bold" id="total"><?php echo $shipTotal + $itemPrice ?></span>
                                            </div>


                                        </div>

                                    </div>
                                </div>



                            </div>


                            <div class="col-12  visually-hidden" style="width:100%; height:200px;" id="d4">

                                <span class="fs-2 text-primary">SUCCESS</span>

                            </div>






                        </div>
                    </div>

                </div>
                <div class="modal-footer d-flex justify-content-center">
                    <button class="btn btn-success  fw-bold" id="step1" onclick="page1();">Step 1</button>
                    <button class="btn btn-success  fw-bold" id="step2" onclick="page2();">Step 2</button>
                    <button class="btn btn-success fw-bold visually-hidden" id="step3" onclick="page3();">Step 3</button>
                    <button class="btn btn-warning fw-bold visually-hidden" type="submit" id="payhere-payment" onclick="placeOrder();">Place order</button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal -->


</div>