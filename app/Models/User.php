<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Crypt;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * Added mail_username, mail_password_encrypted, mail_enabled
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'mail_username',
        'mail_password_encrypted',
        'mail_enabled',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'mail_password_encrypted',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'mail_enabled' => 'boolean',
    ];

    /**
     * Store encrypted mail password when assigned.
     * Usage: $user->mail_password_encrypted = 'plain_password';
     */
    public function setMailPasswordEncryptedAttribute($value)
    {
        if (!$value) {
            $this->attributes['mail_password_encrypted'] = null;
            return;
        }
        
        // Only encrypt if not already encrypted
        try {
            Crypt::decryptString($value);
            // Already encrypted
            $this->attributes['mail_password_encrypted'] = $value;
        } catch (\Exception $e) {
            // Not encrypted, encrypt it
            $this->attributes['mail_password_encrypted'] = Crypt::encryptString($value);
        }
    }

    /**
     * Decrypt and return the mail password on demand.
     * Usage: $password = $user->mail_password;
     */
    public function getMailPasswordAttribute()
    {
        return $this->mail_password_encrypted ? Crypt::decryptString($this->mail_password_encrypted) : null;
    }

    /**
     * Optionally, define relationship to emails
     */
    public function emails()
    {
        return $this->hasMany(Email::class);
    }
}
