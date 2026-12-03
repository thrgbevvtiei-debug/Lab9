<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Кабінет клієнта
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-900">
                    Вітаємо, <strong>{{ $user->name }}</strong>!
                    Роль: <strong>{{ $user->getRoleNames()->implode(', ') ?: 'без ролі' }}</strong>
                </p>
                <p class="text-gray-600 text-sm mt-2">
                    Ви можете переглядати каталог із {{ $total }} автомобілів. Додавати й редагувати
                    авто можуть менеджери та адміністратор.
                </p>
                <p class="mt-3">
                    <a href="{{ route('cars.index') }}" class="text-indigo-600 hover:underline">Перейти до каталогу →</a>
                </p>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Нові надходження</h3>

                <ul class="divide-y">
                    @forelse ($latest as $car)
                        <li class="py-2 flex justify-between">
                            <a href="{{ route('cars.show', $car) }}" class="text-indigo-600 hover:underline">
                                {{ $car->title }}
                            </a>
                            <span class="text-gray-600">{{ number_format($car->price, 0, '.', ' ') }} $</span>
                        </li>
                    @empty
                        <li class="py-2 text-gray-500">Авто ще немає.</li>
                    @endforelse
                </ul>
            </div>

        </div>
    </div>
</x-app-layout>
