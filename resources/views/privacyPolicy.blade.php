<x-app-layout>
	<x-slot:title> {{ $title }} </x-slot>
		<section class="w-full h-[30vh] sm:h-[50vh] lg:h-[60vh] bg-[#fdeef1] bg-contain bg-center bg-no-repeat" style="background-image: url('{{ asset('images/privacy_hero.jpeg') }}')">
		</section>
		<div class="mx-4 sm:mx-6 lg:mx-20 mt-6">
			<button type="button" onclick="window.history.length > 1 ? history.back() : (window.location.href = '{{ route('main') }}')" class="bg-[#ff0080] rounded-full py-1.5 sm:py-2 px-4 sm:px-5 text-sm sm:text-base text-white font-semibold inline-flex items-center gap-2 hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200">
				<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
					<path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
				</svg>
				Назад
			</button>
		</div>
		<p class="font-daysOne italic text-[#0f2a55] font-[900] text-lg sm:text-xl my-6 mx-4 sm:mx-6 lg:mx-20">Редакция от 20.11.2026</p>
		<p class="font-daysOne text-[#0f2a55] my-4 mx-4 sm:mx-6 lg:mx-20 text-sm text-justify">Настоящая Политика определяет порядок обработки и защиты персональных данных пользователей сайта <a href="{{ route('main') }}" class="underline">сочный-арбуз.рф</a> (далее — Сайт). Оператор — самозанятая Филиппова Оксана Валерьевна, ИНН 637590218816  (далее — Оператор).</p>
		<div class="mx-4 sm:mx-6 lg:mx-20 py-8 lg:py-10 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.3)] bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/form-bg.jpeg') }}');">
			<div class="flex flex-col xl:flex-row gap-6 xl:gap-8 px-4 sm:px-6 py-6 bg-white rounded-lg">
				<div class="w-full p-4 sm:p-6 xl:flex-1 xl:p-8">
					<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 1 </span>Какие данные собираются</h3>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						1.1. При оформлении заказа: имя, телефон, описание заказа, загруженные файлы (если предусмотрено).
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						1.2. При оплате: платёжные данные обрабатываются платёжным сервисом (ЮKassa и т.п.). Оператор не хранит номера банковских карт.
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						1.3. Технические данные: IP-адрес, cookies, данные браузера — для работы Сайта и статистики.
					</p>
					<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 2 </span>Зачем обрабатываются данные</h3>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						2.1. Для исполнения договора: связь по заказу, передача готового макета, направление чека.
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						2.2. Для поддержки: ответы на вопросы, решение проблем с заказом.
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						2.3. Для улучшения Сайта: анализ обезличенной статистики.
					</p>
					<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 3 </span>Правовые основания</h3>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						3.1. Согласие пользователя (ст. 6 Федерального закона № 152-ФЗ «О персональных данных»).
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						3.2. Исполнение договора, стороной которого является пользователь.
					</p>
					<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 4 </span>Кому передаются данные</h3>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						4.1. Платёжному сервису — для проведения оплаты.
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						4.2. Сервисам email-рассылки — для отправки чека и уведомлений.
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						4.3. Государственным органам — только по законному запросу.
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						Оператор не продаёт и не передаёт данные третьим лицам для рекламы.
					</p>
					<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 5 </span>Сколько хранятся</h3>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						5.1. Данные по заказам — 3 года (для налогового учёта и возможных споров).
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						5.2. Технические логи — до 12 месяцев.
					</p>
				</div>
				<div class="w-full p-4 sm:p-6 xl:flex-1 xl:p-8">
					<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 6 </span>Права пользователя</h3>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						6.1. Запросить доступ к своим данным, их исправление или удаление.
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						6.2. Отозвать согласие на обработку (это может сделать невозможным исполнение заказа).
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						6.3. Обратиться с жалобой в Роскомнадзор.
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						Для реализации прав — напишите на fov14092013@yandex.ru .
					</p>
					<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 7 </span>Cookies</h3>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						7.1. Сайт использует cookies для авторизации, покупок и статистики.
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						7.2. Вы можете отключить cookies в настройках браузера, но часть функций Сайта может перестать работать.
					</p>
					<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 8 </span>Безопасность</h3>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						8.1. Оператор принимает разумные меры для защиты данных: HTTPS, ограничение доступа, резервное копирование.
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						8.2. При утечке данных Оператор уведомит затронутых пользователей и Роскомнадзор в сроки, установленные законом.
					</p>
					<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 9 </span>Изменения</h3>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						9.1. Новая редакция публикуется на Сайте и вступает в силу с момента публикации.
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						9.2. Изменения не распространяются на уже оформленные заказы, если иное не требуется по закону.
					</p>
					<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 10 </span>Контакты</h3>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						Самозанятая: Филиппова Оксана Валерьевна
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						ИНН: 637590218816
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						Email: fov14092013@yandex.ru
					</p>
					<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
						Сайт: <a href="{{ route('main') }}" class="underline">сочный-арбуз.рф</a>
					</p>
				</div>
			</div>
		</div>
		<x-footer />
</x-app-layout>