<script>
    // A $( document ).ready() block.

    $(document).ready(function () {

        var input = document.querySelector("#phone");
        window.intlTelInput(input, {
            preferredCountries: ['ng'],
            utilsScript: "js/utils.js",
        });

        document.getElementById("uploadBtn").onchange = function () {
            document.getElementById("uploadFile").value = this.value;
        };

        $('[data-search]').on('keyup', function() {
            var searchVal = $(this).val();
            var filterItems = $('[data-filter-item]');

            if ( searchVal != '' ) {
                filterItems.hide();
                $('[data-filter-item][data-filter-name*="' + searchVal.toLowerCase() + '"]').show();
            } else {
                filterItems.show();
            }
        });

        $(function () {
            $(".openModal").click(function () {
                var desc = $(this).data('desc');
                var title = $(this).data('title');
                $(".modal-body .desc").html(desc);
                $(".modal-title").html(title);
            })
        });

        var color = "20A354"
        document.documentElement.style.setProperty('--theme-color', `#${color}`);
        console.log('set')
        $('.navbar-toggler').on('click', function () {
            $('#sidebar').toggleClass('active');
            $('body').toggleClass('no-scroll');
        });
        $('#sidebarCollapse-1').on('click', function () {
            $('#sidebar').toggleClass('active');
            $('#navbar').addClass('d-block');
        });
        $('#add_user').click(function () {
            $('#show_user_form').show("slow")
        })
        $('#close').click(function () {
            $('#show_user_form').hide("slow")
        })
        if (document.getElementById("role_option") !== null) {
            var role_option = document.getElementById("role_option");
            role_option.addEventListener('change', setValue);
        }

        function setValue() {
            var content_options_value = role_option.options[role_option.selectedIndex].value;
            switch (content_options_value) {
                case 'HR':
                    $('#hr_roles').show()
                    $('#reviewer_roles').hide()
                    break;
                case 'Reviewer':
                    // code block
                    $('#reviewer_roles').show()
                    $('#hr_roles').hide()
                    break;
                default:
                    $('#hr_roles').show()
            }
        }
        if (document.getElementById("departmentSubmit")) {
            let dept_button = document.getElementById("departmentSubmit");
            dept_button.onclick = addDepartment;
        }

        function addDepartment() {
            let textInput = document.getElementById("departmentModalInput");
            let text = textInput.value;
            if (text === "") return;
            let node = document.createElement("input");
            node.value = text;
            node.setAttribute("readonly", true)
            node.setAttribute("class", "form-control form-control-sm my-2 col-lg-5 mr-2 add-input-close")
            node.onclick = function () {
                this.remove();
            }
            document.getElementById("departmentModalItems").appendChild(node);
            textInput.value = "";
        }
        $('.edit_course').click(function () {
            $('.course_form').show("slow")
        })
        $('.close_course_form').click(function () {
            $('.course_form').hide("slow")
        })
        $('.set_color').click(function (e) {
            var set_color = e.currentTarget.dataset.color;
            window.localStorage.setItem('color', `${set_color}`)
        })
        $('#show_settings').click(function () {
            $('#sidebar').animate({
                scrollTop: $(document).height()
            }, 1000)
        });
        $('#choose_template').click(function () {
            console.log('clea')
            if ($('#card_one').is(":visible")) {
                console.log($('#card_one').is(":visible"))
                $('#card_one').hide('slow');
                $('#card_two').show('slow');
            }
            else if ($('#card_two').is(":visible")) {
                $('#card_two').hide('slow');
                $('#card_three').show('slow');
                $('#choose_template').text('Finish');
            }
            else if ($('#card_three').is(":visible")) {
                window.location.href = `/index.html`;
            }
        })
        if ($(".support_button").length) {
            $('.support_button').click(function () {
                $('.support-links').toggle('slow');
                $('#sidebar').animate({
                    scrollTop: $(document).height()
                }, 1000)
            })
        }
        if ($(".hide_upload").length) {
            $('.hide_upload').click(function () {
                $('.blog_upload').hide('slow');
                $('.text_upload').show('slow');
                $('.hide_upload').hide('slow');
            })
        }
        $('#albums-modal').click(function () {
            $('.modal-uploader').show('slow');
        })
        if ($(".display_image_upload").length) {
            $('.display_image_upload').click(function () {
                $('.blog_upload').show('slow');
                $('.modal-uploader').show('slow');
                $('.hide_upload').show('slow');
                $('.text_upload').hide('slow');
                // var myDropzone = new Dropzone("#my-awesome-dropzone", { url: "/file/post"});
                // $('.dropzone').get(0).dropzone.hiddenFileInput.click();
            })
        }
        // bar chart if element exists
        if ($("#barChart").length) {
            var barChart1 = $("#barChart");
            var original = Chart.defaults.global.legend.onClick;
            Chart.defaults.global.legend.onClick = function (e, legendItem) {
                update_caption(legendItem);
                original.call(this, e, legendItem);
            };
            var data = {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sept", "Oct", "Nov", "Dec"]
                , datasets: [{
                    label: "Active Users"
                    , data: [20, 19, 30, 17, 28, 24, 72, 24, 25, 10, 50, 80]
                    , borderColor: "#20A354"
                    , backgroundColor: "rgba(0, 0, 0, 0)"
                    , borderWidth: 1
                }, {
                    label: "Enrolled Courses"
                    , data: [45, 29, 50, 5, 20, 83, 10, 47, 38, 24, 7, 14]
                    , borderColor: "#DD346B"
                    , backgroundColor: "rgba(0, 0, 0, 0)"
                    , borderWidth: 1
                }
                    , {
                        label: "Completed Courses"
                        , data: [70, 19, 13, 57, 79, 20, 47, 14, 50, 10, 50, 80]
                        , borderColor: "#238AC5"
                        , backgroundColor: "rgba(0, 0, 0, 0)"
                        , borderWidth: 1
                    }]
            };
            var myChart = new Chart(barChart1, {
                type: 'line'
                , data: data
                , options: {
                    scales: {
                        xAxes: [{
                            display: true
                            , ticks: {
                                fontSize: '11'
                                , fontColor: '#969da5'
                            }
                            , gridLines: {
                                color: 'rgba(0,0,0,0.05)'
                                , zeroLineColor: 'rgba(0,0,0,0.05)'
                            }
                        }]
                    }
                    , scaleLabel: function (label) {
                        return '$' + label.value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    }
                    , legend: {
                        display: true
                    }
                    , animation: {
                        animateScale: true
                    }
                }
            });
            var labels = {
                "Active Users": true
                , "Enrolled Courses": true
                , "Completed Courses": true
            };
            var caption = document.getElementById("caption");
            var update_caption = function (legend) {
                labels[legend.text] = legend.hidden;
                var selected = Object.keys(labels).filter(function (key) {
                    return labels[key];
                });
                var text = selected.length ? selected.join(" & ") : "nothing";
                caption.innerHTML = "The chart is displaying " + text;
            };
        }

        // staff chart if element exists
        if ($("#staffBarChart").length) {
            var barChart1 = $("#staffBarChart");
            var original = Chart.defaults.global.legend.onClick;
            Chart.defaults.global.legend.onClick = function (e, legendItem) {
                update_caption(legendItem);
                original.call(this, e, legendItem);
            };
            var data = {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "June", "July", "Aug", "Sep", "Oct", "Nov", "Dec"]
                , datasets: [{
                    label: "Course Completion"
                    , data: [20, 19, 30, 17, 28, 24, 72, 24, 25, 10, 30, 40]
                    , borderColor: "#20A354"
                    , backgroundColor: "rgba(0, 0, 0, 0)",
                    borderWidth: 1
                }
                    , {
                        label: "Completed Courses"
                        , data: [70, 19, 13, 57, 79, 20, 47, 14, 50, 10, 50, 80]
                        , borderColor: "#238AC5"
                        , backgroundColor: "rgba(0, 0, 0, 0)",
                        borderWidth: 1
                    }]
            };


            var myChart = new Chart(barChart1, {
                type: 'line'
                , data: data
                , options: {
                    scales: {
                        xAxes: [{
                            display: true
                            , ticks: {
                                fontSize: '11'
                                , fontColor: '#969da5'
                            }
                            , gridLines: {
                                color: 'rgba(0,0,0,0.05)'
                                , zeroLineColor: 'rgba(0,0,0,0.05)'
                            }
                        }]
                    }
                    , scaleLabel: function (label) {
                        return '$' + label.value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    }
                    , legend: {
                        display: true
                    }
                    , animation: {
                        animateScale: true
                    }
                }
            });
            var labels = {
                "Course Completion": true
                , "Uncompleted Course": true
            };
            var caption = document.getElementById("caption");
            var update_caption = function (legend) {
                labels[legend.text] = legend.hidden;
                var selected = Object.keys(labels).filter(function (key) {
                    return labels[key];
                });
                var text = selected.length ? selected.join(" & ") : "nothing";
                caption.innerHTML = "The chart is displaying " + text;
            };
        }
        //			Pie chart
        if ($("#donutChart").length) {
            var ctx = document.getElementById("donutChart").getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'doughnut'
                , data: {
                    labels: ["Correct Answers", "Wrong Answers"]
                    , datasets: [{
                        backgroundColor: [
                            "#20A354"
                            , "#E5E5E5"
                        ]
                        , data: [70, 19]
                    }]
                }
                , option: {
                    legend: {
                        display: false,
                        position: 'bottom'
                    }
                    , animation: {
                        animateScale: true
                    }
                    , cutoutPercentage: 80
                }
            });
        }


        if ($('.popular').length) {
            $('.popular').slick({
                slidesToShow: 5
                , slidesToScroll: 1
                , autoplay: false
                , autoplaySpeed: 1500
                , arrows: true
                , dots: false
                , pauseOnHover: true
                , responsive: [{
                    breakpoint: 768
                    , settings: {
                        slidesToShow: 4
                    }
                }, {
                    breakpoint: 520
                    , settings: {
                        slidesToShow: 1
                    }
                }]
                , nextArrow: '<button class="btn right-slide-arrow"><img src="../img/right_arrow.svg" class="img-fluid pl-1" alt="slide right"></button>'
                , prevArrow: '<button class="btn left-slide-arrow d-none"><i class="fa fa-angle-left fa-1x"></i></button>'
            });
        }

        // if ($('.compose_message').length) {
        //     $('.compose_message').click(function(){
        //         $('.new_message').show()
        //         $('.chat_history').hide()
        //     });
        // }

        // if ($('.message_detail').length) {
        //     $('.message_detail').click(function(){
        //         $('.new_message').hide()
        //         $('.chat_history').show()
        //     });
        // }

        if ($('#assign_staff').length) {
            $('#assign_staff').modal('show');
        }


        if ($('.select2').length) {
            $('.select2').select2();
        }

        if ($('#twemoji-picker').length) {
            $('#twemoji-picker').twemojiPicker();
            $('#twemoji-picker-1').twemojiPicker();
        }



        if($('.myUploader').length){
            var myUpload = new FileUploadWithPreview('myUploader', {
                text: {
                    chooseFile: 'Upload Photo..'
                    , browse: 'Upload'
                    , selectedCount: 'files selected'
                }
            })
        }

    });

    if ($('.dropzone').length) {
        Dropzone.options.myAwesomeDropzone = {
            init: function () {
                var myDropZone = this;
                this.on("addedfile", function(file) {
                    $(".dropzone").css("border", "0px #28a745");
                    $(".img-caption").show('slow');
                }),

                    $("#btnRemoveAll").click(function () {
                        $(".img-caption").hide('slow');
                        $(".dropzone").css("border", "2px #28a745");
                        myDropZone.removeAllFiles();
                    });
            }
        };
    }


    $(document).ready(function() {
        $('[data-search]').on('keyup', function() {
            var searchVal = $(this).val();
            var filterItems = $('[data-filter-item]');

            if ( searchVal != '' ) {
                filterItems.hide();
                $('[data-filter-item][data-filter-name*="' + searchVal.toLowerCase() + '"]').show();
            } else {
                filterItems.show();
            }
        });

        $('#CourseSelect2').change(function () {
            $('.group').hide();
            $('.'+$(this).val()).show();
        })


    });
    $(document).ready(function() {
        $('#filter').change(function () {
            $('.group').hide();
            // $('.group').addClass('w-0');
            $('.'+$(this).val()).show();
        });

        $('.play-item').click(function(){
            var idToSRC = this.id;
            $('#vid1').attr('src', idToSRC);
        });
    });


    //NEW ADDITION 11/05/2020
    // For Community
    $(function () {
        $('.loadMore').hide();
        postlen = $('.card--dashboard').length
        for (i = 1; i <= postlen; i++) {
            $(".p"+i).slice(0, 4).show();
            if(($(".p"+i).length)>4){
                $('.loadMore#p'+i).show();
            }
        };
        $(".loadMore").on('click', function (e) {
            e.preventDefault();
            id = $(this).data("id");
            $("." + id + ":hidden").slice(0, 4).slideDown();
            if ($("." + id + ":hidden").length == 0) {
                $(".loadMore#"+id).fadeOut('slow');
            }
            $('.post').animate({
                scrollTop: $(this).offset().top
            }, 1500);
        });
    });

    $(function () {
        $('.loadReply').hide();
        replen = $('.card--dashboard').length
        for (i = 1; i <= replen; i++) {
            $(".r"+i).slice(0, 2).show();
            if(($(".r"+i).length)>2){
                $('.loadReply#r'+i).show();
            }
        };
        $(".loadReply").on('click', function (e) {
            e.preventDefault();
            id = $(this).data("id");
            $("." + id + ":hidden").slice(0, 2).slideDown();
            if ($("." + id + ":hidden").length == 0) {
                $(".loadReply#"+id).fadeOut('slow');
            }
            $('.post').animate({
                scrollTop: $(this).offset().top
            }, 1500);
        });
    });
    $(function () {
        imglen = $('.card--dashboard').length
        for (i = 1; i <= imglen; i++) {
            $(".img-p"+i).slice(0, 1).show();
        };
    });
    $(function () {
        $(".card--dashboard").slice(0, 4).show();
        if($('.card--dashboard').length < 3){
            $(".loadPost").hide();
        }
        $(".loadPost").on('click', function (e) {
            e.preventDefault();
            $(".card--dashboard:hidden").slice(0, 4).slideDown();
            if ($(".card--dashboard:hidden").length == 0) {
                $(".loadPost").fadeOut('slow');
            }
            $('html,body').animate({
                scrollTop: $(this).offset().top
            }, 1500);
        });
    });

    $("body").delegate(".comment-send", "click", function(){
        var id = $(this).data('id');
        var post_id = $(this).data('load');
        var comment = $('#input-'+id).val();
        var img = $('.comment-text').data('img');
        var name = $('.comment-text').data('name');
        comment_id = $(".comment_reply#"+id).find("#comment-reply-comment-id").text();
        var time = $.now();
        console.log("id: "+id)
        //Check if the textarea is empty
        console.log("comment_id")
        // console.log(comment_id)
        if (comment != "") {
            if($('.comment_reply').is(':visible')){
                console.log('inside')
                $("#"+comment_id).find('.replies').prepend(`
                <div class="col-12 reply" id="reply-1" style="display:block">
                    <div class="d-flex">
                        <div class="mr-2">
                            <img src="<?php echo showImg($user->image) ?>" style="width: 30px;"  class="mt-1" />
                        </div>
                        <div class="p-2 position-relative">
                            <p class="weight-semi-bold mb-1" id="reply-name">`+name+`</p>
                            <p class="font-13 font-weight-light mb-1" id="reply-text">`+comment+`</p>
                        </div>
                    </div>
                </div>`);
                $('.comment_reply').slideUp("slow");

                $.ajax({
                    url: '<?php echo url('saverereply'); ?>',
                    dataType: 'json',
                    type: 'post',
                    contentType: 'application/json',
                    data: JSON.stringify({'id':id,'comment_id':comment_id,'content':comment}),
                    processData: false,
                    success: function( data, textStatus, jQxhr ){
                        $('#response pre').html( JSON.stringify( data ) );
                    },
                    error: function( jqXhr, textStatus, errorThrown ){
                        // $(".like-unlike#like-unlike-" + id).html('Like');
                        // $(".icon#icon-"+id).html('<i class="fa fa-thumbs-up mt-1"></i>');
                    }
                });
            } else{
                $("#post_"+id).prepend(`<div class=" d-block col-12 blog_comment `+post_id+`" id="`+time+`" commentpostid="`+post_id+`">
                                <div class="d-flex">
                                    <div class="mr-2">
                                        <img src="<?php echo showImg($user->image) ?>" style="width: 30px;" class="mt-1" />
                                    </div>
                                    <div class="p-2 position-relative">\
                                        <p class="weight-semi-bold mb-1" id="comment-name">`+name+` </p>
                                        <p class="font-13 font-weight-light mb-1" id="comment-text">`+comment+`</p>
                                    </div>
                                    <div class="ml-auto">

                                    </div>
                                </div>
                                <div class="replies">

                                </div>
                            </div>`);

                $.ajax({
                    url: '<?php echo url('savereply'); ?>',
                    dataType: 'json',
                    type: 'post',
                    contentType: 'application/json',
                    data: JSON.stringify({'id':id,'reply_name':name,'content':comment}),
                    processData: false,
                    success: function( data, textStatus, jQxhr ){
                        $('#response pre').html( JSON.stringify( data ) );
                    },
                    error: function( jqXhr, textStatus, errorThrown ){
                        // $(".like-unlike#like-unlike-" + id).html('Like');
                        // $(".icon#icon-"+id).html('<i class="fa fa-thumbs-up mt-1"></i>');
                    }
                });
            }

        }

        $(".num-comments#num-"+id).text(parseInt($(".num-comments#num-"+id).text()) + 1);
        plural();

        $('#input-'+id).val('');
    })

    $("body").delegate(".hide-comment", "click", function(e){
        e.preventDefault();
        e.stopPropagation();
        $('.comment_reply').slideUp("slow");
    });

    $("body").delegate(".show-comment", "click", function(e){
        //
        e.preventDefault();
        e.stopPropagation();

        // alert('show-comment')

        name = $((this).closest('.blog_comment')).find('#comment-name').text();
        text = $((this).closest('.blog_comment')).find('#comment-text').text();
        // post_id = $((this).closest('.blog_comment')).attr('class').split(' ').pop();
        comment_id = $((this).closest('.blog_comment')).attr('id');
        post_id = $((this).closest('.blog_comment')).attr('commentpostid');

        // alert('.comment_reply#'+post_id)

        $(".comment_reply#"+post_id).find("#comment-reply-name").text(name);
        $(".comment_reply#"+post_id).find("#comment-reply-text").text(text);
        $(".comment_reply#"+post_id).find("#comment-reply-post-id").text(post_id);
        $(".comment_reply#"+post_id).find("#comment-reply-comment-id").text(comment_id);
        $('.comment_reply#'+post_id).slideDown("slow");

    });

    //Pluralize like(s) and comment(s)
    function plural() {
        $.each($('.like-share'), function(index, val) {
            $(this).find(".text-likes").text($(this).find(".num-likes").text() >= 2 ? 'likes' : 'like');
            $(this).find(".text-comments").text($(this).find(".num-comments").text() >= 2 ? 'comments' : 'comment');
        });
    }

    $(document).ready(function(){
        plural();
        $("body").delegate(".share_link", "click", function(){
            id = $(this).data("id");
            user_id = $(this).data("user");
            post_id = $(this).data("post");
            $('#share').modal('show');
        })
    });

    $("body").delegate(".like", "click", function(){
        id = $(this).data("id");
        user_id = $(this).data("user");
        post_id = $(this).data("post");

        if ($(".like-unlike#like-unlike-" + id).html() === 'Like') {
            $(".like-unlike#like-unlike-" + id).html('Unlike');
            $(".icon#icon-"+id).html('<i class="fa fa-thumbs-down mt-1"></i>');
            $(".like").css("pointer-events", "auto");
            $(".num-likes#num-likes-"+id).text(parseInt($(".num-likes#num-likes-"+id).text()) + 1);
            plural();
            // $(this).css("pointer-events", "none");
            $.ajax({
                url: '<?php echo url('likepost'); ?>',
                dataType: 'json',
                type: 'post',
                contentType: 'application/json',
                data: JSON.stringify({'post_id':post_id,'message':'1'}),
                processData: false,
                success: function( data, textStatus, jQxhr ){
                    $('#response pre').html( JSON.stringify( data ) );
                },
                error: function( jqXhr, textStatus, errorThrown ){
                    // $(".like-unlike#like-unlike-" + id).html('Like');
                    // $(".icon#icon-"+id).html('<i class="fa fa-thumbs-up mt-1"></i>');
                }
            });
        }
        else {
            // $(this).css("pointer-events", "none");
            $(".like-unlike#like-unlike-" + id).html('Like');
            $(".icon#icon-"+id).html('<i class="fa fa-thumbs-up mt-1"></i>');
            $(".like").css("pointer-events", "auto");
            $(".num-likes#num-likes-"+id).text(parseInt($(".num-likes#num-likes-"+id).text()) - 1);
            plural();
            $.ajax({
                url: '<?php echo url('likepost'); ?>',
                dataType: 'json',
                type: 'post',
                contentType: 'application/json',
                data: JSON.stringify({'post_id':post_id,'message':'-1'}),
                processData: false,
                success: function( data, textStatus, jQxhr ){
                    $('#response pre').html( JSON.stringify( data ) );
                },
                error: function( jqXhr, textStatus, errorThrown ){
                    $(".like-unlike#like-unlike-" + id).html('Unlike');
                    $(".icon#icon-"+id).html('<i class="fa fa-thumbs-down mt-1"></i>');
                }
            });
        }
        return false;
    });


    $("body").delegate(".info", "click", function(){
        user_id = $(this).data("user");
        name = $(this).data('name');
        occupation = $(this).data('occupation');
        // lives = $(this).data('lives');
        // joined = $(this).data('joined');
        // religion = $(this).data('religion');
        industry = $(this).data('industry');
        avatar = $(this).data('avatar');
        business = $(this).data('business');
        url = $(this).data('url');

        // alert(occupation)

        $('#info').find('#fullname').text(name);
        $('#info').find('#occupation').text(occupation);
        // $('#info').find('#lives-in').text(lives);
        // $('#info').find('#joined-on').text(joined);
        // $('#info').find('#religion').text(religion);
        $('#info').find('#industry').text(industry);
        $('#info').find('#business').text(business);
        $('#info').find('#avatar').attr('src',avatar);


        // $('#send-message').data('fullName', name);
        $('#send-message').attr('data-fullName',name)
        $('#send-message').attr('data-job',occupation)
        $('#send-message').attr('data-id',user_id)
        $('#send-message').attr('data-url',url)
        // $('#send-message').attr('data-img',avatar)
        $('#send-message').attr('data-demoSrc',avatar)

        $('#info').modal('show');
    })

    $("body").delegate("#send-message", "click", function(e){
        e.preventDefault();

        window.location.href = url;
        // $.redirect('message.html', {'arg1': 'value1', 'arg2': 'value2'});
    })



    $("body").delegate(".info", "click", function(){
        user_id = $(this).data("user");
        $.ajax({
            url: '{{ url('getuser') }}',
            dataType: 'json',
            type: 'post',
            contentType: 'application/json',
            data: JSON.stringify({'user_id':user_id}),
            processData: false,
            success: function( data, textStatus, jQxhr ){
                // console.log(data.name)
                name = data.name
                business_title = data.business_title
                business_name = data.business_name
                organisation_title = data.jobtitle
                organisation_name = data.organisation
                interest = data.interest
                about = data.about
                industry = data.industry
                avatar = data.image
                isBusiness = data.acctype;
                $('#info').find('#fullname').text(name);
                if (isBusiness == "business"){
                    $('#info').find('#business').text(business_title + ' at ' + business_name);
                    $('#about-business').attr('data-original-title','About Business')
                    $('#about-business').attr('data-html',"true" )
                    $('#about-business').attr('data-content',about)
                    $('#about-business').attr('data-placement','bottom')
                    $('#about-business').attr('data-trigger','focus')
                    $('#about-business').show();
                }
                else{
                    $('#info').find('#occupation').text(organisation_title + ' at ' + organisation_name);
                    $('#about-business').show();
                }
                $('#info').find('#interest').text('Interest: ' + interest);
                $('#info').find('#industry').text('Industry: ' + industry);
                $('#info').find('#avatar').attr('src',avatar);
            },
            error: function( jqXhr, textStatus, errorThrown ){

            }
        });
        $('#info').modal('show');
    })

    $("body").delegate("#about-business", "click", function(e){
        $(this).popover('show');
    });

</script>
