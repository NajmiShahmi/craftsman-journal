{{-- Child avatar: photo if there is one, otherwise initials --}}
<span class="avatar {{ $size ?? '' }}">
    @if ($child->cProfilePicture)
        <img src="{{ asset($child->cProfilePicture) }}" alt="{{ $child->cName }}">
    @else
        {{ $child->initials() }}
    @endif
</span>
