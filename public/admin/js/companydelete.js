let csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
// When any individual checkbox is clicked
$('.selectCompany').on('change', function () {
    toggleDeleteButton();
});

// When "Select All" checkbox is clicked
$('#selectAll').on('change', function () {
    let isChecked = $(this).is(':checked');
    $('.selectCompany').prop('checked', isChecked);
    toggleDeleteButton();
});

// Toggle Delete Button visibility
function toggleDeleteButton() {

    if ($('.selectCompany:checked').length > 0) {
        $('#deleteAll').show();
    } else {
        $('#deleteAll').hide();
    }
}

// On Delete Button click, get all selected company IDs
$('#deleteAll').on('click', function () {
    let selectedIds = [];
    $('.selectCompany:checked').each(function () {
        selectedIds.push($(this).data('id'));
    });
    console.log(selectedIds); 
    $.ajax({
        url: 'company/delete-multi', 
        method: 'POST',
        data: {
            ids: selectedIds,
            _token: csrfToken  
        },
        success: function () {
            Swal.fire({
                title: 'Success!',
                text: 'Company deleted successfully',
                icon: 'success'
            })
            // console.log("Success ful");
            location.reload();
            
        },
        error: function () {
            Swal.fire({
                title: 'Error!',
                text: 'An error occured while processing request! Please try again',
                icon: 'error'
            })
        }
    });
});