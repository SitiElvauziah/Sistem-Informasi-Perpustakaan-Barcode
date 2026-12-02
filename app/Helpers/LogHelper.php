<?php

namespace App\Helpers;

use App\Models\LogActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class LogHelper
{
    public static function record(string $subject, ?int $userId = null): void
    {
        LogActivity::create([
            'user_id' => $userId ?? (Auth::check() ? Auth::id() : null), //klaau true auth id nya masuk, kalau false dia null dan belum login nnti terdeteksi sebagai tamu
            'subject' => $subject, 
            'url' => Request::fullUrl(),
            'method' => Request::method(),
            'ip_address' => Request::ip(),
            'agent' => Request::header('user-agent'),
        ]);
    }
}