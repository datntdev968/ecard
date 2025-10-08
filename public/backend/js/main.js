$(function () {
    const $deleteBtn = $("#btnDeleteSelected");

    // Hàm kiểm tra và hiển thị nút xóa nhiều
    function toggleDeleteButton() {
        const checkedCount = $(".checkboxItem:checked").length;
        if (checkedCount > 0) {
            $deleteBtn.removeClass("d-none");
        } else {
            $deleteBtn.addClass("d-none");
        }
    }

    // Check all
    $(document).on("change", "#checkAll", function () {
        const isChecked = $(this).prop("checked");
        $(".checkboxItem").prop("checked", isChecked);
        toggleDeleteButton();
    });

    // Check từng checkbox
    $(document).on("change", ".checkboxItem", function () {
        const total = $(".checkboxItem").length;
        const checked = $(".checkboxItem:checked").length;
        $("#checkAll").prop("checked", total === checked);
        toggleDeleteButton();
    });

});
