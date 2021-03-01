<script>
    var timer;
    var timerStart;
    var courseID = "@if(isset($course_id)){{ $course_id }}@endif";
    // var timeSpentOnSite = getTimeSpentOnSite();
    var timeSpentOnSite = getTimeSpentOnSite();

    function getTimeSpentOnSite(){
        // timeSpentOnSite = parseInt(localStorage.getItem('dlms_tspsite'));
        // timeSpentOnSite = parseInt(getCookie('cstrck'));
        // timeSpentOnSite = isNaN(timeSpentOnSite) ? 0 : timeSpentOnSite;
        // return timeSpentOnSite;




        allString = getCookie('cstrck');
        // console.log(allString + " allstring")

        if (allString === null) {
            return 0
        }
        commaString = allString.split(",");
        // timeSpent = commaString[0];

        timeSpentOnSite = parseInt(commaString[0]);
        timeSpentOnSite = isNaN(timeSpentOnSite) ? 0 : timeSpentOnSite;

        return Math.ceil(timeSpentOnSite);

        // timeSpentOnSite = timeSpent+(Date.now()-timerStart) / 1000;
    }

    function startCourseCounting(){
        timerStart = Date.now();
        // console.log(Date.now() + "jrjr")
        timer = setInterval(function(){
            // allString = getTimeSpentOnSite();
            // commaString = allString.split(",");
            // timeSpent = commaString[0];
            // timeSpentOnSite = timeSpent+(Date.now()-timerStart) / 1000;
            // console.log(getTimeSpentOnSite())
            timeSpentOnSite = getTimeSpentOnSite()+(Date.now()-timerStart) / 1000;

            // seconds = Math.ceil(timeSpentOnSite)
            seconds = parseInt(timeSpentOnSite);

            // setCookie('cstrck',timeSpentOnSite);
            // console.log(parseInt(timeSpentOnSite) + " timeSpentOnSite")
            // console.log(seconds + " seconds")
            setCookie('cstrck',seconds + "," + courseID);

            timerStart = parseInt(Date.now());

            // console.log("Course Cookie: " + seconds);
        },1000);
    }
    startCourseCounting();

    /* ---------- Stop the timer when the window/tab is inactive ---------- */

    var stopCountingWhenWindowIsInactive = true;

    if( stopCountingWhenWindowIsInactive ){

        if( typeof document.hidden !== "undefined" ){
            var hidden = "hidden",
                visibilityChange = "visibilitychange",
                visibilityState = "visibilityState";
        }else if ( typeof document.msHidden !== "undefined" ){
            var hidden = "msHidden",
                visibilityChange = "msvisibilitychange",
                visibilityState = "msVisibilityState";
        }
        var documentIsHidden = document[hidden];

        document.addEventListener(visibilityChange, function() {
            if(documentIsHidden != document[hidden]) {
                if( document[hidden] ){
                    // Window is inactive
                    clearInterval(timer);
                }else{
                    // Window is active
                    startCourseCounting();
                }
                documentIsHidden = document[hidden];
            }
        });
    }



    function setCookie(name,value,days) {
        var expires = "";
        if (days) {
            var date = new Date();
            date.setTime(date.getTime() + (days*24*60*60*1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "")  + expires + "; path=/";
    }
    function getCookie(name) {
        var nameEQ = name + "=";
        var ca = document.cookie.split(';');
        for(var i=0;i < ca.length;i++) {
            var c = ca[i];
            while (c.charAt(0)==' ') c = c.substring(1,c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
        }
        return null;
    }
    function eraseCookie(name) {
        document.cookie = name +'=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
    }
</script>
