@extends('layouts.app')

@section('title', 'Користувачі')

@section('content')
    <h1 class="h3 mb-3">Керування користувачами</h1>

    <div class="table-responsive">
        <table class="table table-striped align-middle border">
            <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Ім'я</th>
                <th>Email</th>
                <th>Ролі</th>
                <th>Дії</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $users->firstItem() + $loop->index }}</td>
                    <td>
                        {{ $user->name }}
                        @if ($user->id === auth()->id())
                            <span class="badge text-bg-secondary">це ви</span>
                        @endif
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->getRoleNames()->implode(', ') ?: '—' }}</td>
                    <td class="d-flex gap-2">
                        @can('update', $user)
                            <a href="{{ route('users.edit', $user) }}"
                               class="btn btn-sm btn-outline-primary">Редагувати</a>
                        @endcan

                        {{-- Для власного облікового запису кнопка не показується --}}
                        @can('delete', $user)
                            <form method="POST" action="{{ route('users.destroy', $user) }}"
                                  onsubmit="return confirm('Видалити користувача?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Видалити</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Користувачів немає.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
@endsection
