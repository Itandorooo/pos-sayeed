@extends('layouts.app')
@section('content_title', 'Data Users')
@section('content')
<div class="card">
    <div class="p-2 d-flex justify-content-between border">
        <h4 class="h5">Data Users</h4>
        <div>
            <x-user.form-user />
        </div>
    </div>
    <div class="card-body">
        <x-alert :errors="$errors" />
        <table class="table table-sm" id="example2">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Email</th>
                    <th>Nama Users</th>
                    <th>Role</th>
                    <th>Opsi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $index => $user)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ ucfirst($user->role) }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <x-user.form-user :id="$user->id" />
                            <a href="{{ route('users.destroy', $user->id) }}" data-confirm-delete="true" class="btn btn-danger ml-2">
                                <i class="fas fa-trash"></i>
                            </a>
                            <div>
                                <x-user.reset-password :id="$user->id" />
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection