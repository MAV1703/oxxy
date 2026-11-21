<button {{ $attributes->merge(['type' => 'submit', 'class' => "w-full bg-[#ff0080] text-white py-2 px-4 font-semibold rounded-full my-4 hover:shadow-[0_0_20px_rgba(255,0,128,0.3)] hover:text-[#FFF9C4] transition-shadow duration-200"]) }}>
    {{ $slot }}
</button>
