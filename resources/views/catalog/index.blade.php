<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }} - Каталог</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>

    <body class="min-h-screen bg-slate-50 py-8 text-slate-900 antialiased sm:py-10">
        <div class="mx-auto max-w-[960px] px-4 sm:px-6">
            <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-3">
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Каталог товаров</h1>

                    <div class="flex flex-wrap gap-2">
                        <a
                            href="{{ route('catalog.index') }}"
                            class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm"
                        >
                            Список товаров
                        </a>

                        @auth
                            @can('create', \App\Models\Product::class)
                                <a
                                    href="{{ route('products.create') }}"
                                    class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-400 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                                >
                                    Добавить товар
                                </a>

                                <a
                                    href="{{ route('categories.create') }}"
                                    class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-400 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                                >
                                    Добавить категорию
                                </a>
                            @endcan
                        @endauth
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @auth
                        <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-2 text-xs font-medium uppercase tracking-wide text-slate-600">
                            {{ auth()->user()->isAdmin() ? 'Администратор' : 'Пользователь' }}
                        </span>

                        <a
                            href="{{ route('profile.edit') }}"
                            class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-400 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            {{ auth()->user()->name }}
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2"
                            >
                                Выйти
                            </button>
                        </form>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-400 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            Вход
                        </a>

                        <a
                            href="{{ route('register') }}"
                            class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            Регистрация
                        </a>
                    @endauth
                </div>
            </header>

            @if (session('status'))
                <div
                    class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 shadow-sm"
                    role="status"
                >
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 shadow-sm" role="alert">
                    <p class="mb-2 font-semibold">Проверьте данные:</p>
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-base font-semibold text-slate-900">Список товаров</h2>

                    @guest
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-400 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            Войдите, чтобы добавлять товары
                        </a>
                    @endguest

                    @auth
                        @cannot('create', \App\Models\Product::class)
                            <span class="text-sm text-slate-500">У вас доступ только к просмотру каталога.</span>
                        @endcannot
                    @endauth
                </div>

                <form method="GET" action="{{ route('catalog.index') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700" for="category_ids">Категории</label>
                            <select
                                id="category_ids"
                                name="category_ids[]"
                                multiple
                                size="4"
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/25"
                            >
                                @foreach ($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        @selected(in_array((string) $category->id, collect((array) request('category_ids', []))->map(fn ($id) => (string) $id)->all(), true))
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-slate-500">Можно выбрать несколько категорий.</p>
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700" for="price_from">Цена от</label>
                            <input
                                id="price_from"
                                name="price_from"
                                type="number"
                                step="0.01"
                                min="0"
                                value="{{ request('price_from') }}"
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/25"
                            >
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-slate-700" for="price_to">Цена до</label>
                            <input
                                id="price_to"
                                name="price_to"
                                type="number"
                                step="0.01"
                                min="0"
                                value="{{ request('price_to') }}"
                                class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/25"
                            >
                        </div>

                        <div class="flex items-end gap-2">
                            <button
                                type="submit"
                                class="inline-flex flex-1 items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                            >
                                Применить
                            </button>

                            <a
                                href="{{ route('catalog.index') }}"
                                class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-400 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                            >
                                Сбросить
                            </a>
                        </div>
                    </div>

                    @if (($filters['category_ids'] ?? null) || ($filters['price_from'] ?? null) || ($filters['price_to'] ?? null))
                        <p class="mt-4 text-sm text-slate-500">
                            Показаны товары
                            @if ($filters['category_ids'] ?? null)
                                в категориях
                                <span class="font-medium text-slate-700">
                                    {{ $categories->whereIn('id', $filters['category_ids'])->pluck('name')->join(', ') }}
                                </span>
                            @endif
                            @if ($filters['price_from'] ?? null)
                                от
                                <span class="font-medium text-slate-700">{{ number_format((float) $filters['price_from'], 2, ',', ' ') }} ₽</span>
                            @endif
                            @if ($filters['price_to'] ?? null)
                                до
                                <span class="font-medium text-slate-700">{{ number_format((float) $filters['price_to'], 2, ',', ' ') }} ₽</span>
                            @endif
                            .
                        </p>
                    @endif
                </form>

                @if ($products->count() > 0)
                    <div class="flex flex-col gap-3">
                        @foreach ($products as $product)
                            <article class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
                                <div class="flex flex-col gap-4 sm:flex-row">
                                    <div class="flex overflow-hidden rounded-lg border border-slate-200 bg-slate-100 sm:h-40 sm:w-48 sm:shrink-0 sm:items-center sm:justify-center">
                                        @if ($product->image_path)
                                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="h-40 w-full object-contain p-2 sm:h-full">
                                        @else
                                            <div class="flex h-40 items-center justify-center text-sm text-slate-500 sm:h-full">
                                                Нет фото
                                            </div>
                                        @endif
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="mb-2 flex flex-wrap items-start justify-between gap-2">
                                            <div class="min-w-0 flex-1">
                                                <h3 class="text-base font-semibold text-slate-900">{{ $product->name }}</h3>
                                                <div class="mt-1 flex flex-wrap gap-1.5">
                                                    @forelse ($product->categories as $category)
                                                        <span class="inline-flex items-center rounded-full bg-slate-600 px-2 py-0.5 text-xs font-medium text-white">
                                                            {{ $category->name }}
                                                        </span>
                                                    @empty
                                                        <span class="inline-flex items-center rounded-full bg-slate-300 px-2 py-0.5 text-xs font-medium text-slate-700">
                                                            Без категории
                                                        </span>
                                                    @endforelse
                                                </div>
                                            </div>
                                            <span class="shrink-0 font-semibold tabular-nums text-slate-900">
                                                {{ number_format((float) $product->price, 2, ',', ' ') }} ₽
                                            </span>
                                        </div>

                                        @auth
                                            @can('update', $product)
                                                <div class="mb-3 flex flex-wrap gap-2">
                                                    <a
                                                        href="{{ route('products.edit', $product) }}"
                                                        class="inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-400 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                                                    >
                                                        Редактировать
                                                    </a>

                                                    <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Удалить этот товар?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button
                                                            type="submit"
                                                            class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                                                        >
                                                            Удалить
                                                        </button>
                                                    </form>
                                                </div>
                                            @endcan
                                        @endauth

                                        <p class="text-sm leading-relaxed text-slate-600">
                                            {{ \Illuminate\Support\Str::limit($product->description, 200) }}
                                        </p>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="pt-2">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="rounded-lg border border-slate-200 bg-white p-5 text-sm text-slate-500 shadow-sm">
                        Пока нет товаров.
                        @auth
                            @can('create', \App\Models\Product::class)
                                <a href="{{ route('products.create') }}" class="font-medium text-blue-600 hover:text-blue-700">Перейти к добавлению товара</a>.
                            @else
                                Каталог пока пуст.
                            @endcan
                        @else
                            Войдите в аккаунт, чтобы добавить первый товар.
                        @endauth
                    </div>
                @endif
            </section>
        </div>
    </body>
</html>
