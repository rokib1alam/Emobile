<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Str;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $guard = 'admin';

    protected $fillable = [
        'name',
        'email',
        'password',
        'remember_token',
        'mobile_number',
        'gender',
        'religion',
        'blood_group',
        'image', // changed from profile_picture to image
        'is_approved', // Admin is not approved by default
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Handle the image upload and resizing
    private static function uploadImage($request)
    {
        $image = $request->file('image'); // Changed from profile_picture to image
        if ($image) {
            $imageName = time() . '_' . Str::random(8) . '.' . $image->getClientOriginalExtension(); // Unique image name
            // বাকি সব upload (product/brand/category) যেমন relative "upload/..."
            // folder-এ যায়, profile image-ও সেখানেই যাবে। আগে
            // public_path("uploads/profile_pictures/") ব্যবহার হতো — এই
            // hosting-এ app folder (emobile-app) আর web root (public_html)
            // আলাদা, তাই ছবি app-এর ভেতরে জমা হলেও browser সেটা পেত না,
            // image change হয়েছে বলে দেখাত না।
            $directory = "upload/profile_pictures/";
            if (!file_exists($directory)) {
                mkdir($directory, 0777, true);
            }
            $image->move($directory, $imageName);

            // Resize the image using Intervention Image

            $imageManager = new ImageManager(new Driver());
            $image = $imageManager->read($directory . $imageName); // Using read() method to load the image
            $image->resize(300, 300); // Resize to required dimensions
            $image->save($directory . $imageName); // Save the resized image

            return $directory . $imageName; // Return the path to the image
        }
        return null;
    }

    // Create a new Admin entry with image
    public static function newAdmin($request)
    {
        $imageUrl = $request->file('image') ? self::uploadImage($request) : null;

        $admin = new self();
        $admin->fill([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'remember_token' => Str::random(60),
            'mobile_number' => $request->mobile_number,
            'gender' => $request->gender,
            'religion' => $request->religion,
            'blood_group' => $request->blood_group,
            'image' => $imageUrl,
            'is_approved' => null,  // You can directly set 'is_approved' here if needed
        ]);
        $admin->save();
        return $admin;
    }
    public static function updateAdmin($request, $id)
    {
        $admin = self::findOrFail($id);

        // Check if a new image is uploaded
        if ($request->hasFile('image')) {
            if ($admin->image && file_exists($admin->image)) {
                unlink($admin->image); // Delete old image
            } elseif ($admin->image && file_exists(public_path($admin->image))) {
                unlink(public_path($admin->image)); // আগের ভুল জায়গায় থাকলে সেখান থেকে মুছবে
            }
            $admin->image = self::uploadImage($request);
        }

        $admin->fill([
            'name' => $request->name,
            'email' => $request->email,
            'mobile_number' => $request->mobile_number,
            'gender' => $request->gender,
            'religion' => $request->religion,
            'blood_group' => $request->blood_group,
        ]);

        // is_approved শুধু তখনই বদলাবে যখন ফর্মে সেটা পাঠানো হয়েছে —
        // নাহলে আগের মানই থাকবে। আগে ফর্মে is_approved না থাকায় প্রতিবার
        // প্রোফাইল/পাসওয়ার্ড বদলালে is_approved null হয়ে যেত, আর লগইনে
        // "অ্যাকাউন্ট অনুমোদিত নয়" আসত — ডাটাবেজে গিয়ে ১ করতে হতো।

        // is_approved শুধু তখনই বদলাবে যখন ফর্মে সেটা পাঠানো হয়েছে —
        // নাহলে আগের মানই থাকবে। আগে ফর্মে is_approved না থাকায় প্রতিবার
        // প্রোফাইল/পাসওয়ার্ড বদলালে is_approved null হয়ে যেত, আর লগইনে
        // "অ্যাকাউন্ট অনুমোদিত নয়" আসত — ডাটাবেজে গিয়ে ১ করতে হতো।
        if ($request->has('is_approved')) {
            $admin->is_approved = $request->is_approved;
        }

        // Optional: Update password if provided
        if ($request->filled('password')) {
            $admin->password = bcrypt($request->password);
        }

        $admin->save();

        return $admin;
    }

}

