<script type="text/javascript">

    $(document).ready(function () {

        $('[data-toggle="tooltip"]').tooltip()
    });

    $('.input-staff').on('input', function(){
        // $('.sub-val').text(addCommas(0))
        val = $(this).val();
        price = 0.00
        if(val >= 1 && val <= 5 ){
            price = 0.00;
        }
        if(val > 5 && val <= 10 ){
            price = 20000;
        }
        if(val > 10 && val <= 20 ){
            price = 15000;
        }
        if(val > 20 && val <= 50 ){
            price = 12000;
        }
        if(val > 50 && val <= 150 ){
            price = 10000;
        }
        if(val > 150 && val <= 200 ){
            price = 8500;
        }
        if(val > 200 && val <= 300 ){
            price = 8000;
        }
        if(val > 300 && val <= 400 ){
            price = 7500;
        }
        if(val > 400 && val <= 500 ){
            price = 6000;
        }
        if(val > 500 && val <= 1000 ){
            price = 5000;
        }
        if(val > 1001 && val <= 2000 ){
            price = 4250;
        }
        if(val > 2000 && val <= 3000 ){
            price = 4000;
        }
        if(val > 3000 && val <= 4000 ){
            price = 2500;
        }
        if(val > 4000 && val <= 5000 ){
            price = 2400;
        }
        if(val > 5000){
            price = 2000;
        }


        //
        // if(val >= 1 && val <= 100 ){
        //     price = 25000;
        // }
        // else if(val >= 101 && val <= 1000 ){
        //     price = 250000;
        // }
        // else if(val >= 1000){
        //     price = 2500000;
        // }
        $('.sub-val').text(addCommas(price))
        $('.staff-val').text(addCommas(val))
    })

    var fileInput = document.getElementById("logo_image");
    // listening on when someone selects a file
    fileInput .onchange = function(e) {
        e.preventDefault();

        // get the file someone selected
        var file = fileInput.files && fileInput.files[0];

        // create an image element with that selected file
        var img = new Image();
        img.src = window.URL.createObjectURL(file);

        // as soon as the image has been loaded
        img.onload = function() {
            var width = img.naturalWidth,
                height = img.naturalHeight;

            // unload it
            window.URL.revokeObjectURL(img.src);

            // check its dimensions
            if (width <= 250 && height <= 40) {
                // it fits
            } else {
                // it doesn't fit, unset the value
                // post an error
                fileInput.value = ""
                $('#logo_placeholder').attr('src','img/placeholder-logo.png')
                alert("Logo dimensions must not exceed 250px x 40px")
            }
        };

    };
</script>
