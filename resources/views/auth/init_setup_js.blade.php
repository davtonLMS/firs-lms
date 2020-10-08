
@if(123 == 34)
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
@endif



<script type="text/javascript">

    $(document).ready(function () {
        $('[data-toggle="tooltip"]').tooltip()
    });

    $('.input-staff').on('input', function(){
        val = $(this).val();
        if(val >= 1 && val <= 100 ){
            price = 25000;
        }
        else if(val >= 101 && val <= 1000 ){
            price = 250000;
        }
        else if(val >= 1000){
            price = 2500000;
        }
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

    $('#choose_template').click(function () {
        if ($('#card_one').is(":visible")) {
            if ( $('#logo_placeholder').attr('src') == 'img/placeholder-logo.png' || $('#domain_url').val()== ""){
                $(".error").slideDown(500)
                    .delay(3000)
                    .slideUp(500);
                $(window).scrollTop(0);
            }
            else{
                console.log($('#card_one').is(":visible"))
                $('#card_one').hide('slow');
                $('#card_two').show('slow');
                $('#previous').show('slow');
                $('#finish').hide('slow');
            }
        }
        else if ($('#card_two').is(":visible")) {
            if (!$("input[name='page_design']:checked").val() || $('#headline').val()== "" || $('#body_text').val()== "" || !$("input[name='certificate_type']:checked").val()) {
                $(".error").slideDown(500)
                    .delay(3000)
                    .slideUp(500);
                $(window).scrollTop(0);
            }
            else{
                $('#card_two').hide('slow');
                $('#card_three').show('slow');
                $('#choose_template').hide('slow');
                $('#finish').show('slow');
            }
        }
        else if ($('#card_three').is(":visible")) {
            $('#finish').show('slow');
        }
    })
    $('#skip').click(function (e) {
        e.preventDefault()
        if ($('#card_one').is(":visible")) {
            console.log($('#card_one').is(":visible"))
            $('#card_one').hide('slow');
            $('#card_two').show('slow');
            $('#previous').show('slow');
            $('#finish').hide('slow');
        }
        else if ($('#card_two').is(":visible")) {
            $('#card_two').hide('slow');
            $('#card_three').show('slow');
            $('#choose_template').hide('slow');
            $('#finish').show('slow');
        }
        else if ($('#card_three').is(":visible")) {
            $('#finish').show('slow');
        }
    })
    $('#finish').click(function (e) {
        e.preventDefault()
        if($('#staff-size').val() !== ""){
            $('#confirmation').modal('show')
        }
        else{
            $(".error").slideDown(500)
                .delay(3000)
                .slideUp(500);
            $(window).scrollTop(0);
        }
    })
    $('#previous').click(function () {
        if ($('#card_one').is(":visible")) {
            $('#card_one').show('slow');
            $('#card_two').hide('slow');
            $('#previous').show('slow');
            $('#finish').hide('slow');
        }
        else if ($('#card_two').is(":visible")) {
            console.log('hc')
            $('#card_one').show('slow');
            $('#card_two').hide('slow');
            $('#previous').hide('slow');
            $('#finish').hide('slow');
        }
        else if ($('#card_three').is(":visible")) {
            console.log('hj')
            $('#card_two').show('slow');
            $('#card_three').hide('slow');
            $('#choose_template').show('slow');
            $('#finish').hide('slow');
        }
    })


    $('.pricing-select').niceSelect();


    $(document).ready(function() {
        // cal_price();
        function addCommas(nStr) {
            nStr += '';
            var x = nStr.split('.');
            var x1 = x[0];
            var x2 = x.length > 1 ? '.' + x[1] : '';
            var rgx = /(\d+)(\d{3})/;
            while (rgx.test(x1)) {
                x1 = x1.replace(rgx, '$1' + ',' + '$2');
            }
            return x1 + x2;
        }

        // function cal_price(){
        //     size = $('#staff-size').val();
        //     plan = $('#payment-plan').val();
        //     currency = $('#currency').val();
        //     cost = 0;
        //     sign = '&#x20A6;';
        //     ex = 1
        //     if (plan == 10) {
        //         term = 'quarterly'
        //         rate = 0.25
        //     }
        //     if (plan == 20){
        //         term = 'half-yearly'
        //         rate = 0.5
        //     }
        //     if (plan == 30){
        //         term = 'annually'
        //         rate = 1
        //     }
        //
        //     if (currency == 1) {
        //         sign = '&#x24;'
        //         ex = 0.0026
        //     }
        //     if (currency == 2){
        //         sign = 'C&#x24;'
        //         ex = 0.0034
        //     }
        //     if (currency == 3){
        //         sign = '&#x20A6;'
        //         ex = 1
        //     }
        //
        //     if(size > 0 && size <= 5){
        //         price = 0;
        //     }
        //     else if(size > 5 && size <= 10){
        //         price = 20000;
        //     }
        //     else if(size > 10 && size <= 20){
        //         price = 15000;
        //     }
        //     else if(size > 20 && size <= 50){
        //         price = 12000;
        //     }
        //     else if(size > 50 && size <= 150){
        //         price = 10000;
        //     }
        //     else if(size > 150 && size <= 200){
        //         price = 8500;
        //     }
        //     else if(size > 200 && size <= 300){
        //         price = 8000;
        //     }
        //     else if(size > 300 && size <= 400){
        //         price = 7500;
        //     }
        //     else if(size > 400 && size <= 500){
        //         price = 6000;
        //     }
        //     else if(size > 500 && size <= 1000){
        //         price = 5000;
        //     }
        //     else if(size > 1000 && size <= 2000){
        //         price = 4250;
        //     }
        //     else if(size > 2000 && size <= 3000){
        //         price = 4000;
        //     }
        //     else if(size > 3000 && size <= 4000){
        //         price = 2500;
        //     }
        //     else if(size > 4000 && size <= 5000){
        //         price = 2400;
        //     }
        //     else if(size > 5000){
        //         price = 2000;
        //     }
        //     else{
        //         price = 0
        //     }
        //     cost = price * rate * ex
        //
        //     $('.paying').val(cost)
        //     $('#total-cost').html('Your licence cost '+ sign + addCommas(cost) + ' ' + term)
        // }
        // $('#staff-size').on('input', function(){
        //     cal_price();
        //
        // })
        // $('#payment-plan').on('change', function(){
        //     cal_price();
        // })
        // $('#currency').on('change', function(){
        //     cal_price();
        // })
        // $(".curr .current").on('DOMSubtreeModified', function () {
        //     $(this).addClass($(this).html())
        //     // if ($(this).html() == 'USD')
        //     //   (alert('uy'))
        // });



        function cal_price(){
            var planArray = {!! str_replace('&quot;', '', $plan) !!};

            size = $('#staff-size').val();
            plan = $('#payment-plan').val();
            currency = $('#currency').val();
            cost = 0;
            sign = '&#x20A6;';
            ex = 1
            plan_id = 0;

            for (i = 0; i < planArray.length; i++) {

                if(size >= planArray[i].min && size <= planArray[i].max){
                    annual_price = planArray[i].annual * size;
                    biannual_price = planArray[i].biannual * size;
                    quarter_price = planArray[i].quarter * size;
                    plan_id = planArray[i].id;
                }

                if(plan === 'annual'){
                    price = annual_price;
                    term = 'annually'
                } else if(plan === 'biannual'){
                    price = biannual_price;
                    term = 'bi-annually'
                } else {
                    price = quarter_price;
                    term = 'quarterly'
                }
            }

            if (currency === 'usd') {
                sign = '&#x24;'
                ex = 0.0026
            }
            if (currency === 'cad'){
                sign = 'C&#x24;'
                ex = 0.0034
            }
            if (currency === 'ngn'){
                sign = '&#x20A6;'
                ex = 1
            }

            cost = price * ex

            $('#plan_cost').val(cost)
            $('#plan_id').val(plan_id)
            $('.paying').val(cost)
            $('#total-cost').html('Your licence cost '+ sign + addCommas(cost) + ' ' + term)
        }

        $('#staff-size').on('input', function(){
            cal_price();
        })

        $('#payment-plan').on('change', function(){
            cal_price();
        })

        $('#currency').on('change', function(){
            cal_price();
        })

        $(".curr .current").on('DOMSubtreeModified', function () {
            $(this).addClass($(this).html())
            // if ($(this).html() == 'USD')
            //   (alert('uy'))
        });


    })
    function validate(evt) {
        var theEvent = evt || window.event;

        // Handle paste
        if (theEvent.type === 'paste') {
            key = event.clipboardData.getData('text/plain');
        } else {
            // Handle key press
            var key = theEvent.keyCode || theEvent.which;
            key = String.fromCharCode(key);
        }
        var regex = /[0-9]|\./;
        if( !regex.test(key) ) {
            theEvent.returnValue = false;
            if(theEvent.preventDefault) theEvent.preventDefault();
        }
    }
</script>
