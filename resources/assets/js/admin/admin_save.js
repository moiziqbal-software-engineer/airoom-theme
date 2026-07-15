import * as jQuery from "jquery";

jQuery('.airoom-save button').on('mouseover', function(){

    let $this = jQuery(this),
        type = $this.attr('class'),
        parent = $this.parents('.airoom-save');

    switch( type ){
        case 'save':

            parent.addClass('save-color');

            break;
        case 'reset':

            parent.addClass('reset-color');

            break;
    }

}).on('mouseleave', function(){

    let $this = jQuery(this),
        type = $this.attr('class'),
        parent = $this.parents('.airoom-save');

    switch( type ){
        case 'save':

            parent.removeClass('save-color');

            break;
        case 'reset':

            parent.removeClass('reset-color');

            break;
    }

});




//Checks to make sure that the font value is assigned;
function fontValueCheck(){
    let error = 0;
    jQuery('.airoom-font_family').each(function() {
        let value = jQuery(this).val();

        if(value != 'default'){
            let fontOption = jQuery(this).data('send'), fontWeight = jQuery('select[data-receive="'+fontOption+'"]').val();

            if(typeof fontWeight === 'undefined' || fontWeight === null ){
                jQuery('select[data-receive="'+fontOption+'"]').prev('label').css('color', '#ff0000');
                error++;
            }else{
                jQuery('select[data-receive="'+fontOption+'"]').prev('label').removeAttr('style');
            }
        }
    });

    if(error != 0){
        return false;
    }else{

        return true;
    }

}


//Save options
jQuery('#airoom-control').on('submit',function(){

    if(typeof window.tinyMCE != 'undefined') {
        window.tinyMCE.triggerSave();
    }

    jQuery('.save-control').addClass('saving');

    let data = jQuery(this).serializeArray(),
        info = {

            action : 'save_airoom',

            info : data

        }, fontCheck = fontValueCheck();

    if(fontCheck){
        if(jQuery('.need-save').is(':visible')){
            jQuery('.need-save').fadeOut(300);
        }

        window.onbeforeunload = null;

        jQuery.post('admin-ajax.php', info, function( e ){

            if(e == 'success') {
                jQuery('.save-control .save-message').text('Saved!');

                setInterval(function(){
                    jQuery('.save-control').removeClass('saving');
                }, 2500);
            }

        });
    }else{

        jQuery('a[data-content="#typography"]').trigger('click');

    }

    return false;

});
