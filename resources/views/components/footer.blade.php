<div class="bg-[rgb(14,47,80)] py-8">
    <div class="container mx-auto px-4 flex flex-col items-center gap-8 text-center md:flex-row md:flex-wrap md:justify-between md:text-left">

        <!-- Блок контактов -->
        <div class="flex flex-col items-center gap-3 md:items-start">
            <span class="text-white/50 text-xs font-bold uppercase tracking-wider">Контакты</span>
            <div class="flex flex-wrap gap-x-6 gap-y-3 items-center justify-center">
                <a href="https://vk.ru/sochni_arbuz" class="flex gap-1.5 font-semibold items-center text-white">
                    <img src="{{ asset('images/networks/vk.jpeg') }}" class="w-8 rounded-lg">
                    <span class="hover:scale-105 transition-transform duration-200">Вконтакте</span>
                </a>
                <a href="https://web.max.ru/111456000" class="flex gap-1.5 font-semibold items-center text-white">
                    <img src="{{ asset('images/networks/max.png') }}" class="w-8 rounded-lg">
                    <span class="hover:scale-105 transition-transform duration-200">MAX</span>
                </a>
                <div class="flex gap-1.5 font-semibold items-center text-white">
                    <img src="{{ asset('images/networks/mail.png') }}" class="w-8 rounded-lg">
                    <span class="break-all">fov14092013@yandex.ru</span>
                </div>
            </div>
        </div>

        <!-- Блок ссылок -->
        <div class="flex flex-col items-center gap-3 md:items-start">
            <span class="text-white/50 text-xs font-bold uppercase tracking-wider">Информация</span>
            <div class="flex w-full max-w-md flex-wrap gap-x-4 gap-y-2 items-center justify-between md:max-w-none md:justify-start md:gap-x-3">
                <a href="{{ route('publicOffer') }}" class="text-white text-sm hover:text-[#FFF9C4] transition-transform duration-200 font-semibold">Публичная оферта</a>
                <span class="text-white/40 hidden md:inline">&middot;</span>
                <a href="{{ route('privacyPolicy') }}" class="text-white text-sm hover:text-[#FFF9C4] transition-transform duration-200 font-semibold">Политика конфиденциальности</a>
                <span class="text-white/40 hidden md:inline">&middot;</span>
                <a href="{{ route('main') }}" class="text-white text-sm hover:text-[#FFF9C4] transition-transform duration-200 font-semibold">Главная</a>
            </div>
        </div>

        <!-- Блок разработчика -->
        <div class="flex flex-col items-center gap-3 md:items-start">
            <span class="text-white/50 text-xs font-bold uppercase tracking-wider">Разработка</span>
            <p class="text-white text-sm font-semibold">Сайт разработан: <a href="https://milova.website" class="underline hover:text-[#FFF9C4] transition-transform duration-200">milova.website</a></p>
        </div>

    </div>
</div>
