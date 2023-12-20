@if ($etudiant->photo_url)
<img src="{{ $etudiant->photo_url }}" alt="" class="avatar" @isset($size) style="width:{{ $size }};height:{{ $size }}" @endisset>
@else
<span class="avatar" @isset($size) style="width:{{ $size }};height:{{ $size }};font-size:calc({{ $size }} / 3)" @endisset>{{ strtoupper(mb_substr($etudiant->prenom, 0, 1).mb_substr($etudiant->nom, 0, 1)) }}</span>
@endif
