<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Products</title>

    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="bootstrap.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
</head>

<body class="body">

    <div class="container-fluid">
        <div class="row">

            <!-- HeadBox -->
            <div class="col-12">
                <div class="row">

                    <div class="col-12 d-flex justify-content-center" style="height: 600px;background-image: linear-gradient(45deg, #ebeded, #FFD700);">
                        <div class="row align-content-center">
                            <div class="col-12 text-center">
                                <div class="row">
                                    <div class="col-12">
                                        <span class="body_headBox_T1">Order Products</span>
                                    </div>
                                    <div class="col-12 body_headBox_T2">
                                        <a style="font-family: Barlow Condensed, sans-serif;cursor: pointer;" href="index.php">Home</a>&nbsp;&nbsp;
                                        <span style="font-family: Barlow Condensed, sans-serif;">|</span>&nbsp;&nbsp;
                                        <span style="font-family: Barlow Condensed, sans-serif;">Order Products</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- HeadBox -->

            <!-- Box2 -->
            <div class="col-12">
                <div class="row p-5">

                    <div class="col-12 mt-4 mb-4" style="border: 10px solid #e8fbff;">
                        <div class="row">
                            <div class="col-12 p-5">
                                <div class="row">

                                    <div class="col-12">
                                        <p style="font-family: Barlow Condensed, sans-serif;color: #001234;font-size: 42px;font-weight: 700;">
                                            Orders per Day</p>
                                    </div>
                                    <div class="col-12">
                                        <span style="color: #001234;font-size: 32px;font-weight: 600;">Rs.84,288</span> To<span style="color: #8a8989;font-size: 18px;"> Rs.10,0000</span>
                                    </div>

                                    <div class="col-12 mt-5 mb-3">
                                        <div class="progress" role="progressbar" aria-label="Animated striped" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                            <div class="progress-bar  progress-bar-striped progress-bar-animated bg-success" style="width: 70%">70%</div>

                                        </div>
                                    </div>

                                    <!-- <div class="col-12 text-center mt-5">
                                        <h3 style="color: #001234;font-size: 38px;font-weight: 700;">Cash Cards</h3>
                                    </div> -->

                                    <!-- <div class="d-flex justify-content-center">
                                        <div class="row align-content-center">

                                            <div class="col-12">
                                                <div class="row gap-2">

                                                    <div class="col-12 col-md-2 col-lg-2 d-flex justify-content-center cashCard" style="border: 4px solid #e8fbff;height: 70px;">
                                                        <div class="row align-content-center">
                                                            <div class="col-12">
                                                                <div class="row">
                                                                    <span>$50.00</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-2 col-lg-2 d-flex justify-content-center cashCard" style="border: 4px solid #e8fbff;height: 70px;">
                                                        <div class="row align-content-center">
                                                            <div class="col-12">
                                                                <div class="row">
                                                                    <span>$100.00</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-2 col-lg-2 d-flex justify-content-center cashCard" style="border: 4px solid #e8fbff;height: 70px;">
                                                        <div class="row align-content-center">
                                                            <div class="col-12">
                                                                <div class="row">
                                                                    <span>$500.00</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-2 col-lg-2 d-flex justify-content-center cashCard" style="border: 4px solid #e8fbff;height: 70px;">
                                                        <div class="row align-content-center">
                                                            <div class="col-12">
                                                                <div class="row">
                                                                    <span>$1000.00</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 col-md-3 col-lg-3 d-flex justify-content-center cashCard" style="border: 4px solid #e8fbff;height: 70px;">
                                                        <div class="row align-content-center">
                                                            <div class="col-12">
                                                                <div class="row">
                                                                    <span>Custom Amount</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div> -->


                                    <div class="col-12 mt-5">
                                        <h4 style="color: #001234;font-size: 35px;font-weight: 700;">Select Payment
                                            Method</h4>
                                    </div>
                                    <div class="col-12 ms-3 me-3" style="background-color: #a7f0ff;height: 4px;"></div>

                                    <div class="col-12 mt-3 mb-3" style="font-size: 18px;color: #8a8989;">
                                        <input type="radio" id="On" name="donation" value="On" checked onclick="m('Online');">
                                        <label for="On">Offline Payment</label>&nbsp;&nbsp;
                                        <button type="button" class="btn btn-outline-primary btn-lg">Access To Payment GateWay</button>




                                    </div>

                                    <div class="col-12 mt-4" id="online">
                                        <div class="row">

                                            <div class="col-12">
                                                <h4 style="color: #001234;font-size: 28px;font-weight: 700;">Offline
                                                    Method Users Only</h4>
                                            </div>
                                            <div class="col-12 col-md-6 col-lg-6">
                                                <div class="row">

                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <span style="color: #8a8989;font-size: 16px;font-weight: bold;">Company
                                                                    Name</span>
                                                            </div>
                                                            <div class="col-12">
                                                                <input type="text" class="form-control" style="border: 3px solid #a7f0ff;" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <span style="color: #8a8989;font-size: 16px;font-weight: bold;">Select Product
                                                                </span>
                                                            </div>
                                                            <!-- <div class="col-12">
                                                                <div class="dropdown">
                                                                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                        Products
                                                                    </button>
                                                                    <ul class="dropdown-menu">
                                                                        <li><a class="dropdown-item" href="#">Action</a></li>
                                                                        <li><a class="dropdown-item" href="#">Another action</a></li>
                                                                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                                                                    </ul>
                                                                </div>
                                                            </div> -->
                                                            <div>
                                                                <select class="form-control">
                                                                    <option value="">Choose Products</option>
                                                                    <option value="">Milk Cookies</option>
                                                                    <option value="">chocolate Biscuit</option>
                                                                    <option value="">Oreo</option>
                                                                    <option value="">Cream cracker</option>
                                                                </select>

                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-6 col-lg-6 mt-2">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <span style="color: #8a8989;font-size: 16px;font-weight: bold;">Amount</span>
                                                            </div>
                                                            <div class="col-12">
                                                                <input type="text" class="form-control" style="border: 3px solid #a7f0ff;" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 col-md-6 col-lg-6 mt-2">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <input type="file" class="d-none" id="slip" accept="image/*" />
                                                                <label for="slip" class="btn btn-primary">Upload
                                                                    your slip</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <span style="color: #8a8989;font-size: 16px;font-weight: bold;">Address</span>
                                                            </div>
                                                            <div class="col-12">
                                                                <input type="text" class="form-control" style="border: 3px solid #a7f0ff;" />
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="col-12">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <span style="color: #8a8989;font-size: 16px;font-weight: bold;">Email</span>
                                                            </div>
                                                            <div class="col-12">
                                                                <input type="text" class="form-control" style="border: 3px solid #a7f0ff;" />
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-12 mt-3 mb-3">
                                                        <div class="row">
                                                            <div class="col-12 text-end">
                                                                <button class="btn btn-warning">Pay for your
                                                                    Order</button>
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

                </div>
            </div>
            <!-- Box2 -->

            <!-- footer Box -->
            <div class="col-12">
                <div class="row">

                    <div class="col-12">
                        <div class="row p-4">
                            <div class="col-12 mt-3">

                            </div>
                            <div class="col-12 ms-2 me-2" style="background-color: #a7f0ff;height: 4px;"></div>
                        </div>
                    </div>

                    <div class="col-12 mt-3 p-5" style="background-color: #000927;height: auto;">
                        <div class="row">
                            <div class="col-12">
                                <p class="fs-3" style="color: #ffffff;font-weight: 700;">Contact Us</p>
                            </div>
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12 col-md-4 col-lg-4">
                                        <span class="fs-4" style="color: #8a8989;font-weight: 700;"><i class="bi bi-telephone-inbound fs-4 fw-bold" style="color: #a7f0ff;"></i>
                                            0111222333</span>
                                    </div>
                                    <div class="col-12 col-md-4 col-lg-4">
                                        <span class="fs-4" style="color: #8a8989;font-weight: 700;"><i class="bi bi-envelope fs-4 fw-bold" style="color: #a7f0ff;"></i>
                                            goldencrave@gmail.com</span>
                                    </div>
                                    <div class="col-12 col-md-4 col-lg-4">
                                        <span class="fs-4" style="color: #8a8989;font-weight: 700;"><i class="bi bi-facebook fs-4 fw-bold" style="color: #a7f0ff;"></i>
                                            facebook.com</span>
                                    </div>

                                    <div class="col-12 col-md-4 col-lg-4">
                                        <span class="fs-4" style="color: #8a8989;font-weight: 700;"><i class="bi bi-messenger fs-4 fw-bold" style="color: #a7f0ff;"></i>
                                            Messenger.com</span>
                                    </div>

                                    <div class="col-12 col-md-4 col-lg-4">
                                        <span class="fs-4" style="color: #8a8989;font-weight: 700;"><i class="bi bi-instagram fs-4 fw-bold" style="color: #a7f0ff;"></i>
                                            Instagram.com</span>
                                    </div>

                                    <div class="col-12 col-md-4 col-lg-4">
                                        <span class="fs-4" style="color: #8a8989;font-weight: 700;"><i class="bi bi-linkedin fs-4 fw-bold" style="color: #a7f0ff;"></i>
                                            Linkedin.com</span>
                                    </div>

                                </div>
                            </div>

                            <div class="col-12 mt-5 mb-5">
                                <div class="row">
                                    <div class="col-12">
                                        <p class="fs-3" style="color: #ffffff;font-weight: 700;">Our Loaction</p>
                                    </div>
                                    <div class="col-12">
                                        <div class="row">
                                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63488.24999885677!2d80.31641540638337!3d5.992584026373004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae16b5e17eded4b%3A0xa57ffb8f5d620f13!2sAhangama!5e0!3m2!1sen!2slk!4v1687030240822!5m2!1sen!2slk" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
            <!-- footer Box -->

        </div>
    </div>


    <script src="script.js"></script>
    <script src="bootstrap.bundle.js"></script>
    <script src="bootstrap.js"></script>

</body>

</html>