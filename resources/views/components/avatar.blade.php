<div>
    <img 
        width="100%"
        class="flex object-cover rounded-full"
        style="
            width: {{ $size ?? '3rem' }};
            height: {{ $size ?? '3rem' }};
        "
        src="{{ $user->profile?->avatar_url ? asset("storage/" . $user->profile->avatar_url) : 'https://ui-avatars.com/api/?name='. $user->name .'&background=random&size=128' }}" 
        alt="{{$user->name}}">
</div>