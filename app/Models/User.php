<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'nim', 'email', 'role', 'jabatan', 'phone', 'foto', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Inisial nama untuk avatar kalau belum ada foto (contoh: "JP")
    public function getInisialAttribute(): string
    {
        return collect(explode(' ', trim($this->name)))
            ->filter()
            ->take(2)
            ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
            ->implode('');
    }

    // URL foto profil, null kalau belum upload
    public function getFotoUrlAttribute(): string
{
    return $this->foto
        ? asset('storage/' . $this->foto)
        : asset('images/jason-pratama.jpg');
}

    // Teks "Masuk Sebagai" di halaman profil
    public function getJenisAkunAttribute(): string
    {
        return $this->role === 'pengurus'
            ? 'Pengurus (BPI/BPH)'
            : 'Staff (Anggota Dept.)';
    }
}