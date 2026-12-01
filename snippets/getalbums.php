<?php 
     // period (Optional) : overall | 7day | 1month | 3month | 6month | 12month - The time period over which to retrieve top albums for.
    
    // TODO limit en period opnemen als option

     $apikey = option('mirthe.mylastfm.apiKey');
     $username = option('mirthe.mylastfm.username');
     $cacheSection = 'albums';
     $feedurl = "http://ws.audioscrobbler.com/2.0/?method=user.getTopAlbums&user=$username&api_key=$apikey&format=xml&period=7day&limit=30";
     $cache = kirby()->cache('mirthe.mylastfm');
     $cacheKey = 'lastfm-' . strtolower($username) . '-' . $cacheSection;
     $feeds = $cache->get($cacheKey);
     $force = isset($_GET['forcecache']);
     $rss = null;
 
     if ($feeds === null || $force) {
     // when file is not available, older than 10 minutes, or forced

         $previousFeeds = $feeds;
         $ch = curl_init();
         curl_setopt($ch, CURLOPT_URL, $feedurl);
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
         curl_setopt($ch, CURLOPT_USERAGENT, kirby()->site()->title());
         
         $feeds = curl_exec($ch);
         $error = curl_errno($ch);
         curl_close($ch);
         
         if ($feeds !== false && $error === 0 && $feeds !== '') {
             $rss = simplexml_load_string($feeds);
             if ($rss !== false && !isset($rss->error) && isset($rss->topalbums)) {
                 $cache->set($cacheKey, $feeds, 3600);
             }
         } else {
             $feeds = $previousFeeds;
         }
     }

     if ($feeds === null) {
         $feeds = '';
     }

    if ($rss === null) {
        $rss = simplexml_load_string($feeds);
    }

    if ($rss === false) {
        $lastfmError = 'Last.fm kon geen geldige reactie teruggeven.';
        $rss = new SimpleXMLElement('<lfm/>');
    } elseif (isset($rss->error)) {
        $apiError = trim((string)$rss->error);
        $isProError = (int)$rss->error['code'] === 10 || preg_match('/\bpro\b/i', $apiError) === 1;
        if ($isProError) {
            $lastfmError = 'Last.fm vereist een actief Pro-abonnement voor deze API-aanroep. Controleer of het account achter de API-key Pro heeft en of de API-key klopt.';
        } else {
            $lastfmError = 'Last.fm API-fout: ' . ($apiError !== '' ? $apiError : 'onbekende fout.');
        }
        $rss = new SimpleXMLElement('<lfm/>');
    } elseif (!isset($rss->topalbums)) {
        $lastfmError = 'Last.fm gaf een onverwachte reactie terug.';
        $rss = new SimpleXMLElement('<lfm/>');
    }

    if (isset($lastfmError)) {
        echo '<p><em>' . esc($lastfmError) . '</em>';
        if (isset($isProError) && $isProError) {
            echo ' <a href="https://www.last.fm/pro">Meer informatie over Last.fm Pro</a>';
        }
        echo '</p>';
    }
?>