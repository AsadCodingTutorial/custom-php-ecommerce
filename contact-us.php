<?php
require_once("./components/top.php");


echo $msg;
?>

<body>
<?php
    require_once("./components/search.php");
    ?>
  <div class="page-holder">
    <!-- navbar-->
    <?php
    require_once("./components/header.php");
    ?>
    <div class="container">
      <!-- HERO SECTION-->
      <?php
require_once("./components/page-header.php");
?>
      <section class="py-5">
        <div class="row justify-content-between">
          <div class="col-lg-6">

            <div class="card border-0 rounded-0 p-lg-4 bg-light">

              <div class="card-body">

              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="card border-0 rounded-0 p-lg-4 bg-light">
              <h3 class="my-3">Contact us for Any Query</h3>
              <div class="card-body">
                <form action="" method="post" id="contact-form">
                  <div class="row gy-3">
                    <div class="col-lg-12">
                      <label class="form-label text-sm text-uppercase" for="name">Full Name </label>
                      <input class="form-control form-control-lg" type="text" id="name" placeholder="e.g. Name" name="name">
                    </div>
                    <div class="col-lg-12">
                      <label class="form-label text-sm text-uppercase" for="email">Email address </label>
                      <input class="form-control form-control-lg" type="email" id="email"  placeholder="e.g. Jason@example.com" name="email">
                    </div>
                    <div class="col-lg-12">
                      <label class="form-label text-sm text-uppercase" for="subject">subject </label>
                      <input class="form-control form-control-lg" type="subject" id="subject" placeholder="e.g. subject@"  name="subject">
                    </div>
                    <div class="col-lg-12">
                      <label class="form-label text-sm text-uppercase" for="message">Message </label>
                      <textarea class="form-control form-control-lg id="message" placeholder="e.g. Write Message"  name="message"></textarea>
                    </div>

                    <div class="col-lg-12 form-group">
                      <button class="btn btn-dark" id="btn-submit" type="submit" name="submit">Register</button>
                    </div>
                    <p class="msg1 my-3"></p>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <?php
    require_once("./components/footer.php");
    ?>
    <?php
    require_once("./components/bottom.php");
    ?>
    <script>

      $("#contact-form").submit(function (e) {
        e.preventDefault();
        $name = $("#name").val();
        $email = $("#email").val();
        $subject = $("#subject").val();
        $message = $("#message").val();
        if($name == "" && $email == "" && $subject == "" && $message == ""){
          $(".msg1").html("Fill Out All Fields").addClass("text-danger");
        }else{
          $.ajax({
          url:"contactAjax.php",
          type:"POST",
          data:$(this).serialize(),
          beforeSend:function(){
            $(".msg1").html("Sending....").addClass("text-primary");
          },
          success:function(result){
            if(result == "Yes"){
              setTimeout(function(){
                $(".msg1").html("Success Your Message Is Sended.").addClass("text-success");
                setTimeout(function () {
                  $(".msg1").empty();
                 }, 1000);

              },2000);

              $("#contact-form").trigger("reset");
            }else{
              $(".msg1").html("Error Your Message Not Delivered.").addClass("text-danger");
            }
          }
        });
        }



       });
    </script>