$(document).ready(() => {
    // PANG MAIN
    $("#main").load("portalSurveys.php #availableSurveys");

});

$(document).on('click', '.surveys', function (e) {
    e.preventDefault();
    const targetUrl = $(this).data('url');

    $('#main').load(targetUrl, function () {
        $('#main').fadeIn();
    });
});

$(document).ready(() => {
    // Load surveys on initial page load
    $("#main").load("portalSurveys.php #availableSurveys");

    // Navbar link: Surveys
    $("#dashboard").on('click', function () {
        $("#main").fadeOut(200, function () {
            $("#main").load("portalSurveys.php #availableSurveys", function () {
                $("#main").fadeIn();
            });
        });
    });

    // Navbar link: Surveys
    $("#logout").click(() => {
        $.ajax({
            url: "login.php",
        }).done((response) => {
            $("body").load("login.php");
        });
    });

    // Navbar link: History
    $("#accounts").on('click', function () {
        $("#main").fadeOut(200, function () {
            $("#main").load("PortalHistory.php #availableHistory", function () {
                $("#main").fadeIn();
            });
        });
    });

    // Click on survey rows inside dynamically loaded History table
    $(document).on('click', '.surveyRow', function () {
        const surveyID = $(this).data('id');
        const url = `viewSurvey.php?id=${surveyID}`;
        $('#main').fadeOut(200, function () {
            $('#main').load(url, function () {
                $('#main').fadeIn();
            });
        });
    });
});






