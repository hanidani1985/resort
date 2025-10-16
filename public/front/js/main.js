$(document).ready(function() {
    $('#lightbox').hide();
    let images = [];
    $(".thumbnail-container img").each(function() {
        images.push($(this).attr("src"));
    });

    if (images.length > 0) {
        $("#mainImage").attr("src", images[0]);
        $(".thumbnail-container img").first().addClass("active");
    }

    let currentIndex = 0;
    let lightboxIndex = 0;  // Külön változó a lightboxhoz

    // Galéria főképének frissítése
    function updateMainImage(index) {
        $("#mainImage").attr("src", images[index]);
        let thumbnails = $(".thumbnail-container img");
        thumbnails.removeClass("active");
        thumbnails.eq(index).addClass("active");
        let container = $(".thumbnail-container");
        let thumb = thumbnails.eq(index);
        let scrollLeft = container.scrollLeft();
        let thumbPos = thumb.position().left + scrollLeft;
        let containerWidth = container.width();
        if (thumbPos < scrollLeft || thumbPos + thumb.width() > scrollLeft + containerWidth) {
            container.animate({ scrollLeft: thumbPos - containerWidth / 2 + thumb.width() / 2 }, 300);
        }
    }

    // Főkép léptetése galéria nyilakkal
    $(".nav-arrow.right").click(function() {
        currentIndex = (currentIndex + 1) % images.length;
        updateMainImage(currentIndex);
    });

    $(".nav-arrow.left").click(function() {
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        updateMainImage(currentIndex);
    });

    // Kattintásra főkép frissítése thumbnail lista képeivel
    $(document).on("click", ".thumbnail-container img", function() {
        currentIndex = $(this).index();
        updateMainImage(currentIndex);
    });

    // Thumbnail lista léptetése
    $(".thumb-nav.right").click(function() {
        let container = $(".thumbnail-container");
        let thumbnails = container.find("img");
        currentIndex = (currentIndex + 1) % images.length;
        updateMainImage(currentIndex);
    });

    $(".thumb-nav.left").click(function() {
        let container = $(".thumbnail-container");
        let thumbnails = container.find("img");
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        updateMainImage(currentIndex);
    });

    // Főkép kattintáskor lightbox megjelenítése
    $("#mainImage").click(function() {
        lightboxIndex = currentIndex;  // Lightbox index frissítése
        $("#lightboxImage").attr("src", $(this).attr("src"));
        $("#lightbox").fadeIn();
    });

    // Lightbox bezárása
    $(".close-btn").click(function() {
        $("#lightbox").fadeOut();
    });

    // Lightboxban történő léptetés, de nem változtatja meg a galéria állapotát
    $("#lightbox .nav-arrow.right").click(function() {
        console.log('lb ->');
        lightboxIndex = (lightboxIndex + 1) % images.length;
        $("#lightboxImage").attr("src", images[lightboxIndex]);
    });

    $("#lightbox .nav-arrow.left").click(function() {
        console.log('lb <-');
        lightboxIndex = (lightboxIndex - 1 + images.length) % images.length;
        $("#lightboxImage").attr("src", images[lightboxIndex]);
    });
});