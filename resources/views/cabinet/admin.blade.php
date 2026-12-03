<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Кабінет адміністратора
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-900">
                    Вітаємо, <strong>{{ $user->name }}</strong>!
                    Роль: <strong>{{ $user->getRoleNames()->implode(', ') }}</strong>
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Автомобілів</div>
                    <div class="text-3xl font-semibold text-gray-800">{{ $totalCars }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Без власника</div>
                    <div class="text-3xl font-semibold text-gray-800">{{ $withoutOwner }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Менеджерів</div>
                    <div class="text-3xl font-semibold text-gray-800">{{ $managers }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="text-sm text-gray-500">Клієнтів</div>
                    <div class="text-3xl font-semibold text-gray-800">{{ $clients }}</div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Останні додані авто</h3>
                    <div class="space-x-4 text-sm">
                        @if (\Illuminate\Support\Facades\Route::has('users.index'))
                            <a href="{{ route('users.index') }}" class="text-indigo-600 hover:underline">Керування користувачами</a>
                        @endif
                        <a href="{{ route('stats.pages') }}" class="text-indigo-600 hover:underline">Статистика</a>
                    </div>
                </div>

                <table class="min-w-full text-sm text-left">
                    <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-3 py-2">#</th>
                        <th class="px-3 py-2">Авто</th>
                        <th class="px-3 py-2">Рік</th>
                        <th class="px-3 py-2">Додав</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($latest as $car)
                        <tr class="border-b">
                            <td class="px-3 py-2">{{ $car->id }}</td>
                            <td class="px-3 py-2">
                                <a href="{{ route('cars.show', $car) }}" class="text-indigo-600 hover:underline">
                                    {{ $car->brand }} {{ $car->model }}
                                </a>
                            </td>
                            <td class="px-3 py-2">{{ $car->year }}</td>
                            <td class="px-3 py-2">{{ $car->owner?->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-3 py-4 text-center text-gray-500">Авто ще немає.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
