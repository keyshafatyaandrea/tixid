@extends('templates.app')
@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promos.export') }}" class="btn btn-secondary me-2">Export(.xlsx)</a>
            <a href="{{ route('staff.promos.create') }}" class="btn btn-success">Tambah data</a>
            <a href="{{ route('staff.promos.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
        </div>
        <h5 class="mt-3">Data Promo</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode promo</th>
                    <th>Total Potongan </th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection

@push('script')
    <script>
        $(function (name) {
            processing: true,
                serverside: true,
                    ajax: "{{ route('staff.promos.datatables') }}",
                        columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'promo_code',
                            name: 'promo_code',
                            orderable: true,
                            searchable: true
                        },
                        {
                            data: 'totaldiscount',
                            name: 'totaldiscount',
                            orderable: true,
                            searchable: true
                        },
                        {
                            data: 'buttons',
                            name: 'buttons',
                            orderable: true,
                            searchable: false
                        }
                        ]
        })
    })
    </script>
@endpush