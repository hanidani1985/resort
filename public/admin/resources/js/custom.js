$(document).ready(function(){
    $.ajaxSetup({
        headers: {'X-CSRF-Token':$('meta[name=_token]').attr('content')}
    });

    $(document.body).on("keyup",".select2-search__field",function(){
        $(this).val($(this).val().replace(/[ö,ő]/g, "0"));
    });

    $('.notEnter').on('keyup keypress', function(e) {
        var keyCode = e.keyCode || e.which;
        if (keyCode === 13) {
            if ( $("*:focus").is("textarea") ) return;
            else{
                e.preventDefault();
                return false;
            }
        }
    });

    /*
    $(".datetime-picker")[0] && $(".datetime-picker").flatpickr({defaultDate: $(this).data('old'), minDate: 'today', enableTime: !0, time_24hr: true, nextArrow: '<i class="zwicon-arrow-right" />', prevArrow: '<i class="zwicon-arrow-left" />' });
    */

    /** DateTime Picker */
    /*
    $('.form_datetime').datetimepicker({
        language:  'hu',
        weekStart: 1,
        todayBtn:  1,
        autoclose: 1,
        todayHighlight: 1,
        startView: 2,
        forceParse: 0,
        showMeridian: 1
    });
    */
});

/********************** /
/** User Theme Change **/
/********************* */
$('.theme_change').click(function(){
    var data = {
        'theme_id' : $(this).data('sa-value')
    }
    $.ajax({
        url: window.location.origin+'/dashboard/ajax/theme-change',
        type: 'POST',
        data: data,
        success: function (response){
            //console.log(response)
        }
    })
});

/****************** /
/** Modal buttons **/
/***************** */
$('.quick-btn').click(function(){
    $.ajax({
        url: $(this).data('url'),
        type: $(this).data('type'),
        success: function (response) {
            $('#quick-content').html(response);
            $('#quick-center-modal').modal({
                backdrop: 'static',
                keyboard: false
            }).modal('show');

            if($('.date-picker')[0]) {
                $('.date-picker').flatpickr({
                    enableTime: false,
                    nextArrow: '<i class="zwicon-arrow-right" />',
                    prevArrow: '<i class="zwicon-arrow-left" />'
                });
            }
        }
    })
});

/***************************** /
/** Guest checkout functions **/
/**************************** */
function addCheckoutIncome(){
    var serviceIn = parseInt($('#serviceIn').val());
    var data = {
        'row_id' : serviceIn
    }
    $.ajax({
        url: window.location.origin+'/dashboard/ajax/get-reservation-checkout-incomerow',
        type: 'POST',
        data: data,
        success: function (response) {
            $('#CheckOutIncomes').append(response);
            serviceIn += 1;
            $('#serviceIn').val(serviceIn)
        }
    })

    //
}
function removeCheckoutIncome(id){
    $('#incomeRowId-'+id).remove();
}


/*************** /
/***NOT USED *** /
/*************** /
 /** Modal buttons */
$('.delete-btn').click(function(){
    $.ajax({
        url: $(this).data('url'),
        type: $(this).data('type'),
        success: function (response) {
            $('#delete-content').html(response);
            $('#delete-center-modal').modal('show');
        }
    })
});

function jsDeleteAlert(){
    if(confirm("Valóban törölni szeretnéd?")){
        return true;
    }
    else{
        return false;
    }
}

/** Uploaded image delete **/
$('.image-del').click(function(){
    var image = $(this).data('image');
    var imageid = $(this).data('imageid');
    $('#img-'+imageid).remove();
    $('#editform').prepend('<input type="hidden" name="removeimages[]" value="'+image+'" />');
    console.log(image +'|'+ imageid)
});
