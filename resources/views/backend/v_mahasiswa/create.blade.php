@extends('backend.v_layouts.app')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">➕ Tambah Mahasiswa</h4>
    <p class="text-muted mb-0">
        Isi data mahasiswa dengan benar ke dalam sistem
    </p>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        {{-- 🔥 ERROR VALIDATION --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('mahasiswa.store') }}" method="POST">
            @csrf

            <div class="row">

                {{-- NIM --}}
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">NIM</label>

                    <div class="input-group">
                        <input
                            type="text"
                            id="nim"
                            name="nim"
                            class="form-control"
                            placeholder="Contoh: 1226XXXX"
                            required
                        >

                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            onclick="startVoice('nim', this)"
                        >
                            🎤
                        </button>
                    </div>
                </div>

                {{-- Nama --}}
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">
                        Nama Mahasiswa
                    </label>

                    <div class="input-group">
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            class="form-control"
                            placeholder="Masukkan nama lengkap"
                            required
                        >

                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            onclick="startVoice('nama', this)"
                        >
                            🎤
                        </button>
                    </div>
                </div>

                {{-- Prodi --}}
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">Prodi</label>

                    <select
                        name="prodi_id"
                        class="form-select"
                        required
                    >
                        <option value="">-- Pilih Prodi --</option>

                        @foreach($prodi as $p)
                            <option value="{{ $p->id }}">
                                {{ $p->nama_prodi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Angkatan --}}
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">
                        Angkatan
                    </label>

                    <div class="input-group">
                        <input
                            type="text"
                            id="angkatan"
                            name="angkatan"
                            class="form-control"
                            placeholder="Contoh: 2026"
                            required
                        >

                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            onclick="startVoice('angkatan', this)"
                        >
                            🎤
                        </button>
                    </div>
                </div>

                {{-- Alamat --}}
                <div class="col-12 mb-3">
                    <label class="form-label fw-semibold">
                        Alamat
                    </label>

                    <div class="input-group">
                        <textarea
                            id="alamat"
                            name="alamat"
                            class="form-control"
                            rows="3"
                            placeholder="Masukkan alamat domisili"
                        ></textarea>

                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            onclick="startVoice('alamat', this)"
                        >
                            🎤
                        </button>
                    </div>
                </div>

            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">

                <a
                    href="{{ route('mahasiswa.index') }}"
                    class="btn btn-secondary px-4"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn btn-primary px-4"
                >
                    Simpan Data
                </button>

            </div>

        </form>

    </div>
</div>

{{-- 🔥 VOICE SCRIPT --}}
<script>
function startVoice(inputId, button) {

    const SpeechRecognition =
        window.SpeechRecognition ||
        window.webkitSpeechRecognition;

    if (!SpeechRecognition) {
        alert("Browser tidak support voice recognition");
        return;
    }

    const recognition = new SpeechRecognition();

    recognition.lang = 'id-ID';
    recognition.interimResults = true;
    recognition.maxAlternatives = 3;

    // 🔥 Ubah tombol saat recording
    button.innerHTML = "🔴";
    button.disabled = true;

    recognition.start();

    recognition.onresult = function(event) {

        let text =
            event.results[event.results.length - 1][0].transcript;

        console.log("HASIL:", text);

        document.getElementById(inputId).value = text;
    };

    recognition.onerror = function(event) {

        console.error(event.error);

        alert("Voice Error: " + event.error);
    };

    recognition.onend = function() {

        button.innerHTML = "🎤";
        button.disabled = false;
    };
}
</script>

@endsection