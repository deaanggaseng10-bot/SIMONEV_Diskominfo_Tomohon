{{-- Tabel kegiatan gaya prototipe: klik baris untuk membuka detail. Variabel: $list --}}
<div class="tw">
<table class="table table-modern">
    <thead><tr><th>Kode</th><th>Kegiatan</th><th>Bidang</th><th>Output</th><th>Capaian output</th><th>Serapan anggaran</th><th>Kategori</th></tr></thead>
    <tbody>
    @forelse ($list as $k)
        @php [$kat, $warna] = kategori_capaian($k->capaian); @endphp
        <tr class="cl" onclick="location.href='{{ route('kegiatan.show', $k) }}'">
            <td><a href="{{ route('kegiatan.show', $k) }}">{{ $k->kode }}</a></td>
            <td>{{ $k->nama }}</td>
            <td>{{ $k->bidang->nama }}</td>
            <td>{{ $k->targets->count() }} indikator</td>
            <td style="width:170px">@if ($k->capaian !== null)<x-progress :value="$k->capaian" />@else<span class="mu">Belum ada target</span>@endif</td>
            <td style="width:170px"><x-progress :value="$k->persen_serapan" warna="#5B7A99" /></td>
            <td><span class="badge-soft badge-soft-{{ $warna }}">{{ $kat }}</span></td>
        </tr>
    @empty
        <tr><td colspan="7">Tidak ada kegiatan yang cocok dengan filter.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
