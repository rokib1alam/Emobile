<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bkash extends Model
{
    use HasFactory;

    // Migration e table er naam 'bkashs' — Laravel default (bkashes) noy
    protected $table = 'bkashs';

    protected $fillable = ['sandbox', 'app_key', 'app_secret', 'username', 'password'];

    public static function updateBkash($request, Bkash $bkash)
    {
        // DB te save (app_secret ar password encrypted thakbe)
        $bkash->sandbox = $request->sandbox ? 1 : 0;
        $bkash->app_key = $request->app_key;
        $bkash->username = $request->username;

        // Secret/password khali rakhle ager tai thakbe
        if ($request->filled('app_secret')) {
            $bkash->app_secret = encrypt($request->app_secret);
        }
        if ($request->filled('password')) {
            $bkash->password = encrypt($request->password);
        }

        $bkash->save();
    }

    // Encrypted app_secret decrypt kore deya
    public function getAppSecretAttribute($value)
    {
        return $value ? decrypt($value) : null;
    }

    // Encrypted password decrypt kore deya
    public function getPasswordAttribute($value)
    {
        return $value ? decrypt($value) : null;
    }
}
