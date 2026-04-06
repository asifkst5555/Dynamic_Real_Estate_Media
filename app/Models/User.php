<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function client(): HasOne
    {
        return $this->hasOne(Client::class);
    }

    public function assignedProjects(): BelongsToMany
    {
        return $this->belongsToMany(ClientProject::class, 'client_project_assignments')
            ->withPivot('assigned_by')
            ->withTimestamps();
    }

    public function projectAssignments(): HasMany
    {
        return $this->hasMany(ClientProjectAssignment::class);
    }

    public function projectComments(): HasMany
    {
        return $this->hasMany(ClientProjectComment::class);
    }

    public static function protectedDemoEmails(): array
    {
        return array_values(array_filter(array_map(
            static fn ($email): string => strtolower(trim((string) $email)),
            (array) config('demo.protected_emails', [])
        )));
    }

    public function isProtectedDemoUser(): bool
    {
        $email = strtolower(trim((string) $this->email));

        return $email !== '' && in_array($email, self::protectedDemoEmails(), true);
    }
}
