@props(['action', 'method' => 'POST', 'submit' => 'Save', 'cancel', 'wide' => false])
<form action="{{ $action }}" method="POST" enctype="multipart/form-data"
      @class([
          'space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm',
          'max-w-2xl' => ! $wide,
          'max-w-3xl' => $wide,
      ])>
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    {{ $slot }}

    <div class="flex items-center gap-3 pt-2">
        <button type="submit"
                class="rounded-lg bg-brand-600 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">
            {{ $submit }}
        </button>
        <a href="{{ $cancel }}" class="text-sm font-medium text-slate-500 hover:text-ink">Cancel</a>
    </div>
</form>
