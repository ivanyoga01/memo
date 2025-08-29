{{-- @if($aoFile)
    <a href="{{ asset('storage/' . $aoFile) }}" target="_blank" download>Download AO File</a>
    <iframe src="{{ asset('storage/' . $aoFile) }}" style="width:100%; height:400px;" frameborder="0"></iframe>
@else
    No file uploaded.
@endif --}}

{{ print_r($aoFile) }}