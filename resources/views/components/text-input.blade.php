@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'app-field disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500']) !!}>
