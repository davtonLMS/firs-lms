<script>
    $(function(){
        // bind change event to select
        $('.dynamic_select').on('change', function () {
            var url = $(this).val(); // get selected value
            if (url) { // require a URL
                window.location = url; // redirect
            }
            return false;
        });


        // Select Script
        $('.select2').select2({
            allowClear: true,
            width: '100%'
        });

    });
</script>
