<div class="grid grid-cols-2 gap-4">
    <div>
        <p><b>Email:</b> {{ $record->email }}</p>
        <p><b>Password:</b> {{ $record->password }}</p>
        <p><b>Nama:</b> {{ $record->nama }}</p>
        <p><b>Jurusan:</b> {{ $record->jurusan }}</p>
        <p><b>Sebagai:</b> {{ $record->sebagai }}</p>
        <p><b>Foto:</b><br>
            @if($record->foto)
                <img src="{{ asset('storage/foto/'.$record->foto) }}" width="150">
            @else
                -
            @endif
        </p>
    </div>

    <div>
        <p><b>NPM:</b> {{ $record->npm }}</p>
        <p><b>Kelas:</b> {{ $record->kelas }}</p>
        <p><b>Telepon:</b> {{ $record->telepon }}</p>
        <p><b>Region:</b> {{ $record->region }}</p>
        <p><b>Angkatan:</b> {{ $record->angkatan }}</p>
        <p><b>Lahir:</b> {{ $record->lahir }}</p>
        <p><b>Alamat:</b> {{ $record->alamat }}</p>
        <p><b>CV:</b> {{ $record->cv ? 'Ya' : 'Tidak' }}</p>
        <p><b>Surat Lamaran:</b> {{ $record->surat_lamaran ? 'Ya' : 'Tidak' }}</p>
        <p><b>Rangkuman Nilai:</b> {{ $record->rangkuman_nilai ? 'Ya' : 'Tidak' }}</p>
        <p><b>KRS:</b> {{ $record->krs_upload ? 'Ya' : 'Tidak' }}</p>
        <p><b>KTM:</b> {{ $record->ktm_upload ? 'Ya' : 'Tidak' }}</p>
        <p><b>Sertifikat:</b> {{ $record->sertifikat ? 'Ya' : 'Tidak' }}</p>
    </div>
</div>