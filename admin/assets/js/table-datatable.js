$(function () {
    "use strict";

    $('#example, #websiteSalesTable, #vendorSalesTable, #directSalesTable').DataTable({
        destroy: true,
        ordering: false,
        lengthChange: false,
        searching: false
    });
});