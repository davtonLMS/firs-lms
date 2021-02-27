<script>
    var timer;
    var timerStart;
    // var timeSpentOnSite = getTimeSpentOnSite();
    var timeSpentOnSiteCookie = getTimeSpentOnSiteCookie();

    // function getTimeSpentOnSite(){
    //     timeSpentOnSite = parseInt(localStorage.getItem('dlms_tspsite'));
    //     // timeSpentOnSite = parseInt(getCookie('dlms_tspsite'));
    //     timeSpentOnSite = isNaN(timeSpentOnSite) ? 0 : timeSpentOnSite;
    //     return timeSpentOnSite;
    // }

    function getTimeSpentOnSiteCookie(){
        // timeSpentOnSite = parseInt(localStorage.getItem('dlms_tspsite'));
        timeSpentOnSiteCookie = parseInt(getCookie('dlms_tspsite'));
        timeSpentOnSiteCookie = isNaN(timeSpentOnSiteCookie) ? 0 : timeSpentOnSiteCookie;
        return timeSpentOnSiteCookie;
    }

    function startCounting(){
        timerStart = Date.now();
        timer = setInterval(function(){
            // timeSpentOnSite = getTimeSpentOnSite()+(Date.now()-timerStart) / 1000;
            timeSpentOnSiteCookie = getTimeSpentOnSiteCookie()+(Date.now()-timerStart) / 1000;

            // seconds = parseInt(timeSpentOnSite);
            secondsCookie = parseInt(timeSpentOnSiteCookie);

            // localStorage.setItem('dlms_tspsite',timeSpentOnSite);
            setCookie('dlms_tspsite',timeSpentOnSiteCookie);

            timerStart = parseInt(Date.now());

            // console.log("Local Storage: " + seconds);
            // console.log("Cookie: " + secondsCookie);
        },1000);
    }
    startCounting();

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
                    startCounting();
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
