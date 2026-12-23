<?php

namespace App\Models;

class PartnerLogo extends Content
{
    public const STYLES = ['upload' => 'Uploaded logo', 'dot' => 'Text with dot', 'ring' => 'Text with ring', 'caps' => 'Uppercase text',
        'orbit' => 'Orbital', 'peak' => 'North Peak', 'luma' => 'Luma', 'vale' => 'Vale & Co.', 'fold' => 'Foldway', 'tide' => 'Tidal', 'arch' => 'Archo', 'sprig' => 'Sprig'];

    public const PLACEMENTS = ['partners' => 'Partner carousel', 'stories' => 'Below client stories', 'both' => 'Both locations'];
}
