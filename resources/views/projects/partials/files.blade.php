{{-- resources/views/projects/partials/files.blade.php --}}

<form method="POST"
      action="{{ route('attachments.store', [$project, $t]) }}"
      enctype="multipart/form-data"
      class="d-inline">
    @csrf
    <input type="file" name="file"
           class="form-control form-control-sm d-inline-block"
           style="max-width:180px">
    <button class="btn btn-sm btn-outline-secondary">Upload</button>
</form>

@php
    // Be defensive: if the relationship isn't loaded or isn't defined,
    // iterate over an empty collection instead of null.
    $attachments = ($t->attachments ?? collect());
@endphp

@forelse($attachments as $a)
    <div class="mt-1">
        <a href="{{ asset('storage/'.$a->path) }}" target="_blank">
            {{ basename($a->path) }}
        </a>
        <form action="{{ route('attachments.destroy', [$project, $t, $a->id]) }}"
              method="POST" class="d-inline"
              onsubmit="return confirm('Delete file?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-link btn-sm text-danger p-0 align-baseline">
                Delete
            </button>
        </form>
    </div>
@empty
    <div class="text-muted small">No files.</div>
@endforelse
