<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Cinema extends Model
{
    // mendaftarkan softdeletes
    use SoftDeletes;

    // mendaftarkan detail data (column) agar data data tersebut bisa diisi
    protected $fillable = ['name', 'location'];

    //mendefinisikan relasi, one to many (cinema ke schedule)
    //many di schedule, jadi nama fungsii jamak (S)
    public function schedules()
    {
    //panggil jenis relasi
    return $this->hasMany(Schedule::class);
    }
}
