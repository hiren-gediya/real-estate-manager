jQuery(document).ready(function ($) {
    let frame;

    $('#rem-gallery-upload').on('click', function (e) {
        e.preventDefault();

        if (frame) {
            frame.open();
            return;
        }

        frame = wp.media({
            title: 'Select or Upload Images',
            button: { text: 'Use these images' },
            multiple: true
        });

        frame.on('select', function () {
            const attachments = frame.state().get('selection').toArray();
            let html = '';

            attachments.forEach(file => {
                const id = file.id;
                const url = file.attributes.sizes.thumbnail.url;

                html += `
                    <div class="rem-gallery-item" style="display:inline-block;margin:5px;">
                        <img src="${url}" width="80" />
                        <input type="hidden" name="rem_gallery[]" value="${id}" />
                    </div>
                `;
            });

            $('#rem-gallery-container').append(html);
        });

        frame.open();
    });

    $('#rem-gallery-clear').on('click', function () {
        $('#rem-gallery-container').empty();
    });

    $('#add-amenity').on('click', function () {
        $('#rem-amenities-wrapper').append('<p><input type="text" name="rem_amenities[]" style="width:450px;"> <button type="button" class="button remove-amenity">Remove</button></p>');
    });
    $(document).on('click', '.remove-amenity', function () {
        $(this).parent().remove();
    });
    $('#add-location').on('click', function () {
        $('#rem-locations-wrapper').append('<p><input type="text" name="rem_locations[]" style="width:450px;"> <button type="button" class="button remove-location">Remove</button></p>');
    });
    $(document).on('click', '.remove-location', function () {
        $(this).parent().remove();
    });

    $('#add-highlights').on('click', function () {
        $('#rem-highlights-wrapper').append('<p><input type="text" name="rem_highlights[]" style="width:450px;"> <button type="button" class="button remove-highlights">Remove</button></p>');
    });
    $(document).on('click', '.remove-highlights', function () {
        $(this).parent().remove();
    });

     $('#add-agent-number').on('click', function () {
        $('#rem-agent-number-wrapper').append('<p><input type="text" name="rem_agent_number[]" style="width:150px;"> <button type="button" class="button remove-agent-number">Remove</button></p>');
    });
    $(document).on('click', '.remove-agent-number', function () {
        $(this).parent().remove();
    });
    
});
function remRemoveFloorPlan(button) {
    if (confirm("Are you sure you want to remove the floor plan?")) {
        var container = button.parentNode;
        container.style.display = "none";
        var hiddenInput = container.querySelector(".rem-remove-floor-plan");
        if (hiddenInput) {
            hiddenInput.value = "1";
        }
    }
}

function remRemoveGalleryItem(button) {
    if (confirm("Are you sure you want to remove this image?")) {
        var container = button.parentNode;
        container.style.display = "none";
        var hiddenInput = container.querySelector("input[name=\"rem_gallery[]\"]");
        if (hiddenInput) {
            hiddenInput.remove(); // Remove the input element entirely
        }
    }
}

