<body>


    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous"> -->
    <link rel="stylesheet" id="picostrap-styles-css" href="https://cdn.livecanvas.com/media/css/library/bundle.css" media="all">
    <!-- lazily load the Swiper CSS file -->
    <link rel="preload" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">

    <!-- lazily load the Swiper JS file -->
    <script defer="defer" src="https://unpkg.com/swiper@8/swiper-bundle.min.js" onload="initializeSwiperRANDOMID();"></script>

    <!-- lc-needs-hard-refresh -->

    <script>
        function initializeSwiperRANDOMID() {
            const swiper = new Swiper(".mySwiper-RANDOMID", {
                slidesPerView: 1,
                grabCursor: true,
                spaceBetween: 40,

                pagination: {
                    el: ".swiper-pagination",
                    dynamicBullets: true,
                },
                breakpoints: {
                    768: {
                        slidesPerView: 3,
                    },
                    992: {
                        slidesPerView: 4,
                    },
                },
            });
        }
    </script>

    <style>
        .mySwiper-RANDOMID .card {
            max-width: 20rem
        }
    </style>

    <div class="container py-2"><!-- Slider main container -->
        <div class="swiper mySwiper-RANDOMID">
            <!-- Additional required wrapper -->
            <div class="swiper-wrapper"><!-- Slides -->

                <?php
                for ($x = 0; $x < 10; $x++) {
                ?>
                    <div class="swiper-slide h-100">
                        <div class="card bg-opacity-1 p-3" style="width: 45rem; height: 30rem;">
                            <div class="mt-5">
                                <p></p>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                                <span class="fa fa-star checked"></span>
                            </div>
                            <div class="card-body">
                                <p class="card-text text-black-50">Amazing biscuits, show stopper for after Christmas dinner...sit back with a cuppa and a biscuit. Beautifully decorated and tasty.
                                    Highly recommend for every special occasion or even a quiet moment on your own for a bit of extra indulgence 🤗.
                                    Will definitely be reordering.</p>
                            </div>
                            <div class="col-12">
                                <h4 class="text-dark">Mr.Hasantha</h4>
                                <h5 class="text-success">Manager of ABC</h5>
                                <!-- <img src="icons/quote.png" alt="" style="height: 50px;width: 50px;" class="offset-9"> -->
                            </div>
                        </div>
                    </div>

                <?php } ?>

            </div>
            <!-- If we need pagination -->
            <div class="swiper-pagination position-relative pt-5 bottom-0"></div>
        </div>
    </div>



    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

</body>

</html>