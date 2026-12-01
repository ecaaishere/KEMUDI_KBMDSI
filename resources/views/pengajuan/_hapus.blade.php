{{-- Tombol hapus (Delete). Hanya untuk pengajuan yang belum disahkan. --}}
@if ($p->bisaDihapus())
    <form method="POST" action="{{ route('pengajuan.destroy', $p) }}" class="mr-auto"
          onsubmit="return confirm('Hapus pengajuan &quot;{{ addslashes($p->program_kerja) }}&quot;? Berkas yang diunggah ikut terhapus.')">
        @csrf @method('DELETE')
        <button type="submit" class="grid size-8 place-items-center rounded-[10px] text-muted transition hover:bg-[#faecef] hover:text-danger" aria-label="Hapus pengajuan" title="Hapus pengajuan">
            <x-icon name="trash" class="size-4" />
        </button>
    </form>
@endif
