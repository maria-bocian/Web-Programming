$(function() {
    $("#generateBtn").click(function() {
       const inputnr=$("#numbers").val();
       const num=inputnr.split(",").map(x=>Number(x));
        $("#chart").empty();
        const max = Math.max(...num);

         for (let i = 0; i < num.length; i++) {
            const inaltime = (num[i] / max) * 300;
            $("#chart").append("<div class='bar'></div>");
            const bara = $("#chart .bar:last");
            setTimeout(function() {
                  upsideDown = 180;
                  bara.css("transform", "state(rotate(" + upsideDown + "deg))");
                  bara.css("height", inaltime + "px")
            }, 70*i+50);
         }

    });
});