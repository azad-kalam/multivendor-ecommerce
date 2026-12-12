$(document).ready(function () {
    $(".searchable_select").select2({
        placeholder: "Search and select an option",
        allowClear: true,
        width: "100%",
        closeOnSelect: true,
        selectOnClose: false,
        tags: false,
        // multiple: false,
        minimumResultsForSearch: 0,
    });
});
