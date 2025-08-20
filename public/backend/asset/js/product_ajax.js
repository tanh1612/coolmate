$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
});

// thêm ảnh sản phẩm
$("#file").on("change", () => {
    var formData = new FormData();
    var file = $("#file")[0].files[0];
    formData.append("file", file);
    $.ajax({
        url: "/upload",
        dataType: "json",
        method: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (result) {
            if (result.success === true) {
                html = '<img src="' + result.path + '" alt="">';
                $("#input-file-img").html(html);
                $("#input-file-img-hidden").val(result.path);
            }
        },
    });
});

// thêm nhiều ảnh sản phẩm
$("#files").on("change", () => {
    var formData = new FormData();
    var files = $("#files")[0].files;
    for (var i = 0; i < files.length; i++) {
        formData.append("files[]", files[i]);
    }
    $.ajax({
        url: "/uploads",
        dataType: "json",
        method: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (result) {
            if (result.success === true) {
                html = "";
                for (var i = 0; i < result.paths.length; i++) {
                    html +=
                        '<img src="' +
                        result.paths[i] +
                        '" alt=""><input type="hidden" value="' +
                        result.paths[i] +
                        '" name="images[]" class="product-images" />';
                    $("#input-file-imgs").html(html);
                }
            }
        },
    });
});

// xóa sản phẩm
function removeRow(product_id, url) {
    if (confirm("Bạn có chắc chắn muốn xóa sản phẩm này không?")) {
        $.ajax({
            url: url,
            data: { product_id },
            method: "GET",
            dataType: "JSON",
        });
    }
}
