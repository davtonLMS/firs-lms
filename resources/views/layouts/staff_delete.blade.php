<script type="text/javascript">
    //*
    //
    // Davton JS
    // Author: Antonio Okoro
    // Updated By : Setonji Avoseh
    // Author URL: cheezytony.github.io/resume
    //
    //

    function listen(...args) {
        return $('body').on(...args);
    }

    function live(...args) {
        return $(window).on(...args);
    }

    $.fn.scrollbar = function(target) {
        this.get(0).scrollTrack = this.scrollTrack = this.find('.scroll-slider-track').get(0);
        this.get(0).scrollThumb = this.scrollThumb = this.find('.scroll-slider-thumb').get(0);
        this.get(0).scrollTarget = this.scrollTarget = $(target).get(0);

        live('resize load', () => {

            var windowWidth = $(this.scrollTarget).outerWidth();
            var scrollWidth = this.scrollTarget.scrollWidth;

            $(this.scrollThumb).css({
                width: (windowWidth / scrollWidth * 100) + '%'
            });

        });

        $(this.scrollTarget).on('scroll resize', (event) => {
            console.log($(this.scrollThumb).width());
            var windowWidth = $(this.scrollTarget).outerWidth();
            var scrollWidth = this.scrollTarget.scrollWidth;

            var scrollX = this.scrollTarget.scrollLeft;
            var clientWidth = this.scrollTarget.clientWidth;

            $(this.scrollThumb).css({
                left: ((scrollX / clientWidth * 100)) + '%',
                width: (windowWidth / scrollWidth * 100) + '%'
            });
        });

    }

    $(() => {

        $('body').on('focus blur', '.input-group .form-control, .input-group .custom-select', function(event) {
            var group = $(this).closest('.input-group');
            console.log(group);
            if (event.type.match(/in/)) {
                group.addClass('input-group-focus');
            } else if (event.type.match(/out/)) {
                group.removeClass('input-group-focus');
            }
        });

        $('.scroll-slider').each(function(index, element) {
            $(element).scrollbar($(element).data('target'));
        });

        var lastScrollTop = 0,
            scrollTop,
            scrollDif,
            support = $(".support");

        live('scroll load', () => {
            if ($(window).scrollTop() > $('.navbar').outerHeight()) {
                $('.navbar').addClass('sticky');
            } else {
                $('.navbar').removeClass('sticky');
            }

            scrollTop = $(window).scrollTop();

            // if (scrollTop > lastScrollTop) {
            // 	// Going Down
            // 	support.addClass('show');

            // }else {
            // 	// Going Up
            // 	support.removeClass('show');
            // }


            lastScrollTop = scrollTop
        });

        listen('mouseenter', '.pricing-table', function() {
            $(this).addClass('pricing-table-special').siblings().removeClass('pricing-table-special');
        });

    });








    ///////////////////////////////// Adding logic for multiple upload /////////////////////////////////

    var selectedStaff = [];

    var bulkDeleteBtn = document.querySelector('#bulk-delete');
    var bulkDisableBtn = document.querySelector('#bulk-disable');
    var bulkSelectBtn = document.querySelector('#bulk-select');

    var selectItem = document.querySelectorAll('#select-tick');

    var selectItemArr = Array.from(selectItem);

    var addSelectedItemsToArray = function(staffID) {

        //add to array of selected staff members
        if (!selectedStaff.includes(staffID)) {
            selectedStaff.push(staffID);
        }

    }

    var removeSelectedItemFromArray = function(staffID) {

        if (selectedStaff.includes) {

            const remove = selectedStaff.filter(function(staff) {
                return staff !== staffID
            })

            selectedStaff = remove;

        }

    }

    const selectall = document.querySelector('.selectAll');
    if (selectall) {
        selectall.addEventListener('change', function(e) {

            if (e.target.checked) {

                selectItemArr.forEach(function(data) {

                    data.checked = true;
                    bulkDeleteBtn.style.opacity = 1;
                    bulkDisableBtn.style.opacity = 1;

                    //target the parent of the checkbox for uid
                    var uid = data.parentElement.parentElement.dataset.uid;

                    //add the uid for element to array;
                    addSelectedItemsToArray(uid)

                })

            } else {

                selectItemArr.forEach(function(data) {

                    data.checked = false;
                    bulkDeleteBtn.style.opacity = .3;
                    bulkDisableBtn.style.opacity = .3;

                    //target the parent of the checkbox for uid
                    var uid = data.parentElement.parentElement.dataset.uid;

                    //add the uid for element to array;
                    removeSelectedItemFromArray(uid)

                })

            }
        })

    }



    //----------------- UI Check if one Staff is Selected ---------------------

    selectItemArr.forEach(function(selectStaff) {

        selectStaff.addEventListener('change', function(e) {

            if (e.target.checked) {

                //target the parent of the checkbox for uid
                var uid = e.target.parentElement.parentElement.dataset.uid;

                //add the uid for element to array;
                addSelectedItemsToArray(uid)

            } else {

                //target the parent of the checkbox for uid
                var uid = e.target.parentElement.parentElement.dataset.uid;

                //add the uid for element to array;
                removeSelectedItemFromArray(uid)

            }

            //find any checkbox that is selected

            const checkbox = document.querySelector('#select-tick[type="checkbox"]:checked');

            if (checkbox !== null) {

                bulkDeleteBtn.style.opacity = 1;
                bulkDisableBtn.style.opacity = 1;

            } else {

                bulkDeleteBtn.style.opacity = .3;
                bulkDisableBtn.style.opacity = .3;

            }

            //console.log(selectedStaff)

        })

    })

    var revertState = function() {

        const checkbox = Array.from(document.querySelectorAll('#select-tick[type="checkbox"]:checked'))

        checkbox.forEach(function(e) {

            e.checked = false;
            document.querySelector('.bulk_actions').style.opacity = .3;
            document.querySelector('.bulkDis').style.opacity = .3;

        })

    }

    if (bulkDeleteBtn) {
        bulkDeleteBtn.addEventListener('click', function() {

            if (selectedStaff.length > 0) {

                var data = {
                    uid: selectedStaff,
                    type: 'delete'
                }
                console.log(data)
                sendToBack(data);
                revertState()

            }

        })
    }

if (bulkSelectBtn) {
    bulkSelectBtn.addEventListener('click', function() {

        if (selectedStaff.length > 0) {

            var data = {
                uid: selectedStaff,
                type: 'select'
            }
            sendToBack(data);
            revertState()
        }

    })
    
}



    //-------------- AJAX POST --------------
    var sendToBack = function(data) {
        var xhr = new XMLHttpRequest();
        xhr.open('POST', '{{ url("/hr/staff/delete") }}');

        xhr.setRequestHeader("Content-Type", "application/json");

        xhr.onload = function() {
            location.reload();
            //console.log('sent data successfully')
            //console.log(this.responseText);
        }
        xhr.send(JSON.stringify(data));
    }
</script>