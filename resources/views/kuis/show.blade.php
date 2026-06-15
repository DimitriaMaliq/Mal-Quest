@extends('layouts.app')

@push('styles')
<style>
.kuis-header { background:linear-gradient(135deg,#1A2D6B,#2D6BE4); border-radius:20px; padding:1.5rem 2rem; color:white; margin-bottom:1.5rem; display:flex; align-items:center; justify-content:space-between; }
.kuis-header h2 { font-family:'DM Sans',sans-serif; font-size:1.4rem; font-weight:700; margin-bottom:.3rem; }
.kuis-header p { opacity:.8; font-size:.82rem; }
.timer-badge { background:rgba(255,255,255,.2); border:2px solid rgba(255,255,255,.3); border-radius:12px; padding:.5rem 1rem; text-align:center; }
.timer-val { font-family:'DM Sans',sans-serif; font-size:1.4rem; font-weight:700; }
.timer-lbl { font-size:.65rem; opacity:.8; }

.soal-card { background:white; border-radius:18px; padding:1.5rem; border:2px solid #D9E8F8; margin-bottom:1rem; animation:fadeUp .4s ease both; }
.soal-num { font-size:.72rem; font-weight:700; color:#2D6BE4; background:#EBF4FF; padding:.2rem .65rem; border-radius:99px; display:inline-block; margin-bottom:.75rem; }
.soal-q { font-weight:700; color:#1A2D45; font-size:.92rem; margin-bottom:1rem; line-height:1.5; }
.pilihan-list { display:flex; flex-direction:column; gap:.5rem; }
.pilihan-item { display:flex; align-items:center; gap:.75rem; padding:.7rem 1rem; border-radius:12px; border:2px solid #D9E8F8; cursor:pointer; transition:all .2s; }
.pilihan-item:hover { border-color:#2D6BE4; background:#EBF4FF; }
.pilihan-item input[type=radio] { display:none; }
.pilihan-item.selected { border-color:#2D6BE4; background:#EBF4FF; }
.pilihan-item label { cursor:pointer; font-size:.85rem; font-weight:600; color:#1A2D45; width:100%; }
.pilihan-huruf { width:30px; height:30px; border-radius:8px; background:#F0F6FF; color:#2D6BE4; font-weight:700; font-size:.8rem; display:flex; align-items:center; justify-content:center; flex-shrink:0; border:2px solid #D9E8F8; transition:all .2s; }
.pilihan-item.selected .pilihan-huruf { background:#2D6BE4; color:white; border-color:#2D6BE4; }

.submit-bar { position:sticky; bottom:0; background:rgba(255,255,255,.9); backdrop-filter:blur(12px); border-top:2px solid #D9E8F8; padding:1rem 0; margin-top:1.5rem; display:flex; align-items:center; justify-content:space-between; }
.btn-submit { background:linear-gradient(135deg,#2D6BE4,#6CB4EE); color:white; border:none; border-radius:12px; padding:.75rem 2rem; font-weight:700; font-size:.9rem; cursor:pointer; transition:all .25s; box-shadow:0 6px 18px rgba(45,107,228,.35); }
.btn-submit:hover { opacity:.88; transform:scale(.97); }
.soal-counter { font-size:.8rem; color:#7B91B0; font-weight:600; }

@keyframes fadeUp { from{opacity:0;transform:translateY(12px)} to{opacity:1;transform:translateY(0)} }
.soal-card:nth-child(1){animation-delay:.05s}
.soal-card:nth-child(2){animation-delay:.10s}
.soal-card:nth-child(3){animation-delay:.15s}
.soal-card:nth-child(4){animation-delay:.20s}
.soal-card:nth-child(5){animation-delay:.25s}
</style>
@endpush

@section('content')

<div class="kuis-header">
    <div>
        <h2>{{ $kuis->judul }}</h2>
        <p>{{ $kuis->materi->nama }} &nbsp;·&nbsp; {{ $soals->count() }} Soal &nbsp;·&nbsp; Nilai lulus {{ $kuis->nilai_lulus }}</p>
    </div>
    <div class="timer-badge">
        <div class="timer-val" id="timer">{{ $kuis->durasi_menit }}:00</div>
        <div class="timer-lbl">Sisa Waktu</div>
    </div>
</div>

<form action="{{ route('kuis.submit', $kuis) }}" method="POST" id="kuisForm">
    @csrf

    @forelse($soals as $i => $soal)
    <div class="soal-card">
        <div class="soal-num">Soal {{ $i + 1 }}</div>
        <div class="soal-q">{{ $soal->pertanyaan }}</div>
        <div class="pilihan-list">
            @foreach($soal->pilihan as $huruf => $teks)
            <div class="pilihan-item" onclick="pilih(this, '{{ $soal->id }}', '{{ $huruf }}')">
                <div class="pilihan-huruf">{{ $huruf }}</div>
                <label>{{ $teks }}</label>
                <input type="radio" name="jawaban[{{ $soal->id }}]" value="{{ $huruf }}">
            </div>
            @endforeach
        </div>
    </div>
    @empty
    <div style="text-align:center;padding:3rem;color:#7B91B0;">
        <div style="font-size:3rem;margin-bottom:.75rem;">📭</div>
        <div style="font-weight:700;">Belum ada soal untuk kuis ini</div>
    </div>
    @endforelse

    <div class="submit-bar">
        <div class="soal-counter">{{ $soals->count() }} soal &nbsp;·&nbsp; Pastikan semua terjawab!</div>
        <button type="submit" class="btn-submit">
            Kumpulkan Jawaban       
        </button>
    </div>
</form>

@endsection

@push('scripts')
<script>
// Pilihan handler
function pilih(el, soalId, huruf) {
    // Unselect semua pilihan di soal yg sama
    el.closest('.pilihan-list').querySelectorAll('.pilihan-item').forEach(i => i.classList.remove('selected'));
    el.classList.add('selected');
    el.querySelector('input[type=radio]').checked = true;
}

// Timer countdown
let totalDetik = {{ $kuis->durasi_menit }} * 60;
const timerEl = document.getElementById('timer');

const interval = setInterval(() => {
    totalDetik--;
    const menit  = Math.floor(totalDetik / 60).toString().padStart(2, '0');
    const detik  = (totalDetik % 60).toString().padStart(2, '0');
    timerEl.textContent = `${menit}:${detik}`;

    if (totalDetik <= 60) timerEl.style.color = '#FF4757';
    if (totalDetik <= 0) {
        clearInterval(interval);
        document.getElementById('kuisForm').submit();
    }
}, 1000);
</script>
@endpush
