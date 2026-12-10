@props(['status'])

<span @class([
    'inline-block border-2 border-black px-2 py-0.5 text-xs font-black uppercase',
    'bg-stabilo' => $status === \App\Enums\PostStatus::Published,
    'bg-white' => $status === \App\Enums\PostStatus::Draft,
])>{{ $status->label() }}</span>
