@extends('layouts.portal')

@section('title', 'Users & RBAC Permissions | CYM CRM')
@section('heading', 'Admin User Roles & Configurable Permissions')

@section('content')
<form method="POST" action="{{ route('admin.users.store') }}" class="card-legal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-sm">
    @csrf
    <input type="text" name="name" placeholder="Full Name *" required class="input-legal">
    <input type="email" name="email" placeholder="Email *" required class="input-legal">
    <input type="text" name="phone" placeholder="Phone" class="input-legal">
    <input type="password" name="password" placeholder="Password *" required class="input-legal">
    <select name="role_ids[]" required class="input-legal">
        @foreach($roles as $role)<option value="{{ $role->id }}">{{ $role->name }}</option>@endforeach
    </select>
    <button type="submit" class="btn-gold w-fit">Create User</button>
</form>

<div class="card-legal space-y-4">
    <h2 class="text-lg font-serif font-bold text-navy-900">11 Role Permission Matrix</h2>
    <div class="grid md:grid-cols-2 gap-4">
        @foreach($roles as $role)
            <form method="POST" action="{{ route('admin.roles.permissions', $role) }}" class="rounded border border-slate-200 p-3 text-sm space-y-2">
                @csrf @method('PATCH')
                <div class="font-bold text-navy-900">{{ $role->name }} ({{ $role->slug }})</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 max-h-40 overflow-y-auto">
                    @foreach($permissions as $perm)
                        <label class="flex items-center gap-1.5">
                            <input type="checkbox" name="permission_ids[]" value="{{ $perm->id }}" {{ $role->permissions->contains('id', $perm->id) ? 'checked' : '' }}>
                            <span>{{ $perm->slug }}</span>
                        </label>
                    @endforeach
                </div>
                <button type="submit" class="btn-navy !py-1 !px-3 !text-xs">Update Permissions</button>
            </form>
        @endforeach
    </div>
</div>
@endsection
