(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner();


    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({ scrollTop: 0 }, 1500, 'easeInOutExpo');
        return false;
    });


    // Sidebar Toggler
    $('.sidebar-toggler').click(function () {
        $('.sidebar, .content').toggleClass("open");
        return false;
    });


    // Progress Bar
    $('.pg-bar').waypoint(function () {
        $('.progress .progress-bar').each(function () {
            $(this).css("width", $(this).attr("aria-valuenow") + '%');
        });
    }, { offset: '80%' });


    // Calender
    $('#calender').datetimepicker({
        inline: true,
        format: 'L'
    });


    // Testimonials carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        items: 1,
        dots: true,
        loop: true,
        nav: false
    });


    // Chart Global Color
    Chart.defaults.color = "#6C7293";
    Chart.defaults.borderColor = "#000000";


    // Worldwide Sales Chart
    var ctx1 = $("#yDonations").get(0).getContext("2d");
    var myChart1 = new Chart(ctx1, {
        type: "bar",
        data: {
            labels: ["2020", "2021", "2022", "2013", "2024", "2025", "2026"],
            datasets: [{
                label: "SL",
                data: [15, 30, 55, 65, 60, 80, 95],
                backgroundColor: "rgba(235, 22, 22, .7)"
            },
            {
                label: "Other",
                data: [8, 35, 40, 60, 70, 55, 15],
                backgroundColor: "rgba(235, 22, 22, .5)"
            },
            ]
        },
        options: {
            responsive: true
        }
    });

})(jQuery);


var uvm;

function uploadVideo() {
    var m = document.getElementById("uploadVideomodel");
    uvm = new bootstrap.Modal(m);
    uvm.show();
}

function deleteVideo() {
    var confirmation = confirm("Are you sure that you want to delete this video");

    if (confirmation) {
        const toastLiveExample = document.getElementById('videoDeleteToast')
        const toast = new bootstrap.Toast(toastLiveExample)
        toast.show();
    }
}

var afm;

function addfeedback() {
    var m = document.getElementById("addfeedbackmodel");
    afm = new bootstrap.Modal(m);
    afm.show();
}

function saveFeedback(){

    // alert("hello")
    var name = document.getElementById("name");
    var position = document.getElementById("position");
    var feedText = document.getElementById("feedText");

    var form = new FormData();
    form.append("name",name.value);
    form.append("position",position.value);
    form.append("feedText",feedText.value);

    var request = new XMLHttpRequest();

    request.onreadystatechange = function () { 
        if(request.readyState == 4){
            var text = request.responseText;
            if(text == "success"){
                afm.hide();
            }else{
                alert (text);
            }
        }
     }

    request.open("POST","saveFeedbackProcess.php",true);
    request.send(form);

}

function updatefeedback() {
    var m = document.getElementById("updatefeedbackmodel");
    afm = new bootstrap.Modal(m);
    afm.show();
}

function deletefeedback() {
    var confirmation = confirm("Are you sure that you want to delete this feedback");

    if (confirmation) {
        const toastLiveExample = document.getElementById('feedbackDeleteToast')
        const toast = new bootstrap.Toast(toastLiveExample)
        toast.show();
    }
}

var uim

function uploadImage() {
    var m = document.getElementById("uploadImagemodel");
    uim = new bootstrap.Modal(m);
    uim.show();
}

function deleteImage() {
    var confirmation = confirm("Are you sure that you want to delete this image");

    if (confirmation) {
        const toastLiveExample = document.getElementById('imageDeleteToast')
        const toast = new bootstrap.Toast(toastLiveExample)
        toast.show();  
    }
}

// function blockUser() {
//     var confirmation = confirm("Are you sure that you want to block this user");

//     if (confirmation) {
//         const toastLiveExample = document.getElementById('userBlockToast')
//         const toast = new bootstrap.Toast(toastLiveExample)
//         toast.show();        
//     }
// }


function blockUser(email){

    var request = new XMLHttpRequest();
  
    request.onreadystatechange = function(){
        if(request.readyState == 4){
            var txt = request.responseText;
            if(txt == "blocked"){
                var confirmation = confirm("Are you sure that you want to block this user");

                if (confirmation) {
                    const toastLiveExample = document.getElementById('userBlockToast')
                    const toast = new bootstrap.Toast(toastLiveExample)
                    toast.show();    
                    document.getElementById("ub"+email).innerHTML = "Unblock User";
                    document.getElementById("ub"+email).classList = "btn btn-outline-success";    
                }
                
            }else if(txt == "unblocked"){
                var confirmation = confirm("Are you sure that you want to Unblock this user");

                if (confirmation) {
                    const toastLiveExample = document.getElementById('userBlockToast')
                    const toast = new bootstrap.Toast(toastLiveExample)
                    toast.show(); 
                    document.getElementById("ub"+email).innerHTML = "Block User";
                    document.getElementById("ub"+email).classList = "btn btn-outline-light";       
                }
                
            }else{
                alert (txt);
            }
        }
    }
  
    request.open("GET","userBlockProcess.php?email="+email,true);
    request.send();
  
  }

// function deleteUser() {
//     var confirmation = confirm("Are you sure that you want to delete this user");

//     if (confirmation) {
//         if (confirmation) {
//             const toastLiveExample = document.getElementById('userDeleteToast')
//             const toast = new bootstrap.Toast(toastLiveExample)
//             toast.show();        
//         }
//     }
// }

