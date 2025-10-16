$(document).ready(function () {
    let tempFiles = (window.locationGallery && window.locationGallery.tempFiles) ? window.locationGallery.tempFiles : [];
    let deletedImages = (window.locationGallery && window.locationGallery.deleted) ? window.locationGallery.deleted : [];

    const galleryInput = $('#gallery_images');
    const deletedInput = $('#deleted_images');

    const updateInputs = () => {
        galleryInput.val(JSON.stringify(tempFiles));
        deletedInput.val(JSON.stringify(deletedImages));
    };

    updateInputs();

    $('#location_gallery').change(function () {
        const files = this.files;
        for (let i = 0; i < files.length; i++) {
            const formData = new FormData();
            formData.append('image', files[i]);

            $.ajax({
                url: window.location.origin + '/dashboard/ajax/housedata/img-upload',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    const tempPath = response.temp_path;
                    tempFiles.push(tempPath);
                    updateInputs();

                    const containerId = 'loc_temp_' + tempPath.replace(/\W/g, '');
                    $('#location_gallery_preview').append(`
                        <div class="col-md-3 mb-3" id="${containerId}">
                            <img src="${response.url}" class="img-thumbnail mx-auto">
                            <button type="button" class="btn btn-danger btn-sm remove-location-image" data-path="${tempPath}" data-target="${containerId}">Remove</button>
                        </div>
                    `);
                }
            });
        }

        // reset file input
        $(this).val('');
    });

    $(document).on('click', '.remove-location-image', function () {
        const path = $(this).data('path');
        const target = $(this).data('target');

        $.ajax({
            url: window.location.origin + '/dashboard/ajax/housedata/img-delete',
            type: 'POST',
            data: { image: path },
            success: function (response) {
                if (response == 1) {
                    if (!deletedImages.includes(path)) {
                        deletedImages.push(path);
                    }
                } else {
                    tempFiles = tempFiles.filter(item => item !== path);
                }
                updateInputs();
                $('#' + target).remove();
            }
        });
    });
});
