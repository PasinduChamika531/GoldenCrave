<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="style7.css">
    <link rel="stylesheet" href="style4.css"> <!-- Link to your CSS stylesheet -->
    <link rel="stylesheet" href="bootstrap.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js" integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous"></script>

</head>

<body class="body">

    <div class="container-fluid">
        <div class="row">

            <div class="col-12 justify-content-center">
                <div class="row">

                    <header class="col-12 text-center">
                        <h1>Contact Us</h1>
                        <a href="index.php">Home</a>
                    </header>

                    <div class="col-12 mt-5">
                        <!-- <small class="text-center">Enter message (optional) and click button "Send"</small> -->
                        <div class="wrapper centered text-center col-8">
                            <article class="letter col-10 col-lg-6">
                                <div class="side">
                                    <h1>Contact Form</h1>
                                    <p>
                                        <textarea placeholder="Your message"></textarea>
                                    </p>
                                </div>
                                <div class="side">
                                    <p>
                                        <input type="text" placeholder="Your name">
                                    </p>
                                    <p>
                                        <input type="email" placeholder="Your email">
                                    </p>
                                    <p>
                                        <button id="sendLetter" onclick="addClass();">Send</button>
                                    </p>
                                </div>
                            </article>
                            <div class="envelope front"></div>
                            <div class="envelope back"></div>
                        </div>
                        <p class="result-message text-center">Thank you for your message</p>


                    </div>



                    <div class="col-12 text-center">
                        <!-- Button trigger modal -->
                        <button type="button" class="btn btn-outline-warning poster-box" data-bs-toggle="modal" data-bs-target="#exampleModal">
                            Open Business Card
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Business Card</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <img src="images/businesscard.jpg" class="poster-img-1" style="width: 100%;" />
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>


        </div>
    </div>




    <script src="script.js"></script>

</body>

</html>