<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSubmission extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'interest', 'listing', 'message', 'consented_at'];

    protected function casts(): array
    {
        return ['is_read' => 'boolean', 'consented_at' => 'datetime'];
    }

    public static function interests(): array
    {
        return [
            'general' => 'General enquiry',
            'audit' => 'Free Amazon listing audit',
            'call' => 'Book a call',
            ...collect(config('amazon.services'))->map(fn (array $service) => $service['title'])->all(),
        ];
    }
}
