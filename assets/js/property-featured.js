jQuery(document).ready(function($){
    $(document).on('click', '.toggle-featured', function(e){
        e.preventDefault();
        let el = $(this);
        let post_id = el.data('id');

        $.post(propertyFeatured.ajax_url, {
            action: 'toggle_featured',
            nonce: propertyFeatured.nonce,
            post_id: post_id
        }, function(response){
            if(response.success){
                el.text(response.data.featured ? '⭐' : '☆');
            }
        });
    });

    $('.rem-color-field').wpColorPicker();
});

