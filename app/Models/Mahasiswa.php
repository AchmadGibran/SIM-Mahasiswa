<?php

namespace App\Models;

use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'mahasiswas';

    protected $fillable = [
        'nim', 'nama', 'jenis_kelamin', 'tanggal_lahir',
        'alamat', 'telepon', 'email', 'prodi_id',
    ];

    // FIX: tanpa cast ini, ->tanggal_lahir->format() di view show/edit error (string, bukan Carbon)
    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date'];
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }

    /** Pencarian NIM/nama + filter prodi (wildcard LIKE di-escape). */
    public function scopeCari(Builder $q, ?string $search = null, $prodiId = null): Builder
    {
        $s = addcslashes(trim((string) $search), '%_\\');

        return $q
            ->when($s !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('nim', 'like', "%{$s}%")
                ->orWhere('nama', 'like', "%{$s}%")))
            ->when(filled($prodiId), fn ($q) => $q->where('prodi_id', $prodiId));
    }

    public function getInisialAttribute(): string
    {
        return collect(preg_split('/\s+/', trim($this->nama)))
            ->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    }
}
