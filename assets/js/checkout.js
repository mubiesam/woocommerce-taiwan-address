jQuery(function ($) {

    $('select[name="billing_state"]').change(function () {

        $('body').trigger('update_checkout');

    });

});