
{{--@include('layouts.firebasepush')--}}

@include('layouts.startfcm')


@if(config('app.env') == "local")
    <script src="{{ asset('js/notify.js') }}"></script>
    <script type="text/javascript">
        <?php
        $success = session()->pull('success');
        $error = session()->pull('error');
        $warning = session()->pull('warning');

        if((isset($success) && !empty($success) && !is_bool($success)) || (isset($error) && !empty($error) && !is_bool($error)) || (isset($warning) && !empty($warning) && !is_bool($warning))){
        if($success != ''){
            $type = 'success';
            $msg = $success;
        } else {
            $type = 'info';
            if($error != '')
                $msg = $error;
            else
                $msg = $warning;
        }


        if($success != ''){
            $type = 'success';
            $msg = $success;
        }


        if($error != ''){
            $type = 'error';
            $msg = $error;
        }


        if($warning != ''){
            $type = 'warning';
            $msg = $warning;
        }
        ?>


        $.notify("<?php echo $msg; ?>", "<?php echo $type; ?>");
        <?php } ?>

    </script>
    @else

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script type="text/javascript">
    <?php
    $success = session()->pull('success');
    $error = session()->pull('error');
    $warning = session()->pull('warning');

    if((isset($success) && !empty($success) && !is_bool($success)) || (isset($error) && !empty($error) && !is_bool($error)) || (isset($warning) && !empty($warning) && !is_bool($warning))){
    if($success != ''){
        $name = 'Success!';
        $type = 'success';
        $msg = $success;
    } else {
        $type = 'info';
        if($error != '')
            $msg = $error;
        else
            $msg = $warning;
    }


    if($success != ''){
        $name = 'Success!';
        $type = 'success';
        $msg = $success;
    }


    if($error != ''){
        $name = 'Error!';
        $type = 'error';
        $msg = $error;
    }


    if($warning != ''){
        $name = 'Error!';
        $type = 'warning';
        $msg = $warning;
    }
    ?>

    Swal.fire({
        title: '',
        html: '{{ $msg }}',
        icon: '{{ $type }}'
    })
    <?php } ?>

</script>
    @endif


