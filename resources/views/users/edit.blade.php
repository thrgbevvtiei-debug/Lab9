@extends('layouts.app')

@section('title', 'Редагування користувача')

@section('content')
    <h1 class="h3 mb-3">Редагування користувача</h1>

    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Ім'я</label>
            <input type="text" id="name" name="name" class="form-control"
                   value="{{ old('name', $user->name) }}">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control"
                   value="{{ old('email', $user->email) }}">
        </div>

        <h2 class="h5">Ролі користувача</h2>
        <div class="mb-3">
            @foreach ($roles as $role)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="role_{{ $role }}"
                           name="roles[]" value="{{ $role }}"
                        @checked(in_array($role, old('roles', $selected), true))>
                    <label class="form-check-label" for="role_{{ $role }}">{{ $role }}</label>
                </div>
            @endforeach
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <button type="submit" class="btn btn-primary">Зберегти</button>
        <a href="{{ route('users.index') }}" class="btn btn-link">Скасувати</a>
    </form>
@endsection
