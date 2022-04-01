
<!DOCTYPE html>
<html lang="en">
<head>
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
    <script type="text/javascript" src="https://c.sproutvideo.com/player_api.js"></script>
{{--    <script type="text/javascript" src="assets/prettify.js"></script>--}}
{{--    <link rel="stylesheet" href="assets/bootstrap.min.css">--}}
{{--    <link rel="stylesheet" href="assets/prettify.css">--}}
    <script type="text/javascript">
        $(document).ready(function(){
            // prettyPrint();
            // create a new SV.Player instance for the video.
            // videoID: the id of the video from which you want to receive events and control.
            var player = new SV.Player({videoId: '709adcb31f19e5c6f8'});

            //Bind events for the buttons.
            $('#play').bind('click', function(e){
                player.play();
            });
            $('#pause').bind('click', function(e){
                player.pause();
            });
            $('#seek').bind('click', function(e){
                player.seek(50);
            });
            $('#toggleHD').bind('click', function(e){
                player.toggleHD();
            });
            $('#currentTime').bind('click', function(e){
                alert(player.getCurrentTime());
            });
            $('#setVolume').bind('click', function(e){
                player.setVolume(0.5);
            });
            $('#getVolume').bind('click', function(e){
                alert(player.getVolume());
            });
            $('#loaded').bind('click', function(e){
                alert(player.getPercentLoaded());
            });
            $('#duration').bind('click', function(e){
                alert(player.getDuration());
            });
            $('#email').bind('click', function(e){
                alert(player.getEmail());
            });
            $('#setPlaybackRate').bind('click', function(e){
                player.setPlaybackRate(0.5);
            });
            $('#getPlaybackRate').bind('click', function(e){
                alert(player.getPlaybackRate());
            });
            var events = ['ready', 'play', 'pause', 'loading', 'progress', 'completed', 'volume', 'rateChange'];

            for (var i = 0; i < events.length; i++) {
                player.bind(events[i], function(e) {
                    var count = parseInt($('#' + e.type + '_count').text());
                    $('#' + e.type + '_count').html(count + 1);
                    $('#' + e.type + '_data').html(JSON.stringify(e.data));
                });
            }
        });
    </script>
    <title>SproutVideo Javascript Player API Example</title>
</head>
<body style="margin-top: 30px">

