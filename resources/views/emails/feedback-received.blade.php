<h1>Feedback baru untuk {{ $product->name }}</h1>
<p><strong>{{ $feedback->name }}</strong> memberi rating {{ $feedback->rating }}/5.</p>
@if($feedback->liked)<p><strong>Yang disukai:</strong><br>{{ $feedback->liked }}</p>@endif
@if($feedback->confusing)<p><strong>Yang membingungkan:</strong><br>{{ $feedback->confusing }}</p>@endif
@if($feedback->needed_feature)<p><strong>Fitur yang dibutuhkan:</strong><br>{{ $feedback->needed_feature }}</p>@endif
<p><strong>Mau pakai:</strong> {{ $feedback->willingness }}</p>
<p>Lihat dashboard CloudTroops untuk detail feedback.</p>
