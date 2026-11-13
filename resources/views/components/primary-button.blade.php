<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-bio-primary border border-transparent rounded-md font-semibold text-xs text-white hover:bg-bio-blue focus:bg-bio-blue active:bg-bio-navy focus:outline-none focus:ring-2 focus:ring-bio-cyan focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
