@extends('templates.app')

@Section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promos.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{  Session::get('success') }}</div>
        @endif
        <h3 class="" my-3>Data SAMPAH : Data Promo</h3>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Kode Promo</th>
                <th>Total Promo</th>
                <th>Aksi</th>
            </tr>
            @foreach ($promos as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    {{-- ambil relasi kemudian nama field --}}
                    <td>{{ $item['promo_code'] }}</td>
                    <td>
                        @if ($item['type'] == 'rupiah')
                            Rp. {{ number_format($item['total'], 0, ',', '.') }}
                        @elseif ($item['type'] == 'percent')
                            {{ $item['total'] }}%
                        @endif
                    </td>
                    <td class="d-flex align-items-center">
                        <form action="{{ route('staff.promos.restore', $item->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Kembalikan</button>
                        </form>
                        <form action="{{ route('staff.promos.delete_permanent', $item->id) }}" method="POST"
                            class="ms-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>

@endsection