<div class="container">
    <h1/>
    <h1><a href="/"><img src="https://sproutvideo.com/assets/marketing/logo-footer.png"/></a></h1>
    <section>
        <div class="page-header">
            <h1>About</h1>
        </div>
        <div class="row">
            <div class="span12 columns">
                <p>The <a href="https://sproutvideo.com">SproutVideo</a> Javascript Player API provides a way to both receive events and control the <a href="http://www.sproutvideo.com">SproutVideo</a> Player. You can see an example below or checkout the documentation <a href="https://sproutvideo.com/help/articles/27-javascript_player_api">here</a>.</p>
            </div>
        </div>
    </section>
    <section>
        <div class="page-header">
            <h1>Video</h1>
        </div>
        <div class="row">
            <div class="span12 columns">
                <div style="position:relative;height:0;padding-bottom:56.25%"><iframe class='sproutvideo-player' src='https://videos.sproutvideo.com/embed/709adcb31f19e5c6f8/cd8cf2e796aa69d3' style='position:absolute;width:100%;height:100%;left:0;top:0' frameborder='0' allowfullscreen></iframe></div>
            </div>
        </div>
    </section>
    <section>
        <div class="page-header">
            <h1>Methods</h1>
        </div>
        <div class="row">
            <div class="span12 columns">
                <div class="well">
                    <button class="btn  btn-primary" id="play">play()</button>
                    <button class="btn  btn-primary" id="pause">pause()</button>
                    <button class="btn  btn-primary" id="seek">seek(50)</button>
                    <button class="btn  btn-primary" id="currentTime">getCurrentTime()</button>
                    <button class="btn  btn-primary" id="setVolume">setVolume(.5)</button>
                    <button class="btn  btn-primary" id="getVolume">getVolume()</button>
                    <button class="btn  btn-primary" id="loaded">getPercentLoaded()</button>
                    <button class="btn  btn-primary" id="duration">getDuration()</button><br/><br/>
                    <button class="btn  btn-primary" id="email">getEmail()</button>
                    <button class="btn  btn-primary" id="setPlaybackRate">setPlaybackRate(.5)</button>
                    <button class="btn  btn-primary" id="getPlaybackRate">getPlaybackRate()</button>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="page-header">
            <h1>Events</h1>
        </div>
        <div class="row">
            <div class="span12 columns">
                <table class="table table-striped table-bordered table-condensed">
                    <thead>
                    <tr>
                        <th width="150"></th>
                        <th width="100">Count</th>
                        <th>Data</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <th align="right" class="green">Ready Event</th>
                        <td align="right" id="ready_count">0</td>
                        <td align="center" id="ready_data"></td>
                    </tr>
                    <tr>
                        <th align="right" class="blue">Play Event</th>
                        <td align="right" id="play_count">0</td>
                        <td align="center" id="play_data"></td>
                    </tr>
                    <tr>
                        <th align="right" class="yellow">Pause Event</th>
                        <td align="right" id="pause_count">0</td>
                        <td align="center "id="pause_data"></td>
                    </tr>
                    <tr>
                        <th align="right" class="red">Loading Event</th>
                        <td align="right" id="loading_count">0</td>
                        <td align="center" id="loading_data"></td>
                    </tr>
                    <tr>
                        <th align="right" class="orange">Progress Event</th>
                        <td align="right" id="progress_count">0</td>
                        <td align="center" id="progress_data"></td>
                    </tr>
                    <tr>
                        <th align="right" class="purple">Completed Event</th>
                        <td align="right" id="completed_count">0</td>
                        <td align="center" id="completed_data"></td>
                    </tr>
                    <tr>
                        <th align="right">Volume Event</th>
                        <td align="right" id="volume_count">0</td>
                        <td align="center" id="volume_data"></td>
                    </tr>
                    <tr>
                        <th align="right">RateChange Event</th>
                        <td align="right" id="rateChange_count">0</td>
                        <td align="center" id="rateChange_data"></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    <section>
        <div class="page-header">
            <h1>Code</h1>
        </div>
        <div class="row">
            <div class="span12 columns">
<pre class="prettyprint linenums">
$(document).ready(function(){
    // create a new SV.Player instance for the video.
    // videoID: the id of the video from which you want to receive events and control.
    var player = new SV.Player({videoId: '709adcb31f19e5c6f8'});

    //Bind events for the buttons.
    $('#play').bind('click', function(e){
        player.play();
    });
    $('#pause').bind('click', function(e){
        player.pause();
    });
    $('#seek').bind('click', function(e){
        player.seek(50);
    });
    $('#currentTime').bind('click', function(e){
        alert(player.getCurrentTime());
    });
    $('#setVolume').bind('click', function(e){
        player.setVolume(0.5);
    });
    $('#getVolume').bind('click', function(e){
        alert(player.getVolume());
    });
    $('#loaded').bind('click', function(e){
        alert(player.getPercentLoaded());
    });
    $('#duration').bind('click', function(e){
        alert(player.getDuration());
    });
    $('#email').bind('click', function(e){
        alert(player.getEmail());
    });
    $('#setPlaybackRate').bind('click', function(e){
        player.setPlaybackRate(0.5);
    });
    $('#getPlaybackRate').bind('click', function(e){
        alert(player.getPlaybackRate());
    });

    // Available events
    var events = ['ready', 'play', 'pause', 'loading', 'progress', 'completed', 'volume', 'rateChange'];

    // Bind all events
    for (var i = 0; i < events.length; i++) {
        player.bind(events[i], function(e) {
            var count = parseInt($('#' + e.type + '_count').text());
            $('#' + e.type + '_count').html(count + 1);
            $('#' + e.type + '_data').html(JSON.stringify(e.data));
        });
    }
});
</pre>
            </div>
        </div>
    </section>
</div>
</body>
</html>
