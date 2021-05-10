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

            // // check its dimensions
            // if (width <= 250 && height <= 40) {
            //     // it fits
            // } else {
            //     // it doesn't fit, unset the value
            //     // post an error
            //     fileInput.value = ""
            //     $('#logo_placeholder').attr('src','img/placeholder-logo.png')
            //     alert("Logo dimensions must not exceed 250px x 40px")
            // }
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
            if (!$("input[name='page_design']:checked").val() || $('#headline').val()== "" || $('#body_text').val()== "" || !$("input[name='certificate_id']:checked").val()) {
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
    // $('#finish').click(function (e) {
    //     e.preventDefault()
    //     if($('#staff-size').val() !== ""){
    //         // $('#confirmation').modal('show')
    //         $('myForm').submit()
    //     }
    //     else{
    //         $(".error").slideDown(500)
    //             .delay(3000)
    //             .slideUp(500);
    //         $(window).scrollTop(0);
    //     }
    // })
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

    @if(isset($dashboard_view) && $dashboard_view == 'yes')

    @else
        $('.pricing-select').niceSelect();
    @endif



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

        function cal_price(){
            var planArray = {!! str_replace('&quot;', '', $plan) !!};

            size = $('#staff-size').val();
            plan = $('#payment-plan').val();
            currency = $('#currency').val();
            cost = 0;
            sign = '&#x20A6;';
            ex = 1
            plan_id = 0;

            annual_price = '';
            biannual_price = '';
            quarter_price = '';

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

            if (currency === 'USD') {
                sign = '&#x24;'
                ex = 0.0026
            }
            if (currency === 'CAD'){
                sign = 'C&#x24;'
                ex = 0.0034
            }
            if (currency === 'NGN'){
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

        // $(".curr .current").on('DOMSubtreeModified', function () {
        //     $(this).addClass($(this).html())
        //     // if ($(this).html() == 'USD')
        //     //   (alert('uy'))
        // });


        $(".curr .current").on('DOMSubtreeModified', function () {
            flag = "current " + $(this).html()
            $(this).attr('class', flag)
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
