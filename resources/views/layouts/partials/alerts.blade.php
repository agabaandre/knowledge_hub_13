@if (session('success') || session('error') || session('status'))
    <div class="mb-4 space-y-2">
        @foreach (['success', 'status', 'error'] as $type)
            @if (session($type))
                <div @class([
                    'rounded-lg px-4 py-3 text-sm',
                    'bg-emerald-50 text-emerald-800 border border-emerald-200' => in_array($type, ['success', 'status']),
                    'bg-red-50 text-red-800 border border-red-200' => $type === 'error',
                ])>{{ session($type) }}</div>
            @endif
        @endforeach
    </div>
@endif
