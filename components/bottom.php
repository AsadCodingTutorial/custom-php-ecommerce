
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
      <!-- JavaScript files-->
      <script src="js/bootstrap.bundle.min.js"></script>
      <!-- <script src="vendor/glightbox/js/glightbox.min.js"></script> -->
      <!-- <script src="vendor/nouislider/nouislider.min.js"></script> -->
      <!-- <script src="vendor/swiper/swiper-bundle.min.js"></script> -->
      <!-- <script src="vendor/choices.js/public/assets/scripts/choices.min.js"></script> -->
      <script src="js/front.js"></script>
      <script>
        // ------------------------------------------------------- //
        //   Inject SVG Sprite -
        //   see more here
        //   https://css-tricks.com/ajaxing-svg-sprite/
        // ------------------------------------------------------ //
        function injectSvgSprite(path) {

            var ajax = new XMLHttpRequest();
            ajax.open("GET", path, true);
            ajax.send();
            ajax.onload = function(e) {
            var div = document.createElement("div");
            div.className = 'd-none';
            div.innerHTML = ajax.responseText;
            document.body.insertBefore(div, document.body.childNodes[0]);
            }
        }
        // this is set to BootstrapTemple website as you cannot
        // inject local SVG sprite (using only 'icons/orion-svg-sprite.svg' path)
        // while using file:// protocol
        // pls don't forget to change to your domain :)
        injectSvgSprite('https://bootstraptemple.com/files/icons/orion-svg-sprite.svg');

        $(".msg").fadeTo(3000,0.9).fadeOut(3000);

        $(".btn-search").click(function(){
          $(".search-panel").slideDown(500);
        })
        $(".btn-cross").click(function(){
          $(".search-panel").slideUp(500);
        })
      </script>
      <!-- FontAwesome CSS - loading as last, so it doesn't block rendering-->
      <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css">
    </div>
  </body>
</html>