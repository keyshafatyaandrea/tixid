<?php

namespace App\Exports;

use App\Models\Movie;
use Maatwebsite\Excel\Concerns\FromCollection;

class MovieExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */

    private $rowNumber = 0;
    public function collection()
    {
        return Movie::all();
    }


public function headings(): array
{
    return ['No', 'Judul', 'Durasi', 'Genre', 'Sutradara', 'Usia Minimal', 'Poster',
     'Sinopsis'];
}

public function map($Movie): array
{
    return [
        //increment rowNumber yg sebelumnya0 , tiap mapping (looping) data
        ++$this->rowNumber,
        $movie->tittle,
        //Carbon : manipulasi datetime laravel . h (jam i (menit))
        Carbon::parse($movie->duration)->format('h') . "Jam" . Carbon::parse($movie->duration)
        ->format('i') . "Menit",
        $movie->genre,
        $movie->director,
        //konkret string + : contoh 10+
        $movie->age_Rating . "+",
        //link publik gambar
        asset('storage/' . $Movie->poster),
        $movie->description
         ];
    }
}

