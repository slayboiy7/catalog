<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }} - Добавить товар</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>

    <body class="min-h-screen bg-slate-50 py-8 text-slate-900 antialiased sm:py-10">
        <div class="mx-auto max-w-[960px] px-4 sm:px-6">
            <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="space-y-3">
                    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Добавить товар</h1>

                    <div class="flex flex-wrap gap-2">
                        <a
                            href="{{ route('catalog.index') }}"
                            class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-400 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            Список товаров
                        </a>

                        <a
                            href="{{ route('products.create') }}"
                            class="inline-flex items-center rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm"
                        >
                            Добавить товар
                        </a>

                        <a
                            href="{{ route('categories.create') }}"
                            class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-400 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            Добавить категорию
                        </a>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-2 text-xs font-medium uppercase tracking-wide text-slate-600">
                        Администратор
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
                </div>
            </header>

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

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700" for="name">Название</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            maxlength="255"
                            class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/25 @error('name') border-red-500 focus:border-red-500 focus:ring-red-500/25 @enderror"
                        >
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700" for="price">Цена</label>
                        <input
                            id="price"
                            name="price"
                            type="number"
                            step="0.01"
                            min="0"
                            value="{{ old('price') }}"
                            required
                            class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/25 @error('price') border-red-500 focus:border-red-500 focus:ring-red-500/25 @enderror"
                        >
                        @error('price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700" for="description">Описание</label>
                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            required
                            maxlength="5000"
                            class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/25 @error('description') border-red-500 focus:border-red-500 focus:ring-red-500/25 @enderror"
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700" for="image">Фото товара</label>
                        <input
                            id="image"
                            name="image"
                            type="file"
                            accept="image/*"
                            class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm transition file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-slate-700 hover:file:bg-slate-200 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/25 @error('image') border-red-500 focus:border-red-500 focus:ring-red-500/25 @enderror"
                        >
                        <p class="mt-1 text-xs text-slate-500">PNG, JPG, WEBP до 5 МБ.</p>
                        @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700" for="category_ids">Категории</label>
                        <select
                            id="category_ids"
                            name="category_ids[]"
                            multiple
                            size="5"
                            required
                            @disabled($categories->isEmpty())
                            class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/25 @error('category_ids') border-red-500 focus:border-red-500 focus:ring-red-500/25 @enderror disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500"
                        >
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(in_array((string) $category->id, collect((array) old('category_ids', []))->map(fn ($id) => (string) $id)->all(), true))>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-slate-500">Можно выбрать несколько категорий.</p>
                        @error('category_ids')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        @error('category_ids.*')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        @if ($categories->isEmpty())
                            <p class="mt-2 text-sm text-amber-800">
                                Категорий пока нет.
                                <a href="{{ route('categories.create') }}" class="font-medium text-amber-900 underline underline-offset-2">
                                    Добавьте категорию
                                </a>
                                и затем вернитесь к форме.
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row">
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            Сохранить товар
                        </button>

                        <a
                            href="{{ route('catalog.index') }}"
                            class="inline-flex items-center justify-center rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:border-slate-400 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            Вернуться к списку
                        </a>
                    </div>
                </form>
            </section>
        </div>
    </body>
</html>
