$(document).ready(function() {
    $('.nav-item').on('click', function() {
        // not active
        $(".nav-item").css("background","none");
        $(".nav-item").css("color","#0D6EFD");

        // active
        $(".nav-item.active").css("background","#0D6EFD");
        $(".nav-item.active").css("color","white");
    });

    
})