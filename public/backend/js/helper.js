function submitForm(formId, successCallback, url = null, errorCallback = null) {
    let submitAction = null;

    $(`${formId} button[type="submit"]`).on("click", function () {
        submitAction = $(this).val();
    });

    $(formId).on("submit", function (e) {
        e.preventDefault();

        const $form = $(this);

        // ✅ Validate toàn bộ form dùng formValidator
        if (
            typeof formValidator !== "undefined" &&
            typeof formValidator.validate === "function"
        ) {
            if (!formValidator.validate()) {
                $btn.prop("disabled", false).html(originalText);
                return;
            }
        }

        // ✅ Cập nhật dữ liệu từ CKEditor nếu có
        if (typeof CKEDITOR !== "undefined") {
            for (const instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
            }
        }

        const formData = new FormData(this);

        // ✅ Xóa dấu chấm trong các input có class `format-price`
        $form.find(".format-price").each(function () {
            const name = $(this).attr("name");
            if (!name) return; // bỏ qua nếu không có name
            const raw = $(this).val().replace(/\./g, "");
            formData.set(name, raw); // Ghi đè vào FormData
        });

        $.ajax({
            url: url || window.location.href,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: () => {
                $("#loadingOverlay").show();
            },
            success: function (response) {
                if (typeof successCallback === "function") {
                    successCallback(response, $form);
                }
            },
            error: function (xhr) {
                if (
                    xhr.status === 403 &&
                    xhr.getResponseHeader("Content-Type")?.includes("text/html")
                ) {
                    document.open();
                    document.write(xhr.responseText);
                    document.close();
                    return;
                }

                if (typeof errorCallback === "function") {
                    errorCallback(xhr);
                }

                datgin?.error(
                    xhr.responseJSON?.message ||
                        "Đã có lỗi xảy ra, vui lòng thử lại sau!"
                );
            },
            complete: function () {
                $("#loadingOverlay").hide();
            },
        });
    });
}

function previewImage(event, imgId) {
    const file = event.target.files[0];
    const reader = new FileReader();
    reader.onload = function () {
        const imgElement = document.getElementById(imgId);
        imgElement.src = reader.result;
    };
    if (file) {
        reader.readAsDataURL(file);
    }
}

function debounce(fn, delay = 500) {
    let timer;
    return function (...args) {
        clearTimeout(timer);
        timer = setTimeout(() => fn.apply(this, args), delay);
    };
}

function togglePassword(inputId, iconElement) {
    const input = document.getElementById(inputId);
    const icon = iconElement.querySelector("i");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    } else {
        input.type = "password";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    }
}

function generateKey(length = 6) {
    var chars =
        "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
    var key = "";
    for (var i = 0; i < length; i++) {
        key += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    return key;
}

function initBulkDelete(url, callback = null) {
    const $deleteBtn = $("#btnDeleteSelected");

    $deleteBtn.on("click", function () {
        const selectedIds = $(".checkboxItem:checked")
            .map(function () {
                return $(this).val();
            })
            .get();

        if (selectedIds.length === 0) {
            datgin.warning("Vui lòng chọn ít nhất một bản ghi để xóa.");
            return;
        }

        if (!confirm("Bạn có chắc muốn xóa các bản ghi đã chọn?")) return;

        $.ajax({
            url: url,
            method: "DELETE", // hoặc "POST" nếu route backend là post
            data: {
                ids: selectedIds,
            },
            success: function (res) {
                datgin.success(res.message || "Xóa thành công!");
                if (typeof callback === "function") {
                    callback();
                }
            },
            error: function (err) {
                datgin.error(
                    "Lỗi khi xóa: " +
                        (err.responseJSON?.message || err.responseText)
                );
            },
        });
    });
}
