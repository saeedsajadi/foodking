@extends('layouts.admin')

@section('title', 'Media')
@section('content')
    <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="mb-6 grid gap-4 rounded-lg border border-line bg-paper p-5 sm:grid-cols-[1.5fr_1fr_1fr_auto] sm:items-end">
        @csrf
        <label class="block"><span class="mb-2 block text-xs font-medium uppercase tracking-[0.14em] text-charcoal-soft">Image</span><input type="file" name="file" accept="image/jpeg,image/png,image/webp,image/avif" required class="block w-full text-sm text-charcoal-soft file:mr-3 file:rounded-full file:border-0 file:bg-ink file:px-3 file:py-2 file:text-xs file:font-semibold file:text-cream"></label>
        <x-admin.field name="collection" label="Collection" value="library" required />
        <x-admin.field name="alt" label="Alt text" />
        <button class="rounded-full bg-gold px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.12em] text-ink">Upload</button>
    </form>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse($media as $item)
            <div class="overflow-hidden rounded-lg border border-line bg-paper">
                <img src="{{ $item->url('thumb') ?? $item->url() }}" alt="{{ $item->alt }}" class="h-40 w-full object-cover" loading="lazy">
                <div class="p-4">
                    <p class="truncate text-xs font-medium">{{ $item->filename }}</p>
                    <p class="mt-1 text-[0.65rem] uppercase tracking-[0.12em] text-charcoal-soft">{{ $item->collection }} · {{ $item->dimensionsLabel() }}</p>
                    @if($item->mediable_type)
                        <p class="mt-2 text-xs text-charcoal-soft">Attached: {{ class_basename($item->mediable_type) }} #{{ $item->mediable_id }}</p>
                    @else
                        <form method="POST" action="{{ route('admin.media.destroy', $item) }}" onsubmit="return confirm('Delete this media file?')" class="mt-3">@csrf @method('DELETE')<button class="rounded border border-red-200 px-3 py-1.5 text-xs text-red-700">Delete</button></form>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-sm text-charcoal-soft">No media uploaded.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $media->links() }}</div>
@endsection
