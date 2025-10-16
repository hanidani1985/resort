$(document).ready(function () {
    // **Fő kép feltöltése és megjelenítése**
    $("#main_image").change(function () {
        // Ha van régi fő kép, töröljük
        if (oldMainImage && this.files.length > 0) {
            $.ajax({
                url: window.location.origin+'/dashboard/ajax/housedata/img-delete',
                type: "POST",
                data: {
                    image: oldMainImage
                },
                success: function () {
                    console.log('Régi fő kép törölve');
                }
            });
        }
        else{
            $('#delMainImg').val(1);
        }

        let formData = new FormData();
        formData.append("image", this.files[0]);
        $.ajax({
            url: window.location.origin+'/dashboard/ajax/housedata/img-upload',
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                oldMainImage = response.temp_path; // A régi fő kép elmentése
                $("#main_image_path").val(response.temp_path);
                $("#main_image_preview").html(`<img src="${response.url}" class="img-thumbnail mx-auto">`);
            }
        });
    });

    // **Több kép feltöltése és megjelenítése**
    $("#additional_images").change(function () {
        let files = this.files;
        for (let i = 0; i < files.length; i++) {
            let formData = new FormData();
            formData.append("image", files[i]);

            $.ajax({
                url: window.location.origin+'/dashboard/ajax/housedata/img-upload',
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    let tempPath = response.temp_path;
                    tempFiles.push(tempPath);
                    $("#additional_images_paths").val(JSON.stringify(tempFiles));

                    let imgId = "img_" + tempPath.replace(/\W/g, ''); // Egyedi azonosító
                    $("#additional_preview").append(`
                        <div id="${imgId}" class="col-md-4 mb-3">
                            <img src="${response.url}" class="img-thumbnail mx-auto">
                            <button type="button" class="remove-image btn btn-danger rmv-btn" data-path="${tempPath}" data-id="${imgId}">X</button>
                        </div>
                    `);
                }
            });
        }
    });

    // **Törlés gomb működése**
    $(document).on("click", ".remove-image", function () {
        let tempPath = $(this).data("path");
        let imgId = $(this).data("id");

        // AJAX kérés a szerveren lévő ideiglenes fájl törlésére
        $.ajax({
            url: window.location.origin+'/dashboard/ajax/housedata/img-delete',
            type: "POST",
            data: {
                image: tempPath
            },
            success: function (response) {
                if(response == 1){
                    // Ha az adatbázisból jövő kép, akkor hozzáadjuk a deleted_images inputhoz
                    let deletedImagesInput = $("#deleted_images");
                    let deletedImages = deletedImagesInput.val() ? JSON.parse(deletedImagesInput.val()) : [];

                    if (!deletedImages.includes(tempPath)) {
                        deletedImages.push(tempPath);
                        deletedImagesInput.val(JSON.stringify(deletedImages));
                    }
                }
                else{
                    tempFiles = tempFiles.filter(item => item !== tempPath);
                    $("#additional_images_paths").val(JSON.stringify(tempFiles));
                }
                $("#" + imgId).remove();
            }
        });
    });
});