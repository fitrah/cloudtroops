@if($errors->any())<div class="errors"><strong>Periksa lagi:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
