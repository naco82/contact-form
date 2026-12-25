<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="bg-white min-h-screen">
        <div class="max-w-3xl mx-auto px-8 py-12">
            <h1 class="text-2xl font-serif text-[#6b5744] text-center mb-10">Contact</h1>


            <!-- 入力フォーム -->
            <form action="{{ route('contact.confirm') }}" method="POST" novalidate>
                @csrf
                @include('contact._form')

                <!-- 確認画面ボタン -->
                <div class="flex justify-center mt-10">
                    <button type="submit"
                        class="px-16 py-3 bg-[#7d7470] hover:bg-[#6b5f57] border border-transparent rounded font-medium text-white transition">
                        確認画面
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>