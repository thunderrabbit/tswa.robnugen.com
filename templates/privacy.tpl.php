<div class="tswa-public">
    <p class="TswaEyebrow">TSWA · Two Skies Weather App</p>
    <h1>Privacy Policy</h1>
    <p class="TswaMuted">For the TSWA Android app (com.robnugen.tswa)
       and this website. Effective 23 December 2026.</p>

    <div class="TswaPanel">
        <h2>The short version</h2>
        <p><strong>The developer collects nothing.</strong> There is no account, no
           advertising, no analytics, and no TSWA server receiving your data. To fetch
           weather, the app sends the place you chose (its coordinates, or the name
           you searched for) to Open-Meteo, a third-party weather service, which keeps
           its logs for up to 90 days. That is the whole story. The details below
           exist because app stores like details.</p>
    </div>

    <h2>What the app sends, and to whom</h2>
    <p>To show a forecast, TSWA sends the latitude and longitude of the place you
       chose to Open-Meteo's forecast API (api.open-meteo.com) over HTTPS. If you
       search for a place by name, the text you type goes to Open-Meteo's geocoding
       API so it can find the place. Open-Meteo is a free, open weather service;
       their handling of requests is covered by
       <a href="https://open-meteo.com/en/terms">Open-Meteo's terms</a>.
       Open-Meteo keeps request logs, including those coordinates and search
       text, for up to 90 days and then deletes them.</p>
    <p>Nothing is sent to the developer. TSWA has no backend server of its own.</p>

    <h2>Location</h2>
    <p>Location is optional. If you use the current-location feature and grant
       permission, Android gives the app your approximate (coarse) location, and the
       app uses those coordinates only to request your local forecast from
       Open-Meteo. It keeps them on your phone with that forecast, and in your
       saved places if you choose to save the place. It does not send them
       anywhere else, apart from the Android backup described below. If you deny the permission, everything else still works — pick a place
       by search instead.</p>

    <h2>What the app keeps on your phone</h2>
    <p>Your saved places, the temperature scales you chose, the last forecast
       and the place it was for, and which page you left open are stored on
       your phone, so the app reopens the way you left it. If you have Android
       backup switched on, Google may keep a copy of this in your own Google
       account, so your places can follow you to a new phone. Uninstalling the
       app removes it from the phone. The developer never sees any of it.</p>

    <h2>This website</h2>
    <p>The converter demo on this site's home page can use your location the
       same way the app does. If you tap "Use my location", your browser asks
       your permission and gives the page your approximate coordinates; the
       page sends them to Open-Meteo to fetch your local temperature, exactly
       as the app does. If you would rather not, you can choose a place by
       name instead. Whichever place you choose is stored in your browser
       (local storage) so the demo starts there next time. This website's
       server receives and stores none of it.</p>

    <h2>What is collected, and by whom</h2>
    <p>The developer collects, stores, and sells nothing. Apart from your own
       Android backup, the only data that leaves your phone is what the app
       sends to Open-Meteo, described above: your approximate location if you
       use it, and the place names you search for. The app sends them only so
       Open-Meteo can answer the request; neither the app nor the developer
       uses them for advertising or profiling. The app contains no third-party
       software development kits, no trackers, and no advertising
       libraries.</p>

    <h2>Children</h2>
    <p>The TSWA app is meant for adults (18 and over) and is not directed at
       children. The developer collects no data from anyone, including
       children.</p>

    <h2>Changes</h2>
    <p>If a future version of TSWA ever changes any of this, this page will be
       updated first, with a new effective date, before that version ships.</p>

    <h2>Contact</h2>
    <p>Questions about this policy or the app: email
       <a href="mailto:tswa.app@robnugen.com">tswa.app@robnugen.com</a>, or open
       an issue at
       <a href="https://github.com/thunderrabbit/TSWA/issues">github.com/thunderrabbit/TSWA/issues</a>.
       Developer: Rob Nugen, Australia.</p>

    <?php include __DIR__ . '/partials/tswa_footer.tpl.php'; ?>
</div>
