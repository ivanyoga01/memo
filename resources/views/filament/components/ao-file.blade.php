<!-- resources/views/filament/components/ao-file-download.blade.php -->
@if($file)
    <a href="{{ asset('storage/' . $file) }}" class="btn btn-primary" target="_blank">Unduh File AO</a>
@endif
