@extends('backend.v_layouts.app')

@section('content')

<h4 class="fw-bold mb-4">Tambah Prodi</h4>

<form action="{{ route('prodi.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Prodi</label>

        <div class="input-group">
            <input type="text"
                   name="nama_prodi"
                   id="nama_prodi"
                   class="form-control"
                   placeholder="Ketik atau klik mic">

            <button type="button"
                    class="btn btn-outline-primary"
                    onclick="startVoice()">
                🎤
            </button>
        </div>

        <small id="voiceStatus" class="text-muted"></small>
    </div>

    <button class="btn btn-primary">Simpan</button>
</form>

@endsection


{{-- PENTING: pastikan layout kamu ada @yield('scripts') --}}
@section('scripts')
<script>
function startVoice() {
    const status = document.getElementById("voiceStatus");

    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

    if (!SpeechRecognition) {
        alert("Browser kamu tidak support voice input. Gunakan Google Chrome.");
        return;
    }

    const recognition = new SpeechRecognition();

    recognition.lang = 'id-ID';
    recognition.interimResults = false;
    recognition.continuous = false;

    recognition.start();
    status.innerText = "🎤 Mendengarkan...";

    recognition.onresult = function(event) {
        const text = event.results[0][0].transcript;

        document.getElementById('nama_prodi').value = text;
        status.innerText = "✔ Selesai: " + text;
    };

    recognition.onerror = function(event) {
        console.log("Voice error:", event.error);
        status.innerText = "❌ Error: " + event.error;
    };

    recognition.onend = function() {
        status.innerText = "";
    };
}
</script>
@endsection