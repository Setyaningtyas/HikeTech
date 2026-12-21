<button
    class="toggle-password"
    type="button"
    data-password-toggle="{{ $target }}"
    aria-label="Tampilkan kata sandi"
    aria-pressed="false"
    title="Tampilkan kata sandi"
>
    <svg class="eye-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
        <circle cx="12" cy="12" r="3"/>
    </svg>
    <svg class="eye-off-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
        <path d="m3 3 18 18"/>
        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
        <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7s-.8 1.5-2.2 3.1"/>
        <path d="M6.6 6.6C3.8 8.2 2 12 2 12s3.6 7 10 7c1.4 0 2.7-.3 3.9-.8"/>
    </svg>
</button>
