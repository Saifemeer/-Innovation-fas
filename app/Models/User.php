<?php

namespace App\Models;

use App\Notifications\VerifyEmail; // 👈 custom notification import
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, Notifiable, HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // 👈 Best Practice: Password ko cast kiya
    ];

    
    public function isAdmin()
{
    return $this->role === 'admin'; // ya jo column aap use karte ho
}

    public function sendEmailVerificationNotification()
    {
        $this->notify(new VerifyEmail); // 👈 ab tumhari custom wali chalegi
    }

    /**
     * Check if the user's email is verified.
     */
    public function hasVerifiedEmailAndActive()
    {
        // Is method ka naam 'AndActive' hai, par yeh sirf verification check kar raha hai.
        // Agar aap 'active' status bhi check karna chahte hain (jo database mein hona chahiye), 
        // toh us condition ko yahan add karein. Abhi sirf email verification check ho raha hai.
        return $this->email_verified_at !== null;
    }

}
