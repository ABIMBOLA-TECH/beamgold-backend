@extends('layouts.app') {{-- Or your admin layout --}}

@section('content')
<div class="container">
    <h2>User List</h2>

    <table>
        <thead>
            <tr>
                <th>
                    <a href="{{ route('admin.users.index', ['sort_by' => 'name', 'sort_order' => $sortOrder === 'asc' ? 'desc' : 'asc']) }}">
                        Name
                    </a>
                </th>
                <th>
                    <a href="{{ route('admin.users.index', ['sort_by' => 'email', 'sort_order' => $sortOrder === 'asc' ? 'desc' : 'asc']) }}">
                        Email
                    </a>
                </th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->created_at->format('Y-m-d') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Pagination --}}
    {{ $users->appends(['sort_by' => $sortBy, 'sort_order' => $sortOrder])->links() }}
</div>
@endsection
