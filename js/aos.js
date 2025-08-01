// AOS.init({once:true});

AOS.init();

$(window).scroll(function () {
    var scroll = $(window).scrollTop();
    if (scroll >= 300) {
        $("header").addClass("darkHeader");
    }
    else {
        $("header").removeClass("darkHeader");
        // $(".btns_wrap").removeClass("btns_wrap_hover");
    }
});




// active page

$(document).ready(function () {
    var url = window.location.pathname;
    var filename = url.substring(url.lastIndexOf('/') + 1);
    if (filename == "") {
        filename = "index.php"
    }
    $(`.nav-item .nav-link[href="${filename}"]`).addClass("active")
})