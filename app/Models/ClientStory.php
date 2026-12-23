<?php

namespace App\Models;

class ClientStory extends Content
{
    public const VIDEO_PATTERN = '~^https://(?:(?:www\.|m\.)?youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([a-zA-Z0-9_-]{11})(?:[?&#].*)?$~';

    public function lightbox(): ?array
    {
        if (! preg_match(self::VIDEO_PATTERN, $this->video_url ?? '', $matches)) {
            return null;
        }
        $id = $matches[1];

        return ['items' => [[
            'type' => 'video', 'width' => 940, 'height' => 528,
            'url' => 'https://www.youtube.com/watch?v='.$id,
            'thumbnailUrl' => 'https://i.ytimg.com/vi/'.$id.'/hqdefault.jpg',
            'html' => '<iframe title="Client story" src="https://www.youtube-nocookie.com/embed/'.$id.'?autoplay=1" allow="autoplay; fullscreen" allowfullscreen></iframe>',
        ]], 'group' => ''];
    }
}
