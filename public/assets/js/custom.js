var lastMapping = null;
$(".protectMe").click(function() {
    $.blockUI({ message: "<h1>Please Wait!</h1>" });
 });
$(".protectMeShort").click(function() {
    $.blockUI({ message: "<h1>Please Wait!</h1>" });
    setTimeout($.unblockUI, 3000);
 });
