# Kirby Plugin: MyLastFM

This plugin allows you to show recent tracks and albums for a Last.fm account on your Kirby site

## Update

From the 1st December 2026, holding a Last.fm API key will require a Last.fm Pro subscription. Creating a new key will require a Pro account, and existing keys without it will stop working until you subscribe.

https://support.last.fm/t/api-keys-will-require-pro-from-1st-december/121030

## Git submodule

```
git submodule add https://github.com/mirthe/kirby_mylastfm site/plugins/mylastfm
```

## Usage

Add your LastFM API key and username to your config

    'lastfm.apiKey'     => 'xxx',
    'lastfm.username'   => 'xxx',

Include one or more of the following snippets to display your recently played albums, tracks or favorite artists on a page

    <?php snippet('lastfm-albums-played'); ?>
    <?php snippet('lastfm-recenttracks'); ?>
    <?php snippet('lastfm-topartists'); ?>

Recently added a compact listing for my Now page, with an optional limit

    <?php snippet('lastfm-recenttracks-short', ['limit' => 3 ]) ?>

And an alternative version of this, using Wikipedia for band imgs. Handles ambiguity quite poorly, be warned.

    <?php snippet('lastfm-recenttracks-imgs', ['limit' => 3 ]) ?>

## Example 

### Albums played
<p><img src="example-albums.png" alt="Example albums"></p>

### Recent tracks
<p><img src="example-tracks.png" alt="Example tracks"></p>

### Top artists
<p><img src="example-artists.png" alt="Example artists"></p>

## Todo

- Add band photo to artist view, LastFM currently doesn't offer one
- Add translations for labels
- Offer as an official Kirby plugin
- Add sample SCSS to this readme
- Cleanup code
- Lots..
