@extends('admin.layout')

@section('content')
<div class="container">
    <h2 class="mb-3">Daftar Member</h2>

    {{-- Search --}}
    <form method="GET" action="{{ route('admin.members.index') }}" class="mb-3 d-flex" style="max-width: 350px;">
        <input type="text" name="search" class="form-control" placeholder="Cari nama / email"
               value="{{ request('search') }}">
        <button class="btn btn-primary ms-2">Cari</button>
    </form>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th width="40">ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Referal</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($members as $m)
                <tr>
                    <td>{{ $m->id }}</td>
                    <td>{{ $m->name }}</td>
                    <td>{{ $m->email }}</td>
                    <td>{{ $m->phone ?? '-' }}</td>
                    <td>{{ $m->referral ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.members.edit', $m->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $members->links() }}
    </div>
</div>
@endsection
