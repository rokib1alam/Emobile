<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Steadfast extends Model
{
    use HasFactory;

    protected $table = 'steadfasts';

    protected $fillable = ['is_testing', 'api_key', 'secret_key'];

    public static function updateSteadfast($request, Steadfast $steadfast)
    {
        // DB te save (secret_key encrypted thakbe)
        $steadfast->is_testing = $request->is_testing ? 1 : 0;
        $steadfast->api_key = $request->api_key;

        // Secret key khali rakhle ager tai thakbe
        if ($request->filled('secret_key')) {
            $steadfast->secret_key = encrypt($request->secret_key);
        }

        $steadfast->save();
    }

    // Encrypted secret_key decrypt kore deya
    public function getSecretKeyAttribute($value)
    {
        return $value ? decrypt($value) : null;
    }
}
