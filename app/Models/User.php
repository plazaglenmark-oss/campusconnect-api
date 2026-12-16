<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens; 

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password', 'role', 'student_id'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    public function announcements()
{
    return $this->hasMany(Announcement::class);
}

public function organizedEvents()
{
    return $this->hasMany(Event::class);
}

public function rsvpedEvents()
{
    return $this->belongsToMany(Event::class, 'event_rsvps')
        ->withPivot('status', 'rsvp_at')
        ->withTimestamps();
}

public function schedules()
{
    return $this->hasMany(Schedule::class);
}

public function notifications()
{
    return $this->hasMany(Notification::class);
}

public function chatbotMessages()
{
    return $this->hasMany(ChatbotMessage::class);
}
public function isAdmin(): bool
{
    return $this->role === 'admin';
}

public function isFaculty(): bool
{
    return $this->role === 'faculty';
}

public function isStudent(): bool
{
    return $this->role === 'student';
}   
}
