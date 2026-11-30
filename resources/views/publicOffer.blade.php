<x-app-layout>
	<x-slot:title> {{ $title }} </x-slot>
		<section class="w-full h-[30vh] sm:h-[50vh] lg:h-[60vh] bg-[#fdeef1] bg-contain bg-center bg-no-repeat" style="background-image: url('{{ asset('images/offer_hero.jpeg') }}')">
		</section>
		<div class="mx-4 sm:mx-6 lg:mx-20 mt-6">
			<button type="button" onclick="window.history.length > 1 ? history.back() : (window.location.href = '{{ route('main') }}')" class="bg-[#ff0080] rounded-full py-1.5 sm:py-2 px-4 sm:px-5 text-sm sm:text-base text-white font-semibold inline-flex items-center gap-2 hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200">
				<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
					<path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
				</svg>
				Назад
			</button>
		</div>
		<h1 class="font-daysOne italic text-[#0f2a55] font-[900] text-xl sm:text-2xl lg:text-3xl my-6 mx-4 sm:mx-6 lg:mx-20">На оказание услуг по созданию макетов для печати</h1>
		<p class="font-daysOne text-[#0f2a55] my-2 mx-4 sm:mx-6 lg:mx-20 text-sm text-justify">Редакция от 20.11.2026</p>
		<div class="mx-4 sm:mx-6 lg:mx-20 py-8 lg:py-10 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.3)] bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/form-bg.jpeg') }}');">
		<div class="flex flex-col xl:flex-row gap-6 xl:gap-8 px-4 sm:px-6 py-6 bg-white rounded-lg">
			<div class="w-full p-4 sm:p-6 xl:flex-1 xl:p-8">
				<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 1 </span>Общие положения</h3>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					1.1. Настоящий документ является публичной офертой (предложением) самозанятой Филипповой Оксаны Валерьевны, ИНН 637590218816, применяющей специальный налоговый режим «Налог на профессиональный доход» (НПД) (далее — Исполнитель), заключить договор возмездного оказания услуг на изложенных ниже условиях с любым лицом, принявшим оферту (далее — Заказчик).
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm">
					1.2. Оферта размещена на сайте: <a href="{{ route('main') }}" class="underline">сочный-арбуз.рф</a> (далее — Сайт).
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					1.3. Акцептом (полным и безоговорочным принятием) оферты считается оплата Заказчиком заказа на Сайте либо оформление заказа с последующей оплатой. С момента акцепта договор считается заключённым в письменной форме (ст. 434, 438 ГК РФ).
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					1.4. Исполнитель не является плательщиком НДС. Налог уплачивается в соответствии с Федеральным законом № 422-ФЗ от 27.11.2018.
				</p>
				<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 2 </span>Предмет договора</h3>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					2.1. Исполнитель обязуется по заданию Заказчика создать макет для печати (далее — Макет) в цифровом виде, а Заказчик обязуется оплатить услугу.
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					2.2. Макет — это цифровой файл (в форматах, указанных в описании заказа, например PDF, JPG, PNG, AI и т.п.), предназначенный для последующей печати. Материальный носитель, печать, упаковка и физическая доставка в предмет договора не входят.
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					2.3. Конкретные характеристики Макета (тематика, стиль, размер, цветность, формат, сроки) определяются на основании описания, которое Заказчик указывает при оформлении заказа на Сайте.
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					2.4. Исполнитель вправе привлекать третьих лиц для выполнения отдельных этапов, оставаясь ответственным за результат.
				</p>
				<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 3 </span>Цена и порядок оплаты</h3>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					3.1. Стоимость услуги указывается на Сайте в рублях РФ на странице соответствующего заказа/макета.
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					3.2. Оплата производится онлайн через платёжный сервис, размещённый на Сайте. Моментом оплаты считается подтверждение платежа платёжным сервисом.
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					3.3. После получения оплаты Исполнитель формирует чек в приложении ФНС «Мой налог» и направляет его Заказчику способом, удобным Сторонам договора (ссылка на чек / на email / в мессенджер).
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					3.4. Цена услуги фиксируется в момент оформления заказа и не может быть изменена Исполнителем в одностороннем порядке после акцепта.
				</p>
				<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 4 </span>Порядок оказания услуги и передачи Макета</h3>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					4.1. После оплаты Исполнитель выполняет работу в срок, указанный в описании заказа.
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					4.2. Результат передаётся Заказчику в электронном виде: доступ к скачиванию файла предоставляется на Сайте (по ссылке) и/или направляется на email, указанный Заказчиком.
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					4.3. Услуга считается оказанной с момента предоставления Заказчику доступа к скачиванию Макета (или направления файла).

				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					4.4. Если Макет не соответствует согласованному описанию, Заказчик вправе потребовать доработку или замену файла. Срок и порядок таких требований — в разделе 5.
				</p>
				<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 5 </span>Возврат и доработка</h3>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					5.1. Макет является цифровым результатом услуги. После предоставления доступа к скачиванию надлежащий результат возврату и обмену не подлежит.
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					5.2. Если файл повреждён, не открывается или не соответствует описанию, Заказчик вправе обратиться к Исполнителю через контакты на Сайте в течение 14 дней с момента получения доступа. Исполнитель бесплатно заменит файл или, при невозможности замены, вернёт оплату.
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					5.3. Возврат производится тем же способом, которым была произведена оплата, если иное не согласовано.
				</p>
			</div>
			<div class="w-full p-4 sm:p-6 xl:flex-1 xl:p-8">
				<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 6 </span>Права на использование Макета</h3>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					6.1. После полной оплаты Заказчик получает право использовать Макет для личных или коммерческих целей печати (включая печать в типографии) без дополнительного вознаграждения Исполнителю.
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					6.2. Заказчик не вправе перепродавать Макет как цифровой товар или передавать его третьим лицам для распространения как отдельного файла.
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					6.3. Исполнитель вправе использовать Макет в своём портфолио (в том числе на Сайте) без указания конфиденциальной информации Заказчика, если Заказчик не возражал при заказе.
				</p>
				<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 7 </span>Ответственность</h3>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					7.1. Исполнитель отвечает за соответствие Макета согласованному описанию, но не несёт ответственности за качество печати, цветопередачу оборудования Заказчика или типографии, а также за последующее использование Макета.
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					7.2. Заказчик отвечает за достоверность предоставленных данных (контактный email, описание заказа, реквизиты для чека).
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					7.3. Стороны освобождаются от ответственности за неисполнение обязательств, если оно вызвано обстоятельствами непреодолимой силы.
				</p>
				<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 8 </span>Персональные данные</h3>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					8.1. Оформляя заказ, Заказчик даёт согласие на обработку персональных данных (ФИО, телефон, email) исключительно для исполнения договора: связи по заказу, направления чека, предоставления доступа к файлу.

				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					8.2. Обработка осуществляется в соответствии с Политикой обработки персональных данных, размещённой на Сайте.
				</p>
				
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					9.1. Оферта действует бессрочно с момента размещения на Сайте.
				</p>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					9.2. Исполнитель вправе изменить условия оферты, разместив новую редакцию на Сайте. Изменения не распространяются на уже оплаченные заказы.
				</p>
				<h3 class="m-4 font-daysOne text-[#ff0080]"><span class="inline-flex items-center justify-center w-8 h-8 bg-[#ff0080] rounded-full text-white font-semibold mr-2"> 10 </span>Реквизиты Исполнителя</h3>
				<p class="font-daysOne text-[#0f2a55] my-2 text-sm text-justify">
					Самозанятая (плательщик НПД): Филиппова Оксана Валерьевна</br> ИНН: 637590218816</br> Сайт: <a href="{{ route('main') }}" class="underline">сочный-арбуз.рф</a></br> Email: fov14092013@yandex.ru</br>
				</p>
			</div>
		</div>



		
		</div>
		
		<x-footer />
</x-app-layout>
