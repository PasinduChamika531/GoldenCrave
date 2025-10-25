function animet(){
    document.getElementById('donate').className += ' tracking-in-expand';
    // document.getElementById('backdiv').className += ' kenburns-top';
    
}

function animet1(){
  document.getElementById('photo1').className += ' animate__animated animate__fadeInUp animate__slow';
  document.getElementById('video1').className += ' animate__animated animate__fadeInUp animate__slow';
  // document.getElementById('backdiv').className += ' kenburns-top';
  
}



var swiper = new Swiper('.swiper-container', {
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
  });


$('.counter-count').each(function () {
    $(this).prop('Counter',0).animate({
        Counter: $(this).text()
    }, {
        duration: 5000,
        easing: 'swing',
        step: function (now) {
            $(this).text(Math.ceil(now));
        }
    });
});

function m(selectedOption){
    var OnlineBox = document.getElementById("online");
    if(selectedOption=="Online"){
        OnlineBox.classList.remove("d-none");
        OnlineBox.classList.add("d-block");
    }else{
        OnlineBox.classList.remove("d-block");
        OnlineBox.classList.add("d-none");
    }
}





(function($) { 
    $(function() { 
  
      //  open and close nav 
      $('#navbar-toggle').click(function() {
        $('nav ul').slideToggle();
      });
  
  
      // Hamburger toggle
      $('#navbar-toggle').on('click', function() {
        this.classList.toggle('active');
      });
  
  
      // If a link has a dropdown, add sub menu toggle.
      $('nav ul li a:not(:only-child)').click(function(e) {
        $(this).siblings('.navbar-dropdown').slideToggle("slow");
  
        // Close dropdown when select another dropdown
        $('.navbar-dropdown').not($(this).siblings()).hide("slow");
        e.stopPropagation();
      });
  
  
      // Click outside the dropdown will remove the dropdown class
      $('html').click(function() {
        $('.navbar-dropdown').hide();
      });
    }); 
  })(jQuery); 



 



//codeing part




function signUp(){

  var fname = document.getElementById("fname");
  var lname = document.getElementById("lname");
  var email = document.getElementById("email");
  var password = document.getElementById("password");

  var form = new FormData();

  form.append("fname",fname.value);
  form.append("lname",lname.value);
  form.append("email",email.value);
  form.append("password",password.value);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function(){

    if(request.readyState==4){
      var text = request.responseText;
      if(text=="success"){

        alert("Success");
        window.location="memberSignInUp.php";
      }else{
        alert(text);
      }
    }
  }


  request.open("POST","signUpProcess.php",true);
  request.send(form);


}


function signIn(){

  var email = document.getElementById("email1");
  var password = document.getElementById("password1");

  var form = new FormData();

  form.append("email",email.value);
  form.append("password",password.value);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function(){

    if(request.readyState==4){
      var text = request.responseText;
      if(text=="success"){

        alert("Success");
        window.location="memberProfile.php";
      }else{
        alert(text);
      }
    }
  }


  request.open("POST","signInProcess.php",true);
  request.send(form);


}


function input() {
  const fileInput = document.getElementById("fileInput");
  fileInput.addEventListener("change", function() {
      const selectedFile = fileInput.files[0];
      if (selectedFile) {
          console.log("Selected file: " + selectedFile.name);
          // You can perform further actions with the selected file here
      }
  });

}

function changeImage() {
  var view = document.getElementById("viewImg");//img tag
  var file = document.getElementById("profileimg");//file chooser

  file.onchange = function () {
      var file1 = this.files[0];
      var url = window.URL.createObjectURL(file1);
      view.src = url;
  }

}


function memberProfileUpdate(){

  var fname = document.getElementById("fname");
  var lname = document.getElementById("lname");
  var email = document.getElementById("email");
  var mobile = document.getElementById("mobile");
  var opassword = document.getElementById("opassword");
  var npassword = document.getElementById("npassword");
  var country = document.getElementById("country");
  var image = document.getElementById("profileimg");

  var form = new FormData();

  form.append("fname",fname.value);
  form.append("lname",lname.value);
  form.append("email",email.value);
  form.append("mobile",mobile.value);
  form.append("opassword",opassword.value);
  form.append("npassword",npassword.value);
  form.append("country",country.value);

  if (image.files.length == 0) {

    var confirmation = confirm("Are you sure You don't want to update Profile Image?");

    if (confirmation) {
        alert("you have not selected any image.");
    }

} else {
    form.append("image", image.files[0]);
}

var request = new XMLHttpRequest();

request.onreadystatechange = function () {
    if (request.readyState == 4) {
        var text = request.responseText;
        if (text == "success") {
            window.location.reload();
        } else {
            alert(text);
        }
    }
}


  request.open("POST","memberProfileUpdateProcess.php",true);
  request.send(form);


}


function adminSignIn(){

  var email = document.getElementById("floatingInput");
  var password = document.getElementById("floatingPassword");

  var form = new FormData();

  form.append("email",email.value);
  form.append("password",password.value);

  var request = new XMLHttpRequest();

  request.onreadystatechange = function(){

    if(request.readyState==4){
      var text = request.responseText;
      if(text=="success"){

        alert("Success");
        window.location="admin.php";
      }else{
        alert(text);
      }
    }
  }


  request.open("POST","adminSignInProcess.php",true);
  request.send(form);


}


// function blockUser(email){

//   var request = new XMLHttpRequest();

//   request.onreadystatechange = function(){
//       if(request.readyState == 4){
//           var txt = request.responseText;
//           if(txt == "blocked"){
//               document.getElementById("ub"+email).innerHTML = "Unblock User";
//               document.getElementById("ub"+email).classList = "btn btn-outline-success";
//           }else if(txt == "unblocked"){
//               document.getElementById("ub"+email).innerHTML = "Block User";
//               document.getElementById("ub"+email).classList = "btn btn-outline-light";
//           }else{
//               alert (txt);
//           }
//       }
//   }

//   request.open("GET","userBlockProcess.php?email="+email,true);
//   request.send();

// }

function gotoOrder(){

  window.location ="donationForm.php";

}

function addClass() {
  document.body.classList.add("sent");
}

sendLetter.addEventListener("click", addClass);



const myModal = document.getElementById('myModal')
const myInput = document.getElementById('myInput')

myModal.addEventListener('shown.bs.modal', () => {
  myInput.focus()
})