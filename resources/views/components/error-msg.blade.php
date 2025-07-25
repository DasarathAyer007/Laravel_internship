<div>
    @error($field)
        <div class="mt-1 text-sm text-red-700 bg-red-100 border border-red-400 rounded-md px-3 py-1" role="alert" aria-live="assertive">
            {{ $message }}
        </div>
    @enderror
</div>