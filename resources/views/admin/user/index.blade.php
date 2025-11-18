@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{route('admin.users.trash')}}" class="btn btn-secondary me-2"> Data Sampah</a>
            <a href="{{route('admin.users.export')}}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ Route('admin.users.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Pengguna (Staff & Admin)</h5>
        <table class="table table-bordered" id="userTable">
            <thead>
            <tr>
                <th>#</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            </thead>
            {{-- $cinemas dari compact --}}
            {{-- foreach karena $cinemas pake ::all() datanya lebih dari satu dan berbentuk array --}}
        </table>
    </div>
@endsection
@push('script')
<script>
    $(function(){
        $('#userTable').DataTable({
            processing: true,
            serverside: true,
            ajax: "{{ route('admin.users.datatables') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name', orderable: true, searchable: true },
                { data: 'email', name: 'email', orderable: true, searchable: true },
                { data: 'statusBadge', name: 'statusBadge', orderable: true, searchable: true },
                { data: 'buttons', name: 'buttons', orderable: false, searchable: false }
            ]
        })
    })
</script>
@endpush
