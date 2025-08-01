<!-- gotop button  -->
<!-- Go to Top Button -->
<div class="progress-wrap">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"></path>
    </svg>
    <!-- Add an arrow inside the button -->
    <div class="go-top-arrow">
        ↑
    </div>
</div>

<section>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 p-0">
                <div class="linestyle">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                        <path class="elementor-shape-fill" d="M421.9,6.5c22.6-2.5,51.5,0.4,75.5,5.3c23.6,4.9,70.9,23.5,100.5,35.7c75.8,32.2,133.7,44.5,192.6,49.7 c23.6,2.1,48.7,3.5,103.4-2.5c54.7-6,106.2-25.6,106.2-25.6V0H0v30.3c0,0,72,32.6,158.4,30.5c39.2-0.7,92.8-6.7,134-22.4 c21.2-8.1,52.2-18.2,79.7-24.2C399.3,7.9,411.6,7.5,421.9,6.5z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="footer">
    <div class="container">
        <div class="row justify-content-evenly">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12">
                <div class="footer4">
                    <a href="index.php">
                        <img src="images/logo.png" class="img-fluid" alt="img">
                    </a>
                </div>
                <div class="footer1">
                    <p>Ready to take control of your health and longevity? The ball is in your court! Dive into Dr. Tom Taylor’s insightful books today and discover science-backed strategies to overcome obesity, boost longevity, and transform your lifestyle. Don’t just read—bite the bullet today! Your best health awaits you!</p>
                </div>
            </div>

            <div class="col-12 col-sm-12 col-md-3 col-lg-3 col-xl-3 col-xxl-3  mt-5 ">
                <h4 class="mb-4">QUICK LINKS</h4>
                <ul class="footer2">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="shop.php">Shop</a></li>
                    <li><a href="contact.php">CONTACT US</a></li>
                </ul>
            </div>

            <div class="col-12 col-sm-12 col-md-3 col-lg-3 col-xl-3 col-xxl-3  mt-5 ">
                <h4 class="mb-4">LINKS</h4>
                <ul class="footer2">
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Condition</a></li>
                    <li><a href="#">Blogs & Articles</a></li>
                </ul>
            </div>

            <div class="col-12 col-sm-12 col-md-3 col-lg-3 col-xl-3 col-xxl-3  mt-5">
                <h4 class="mb-4">Get In Touch</h4>
                <ul class="footer2">
                    <li><a href="javascript:void(0)">1402 Castle Ct, Houston, TX 77006, USA</a></li>
                    <li><a href="tel:+1 (1281)-660-3180">+1 (1281)-660-3180</a></li>
                    <li><a href="mailto:Thomastaylorhou@gmail.com">Thomastaylorhou@gmail.com</a></li>
                </ul>
            </div>


            <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12 mt-3">
                <div class="row align-items-center">
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                        <div class="copyright">
                            <p>© 2025 By All Right Reserved</p>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                        <ul class="social-box">
                            <li>
                                <a href="#" class="fa-solid fa-podcast"></a>
                            </li>
                            <li>
                                <a href="#" class="fab fa-facebook-f"></a>
                            </li>
                            <li>
                                <a href="#" class="fa-brands fa-instagram"></a>
                            </li>
                            <li>
                                <a href="https://www.twitter.com/" class="fab fa-twitter"></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<script src="js/jquery-3.6.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/slick.js"></script>
<script src="js/slick.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/owl-custom.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/parallax/3.1.0/parallax.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js"></script>
<script src="js/aos.js"></script>

<script>
    document.getElementsByTagName("body")[0].style.overflowX = "hidden";
</script>


<!-- index.php remove js  -->

<!-- <script>
    document.addEventListener("DOMContentLoaded", () => {
        const path = window.location.pathname;

        if (path.endsWith(".php")) {
            let newUrl = path.replace(".php", "");

            // Ensure the index page doesn't display "index" in the URL
            if (newUrl.endsWith("/index")) {
                newUrl = newUrl.replace("/index", "/");
            }

            // Update the URL without reloading the page
            window.history.replaceState(null, null, newUrl);
        }
    });
</script> -->

<script>
    $('.owl-carousel').owlCarousel({
        loop: true,
        margin: 10,
        nav: false,
        dots: false,
        autoplay: true,
        autoplayTimeout: 3000,
        animateOut: 'fadeOut',
        responsive: {
            0: {
                items: 1
            },
            600: {
                items: 1
            },
            1000: {
                items: 1
            }
        }
    })
</script>

<!-- counter js   -->

<script>
    let count = document.querySelectorAll(".count")
    let arr = Array.from(count)

    arr.map(function(item) {
        let startnumber = 0

        function counterup() {
            startnumber++
            item.innerHTML = startnumber

            if (startnumber == item.dataset.number) {
                clearInterval(stop)
            }
        }

        let stop = setInterval(function() {
            counterup()
        }, 50)

    })
</script>

<!-- scroll to top  -->
<script>
    $(document).ready(function() {
        var goTop = function() {
            if ($("div").hasClass("progress-wrap")) {
                var progressPath = document.querySelector(".progress-wrap path");
                var pathLength = progressPath.getTotalLength();
                progressPath.style.transition = progressPath.style.WebkitTransition = "none";
                progressPath.style.strokeDasharray = pathLength + " " + pathLength;
                progressPath.style.strokeDashoffset = pathLength;
                progressPath.getBoundingClientRect();
                progressPath.style.transition = progressPath.style.WebkitTransition =
                    "stroke-dashoffset 10ms linear";

                var updateprogress = function() {
                    var scroll = $(window).scrollTop();
                    var height = $(document).height() - $(window).height();
                    var progress = pathLength - (scroll * pathLength) / height;
                    progressPath.style.strokeDashoffset = progress;
                };

                updateprogress();
                $(window).scroll(updateprogress);

                var offset = 200;
                var duration = 0;

                jQuery(window).on("scroll", function() {
                    if (jQuery(this).scrollTop() > offset) {
                        jQuery(".progress-wrap").addClass("active-progress");
                    } else {
                        jQuery(".progress-wrap").removeClass("active-progress");
                    }
                });

                jQuery(".progress-wrap").on("click", function(event) {
                    event.preventDefault();
                    jQuery("html, body").animate({
                        scrollTop: 0
                    }, duration);
                    return false;
                });
            }
        };

        // Call the goTop function
        goTop();
    });
</script>

<!-- loader js  -->
<script>
    // Hide loader after 3 seconds
    window.addEventListener('load', function() {
        setTimeout(function() {
            const loader = document.getElementById('loader');
            loader.style.opacity = '0';
            loader.style.transition = 'opacity 0.5s ease';
            setTimeout(() => loader.style.display = 'none', 500);
        }, 2000); // Adjust time as needed (3000ms = 3 seconds)
    });
</script>



</body>

</html>